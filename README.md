# Kavannahgoal

Kavannahgoal writes one aim for the month, the proof you will accept, and the friend who will ask you about it.

![List in Kavannahgoal](docs/screenshots/list.svg)

![Form in Kavannahgoal](docs/screenshots/form.svg)

![Pocket view of Kavannahgoal](docs/screenshots/pocket.svg)

Kavannahgoal is a Judaism desk for **Jewish Goals Tracker**. The public site explains the practice. The admin at `/admin` is where the records are kept. Two menus are live: **Aims** and **Households**.

## December 2026

Hanukkah 5787 begins at sunset on Friday 4 December 2026 and ends at nightfall on Saturday 12 December 2026. Shabbat falls inside the festival. Candles follow local lighting times, and the work restriction of the festival week applies to Shabbat itself.

In Kavannahgoal, that week is not a banner. You open **Aims** and write **Aim** while the date is still true. Kavannahgoal writes one aim for the month, the proof you will accept, and the friend who will ask you about it.

## How it looks

The three pictures are this product. The list shows saved aims rows. The form is a new entry. The pocket view is the same record on a narrow screen. Labels on the pictures are the fields below, not a shared mock with the title swapped.

## Columns

| Label | Column | Type | Choices |
| --- | --- | --- | --- |
| Aim | `aim_name` | string | written by the steward |
| Review | `review_on` | date | written by the steward |
| Proof | `proof` | string | written by the steward |
| Chavruta | `chavruta` | string | written by the steward |
| Seen | `seen` | bool | written by the steward |
| Weeks | `weeks` | int | written by the steward |
| Review | `review` | text | written by the steward |

**Aim.** On the Aims form this is the string a steward fills for Kavannahgoal. A saved example from the seeder looks like: Aim 1.

**Review.** On the Aims form this is the date a steward fills for Kavannahgoal. A saved example from the seeder looks like: 2026-12-02.

**Proof.** On the Aims form this is the string a steward fills for Kavannahgoal. A saved example from the seeder looks like: Proof 1.

**Chavruta.** On the Aims form this is the string a steward fills for Kavannahgoal. A saved example from the seeder looks like: Chavruta 1.

**Seen.** On the Aims form this is the bool a steward fills for Kavannahgoal. A saved example from the seeder looks like: yes.

**Weeks.** On the Aims form this is the int a steward fills for Kavannahgoal. A saved example from the seeder looks like: 3.

**Review.** On the Aims form this is the text a steward fills for Kavannahgoal. A saved example from the seeder looks like: Notes for review on record 1..

Search runs on the text columns. Dates sort. Yes/no fields show as icons. Select fields show as badges.

## A worked example

| Aim | Review | Proof | Chavruta | Seen | Weeks | Review |
| --- | --- | --- | --- | --- | --- | --- |
| Aim 1 | 2026-12-02 | Proof 1 | Chavruta 1 | yes | 3 | Notes for review on record 1. |
| Aim 2 | 2026-12-03 | Proof 2 | Chavruta 2 | no | 7 | Notes for review on record 2. |
| Aim 3 | 2026-12-04 | Proof 3 | Chavruta 3 | yes | 11 | Notes for review on record 3. |

The seeder writes these three rows, plus three people on the households desk, so the admin is not an empty shell the first time you sign in.

## Households

**Households** keeps the people around the practice: name, role, shul, a way to reach them, whether they are active, and a short note. Roles for this faith are member, rabbi, gabbai, teacher, guest. A record in Aims can stand alone. The circle is there when the work belongs to a household, a class, or a rota rather than to one private page.

## Setup

```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate --seed
php artisan serve
```

Sign in at `/admin` with `admin@example.com` / `password`. Change that password before anyone else can open the machine. MySQL is the intended database. Point `DB_CONNECTION` at sqlite only for a first look on a laptop.

## Daily use

1. Read the public home so the week’s calendar is in view.
2. Sign in. The dashboard counts aims rows and households.
3. Open **Aims**. Edit a seeded row or create one.
4. Fill Aim, Review, Proof, Chavruta, Seen, Weeks, Review.
5. Save. Search the list. Sort the date. Delete a row only when the community no longer needs the history.
6. Open **Households** and check that the people on the rota are still marked active.

## Boundaries

Candle lighting and Shabbat end times depend on the city. This desk stores the plan you made. It does not replace a local calendar or a rabbi.

Kavannahgoal does not sell a laboratory menu, a generic CRM, or a twelve-department government portal. Those starter screens are not in this admin. It also does not claim to be an official religious authority. Local clergy, imams, granthis, priests, rabbis, and calendar committees remain the people who announce the practice.

## Next

- Export `kavannah_aims` when a household asks for its own copy.
- Remind stewards the day before a dated **Review** falls due.
- Let two people edit the same Kavannahgoal row without overwriting each other’s last note.
- Keep a weekly digest that lists open aims rows and nothing else.

## Contact & portfolio

**Imran Ahmed** — Senior Full-Stack & AI Engineer

- Portfolio: https://imrandev.bd/
- Email: me@imrandev.bd
- GitHub: https://github.com/imranbru99
- X: https://x.com/imranbru99

