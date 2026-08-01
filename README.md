# Bincom Election Result Management System

A Laravel web application built as a solution to the **Bincom PHP Developer technical assessment**. The app reads from the classic Bincom election database — `state`, `lga`, `ward`, `polling_unit`, `party` and announced-result tables — and exposes a clean, responsive Bootstrap 5 interface for browsing, summing and recording election results.

| | |
|---|---|
| **Framework** | Laravel 13 |
| **Language** | PHP 8.3 |
| **Database** | MySQL (schema supplied via Bincom SQL dump) |
| **Frontend** | Blade templates + Bootstrap 5 + Vite |

---

## Features

The application implements all three assessment tasks, plus a few extras:

1. **Polling Unit Results (Question 1)**
   - Browse all polling units with pagination.
   - Open any polling unit to see its announced results for every political party.

2. **LGA Result Totals (Question 2)**
   - Pick a Local Government Area from a dropdown.
   - See the **summed score per party** across every polling unit under that LGA (computed with a single grouped SQL query joining `announced_pu_results` to `polling_unit`).

3. **Add a New Polling Unit (Question 3)**
   - Create a polling unit under a chosen LGA + ward.
   - Record scores for all participating parties in one form.
   - Wards load dynamically via an AJAX endpoint based on the selected LGA.
   - Writes are wrapped in a database transaction and auto-generate the next `uniqueid` / `polling_unit_id`.

**Extras:** pagination everywhere it matters (`per_page` support), flash messages on create, a JSON endpoint for wards (`/lgas/{lga}/wards`), and a landing page summarizing all three tasks.

---

## Tech Stack

- **Laravel 13** — MVC, Eloquent ORM, validation, Blade templating
- **PHP 8.3+**
- **MySQL** — relational store with the Bincom-provided schema
- **Bootstrap 5.3 + Bootstrap Icons** — UI via CDN
- **Vite** — frontend asset pipeline (Tailwind available in scaffold, views use Bootstrap)
- **Composer scripts** — one-command setup, dev servers, and tests

---

## Requirements

- PHP **8.3** or higher
- Composer 2
- MySQL server (or compatible, e.g. MariaDB)
- Node.js + npm (only for building frontend assets)

---

## Getting Started

### 1. Clone & install

```bash
git clone https://github.com/BroCode-glithch/bincom-election-system.git
cd bincom-election-system
composer install
```

### 2. Configure environment

```bash
cp .env.example .env
php artisan key:generate
```

Edit `.env` and point the database at your MySQL server:

```dotenv
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=bincom_election
DB_USERNAME=root
DB_PASSWORD=your_password
```

### 3. Import the Bincom database

The domain tables (`state`, `lga`, `ward`, `polling_unit`, `party`, `announced_pu_results`, `announced_lga_results`) are **not managed by migrations** — they ship with the assessment as a SQL dump and must be imported as-is:

```bash
mysql -u root -p bincom_election < path/to/bincom_test.sql
```

> The schema uses the original Bincom table and column names (e.g. `polling_unit.uniqueid` as primary key, `announced_pu_results.polling_unit_uniqueid` as the FK), which the Eloquent models map explicitly.

### 4. Run the default migrations & seed (optional)

Only Laravel's own tables (users, cache, jobs, sessions) are migrated:

```bash
php artisan migrate --force
php artisan db:seed   # optional — creates a test@example.com user
```

### 5. Build frontend assets

```bash
npm install
npm run build        # or npm run dev during development
```

### 6. Serve

```bash
php artisan serve
```

Then open **http://localhost:8000**.

> **Tip:** `composer run dev` boots the app server, queue worker, log stream and Vite together with a single command.

---

## Routes

| Method | URI | Name | Purpose |
|---|---|---|---|
| GET | `/` | — | Landing page (task overview) |
| GET | `/polling-units` | `polling-units.index` | List polling units (paginated) |
| GET | `/polling-units/create` | `polling-units.create` | Form to add a new polling unit |
| POST | `/polling-units` | `polling-units.store` | Persist polling unit + party scores |
| GET | `/polling-units/{id}` | `polling-units.show` | Detail view with party results |
| GET | `/lga-results` | `lga-results.index` | Pick an LGA, view summed party totals |
| GET | `/lgas/{lga}/wards` | `lgas.wards` | JSON list of wards for an LGA (AJAX) |

---

## Data Model

Tables imported from the Bincom SQL dump and used by the app:

| Table | Purpose | Mapped model |
|---|---|---|
| `state` | Nigerian states | `State` |
| `lga` | Local Government Areas (PK `uniqueid`, `lga_id`) | `Lga` |
| `ward` | Wards belonging to an LGA (`lga_id`) | `Ward` |
| `polling_unit` | Polling units (PK `uniqueid`) | `PollingUnit` |
| `party` | Political parties (`partyid` / `partyname`) | `Party` |
| `announced_pu_results` | Per-party scores per polling unit | `AnnouncedPuResult` |
| `announced_lga_results` | LGA-level announced results | `AnnouncedLgaResult` |

---

## Project Structure

```
app/
├── Http/Controllers/
│   ├── LgaController.php        # Question 2 – summed LGA results
│   ├── PollingUnitController.php# Questions 1 & 3 – list/show/create
│   └── ResultController.php
└── Models/                      # Eloquent models mapped to Bincom tables
database/migrations/             # Laravel default tables only (users, cache, jobs)
resources/views/
├── layout/app-layout.blade.php  # Bootstrap 5 master layout
├── lgas/results.blade.php       # LGA totals page
├── pollint-units/               # index / show / create pages
└── welcome.blade.php            # Landing page
routes/web.php                   # All web routes
```

---

## Tests

The repository ships with Laravel's default test scaffolding:

```bash
composer test
```

> The assessment tasks are served by Blade views backed by the imported Bincom schema; custom feature/unit tests can be added under `tests/Feature` and `tests/Unit` as the project evolves.

---

## Composer Scripts

| Script | Description |
|---|---|
| `composer run setup` | Full bootstrap: install, `.env` creation, app key, migrate, npm install + build |
| `composer run dev` | Runs server, queue worker, logs (Pail) and Vite concurrently |
| `composer test` | Runs the PHPUnit suite |

---

## License

This project is open-sourced under the [MIT license](https://opensource.org/licenses/MIT).
