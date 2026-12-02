# Лабораторна робота № 4 — CRUD-застосунок (`premier_league`)

**Автор:** Зуб Олександр Михайлович  
**Група:** КІ-251  

## Опис застосунку
Вебзастосунок на PHP 8 (PDO) та MySQL у середовищі Docker для керування даними чемпіонату Прем'єр-ліги (`premier_league`): перегляду списків із пошуком і пагінацією, створення, редагування та видалення записів.

## Запуск
```bash
cp .env.example .env
docker compose up -d --build
# сайт: http://localhost:8080/teams/
docker compose down -v   # зупинити й видалити дані (БД створиться знову з db/init)
```

## Структура
```
public/               доступно з браузера (DocumentRoot):
  teams/ Stadium/ Season/ Player/ Match/ Match_event/
src/                  спільний код (db.php, helpers.php, header.php) — НЕ в публічній папці
db/init/              01_schema.sql, 02_data.sql — виконуються при першому старті MySQL
Dockerfile docker-compose.yml .env.example .gitignore
```