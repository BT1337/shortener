# URL Shortener API

## Требования

- Docker
- Docker Compose

## Запуск

1. Склонировать репозиторий и перейти в папку проекта

2. Скопировать `.env.example` в `.env` и указать настройки БД:

```
DB_CONNECTION=pgsql
DB_HOST=db
DB_PORT=5432
DB_DATABASE=shortener
DB_USERNAME=shortener
DB_PASSWORD=secret
```

3. Запустить проект:

```bash
make build
make up
docker-compose exec app php artisan key:generate
make migrate
```

4. API доступен по адресу: `http://localhost:8000`

## Примеры запросов

**Создать ссылку**

```
POST http://localhost:8000/api/links
Content-Type: application/json

{"url": "https://example.com"}
```

**Статистика**

```
GET http://localhost:8000/api/links/{code}/stats
```

**Редирект**

```
GET http://localhost:8000/{code}
```
