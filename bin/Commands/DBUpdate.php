<?php

namespace bin\Commands;

use Exception;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;
use Symfony\Component\Console\Style\SymfonyStyle;
use Symfony\Component\Console\Attribute\AsCommand;
use mysqli;
use stdClass;

#[AsCommand(name: "db:update", description: "Применяет SQL-обновления из папки")]
class DBUpdate extends Command
{
    private stdClass $config;

    public function __construct($config)
    {
        $this->config = $config;
        parent::__construct();
    }

    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        $io = new SymfonyStyle($input, $output);

        $io->title("IyaCore SQL Update System");
        $io->text("Connecting to SQL...");

        try {
            $mysqli = new mysqli(
                $this->config->database->host,
                $this->config->database->user,
                $this->config->database->pass,
                $this->config->database->base,
                $this->config->database->port ?? 3306,
            );

            if ($mysqli->connect_error) {
                throw new Exception("Connection failed: " . $mysqli->connect_error);
            }

            $mysqli->set_charset($this->config->database->char);

            // Создаём таблицу отслеживания
            $mysqli->query("
                CREATE TABLE IF NOT EXISTS `core_updates` (
                    `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
                    `file_name` VARCHAR(255) NOT NULL UNIQUE,
                    `file_hash` CHAR(32) NOT NULL,
                    `applied_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
                    INDEX (`file_name`)
                ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4
            ");

            $io->text("<info>Connected, server version: {$mysqli->server_info}</info>");
            $io->text("Scanning directory...");

            // Путь к папке updates
            $updateDir = __DIR__ . DIRECTORY_SEPARATOR . ".." . DIRECTORY_SEPARATOR . ".." . DIRECTORY_SEPARATOR . "updates";

            // Получаем все SQL файлы
            $files = glob($updateDir . DIRECTORY_SEPARATOR . "*.sql");

            if (empty($files)) {
                $io->warning("No SQL files found in updates/");
                return Command::SUCCESS;
            }

            // Сортируем файлы по имени (чтобы 2024_01_01_00.sql шёл раньше 2024_01_01_01.sql)
            usort($files, fn($a, $b) => strcmp(basename($a), basename($b)));

            $appliedCount = 0;
            $updatedCount = 0;
            $skippedCount = 0;
            $errorCount = 0;

            foreach ($files as $filepath) {
                $filename = basename($filepath);
                $fileHash = md5_file($filepath);

                // Проверяем, есть ли запись в таблице
                $stmt = $mysqli->prepare("SELECT file_hash FROM core_updates WHERE file_name = ?");
                $stmt->bind_param("s", $filename);
                $stmt->execute();
                $result = $stmt->get_result();

                if ($result->num_rows > 0) {
                    // Файл уже применён — проверяем хеш
                    $row = $result->fetch_assoc();

                    if ($row['file_hash'] !== $fileHash) {
                        // Хеш изменился — применяем заново
                        $io->write("  ⚡  {$filename} (changed)... ");

                        if ($this->applySqlFile($mysqli, $filepath, $filename, $fileHash)) {
                            $io->writeln("<fg=yellow>UPDATED</>");
                            $updatedCount++;
                        } else {
                            $io->writeln("<fg=red>FAILED</>");
                            $errorCount++;
                        }
                    } else {
                        // Хеш совпадает — пропускаем
                        $skippedCount++;
                    }
                } else {
                    // Новый файл — применяем
                    $io->write("  ▶️  {$filename}... ");

                    if ($this->applySqlFile($mysqli, $filepath, $filename, $fileHash)) {
                        $io->writeln("<fg=green>OK</>");
                        $appliedCount++;
                    } else {
                        $io->writeln("<fg=red>FAILED</>");
                        $errorCount++;
                    }
                }

                $stmt->close();
            }

            $io->newLine();
            $io->success("✅ Applied: {$appliedCount} | Updated: {$updatedCount} | Skipped: {$skippedCount} | Errors: {$errorCount}");

            $mysqli->close();
            return Command::SUCCESS;
        } catch (Exception $exception) {
            $io->error($exception->getMessage());
            return Command::FAILURE;
        }
    }

    /**
     * Применяет SQL файл к базе данных
     */
    private function applySqlFile(mysqli $mysqli, string $filepath, string $filename, string $hash): bool
    {
        $sql = file_get_contents($filepath);

        // Удаляем комментарии
        $sql = preg_replace('/--.*$/m', '', $sql);
        $sql = preg_replace('/\/\*.*?\*\//s', '', $sql);

        // Разделяем на отдельные запросы
        $queries = array_filter(
            explode(';', $sql),
            fn($q) => !empty(trim($q))
        );

        // Выполняем в транзакции
        $mysqli->begin_transaction();

        try {
            foreach ($queries as $query) {
                $query = trim($query);
                if (!empty($query)) {
                    $mysqli->query($query);

                    if ($mysqli->error) {
                        throw new Exception($mysqli->error);
                    }
                }
            }

            // Записываем в таблицу (INSERT или UPDATE если хеш изменился)
            $stmt = $mysqli->prepare("
                INSERT INTO core_updates (file_name, file_hash) 
                VALUES (?, ?)
                ON DUPLICATE KEY UPDATE 
                    file_hash = VALUES(file_hash),
                    applied_at = CURRENT_TIMESTAMP
            ");

            $stmt->bind_param("ss", $filename, $hash);
            $stmt->execute();
            $stmt->close();

            $mysqli->commit();
            return true;
        } catch (Exception $e) {
            $mysqli->rollback();
            throw $e;
        }
    }
}
