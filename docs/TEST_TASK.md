# Тестовое задание: сервис коротких ссылок + QR

## Стек
- Yii2 Basic
- PostgreSQL (через Docker Compose)
- MySQL/MariaDB (поддерживается через env-переменные)
- jQuery (через Yii2 Asset)
- Bootstrap 5 (через `yiisoft/yii2-bootstrap5`)

## Что реализовано
- Главная страница с input URL и кнопкой `OK`.
- Ajax-обработка без перезагрузки страницы.
- Валидация URL (только `http/https`).
- Проверка доступности URL через cURL.
- При недоступности выводится сообщение: `Данный URL не доступен`.
- При успехе:
  - ссылка сохраняется в БД,
  - генерируется короткая ссылка,
  - генерируется QR-код,
  - пользователю показывается QR + короткая ссылка.
- Отдельный контроллер редиректа по короткому коду.
- При переходе по короткой ссылке:
  - выполняется редирект на исходный URL,
  - записывается лог (внешний IP + user-agent),
  - увеличивается счётчик переходов.

## Структура БД
Создаётся миграцией:
- `short_url`
  - `id`
  - `original_url`
  - `short_code` (unique)
  - `click_count`
  - `created_at`
  - `updated_at`
- `short_url_click`
  - `id`
  - `short_url_id` (FK -> short_url.id)
  - `ip_address`
  - `user_agent`
  - `created_at`

## Установка и запуск (полностью через Docker Compose)
1. Запустить сервисы:
   ```bash
   cd /Users/konstantin_savelev/projects/test-task
   docker compose up -d --build
   ```
2. Применить миграции:
   ```bash
   docker compose exec php php yii migrate --interactive=0
   ```
3. Открыть:
   - Главная страница: `http://localhost:8080/`
   - Пример короткой ссылки: `http://localhost:8080/r/ABC123`

Подключение к БД по умолчанию:
- `DB_DRIVER=pgsql`
- `DB_HOST=127.0.0.1`
- `DB_PORT=5432`
- `DB_NAME=yii2basic`
- `DB_USER=yii2`
- `DB_PASSWORD=yii2pass`

В `docker-compose.yml` уже добавлен контейнер `php`, который поднимает приложение на `:8080`.
Запуск веба внутри контейнера выполняется через `php -S 0.0.0.0:8080 -t web web/index.php`.
Если менялся `docker/php/Dockerfile`, обязательно пересоберите:
```bash
docker compose up -d --build
```

## Переключение на MySQL/MariaDB
Выполните запуск с env-переменными:
```bash
DB_DRIVER=mysql DB_HOST=127.0.0.1 DB_PORT=3306 DB_NAME=yii2basic DB_USER=root DB_PASSWORD='' php yii serve --port=8080
```

## Основные файлы
- `migrations/m260311_101500_create_short_url_tables.php`
- `models/ShortenUrlForm.php`
- `models/ShortUrl.php`
- `models/ShortUrlClick.php`
- `services/UrlAvailabilityChecker.php`
- `services/QrCodeGenerator.php`
- `controllers/ShortUrlController.php`
- `controllers/RedirectController.php`
- `views/site/index.php`
- `config/web.php`

## Примечание
- Внешние API для генерации QR не используются.
- QR генерируется локально библиотекой `endroid/qr-code`.
