# Agilewall

Agilewall is a story on a sprint column with points and a ready flag.

![List of Agile Board records in Agilewall](docs/screenshots/list.svg)

![New Agile form in Agilewall](docs/screenshots/form.svg)

![Pocket view of Agilewall](docs/screenshots/pocket.svg)

Agilewall is the Agile Board for a person in Nairobi. The only working list in the admin is **Agile**. Records live in `agile_cards`. The public page says what the product is. The admin is where the records are typed.

## Who opens this

Someone reaches for Agilewall when they need story written down before the day moves on. Agilewall is a story on a sprint column with points and a ready flag. The city on the home page is Nairobi because that is the place this build is voiced for. It is not a survey laboratory, not a twelve-department government portal, and not a renamed copy of the app next to it.

You sign in, open Agile, and add a row. Each row is one agile board entry. There is no second product hiding in the menu.

## Screens

The three pictures at the top are the Agilewall screens, not a shared mock. The list shows saved rows. The form shows a new agile entry. The pocket view is the same record on a phone. The words on each picture are this app's own fields: Story, Column, Points, Ready.

## Columns on the record

| Label | Column | Type | Choices |
| --- | --- | --- | --- |
| Story | `story` | string | free value |
| Column | `column` | select | backlog, ready, doing, done |
| Points | `points` | int | free value |
| Ready | `ready` | bool | free value |

- **Story** (`story`) is the string a person fills when they are working in Agilewall. On the Agile screen it is not optional decoration. Example: Story 1.
- **Column** (`column`) is the select a person fills when they are working in Agilewall. On the Agile screen it is not optional decoration. Example: backlog.
- **Points** (`points`) is the int a person fills when they are working in Agilewall. On the Agile screen it is not optional decoration. Example: 3.
- **Ready** (`ready`) is the bool a person fills when they are working in Agilewall. On the Agile screen it is not optional decoration. Example: yes.

## Sample entries

| Story | Column | Points | Ready |
| --- | --- | --- | --- |
| Story 1 | backlog | 3 | yes |
| Story 2 | ready | 7 | no |
| Story 3 | doing | 11 | yes |

Read the first row as a real entry a person in Nairobi would save on a Tuesday. The second row is the follow-up. The third row is the one they almost forgot. None of these rows are shared with another app in this set.

## Setup

```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate --seed
php artisan serve
```

The database is MySQL in `.env`. SQLite is fine for a first look if you point `DB_CONNECTION` at sqlite. Queues use the database driver already in the template. Sign-in for the seeded admin is `admin@example.com` / `password`. Change that password before anyone else can open the machine.

## Daily use

1. Open `/admin` and sign in.
2. The dashboard counts how many agile rows exist.
3. Open **Agile**.
4. Create a row. Start with **Story**.
5. Fill Column, Points, Ready.
6. Save. The list shows the new row. Edit it when the fact changes. Delete it when it is finished and you do not need the history.

Search works on the text columns. Dates sort. Toggles show as icons.

## Boundaries

Agilewall does not invoice customers, hire staff, or run a laboratory menu. Those screens from the shared starter are not in the admin. If a task needs a different record, it belongs in a different app. This one stays on agile board.

## Later

- Export the `agile_cards` table when a person asks for their own copy.
- Remind Nairobi users the day before a dated **Column** falls due.
- Let two people share one Agilewall login without overwriting each other's last edit.
- Add a quiet weekly email that lists open agile rows and nothing else.

## Contact & portfolio

**Imran Ahmed** — Senior Full-Stack & AI Engineer

- Portfolio: https://imrandev.bd/
- Email: me@imrandev.bd
- GitHub: https://github.com/imranbru99
- X: https://x.com/imranbru99

