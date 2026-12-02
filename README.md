# Japjiplay

Japjiplay logs a recitation of Japji Sahib, the raagi or the recording, and the pauri where you paused.

![List in Japjiplay](docs/screenshots/list.svg)

![Form in Japjiplay](docs/screenshots/form.svg)

![Pocket view of Japjiplay](docs/screenshots/pocket.svg)

Japjiplay is a Sikhism desk for **Japji Sahib Player**. The public site explains the practice. The admin at `/admin` is where the records are kept. Two menus are live: **Japji** and **Families**.

## The work this week

Guru Nanak Gurpurab was observed on 24 November 2026 in many Nanakshahi listings, with remembrance of Guru Tegh Bahadur beside it. December falls in Poh, after Gurpurab and before Maghi. Congregations that read the hukamnama from Sri Harmandir Sahib keep that reading with the date.

In Japjiplay, that week is not a banner. You open **Japji** and write **Reciter** while the date is still true. Japjiplay logs a recitation of Japji Sahib, the raagi or the recording, and the pauri where you paused.

## Screens

The three pictures are this product. The list shows saved japji rows. The form is a new entry. The pocket view is the same record on a narrow screen. Labels on the pictures are the fields below, not a shared mock with the title swapped.

## What the desk stores

| Label | Column | Type | Choices |
| --- | --- | --- | --- |
| Reciter | `reciter_name` | string | written by the steward |
| Heard | `heard_on` | date | written by the steward |
| Paused pauri | `paused_pauri` | int | written by the steward |
| Finished | `finished` | bool | written by the steward |
| Amrit vela | `at_amrit_vela` | bool | written by the steward |
| Source | `source_name` | string | written by the steward |
| Note | `note` | text | written by the steward |

**Reciter.** On the Japji form this is the string a steward fills for Japjiplay. A saved example from the seeder looks like: Reciter 1.

**Heard.** On the Japji form this is the date a steward fills for Japjiplay. A saved example from the seeder looks like: 2026-12-02.

**Paused pauri.** On the Japji form this is the int a steward fills for Japjiplay. A saved example from the seeder looks like: 3.

**Finished.** On the Japji form this is the bool a steward fills for Japjiplay. A saved example from the seeder looks like: yes.

**Amrit vela.** On the Japji form this is the bool a steward fills for Japjiplay. A saved example from the seeder looks like: yes.

**Source.** On the Japji form this is the string a steward fills for Japjiplay. A saved example from the seeder looks like: Source 1.

**Note.** On the Japji form this is the text a steward fills for Japjiplay. A saved example from the seeder looks like: Notes for note on record 1..

Search runs on the text columns. Dates sort. Yes/no fields show as icons. Select fields show as badges.

## Three saved rows

| Reciter | Heard | Paused pauri | Finished | Amrit vela | Source | Note |
| --- | --- | --- | --- | --- | --- | --- |
| Reciter 1 | 2026-12-02 | 3 | yes | yes | Source 1 | Notes for note on record 1. |
| Reciter 2 | 2026-12-03 | 7 | no | no | Source 2 | Notes for note on record 2. |
| Reciter 3 | 2026-12-04 | 11 | yes | yes | Source 3 | Notes for note on record 3. |

The seeder writes these three rows, plus three people on the families desk, so the admin is not an empty shell the first time you sign in.

## People beside the record

**Families** keeps the people around the practice: name, role, gurdwara, a way to reach them, whether they are active, and a short note. Roles for this faith are member, granthi, sevadar, student, guest. A record in Japji can stand alone. The circle is there when the work belongs to a household, a class, or a rota rather than to one private page.

## Install

```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate --seed
php artisan serve
```

Sign in at `/admin` with `admin@example.com` / `password`. Change that password before anyone else can open the machine. MySQL is the intended database. Point `DB_CONNECTION` at sqlite only for a first look on a laptop.

## A steward's hour

1. Read the public home so the week’s calendar is in view.
2. Sign in. The dashboard counts japji rows and families.
3. Open **Japji**. Edit a seeded row or create one.
4. Fill Reciter, Heard, Paused pauri, Finished, Amrit vela, Source, Note.
5. Save. Search the list. Sort the date. Delete a row only when the community no longer needs the history.
6. Open **Families** and check that the people on the rota are still marked active.

## Honest limits

Nanakshahi civil dates and some lunar gurpurabs are published on different lists. Store the observance your gurdwara announced.

Japjiplay does not sell a laboratory menu, a generic CRM, or a twelve-department government portal. Those starter screens are not in this admin. It also does not claim to be an official religious authority. Local clergy, imams, granthis, priests, rabbis, and calendar committees remain the people who announce the practice.

## What can be added later

- Export `japji_plays` when a household asks for its own copy.
- Remind stewards the day before a dated **Heard** falls due.
- Let two people edit the same Japjiplay row without overwriting each other’s last note.
- Keep a weekly digest that lists open japji rows and nothing else.

## Contact & portfolio

**Imran Ahmed** — Senior Full-Stack & AI Engineer

- Portfolio: https://imrandev.bd/
- Email: me@imrandev.bd
- GitHub: https://github.com/imranbru99
- X: https://x.com/imranbru99

