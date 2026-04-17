# API сервиса управления заказами

**Стек:** PHP 8.4+, Laravel 12, MySQL, Redis, Docker

---

## Установка

1) docker compose up -d
2) Зайти в контейнер: docker exec -it php bash
3) В контейнере: composer install
4) php artisan migrate
5) php artisan db:seed
6) php artisan queue:work --- запуск очереди
7) php artisan test --- запуск тестов

В корне файл "схема.jpg" cо структурой базы данных.

---

## Легенда

Интернет-магазин запчастей нуждается в backend-сервисе для управления заказами. Каталог товаров заполняется через сидер - CRUD для товаров реализовывать не нужно.

---

## 1. Модели и структура данных

Спроектировать схему БД и написать миграции:

- **products** - id, name, sku, price, stock_quantity, category
- **customers** - id, name, email, phone
- **orders** - id, customer_id, status, total_amount, confirmed_at, shipped_at
- **order_items** - id, order_id, product_id, quantity, unit_price, total_price

Статусы заказа: `new → confirmed → processing → shipped → completed`. Отдельно доступен переход в `cancelled` из статусов `new` и `confirmed`.

Написать фабрики и сидер с тестовыми данными (товары в нескольких категориях, несколько клиентов).

---

## 2. REST API (`/api/v1/`)

| Метод | URL | Описание |
|-------|-----|----------|
| GET | `/products` | Список товаров. Фильтрация по category, поиск по name/sku, пагинация. |
| POST | `/orders` | Создание заказа (customer_id, массив items). Валидация остатков, атомарное списание stock через транзакцию. |
| GET | `/orders` | Список заказов. Фильтры: status, customer_id, диапазон дат. Items и customer подгружаются без N+1. |
| GET | `/orders/{id}` | Детали заказа. |
| PATCH | `/orders/{id}/status` | Смена статуса с валидацией допустимых переходов. |

### Требования

- **Resource-классы** для ответов
- **Form Request** для валидации
- **Единообразная обработка ошибок** — JSON, корректные HTTP-коды
- **Rate limiting** на создание заказов (не более 10 в минуту по IP)

---

## 3. Service Layer

Логика создания заказа и смены статуса - в `OrderService`. Контроллер не содержит бизнес-логику.

---

## 4. Очередь

При переходе заказа в статус `confirmed` - диспатчить джобу `ExportOrderJob`:

- Имитирует отправку данных во внешнюю систему: `Http::post()` (https://httpbin.org/) на URL из конфига (в тестах - `Http::fake()`)
- 3 попытки при неудаче (`$tries = 3`)
- Очередь через Redis

---

## 5. Тесты

Минимум:

- **Feature**: успешное создание заказа - stock уменьшился, total посчитан, ответ корректный
---

## 6. Docker и запуск

`docker-compose.yml` с контейнерами: app (php-fpm), nginx, mysql/postgres, redis.

В `README.md` описать: как поднять проект, накатить миграции, запустить очередь и тесты.

---
