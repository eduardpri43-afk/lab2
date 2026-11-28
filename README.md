# Каталог відеоігор — веб-сервіс на Symfony

Тема: **каталог відеоігор**. Ігри поділені на жанри, на сайті можна переглядати
список ігор, шукати їх, фільтрувати по жанру і відкривати сторінку окремої гри.
Адміністратор керує жанрами та іграми через EasyAdmin. Дані віддаються також через
JSON API, яке читає консольний клієнт на Python.

## Що всередині

| Вимога | Де реалізовано |
|---|---|
| Дві пов'язані сутності Doctrine | `Genre` (OneToMany → `games`) і `Game` (ManyToOne → `genre`), `src/Entity/` |
| Таблиці через міграції | `migrations/Version20261128120000.php` (genre, game з FK, app_user) |
| Сайт на Twig | `/games` — список, `/games/{id}` — одна гра, `/genres`, `/genres/{id}` |
| Адмінка EasyAdmin з CRUD | `/admin`, `src/Controller/Admin/` — CRUD для жанрів та ігор |
| Вхід, ROLE_ADMIN | сутність `User` (make:user), форма `/login`, `access_control` у `config/packages/security.yaml` |
| Адмін через консоль | `php bin/console app:create-admin` — пароль вводиться приховано, у БД лише хеш |
| JSON API | `/api/games`, `/api/games/{id}`, `/api/genres`, `/api/genres/{id}` |
| Python-клієнт | `client/game_client.py` |

Додатково (плюс до оцінки):

- **Python-клієнт входить в адмінку через сесію** — команда `admin`: бере CSRF-токен
  зі сторінки `/login`, логіниться через `requests.Session`, відкриває `/admin`, потім виходить.
- **Валідація полів** — `Assert\NotBlank`, `Length`, `Range`, `PositiveOrZero`,
  `UniqueEntity` на сутностях; помилки показуються у формах адмінки.
- **Пошук і фільтр через QueryBuilder** — `GameRepository::search()`: пошук по назві
  та розробнику, фільтр по жанру, сортування. Працює і на сайті (`/games?q=...&genre=...&sort=...`),
  і в API. В адмінці є фільтри по жанру, року та ціні.

## Вимоги

- PHP 8.2+ з розширеннями `pdo_sqlite` (або `pdo_mysql`), `intl`, `mbstring`
- Composer
- Symfony CLI (для `symfony serve`) — необов'язково, можна `php -S`
- Python 3.8+ для клієнта

## Запуск

```bash
git clone <посилання на цей репозиторій> game-catalog
cd game-catalog

# 1. залежності
composer install

# 2. база (за замовчуванням SQLite-файл var/data.db) і таблиці через міграції
php bin/console doctrine:migrations:migrate -n

# 3. стартові дані: 5 жанрів і 16 ігор
php bin/console doctrine:fixtures:load -n

# 4. адміністратор (email і пароль питає в консолі)
php bin/console app:create-admin admin@example.com

# 5. сервер
symfony serve
# або без Symfony CLI:
# php -S 127.0.0.1:8000 -t public
```

Після цього:

- сайт — http://127.0.0.1:8000/games
- адмінка — http://127.0.0.1:8000/admin (вхід через http://127.0.0.1:8000/login)
- API — http://127.0.0.1:8000/api/games

### MySQL замість SQLite

Створи файл `.env.local` (він не комітиться) і впиши своє підключення:

```
DATABASE_URL="mysql://root:@127.0.0.1:3306/game_catalog?serverVersion=8.0&charset=utf8mb4"
```

Далі `php bin/console doctrine:database:create` і ті самі кроки 2–5.
Міграція написана через Schema API, тому однаково працює на SQLite і MySQL.

## Python-клієнт

```bash
cd client
pip install -r requirements.txt

python game_client.py genres                       # усі жанри
python game_client.py genre 1                      # жанр і його ігри
python game_client.py games                        # усі ігри
python game_client.py games --q witcher            # пошук
python game_client.py games --genre 2 --sort rating
python game_client.py game 5                       # одна гра
python game_client.py admin --email admin@example.com   # вхід в адмінку через сесію
```

Якщо сервер на іншій адресі — `--url http://localhost:8000` перед командою.

## API

| Метод | URL | Що повертає |
|---|---|---|
| GET | `/api/genres` | жанри з кількістю ігор |
| GET | `/api/genres/{id}` | жанр і список його ігор |
| GET | `/api/games?q=&genre=&sort=` | ігри; `sort`: `title`, `year`, `rating`, `price` |
| GET | `/api/games/{id}` | одна гра; 404 з `{"error": ...}`, якщо немає |

## Що не потрапляє в репозиторій

`.env.local`, `vendor/`, `var/` (там і SQLite-база) — у `.gitignore`.
Паролів у коді немає: адмін створюється командою, у БД зберігається тільки хеш.

## Структура

```
src/
  Entity/          Genre, Game, User
  Repository/      GameRepository::search() — QueryBuilder
  Controller/      сайт, API, вхід
  Controller/Admin DashboardController + CRUD
  Command/         app:create-admin
  DataFixtures/    стартові дані
templates/         Twig-шаблони
migrations/        міграція таблиць
client/            Python-клієнт
```
