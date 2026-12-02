# Sacredstacks

Sacredstacks shelves a sacred or classic text, the tradition, the translation, and who borrowed the copy.

![List in Sacredstacks](docs/screenshots/list.svg)

![Form in Sacredstacks](docs/screenshots/form.svg)

![Pocket view of Sacredstacks](docs/screenshots/pocket.svg)

Sacredstacks is a Multi-faith desk for **Sacred Texts Library**. The public site explains the practice. The admin at `/admin` is where the records are kept. Two menus are live: **Library** and **Circle**.

## Why it exists now

The first week of December 2026 holds Advent, Hanukkah from sunset on 4 December, and Bodhi Day on 8 December. Ramadan 1448 is expected in February 2027, subject to moon sighting. Each row in this desk keeps the tradition's own calendar beside the Gregorian date.

In Sacredstacks, that week is not a banner. You open **Library** and write **Title** while the date is still true. Sacredstacks shelves a sacred or classic text, the tradition, the translation, and who borrowed the copy.

## Pictures

The three pictures are this product. The list shows saved library rows. The form is a new entry. The pocket view is the same record on a narrow screen. Labels on the pictures are the fields below, not a shared mock with the title swapped.

## The form

| Label | Column | Type | Choices |
| --- | --- | --- | --- |
| Title | `book_title` | string | written by the steward |
| Tradition | `tradition` | string | written by the steward |
| Translation | `translation` | string | written by the steward |
| Borrowed | `borrowed_on` | date | written by the steward |
| Borrower | `borrower` | string | written by the steward |
| Returned | `returned` | bool | written by the steward |
| How the copy is handled | `care_note` | text | written by the steward |

**Title.** On the Library form this is the string a steward fills for Sacredstacks. A saved example from the seeder looks like: Title 1.

**Tradition.** On the Library form this is the string a steward fills for Sacredstacks. A saved example from the seeder looks like: Tradition 1.

**Translation.** On the Library form this is the string a steward fills for Sacredstacks. A saved example from the seeder looks like: Translation 1.

**Borrowed.** On the Library form this is the date a steward fills for Sacredstacks. A saved example from the seeder looks like: 2026-12-02.

**Borrower.** On the Library form this is the string a steward fills for Sacredstacks. A saved example from the seeder looks like: Borrower 1.

**Returned.** On the Library form this is the bool a steward fills for Sacredstacks. A saved example from the seeder looks like: yes.

**How the copy is handled.** On the Library form this is the text a steward fills for Sacredstacks. A saved example from the seeder looks like: Notes for how the copy is handled on record 1..

Search runs on the text columns. Dates sort. Yes/no fields show as icons. Select fields show as badges.

## Sample entries

| Title | Tradition | Translation | Borrowed | Borrower | Returned | How the copy is handled |
| --- | --- | --- | --- | --- | --- | --- |
| Title 1 | Tradition 1 | Translation 1 | 2026-12-02 | Borrower 1 | yes | Notes for how the copy is handled on record 1. |
| Title 2 | Tradition 2 | Translation 2 | 2026-12-03 | Borrower 2 | no | Notes for how the copy is handled on record 2. |
| Title 3 | Tradition 3 | Translation 3 | 2026-12-04 | Borrower 3 | yes | Notes for how the copy is handled on record 3. |

The seeder writes these three rows, plus three people on the circle desk, so the admin is not an empty shell the first time you sign in.

## The second desk

**Circle** keeps the people around the practice: name, role, community, a way to reach them, whether they are active, and a short note. Roles for this faith are member, guide, host, student, guest. A record in Library can stand alone. The circle is there when the work belongs to a household, a class, or a rota rather than to one private page.

## Bring it up

```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate --seed
php artisan serve
```

Sign in at `/admin` with `admin@example.com` / `password`. Change that password before anyone else can open the machine. MySQL is the intended database. Point `DB_CONNECTION` at sqlite only for a first look on a laptop.

## After sign-in

1. Read the public home so the week’s calendar is in view.
2. Sign in. The dashboard counts library rows and circle.
3. Open **Library**. Edit a seeded row or create one.
4. Fill Title, Tradition, Translation, Borrowed, Borrower, Returned, How the copy is handled.
5. Save. Search the list. Sort the date. Delete a row only when the community no longer needs the history.
6. Open **Circle** and check that the people on the rota are still marked active.

## What it will not decide

Traditions are not merged into one liturgy. A row names its tradition and its own date.

Sacredstacks does not sell a laboratory menu, a generic CRM, or a twelve-department government portal. Those starter screens are not in this admin. It also does not claim to be an official religious authority. Local clergy, imams, granthis, priests, rabbis, and calendar committees remain the people who announce the practice.

## Later

- Export `sacred_books` when a household asks for its own copy.
- Remind stewards the day before a dated **Tradition** falls due.
- Let two people edit the same Sacredstacks row without overwriting each other’s last note.
- Keep a weekly digest that lists open library rows and nothing else.

## Contact & portfolio

**Imran Ahmed** — Senior Full-Stack & AI Engineer

- Portfolio: https://imrandev.bd/
- Email: me@imrandev.bd
- GitHub: https://github.com/imranbru99
- X: https://x.com/imranbru99

