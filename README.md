# Mattress Shop - Интернет-магазин матрасов

## Технологии

- **Backend**: PHP 8.1+
- **Dependency Manager**: Composer
- **Frontend**: Alpine.js, Tailwind CSS
- **Build Tool**: Vite (Node.js)
- **Database**: MySQL/MariaDB

## Структура проекта

```
/
├── public/          # Публичные статические файлы (CSS, JS, изображения)
├── upload/          # Загруженные пользователем файлы
├── temp/            # Временные файлы
├── sql/             # SQL файлы (схема, миграции, данные)
│   ├── schema/      # Схема базы данных
│   ├── data/        # Референсные данные
│   ├── migrations/  # Миграции
│   └── dumps/       # Дампы БД
├── src/             # Исходный код приложения (PHP)
├── tests/           # Тесты
├── .htaccess        # Конфигурация Apache
├── web.config       # Конфигурация IIS
├── nginx.conf       # Конфигурация Nginx
├── composer.json    # Зависимости PHP
├── package.json     # Зависимости Node.js
└── index.php        # Точка входа
```

## Доступные директории извне

Веб-сервер должен предоставлять доступ только к трём директориям:
- `/public` - статические файлы
- `/upload` - загруженные файлы
- `/temp` - временные файлы

**Важно**: Точка входа `index.php` находится в корне проекта, а не в `/public`.

## Установка

### 1. Клонирование репозитория

```bash
git clone <repository-url>
cd mattress-shop
```

### 2. Установка PHP зависимостей

```bash
composer install
```

### 3. Установка Node.js зависимостей

```bash
npm install
```

### 4. Настройка окружения

```bash
cp .env.example .env
# Отредактируйте .env с вашими настройками
```

### 5. Настройка веб-сервера

#### Apache

Используйте готовый `.htaccess` файл в корне проекта.

#### Nginx

Скопируйте конфигурацию из `nginx.conf` в `/etc/nginx/sites-available/`:

```bash
sudo cp nginx.conf /etc/nginx/sites-available/mattress-shop
sudo ln -s /etc/nginx/sites-available/mattress-shop /etc/nginx/sites-enabled/
sudo nginx -t
sudo systemctl reload nginx
```

Отредактируйте пути в конфиге под вашу систему.

#### IIS (Windows)

Файл `web.config` уже находится в корне проекта и будет использован автоматически.

### 6. Настройка базы данных

Импортируйте схему из `sql/schema/`:

```bash
mysql -u username -p database_name < sql/schema/001_initial_schema.sql
```

### 7. Сборка ассетов (для production)

```bash
npm run build
```

### 8. Для разработки (dev server)

```bash
npm run dev
```

## Конфигурация веб-сервера

Все конфиги настроены на:
- Удаление последнего слеша в URL (кроме реальных директорий)
- Маршрутизацию всех запросов через `index.php`
- Защиту чувствительных файлов (.git, .env, .sql, и т.д.)
- Сжатие и кэширование статических файлов

## Git

SQL файлы в директории `/sql` отслеживаются Git (кроме больших дампов).
Директории `/upload` и `/temp` игнорируются (кроме `.gitkeep` файлов).

## Лицензия

Proprietary
