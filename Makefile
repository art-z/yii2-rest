init:
	docker compose up -d --build
	docker compose exec app composer install --no-interaction --prefer-dist
	docker compose exec app sh -lc 'chown -R www-data:www-data runtime web/assets || true'
	docker compose exec app php yii security/generate-random-key
	docker compose exec app php yii migrate --interactive=0

up:
	docker compose up -d --build

down:
	docker compose down

migrate:
	docker compose exec app php yii migrate

bash:
	docker compose exec app sh
