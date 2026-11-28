#!/usr/bin/env python3
"""Консольний клієнт для каталогу ігор.

Читає JSON API сайту і вміє заходити в адмінку через сесію.

Приклади:
    python game_client.py genres
    python game_client.py games
    python game_client.py games --q witcher
    python game_client.py games --genre 2 --sort rating
    python game_client.py game 5
    python game_client.py genre 1
    python game_client.py admin --email admin@example.com
"""

import argparse
import getpass
import re
import sys

import requests

DEFAULT_URL = "http://127.0.0.1:8000"


def get_json(base_url, path, params=None):
    # один спільний запит до API з нормальними повідомленнями про помилки
    try:
        resp = requests.get(base_url + path, params=params, timeout=10)
    except requests.ConnectionError:
        sys.exit(f"Не можу підключитись до {base_url}. Сервер запущений? (symfony serve)")

    if resp.status_code == 404:
        sys.exit(resp.json().get("error", "Не знайдено"))
    resp.raise_for_status()
    return resp.json()


def money(price):
    return "безкоштовно" if price == 0 else f"{price:,.0f} грн".replace(",", " ")


def print_games(games):
    if not games:
        print("Нічого не знайдено.")
        return

    print(f"{'ID':>3}  {'Назва':<38} {'Жанр':<10} {'Рік':>4}  {'Рейт.':>5}  {'Ціна':>12}")
    print("-" * 80)
    for g in games:
        genre = g.get("genre", {}).get("name", "")
        rating = g["rating"] if g["rating"] is not None else "-"
        print(f"{g['id']:>3}  {g['title'][:38]:<38} {genre[:10]:<10} {g['releaseYear']:>4}  {rating:>5}  {money(g['price']):>12}")
    print(f"\nУсього: {len(games)}")


def cmd_genres(args):
    genres = get_json(args.url, "/api/genres")
    print(f"{'ID':>3}  {'Жанр':<12} {'Ігор':>4}  Опис")
    print("-" * 80)
    for g in genres:
        print(f"{g['id']:>3}  {g['name']:<12} {g['gamesCount']:>4}  {g['description'] or ''}")


def cmd_genre(args):
    genre = get_json(args.url, f"/api/genres/{args.id}")
    print(f"{genre['name']}\n{genre['description'] or ''}\n")
    print_games(genre["games"])


def cmd_games(args):
    params = {}
    if args.q:
        params["q"] = args.q
    if args.genre:
        params["genre"] = args.genre
    if args.sort:
        params["sort"] = args.sort
    print_games(get_json(args.url, "/api/games", params))


def cmd_game(args):
    g = get_json(args.url, f"/api/games/{args.id}")
    print(g["title"])
    print("=" * len(g["title"]))
    print(f"Жанр:       {g['genre']['name']}")
    print(f"Розробник:  {g['developer']}")
    print(f"Рік:        {g['releaseYear']}")
    print(f"Рейтинг:    {g['rating'] if g['rating'] is not None else 'немає'}")
    print(f"Ціна:       {money(g['price'])}")
    if g["description"]:
        print(f"\n{g['description']}")


def cmd_admin(args):
    """Вхід в адмінку через сесію, як у демо з лаби 12.

    1) GET /login  -> отримуємо cookie сесії і CSRF-токен з форми
    2) POST /login -> відправляємо email, пароль і токен
    3) GET /admin  -> з тією самою сесією дивимось, чи пустило
    """
    email = args.email or input("Email: ")
    password = getpass.getpass("Пароль: ")

    s = requests.Session()
    try:
        login_page = s.get(args.url + "/login", timeout=10)
    except requests.ConnectionError:
        sys.exit(f"Не можу підключитись до {args.url}")

    match = re.search(r'name="_csrf_token"\s+value="([^"]+)"', login_page.text)
    if not match:
        sys.exit("Не знайшов CSRF-токен на сторінці входу")
    token = match.group(1)
    print(f"Cookie сесії: {', '.join(s.cookies.keys())}")
    print(f"CSRF-токен:   {token[:16]}...")

    resp = s.post(
        args.url + "/login",
        data={"_username": email, "_password": password, "_csrf_token": token},
        timeout=10,
    )

    # при невдалому вході Symfony повертає назад на /login
    if resp.url.rstrip("/").endswith("/login"):
        sys.exit("Вхід не вдався: невірний email або пароль")

    admin = s.get(args.url + "/admin", timeout=10, allow_redirects=False)
    if admin.status_code != 200:
        sys.exit(f"Адмінка не відкрилась, код {admin.status_code}")

    title = re.search(r"<title>(.*?)</title>", admin.text, re.S)
    print("\nВхід успішний!")
    print(f"GET /admin -> {admin.status_code}, сторінка: {title.group(1).strip() if title else '?'}")

    # для перевірки: та сама адмінка без сесії не пускає
    anon = requests.get(args.url + "/admin", timeout=10, allow_redirects=False)
    print(f"GET /admin без сесії -> {anon.status_code} (редірект на {anon.headers.get('Location', '-')})")

    s.get(args.url + "/logout", timeout=10)
    after = s.get(args.url + "/admin", timeout=10, allow_redirects=False)
    print(f"Після /logout -> {after.status_code}, сесію закрито")


def main():
    parser = argparse.ArgumentParser(description="Клієнт каталогу ігор (Symfony JSON API)")
    parser.add_argument("--url", default=DEFAULT_URL, help=f"адреса сайту, за замовчуванням {DEFAULT_URL}")
    sub = parser.add_subparsers(dest="command", required=True)

    sub.add_parser("genres", help="список жанрів").set_defaults(func=cmd_genres)

    p = sub.add_parser("genre", help="жанр і його ігри")
    p.add_argument("id", type=int)
    p.set_defaults(func=cmd_genre)

    p = sub.add_parser("games", help="список ігор з пошуком і фільтром")
    p.add_argument("--q", help="пошук по назві або розробнику")
    p.add_argument("--genre", type=int, help="id жанру")
    p.add_argument("--sort", choices=["title", "year", "rating", "price"])
    p.set_defaults(func=cmd_games)

    p = sub.add_parser("game", help="одна гра за id")
    p.add_argument("id", type=int)
    p.set_defaults(func=cmd_game)

    p = sub.add_parser("admin", help="увійти в адмінку через сесію")
    p.add_argument("--email")
    p.set_defaults(func=cmd_admin)

    args = parser.parse_args()
    args.url = args.url.rstrip("/")
    args.func(args)


if __name__ == "__main__":
    main()
