# Sidebyside

Sidebyside sets two traditions beside one theme, records what each actually says, and flags anything you have not checked with a teacher.

![List in Sidebyside](docs/screenshots/list.svg)

![Form in Sidebyside](docs/screenshots/form.svg)

![Pocket view of Sidebyside](docs/screenshots/pocket.svg)

Sidebyside is a Multi-faith desk for **Comparative Religion Study**. The public site explains the practice. The admin at `/admin` is where the records are kept. Two menus are live: **Study** and **Circle**.

## The practice

The first week of December 2026 holds Advent, Hanukkah from sunset on 4 December, and Bodhi Day on 8 December. Ramadan 1448 is expected in February 2027, subject to moon sighting. Each row in this desk keeps the tradition's own calendar beside the Gregorian date.

In Sidebyside, that week is not a banner. You open **Study** and write **Theme** while the date is still true. Sidebyside sets two traditions beside one theme, records what each actually says, and flags anything you have not checked with a teacher.

## Visuals

The three pictures are this product. The list shows saved study rows. The form is a new entry. The pocket view is the same record on a narrow screen. Labels on the pictures are the fields below, not a shared mock with the title swapped.

## Fields

| Label | Column | Type | Choices |
| --- | --- | --- | --- |
| Theme | `theme_name` | string | written by the steward |
| First tradition | `first_tradition` | string | written by the steward |
| Second tradition | `second_tradition` | string | written by the steward |
| Studied | `studied_on` | date | written by the steward |
| Checked with a teacher | `checked` | bool | written by the steward |
| Sources | `source_pair` | string | written by the steward |
| What each says | `finding` | text | written by the steward |

**Theme.** On the Study form this is the string a steward fills for Sidebyside. A saved example from the seeder looks like: Theme 1.

**First tradition.** On the Study form this is the string a steward fills for Sidebyside. A saved example from the seeder looks like: First tradition 1.

**Second tradition.** On the Study form this is the string a steward fills for Sidebyside. A saved example from the seeder looks like: Second tradition 1.

**Studied.** On the Study form this is the date a steward fills for Sidebyside. A saved example from the seeder looks like: 2026-12-02.

**Checked with a teacher.** On the Study form this is the bool a steward fills for Sidebyside. A saved example from the seeder looks like: yes.

**Sources.** On the Study form this is the string a steward fills for Sidebyside. A saved example from the seeder looks like: Sources 1.

**What each says.** On the Study form this is the text a steward fills for Sidebyside. A saved example from the seeder looks like: Notes for what each says on record 1..

Search runs on the text columns. Dates sort. Yes/no fields show as icons. Select fields show as badges.

## Seeded records

| Theme | First tradition | Second tradition | Studied | Checked with a teacher | Sources | What each says |
| --- | --- | --- | --- | --- | --- | --- |
| Theme 1 | First tradition 1 | Second tradition 1 | 2026-12-02 | yes | Sources 1 | Notes for what each says on record 1. |
| Theme 2 | First tradition 2 | Second tradition 2 | 2026-12-03 | no | Sources 2 | Notes for what each says on record 2. |
| Theme 3 | First tradition 3 | Second tradition 3 | 2026-12-04 | yes | Sources 3 | Notes for what each says on record 3. |

The seeder writes these three rows, plus three people on the circle desk, so the admin is not an empty shell the first time you sign in.

## The circle

**Circle** keeps the people around the practice: name, role, community, a way to reach them, whether they are active, and a short note. Roles for this faith are member, guide, host, student, guest. A record in Study can stand alone. The circle is there when the work belongs to a household, a class, or a rota rather than to one private page.

## Run

```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate --seed
php artisan serve
```

Sign in at `/admin` with `admin@example.com` / `password`. Change that password before anyone else can open the machine. MySQL is the intended database. Point `DB_CONNECTION` at sqlite only for a first look on a laptop.

## Admin walk

1. Read the public home so the week’s calendar is in view.
2. Sign in. The dashboard counts study rows and circle.
3. Open **Study**. Edit a seeded row or create one.
4. Fill Theme, First tradition, Second tradition, Studied, Checked with a teacher, Sources, What each says.
5. Save. Search the list. Sort the date. Delete a row only when the community no longer needs the history.
6. Open **Circle** and check that the people on the rota are still marked active.

## Kept local

Traditions are not merged into one liturgy. A row names its tradition and its own date.

Sidebyside does not sell a laboratory menu, a generic CRM, or a twelve-department government portal. Those starter screens are not in this admin. It also does not claim to be an official religious authority. Local clergy, imams, granthis, priests, rabbis, and calendar committees remain the people who announce the practice.

## Ahead

- Export `compare_notes` when a household asks for its own copy.
- Remind stewards the day before a dated **First tradition** falls due.
- Let two people edit the same Sidebyside row without overwriting each other’s last note.
- Keep a weekly digest that lists open study rows and nothing else.

## Contact & portfolio

**Imran Ahmed** — Senior Full-Stack & AI Engineer

- Portfolio: https://imrandev.bd/
- Email: me@imrandev.bd
- GitHub: https://github.com/imranbru99
- X: https://x.com/imranbru99

