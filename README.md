# Thoughtbin

Thoughtbin catches a thought before you judge it, then marks it kept or released.

![List of Thought Capture records in Thoughtbin](docs/screenshots/list.svg)

![New Thoughts form in Thoughtbin](docs/screenshots/form.svg)

![Pocket view of Thoughtbin](docs/screenshots/pocket.svg)

Thoughtbin is the Thought Capture for a person in Nairobi. The only working list in the admin is **Thoughts**. Records live in `thoughts`. The public page says what the product is. The admin is where the records are typed.

## What this product is for

Someone reaches for Thoughtbin when they need thought written down before the day moves on. Thoughtbin catches a thought before you judge it, then marks it kept or released. The city on the home page is Nairobi because that is the place this build is voiced for. It is not a survey laboratory, not a twelve-department government portal, and not a renamed copy of the app next to it.

You sign in, open Thoughts, and add a row. Each row is one thought capture entry. There is no second product hiding in the menu.

## Pictures of the product

The three pictures at the top are the Thoughtbin screens, not a shared mock. The list shows saved rows. The form shows a new thoughts entry. The pocket view is the same record on a phone. The words on each picture are this app's own fields: Thought, Kind, Kept, If released.

## Every field, explained

| Label | Column | Type | Choices |
| --- | --- | --- | --- |
| Thought | `thought` | string | free value |
| Kind | `kind` | select | worry, idea, memory, question |
| Kept | `kept` | bool | free value |
| If released | `release` | text | free value |

- **Thought** (`thought`) is the string a person fills when they are working in Thoughtbin. On the Thoughts screen it is not optional decoration. Example: Thought 1.
- **Kind** (`kind`) is the select a person fills when they are working in Thoughtbin. On the Thoughts screen it is not optional decoration. Example: worry.
- **Kept** (`kept`) is the bool a person fills when they are working in Thoughtbin. On the Thoughts screen it is not optional decoration. Example: yes.
- **If released** (`release`) is the text a person fills when they are working in Thoughtbin. On the Thoughts screen it is not optional decoration. Example: Notes for if released on record 1..

## Three saved records

| Thought | Kind | Kept | If released |
| --- | --- | --- | --- |
| Thought 1 | worry | yes | Notes for if released on record 1. |
| Thought 2 | idea | no | Notes for if released on record 2. |
| Thought 3 | memory | yes | Notes for if released on record 3. |

Read the first row as a real entry a person in Nairobi would save on a Tuesday. The second row is the follow-up. The third row is the one they almost forgot. None of these rows are shared with another app in this set.

## Install

```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate --seed
php artisan serve
```

The database is MySQL in `.env`. SQLite is fine for a first look if you point `DB_CONNECTION` at sqlite. Queues use the database driver already in the template. Sign-in for the seeded admin is `admin@example.com` / `password`. Change that password before anyone else can open the machine.

## What you do after sign-in

1. Open `/admin` and sign in.
2. The dashboard counts how many thoughts rows exist.
3. Open **Thoughts**.
4. Create a row. Start with **Thought**.
5. Fill Kind, Kept, If released.
6. Save. The list shows the new row. Edit it when the fact changes. Delete it when it is finished and you do not need the history.

Search works on the text columns. Dates sort. Toggles show as icons.

## Left out on purpose

Thoughtbin does not invoice customers, hire staff, or run a laboratory menu. Those screens from the shared starter are not in the admin. If a task needs a different record, it belongs in a different app. This one stays on thought capture.

## What ships next

- Export the `thoughts` table when a person asks for their own copy.
- Remind Nairobi users the day before a dated **Kind** falls due.
- Let two people share one Thoughtbin login without overwriting each other's last edit.
- Add a quiet weekly email that lists open thoughts rows and nothing else.

## Contact & portfolio

**Imran Ahmed** — Senior Full-Stack & AI Engineer

- Portfolio: https://imrandev.bd/
- Email: me@imrandev.bd
- GitHub: https://github.com/imranbru99
- X: https://x.com/imranbru99

