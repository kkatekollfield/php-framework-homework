# Laravel Homework

## Установка и запуск

1. `composer install`
2. `cp .env.example .env`
3. `php artisan key:generate`
4. `php artisan serve`
5. Открыть `http://localhost:8000`

## Ответы на вопросы

### 1. Список composer-пакетов Laravel

Основные пакеты (из `require` и `require-dev` в `composer.json`):

**require:**
- `php` - версия PHP, необходимая для работы Laravel
- `laravel/framework` - сам фреймворк Laravel (ядро)
- `laravel/tinker` - REPL (интерактивная консоль) для Laravel

**require-dev:**
- `fakerphp/faker` - генерация тестовых данных (фикстуры)
- `laravel/pail` - просмотр логов в реальном времени
- `laravel/pint` - автоформатирование кода (стиль PSR-12)
- `laravel/sail` - Docker-окружение для разработки
- `mockery/mockery` - моки для тестов
- `nunomaduro/collision` - красивые сообщения об ошибках в консоли
- `phpunit/phpunit` - фреймворк для тестирования

### 2. Директория `config`

Файлы настроек:

- `app.php` - основные настройки приложения: имя (`APP_NAME`), окружение (`APP_ENV`), ключ шифрования (`APP_KEY`), режим отладки (`APP_DEBUG`), провайдеры
- `auth.php` - настройки аутентификации: guards, провайдеры пользователей, пароли
- `cache.php` - настройки кэширования: драйвер (file, redis, database), время жизни
- `database.php` - подключения к базам данных: SQLite, MySQL, PostgreSQL, Redis
- `filesystems.php` - файловые системы: локальные диски, S3, публичные/приватные
- `logging.php` - каналы логирования: single, daily, stderr, syslog
- `mail.php` - настройки почты: SMTP, Mailgun, Postmark, sendmail
- `queue.php` - настройки очередей: драйвер (sync, database, redis), соединения
- `services.php` - сторонние сервисы: Stripe, Mailgun, AWS, Pusher
- `session.php` - настройки сессий: драйвер (file, cookie, database), время жизни, домен

### 3. Директория с бизнес-логикой

Основные классы приложения лежат в `app/`:

- `app/Http/Controllers/` - контроллеры (обработка запросов)
- `app/Models/` - модели (работа с БД через Eloquent)
- `app/Http/Middleware/` - middleware (проверки на входе)
- `app/Providers/` - сервис-провайдеры (регистрация сервисов)
