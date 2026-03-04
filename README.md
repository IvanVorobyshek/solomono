# Solomono — тестове завдання

Два завдання: каталог товарів і категорій (завдання 1) та побудова дерева категорій (завдання 2).

## Запуск Docker

З кореня проекту:
docker-compose up -d

## Імпорт дампу БД

docker compose exec -T db mysql -u solomono -psolomono solomono < database/solomono.sql

## Перевірка завдання

Завдання 1 — каталог (категорії, товари, сортування, модалка «Купити»)	http://localhost:8080/
Завдання 2 — дерево категорій з categories_test	http://localhost:8080/test2.php