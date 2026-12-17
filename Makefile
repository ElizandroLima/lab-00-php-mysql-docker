.PHONY: start stop restart ps logs app-shell db-shell clean

start:
	docker compose up --build -d
	@echo "App: http://localhost:8080"

stop:
	docker compose down

restart: stop start

ps:
	docker compose ps

logs:
	docker compose logs -f

app-shell:
	docker compose exec app bash

db-shell:
	docker compose exec db sh -c 'mysql -u"$$MYSQL_USER" -p"$$MYSQL_PASSWORD" "$$MYSQL_DATABASE"'

# ATENÇÃO: apaga também os dados do banco local (volume).
clean:
	docker compose down -v
