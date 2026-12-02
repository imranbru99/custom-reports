# Reportbuilder

Reportbuilder stores a report you defined: the name, the filter, and who it is for.

![List of Custom Reports records in Reportbuilder](docs/screenshots/list.svg)

![New Custom reports form in Reportbuilder](docs/screenshots/form.svg)

![Pocket view of Reportbuilder](docs/screenshots/pocket.svg)

Reportbuilder is the Custom Reports for a person in Edinburgh. The only working list in the admin is **Custom reports**. Records live in `custom_reports`. The public page says what the product is. The admin is where the records are typed.

## The job

Someone reaches for Reportbuilder when they need report written down before the day moves on. Reportbuilder stores a report you defined: the name, the filter, and who it is for. The city on the home page is Edinburgh because that is the place this build is voiced for. It is not a survey laboratory, not a twelve-department government portal, and not a renamed copy of the app next to it.

You sign in, open Custom reports, and add a row. Each row is one custom reports entry. There is no second product hiding in the menu.

## How it looks

The three pictures at the top are the Reportbuilder screens, not a shared mock. The list shows saved rows. The form shows a new custom reports entry. The pocket view is the same record on a phone. The words on each picture are this app's own fields: Report, Filter, For, Saved.

## The form

| Label | Column | Type | Choices |
| --- | --- | --- | --- |
| Report | `name` | string | free value |
| Filter | `filter` | string | free value |
| For | `audience` | string | free value |
| Saved | `saved` | bool | free value |

- **Report** (`name`) is the string a person fills when they are working in Reportbuilder. On the Custom reports screen it is not optional decoration. Example: Report 1.
- **Filter** (`filter`) is the string a person fills when they are working in Reportbuilder. On the Custom reports screen it is not optional decoration. Example: Filter 1.
- **For** (`audience`) is the string a person fills when they are working in Reportbuilder. On the Custom reports screen it is not optional decoration. Example: For 1.
- **Saved** (`saved`) is the bool a person fills when they are working in Reportbuilder. On the Custom reports screen it is not optional decoration. Example: yes.

## A worked week

| Report | Filter | For | Saved |
| --- | --- | --- | --- |
| Report 1 | Filter 1 | For 1 | yes |
| Report 2 | Filter 2 | For 2 | no |
| Report 3 | Filter 3 | For 3 | yes |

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
2. The dashboard counts how many custom reports rows exist.
3. Open **Custom reports**.
4. Create a row. Start with **Report**.
5. Fill Filter, For, Saved.
6. Save. The list shows the new row. Edit it when the fact changes. Delete it when it is finished and you do not need the history.

Search works on the text columns. Dates sort. Toggles show as icons.

## What you will not find

Reportbuilder does not invoice customers, hire staff, or run a laboratory menu. Those screens from the shared starter are not in the admin. If a task needs a different record, it belongs in a different app. This one stays on custom reports.

## Road ahead

- Export the `custom_reports` table when a person asks for their own copy.
- Remind Edinburgh users the day before a dated **Filter** falls due.
- Let two people share one Reportbuilder login without overwriting each other's last edit.
- Add a quiet weekly email that lists open custom reports rows and nothing else.

## Contact & portfolio

**Imran Ahmed** — Senior Full-Stack & AI Engineer

- Portfolio: https://imrandev.bd/
- Email: me@imrandev.bd
- GitHub: https://github.com/imranbru99
- X: https://x.com/imranbru99

