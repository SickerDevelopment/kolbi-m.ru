# kolbi-m.ru

Веб-приложение на PHP с использованием Symfony компонентов, Twig шаблонов и Nette Database.

## Требования

- PHP 8.0+
- MySQL/MariaDB
- Composer
- Node.js (опционально, для Tailwind CSS)
- Nginx или Apache веб-сервер

## Установка

### 1. Клонирование репозитория

```bash
git clone https://github.com/SickerDevelopment/kolbi-m.ru.git
cd kolbi-m.ru
```

### 2. Установка зависимостей

```bash
# Установка PHP зависимостей
composer install

# Установка Node.js зависимостей (опционально)
npm install
```

### 3. Настройка конфигурации

Скопируйте файл конфигурации:

```bash
cp config.dist.php config.php
```

Отредактируйте `config.php` и укажите ваши параметры:

```php
$config->system->debug = true; // Режим отладки

$config->database->host = "127.0.0.1";
$config->database->port = 3306;
$config->database->user = "your_username";
$config->database->pass = "your_password";
$config->database->base = "your_database";
$config->database->char = "utf8mb4";
```

### 4. Настройка базы данных

Создайте базу данных и импортируйте SQL файлы из папки `sql/`:

```bash
mysql -u username -p database_name < sql/your_file.sql
```

### 5. Настройка веб-сервера

#### Nginx

Используйте пример конфигурации из файла `server.nginx`:

```nginx
server {
    listen 80;
    server_name kolbi-m.ru www.kolbi-m.ru;

    root /var/www/kolbi-m.ru;
    index index.php index.html;

    location / {
        try_files $uri $uri/ /index.php?$args;
    }

    location ~ \.php$ {
        fastcgi_pass unix:/run/php/php-fpm.sock;
        fastcgi_index index.php;
        include fastcgi_params;
        fastcgi_param SCRIPT_FILENAME $document_root$fastcgi_script_name;
    }
}
```

## Структура проекта

```
kolbi-m.ru/
├── bin/                    # Консольные скрипты
│   └── console
├── dbc/                    # Файлы подключений к БД
├── routes/                 # Маршруты приложения
│   └── routes.yaml
├── src/                    # Исходный код
│   ├── Controller/         # Контроллеры
│   │   ├── MainController.php
│   │   └── RootController.php
│   └── test.php
├── sql/                    # SQL дампы и миграции
├── tailwind/               # Конфигурация Tailwind CSS
├── templates/              # Twig шаблоны
│   ├── main.twig
│   ├── admin.twig
│   └── pages/
├── upload/                 # Загруженные файлы
├── twig_cache/             # Кеш Twig шаблонов
├── composer.json           # PHP зависимости
├── package.json            # Node.js зависимости
├── config.dist.php         # Пример конфигурации
├── index.php               # Точка входа
└── server.nginx            # Пример конфигурации Nginx
```

## Зависимости

### PHP (Composer)

- symfony/routing ^8.0
- symfony/http-foundation ^8.0
- symfony/config ^8.0
- twig/twig ^3.24
- symfony/yaml ^8.0
- nette/database ^3.2
- symfony/console ^8.0
- symfony/event-dispatcher ^8.0

### Node.js (NPM)

- @tailwindcss/cli ^4.2.2

## Использование

### Архитектура приложения

Приложение использует следующую архитектуру:

1. **Точка входа** - `index.php` инициализирует все компоненты
2. **Маршрутизация** - Symfony Routing обрабатывает URL и определяет контроллер
3. **Контроллеры** - Обрабатывают запросы и рендерят шаблоны
4. **Шаблоны** - Twig рендерит HTML страницы
5. **База данных** - Nette Database предоставляет удобный доступ к БД

### Маршрутизация

Маршруты определяются в файле `routes/routes.yaml`:

```yaml
home:
  path: /
  controller: Core\Controller\MainController::main
```

Формат маршрута:
- `path` - URL путь
- `controller` - Класс и метод контроллера в формате `Namespace\Class::method`

### Контроллеры

Все контроллеры наследуются от абстрактного класса `RootController`:

```php
namespace Controllers;

class MainController extends RootController
{
    public function main()
    {
        $this->context["title"] = "Главная";
        $this->context["file"] = "pages/home.twig";
        $this->content = $this->twig->render("main.twig", $this->context);
    }
}
```

Базовый класс `RootController` предоставляет:

- `$context` - массив данных для передачи в шаблон
- `$status` - HTTP статус ответа (по умолчанию 200)
- `$content` - содержимое ответа
- `$headers` - HTTP заголовки
- `render()` - метод для рендеринга шаблонов

Конструктор контроллера принимает:
- `$config` - объект конфигурации
- `$databases` - объект с подключениями к БД
- `$twig` - экземпляр Twig Environment

### Работа с базой данных

Nette Database предоставляет следующие компоненты:

```php
// В index.php инициализируются:
$database->connection   // Подключение к БД
$database->storage      // Кеш структуры
$database->structure    // Структура БД
$database->conventions  // Соглашения об именах
$database->explorer     // Основной интерфейс для работы с БД
```

Пример использования в контроллере:

```php
// Выборка данных
$rows = $this->databases->explorer->table('users')->where('active', 1)->fetch();

// Вставка данных
$this->databases->explorer->table('users')->insert(['name' => 'John']);
```

### Шаблоны Twig

Шаблоны расположены в папке `templates/`. Основной шаблон `main.twig` обычно включает:

- Общий layout страницы
- Подключение CSS/JS
- Динамическое содержимое из переменной `$file`

Пример использования в контроллере:

```php
$this->context["title"] = "Заголовок страницы";
$this->context["file"] = "pages/about.twig";
$this->content = $this->twig->render("main.twig", $this->context);
```

### Консольные команды

Для запуска консольных команд используйте:

```bash
php bin/console
```

## Разработка

### Сборка стилей Tailwind CSS

```bash
npx @tailwindcss/cli -i ./tailwind/input.css -o ./tailwind/output.css
```

### Режим отладки

Включите режим отладки в `config.php`:

```php
$config->system->debug = true;
```

В режиме отладки:
- Twig автоматически перезагружает шаблоны при изменениях
- Ошибки отображаются с полной информацией

### Добавление нового контроллера

1. Создайте файл в `src/Controller/YourController.php`
2. Наследуйтесь от `RootController`
3. Реализуйте нужные методы
4. Добавьте маршрут в `routes/routes.yaml`

Пример:

```php
<?php

namespace Controllers;

class YourController extends RootController
{
    public function index()
    {
        $this->context["title"] = "Ваша страница";
        $this->context["file"] = "pages/your.twig";
        $this->content = $this->twig->render("main.twig", $this->context);
    }
}
```

```yaml
# routes/routes.yaml
your_route:
  path: /your-path
  controller: Core\Controller\YourController::index
```

## Безопасность

- Папка `upload/` защищена от выполнения PHP файлов через `.htaccess` и `web.config`
- Рекомендуется установить права доступа 755 для директорий и 644 для файлов
- Файл `config.php` должен быть защищен от публичного доступа
- В production режиме установите `$config->system->debug = false`

## Известные проблемы

⚠️ **Внимание**: В файле `index.php` строка 76 содержит ошибку: используется переменная `$databases`, которая не определена. Следует исправить на `$database`.

## Лицензия

ISC

## Авторы

- Andrey Sicker Nikolskiy <seventimelab@gmail.com>

## Ссылки

- [Репозиторий на GitHub](https://github.com/SickerDevelopment/kolbi-m.ru)
- [Сообщить об ошибке](https://github.com/SickerDevelopment/kolbi-m.ru/issues)
