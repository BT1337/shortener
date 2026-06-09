.PHONY: build up down migrate

build:
	docker-compose build

up:
	docker-compose up -d

down:
	docker-compose down

migrate:
	docker-compose exec app php artisan migrate
