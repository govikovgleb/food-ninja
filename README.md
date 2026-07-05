# Food Ninja — URL Shortener

Веб-приложение на Laravel 10+ для создания коротких ссылок, отслеживания переходов и управления через личный кабинет.

---

## Тестовое задание

Реализовать веб-приложение, которое позволяет пользователям:

- Регистрироваться и входить в систему
- Создавать короткие ссылки из оригинальных URL
- Получать редирект по короткой ссылке на оригинальный URL
- Просматривать статистику переходов (IP, дата, User-Agent)
- Управлять своими ссылками (просмотр, редактирование, удаление)
- Администратор может смотреть статистику и пользователей

### Технический стек (по заданию)

| Компонент | Технология |
|-----------|------------|
| Фреймворк | Laravel 11 |
| Админ-панель | FilamentPHP v3 |
| Роли | Filament Shield + Spatie Permission |
| База данных | PostgreSQL 16 |
| Кэш/Очереди | Redis |
| Контейнеризация | Docker (nginx + PHP-FPM + PostgreSQL + Redis) |
| Фронтенд | Blade + Tailwind CSS |

---

## Архитектурные решения

### Одна панель Filament с role-based навигацией

**единая панель** на `/app`. Доступ к ресурсам определяется ролью пользователя через `canAccess()`:

| Ресурс | Slug | Роль |
|--------|------|------|
| Мои ссылки | `/app/links` | `user` |
| Все ссылки | `/app/admin-links` | `super_admin` |
| Пользователи | `/app/users` | `super_admin` |
| Клики | `/app/clicks` | `super_admin` |
| Роли (Shield) | `/app/shield/roles` | `super_admin` |

### Генерация коротких кодов

- 7 символов из набора `[a-zA-Z0-9]` (~3.5 триллиона комбинаций)
- Уникальность через unique constraint в БД
- При коллизии — повторная генерация


### Запись кликов через очередь

```
Пользователь кликает → RedirectController → dispatch(RecordClick) → Redis queue → queue worker → increment clicks_count + INSERT в clicks
```

- Атомарный инкремент `clicks_count` через `$link->increment()`
- Запись в таблицу `clicks` асинхронно — не блокирует редирект

### Редирект 302 (не 301)

301 (Moved Permanently) кэшируется браузером, поэтому используется 302 (Temporary Redirect).

### Кэширование редиректов в Redis

```php
Cache::remember("short:{$shortCode}", 3600, fn() => Link::where(...)->first());
```

- TTL: 1 час
- Кэширует `id` + `original_url` одним запросом
- При деактивации/удалении ссылки — кэш инвалидируется

### Авторизация

Двойная проверка доступа:
1. `canAccess()` на каждом Filament Resource — определяет видит ли пользователь ресурс
2. `getEloquentQuery()` в `LinksResource` — фильтрует ссылки по `user_id`

---

## Запуск локально

### Требования

- Docker и Docker Compose

### Шаг 1: Клонирование и запуск

```bash
git clone <repository-url>
cd food-ninja
docker compose up -d
```

Сервисы:
- **app** — PHP-FPM 8.3 (порт 9000)
- **nginx** — веб-сервер (порт 8000)
- **database** — PostgreSQL 16 (порт 5432)
- **redis** — Redis (порт 6379)
- **queue** — воркер очередей

### Шаг 2: Установка зависимостей

```bash
docker compose exec app composer install
```

### Шаг 3: Настройка окружения

`.env` уже настроен для Docker. Если нужно пересоздать:

```bash
cp .env .env.backup
docker compose exec app php artisan key:generate
```

### Шаг 4: Миграции и сидеры

```bash
docker compose exec app php artisan migrate
docker compose exec app php artisan db:seed -class=DatabaseSeeder
```

### Шаг 5: Открыть в браузере

- Главная: http://localhost:8000
- Панель: http://localhost:8000/app/login

### Данные для входа

| Пользователь | Email | Пароль | Роль |
|-------------|-------|--------|------|
| Админ | admin@test.com | password | super_admin |
| Обычный | user@test.com | password | user |

### Запуск тестов

```bash
docker compose exec app php artisan test
```

---
