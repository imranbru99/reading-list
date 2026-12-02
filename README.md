# Nextbook

Nextbook is a book you have not opened, who suggested it, and how badly you want it.

![List of Reading List records in Nextbook](docs/screenshots/list.svg)

![New To read form in Nextbook](docs/screenshots/form.svg)

![Pocket view of Nextbook](docs/screenshots/pocket.svg)

Nextbook is the Reading List for a person in Edinburgh. The only working list in the admin is **To read**. Records live in `reading_wishes`. The public page says what the product is. The admin is where the records are typed.

## The job

Someone reaches for Nextbook when they need book written down before the day moves on. Nextbook is a book you have not opened, who suggested it, and how badly you want it. The city on the home page is Edinburgh because that is the place this build is voiced for. It is not a survey laboratory, not a twelve-department government portal, and not a renamed copy of the app next to it.

You sign in, open To read, and add a row. Each row is one reading list entry. There is no second product hiding in the menu.

## How it looks

The three pictures at the top are the Nextbook screens, not a shared mock. The list shows saved rows. The form shows a new to read entry. The pocket view is the same record on a phone. The words on each picture are this app's own fields: Book, Suggested by, Want, Note.

## The form

| Label | Column | Type | Choices |
| --- | --- | --- | --- |
| Book | `book` | string | free value |
| Suggested by | `suggested_by` | string | free value |
| Want | `want` | select | curious, soon, now |
| Note | `note` | text | free value |

- **Book** (`book`) is the string a person fills when they are working in Nextbook. On the To read screen it is not optional decoration. Example: Book 1.
- **Suggested by** (`suggested_by`) is the string a person fills when they are working in Nextbook. On the To read screen it is not optional decoration. Example: Suggested by 1.
- **Want** (`want`) is the select a person fills when they are working in Nextbook. On the To read screen it is not optional decoration. Example: curious.
- **Note** (`note`) is the text a person fills when they are working in Nextbook. On the To read screen it is not optional decoration. Example: Notes for note on record 1..

## A worked week

| Book | Suggested by | Want | Note |
| --- | --- | --- | --- |
| Book 1 | Suggested by 1 | curious | Notes for note on record 1. |
| Book 2 | Suggested by 2 | soon | Notes for note on record 2. |
| Book 3 | Suggested by 3 | now | Notes for note on record 3. |

Read the first row as a real entry a person in Edinburgh would save on a Tuesday. The second row is the follow-up. The third row is the one they almost forgot. None of these rows are shared with another app in this set.

## Bring it up locally

```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate --seed
php artisan serve
```

The database is MySQL in `.env`. SQLite is fine for a first look if you point `DB_CONNECTION` at sqlite. Queues use the database driver already in the template. Sign-in for the seeded admin is `admin@example.com` / `password`. Change that password before anyone else can open the machine.

## The admin hour

1. Open `/admin` and sign in.
2. The dashboard counts how many to read rows exist.
3. Open **To read**.
4. Create a row. Start with **Book**.
5. Fill Suggested by, Want, Note.
6. Save. The list shows the new row. Edit it when the fact changes. Delete it when it is finished and you do not need the history.

Search works on the text columns. Dates sort. Toggles show as icons.

## What you will not find

Nextbook does not invoice customers, hire staff, or run a laboratory menu. Those screens from the shared starter are not in the admin. If a task needs a different record, it belongs in a different app. This one stays on reading list.

## Road ahead

- Export the `reading_wishes` table when a person asks for their own copy.
- Remind Edinburgh users the day before a dated **Suggested by** falls due.
- Let two people share one Nextbook login without overwriting each other's last edit.
- Add a quiet weekly email that lists open to read rows and nothing else.

## Contact & portfolio

**Imran Ahmed** — Senior Full-Stack & AI Engineer

- Portfolio: https://imrandev.bd/
- Email: me@imrandev.bd
- GitHub: https://github.com/imranbru99
- X: https://x.com/imranbru99

