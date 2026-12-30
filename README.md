# OpsLedger

**Administrative workflow automation and document management.**

OpsLedger is a full-stack personal portfolio project built to reduce repetitive administrative work: create structured records, reuse contract data, generate document drafts, and keep related documents organized. The application retains the real workflow architecture and Indonesian-language interface, with fictional sample data and neutral document templates for public demonstration.

## Application preview

Screenshots captured from the running application with fictional demo records.

| Dashboard | Purchase requisitions |
| --- | --- |
| ![Dashboard](docs/screenshots/dashboard.jpg) | ![Purchase requisitions](docs/screenshots/purchase-requests.jpg) |
| **Contract detail** | **Work acceptance report** |
| ![Contract detail](docs/screenshots/contract.jpg) | ![LHSTP detail](docs/screenshots/lhstp.jpg) |

## What it does

- **Dashboard:** filterable overview of document activity, contracts, and payment status.
- **Purchase requisitions (PR):** line items, calculated totals, sequential numbering, revisions, approval tracking, and PDF export.
- **Budget plans (RAB):** create estimates or import PR items, calculate subtotals, retain revisions, and export PDFs.
- **Contracts and purchase orders:** vendor records, payment schedules, linked requisitions, attachments, status, and addenda.
- **Work acceptance reports (LHSTP):** reuse contract details, calculate payment amounts, review and customize text, generate PDF and DOCX documents, and track revisions.
- **Payment tracking:** record and reconcile payments against contracts and work acceptance reports.
- **Master data and record management:** vendors, departments, units, activity history, and a recoverable recycle bin.

## Why I built it

The project grew from a recurring administrative problem: manually re-entering the same information across related documents. In my own workflow, using the application enabled me to prepare 22 acceptance reports in roughly 40 minutes. This is a self-reported example, not a controlled benchmark.

## Stack

| Layer | Technology |
| --- | --- |
| Backend | PHP 8.5, Laravel 13, Eloquent ORM |
| Interface | Blade, Tailwind CSS 4, JavaScript, Vite |
| Database | SQLite for local demonstration; MySQL supported |
| Documents | Dompdf, PHPWord |
| Testing | Pest, PHPUnit |

## Run locally

Requirements: PHP 8.5 (including BCMath, PDO SQLite, GD, DOM, mbstring, and ZIP), Composer 2, and Node.js 22.12+.

```bash
git clone https://github.com/biankazahirra/opsledger.git
cd opsledger
composer install
cp .env.example .env
php artisan key:generate
php -r "file_exists('database/database.sqlite') || touch('database/database.sqlite');"
```

Set a strong, unique value for `ADMIN_INITIAL_PASSWORD` in your local `.env`. Then run:

```bash
php artisan migrate --seed
php artisan db:seed --class=DemoDataSeeder
npm ci
npm run build
php artisan serve
```

Open http://127.0.0.1:8000 and sign in as `admin` using the password you set. On Windows PowerShell, use `Copy-Item .env.example .env` instead of `cp` if needed. Demo seeding is optional and intended only for a fresh local database.

## Tests

```bash
php artisan test
```

The tests use an isolated in-memory SQLite database. The public edition passed 195 tests (1,029 assertions), including authentication, calculations, document generation, versioning, and record lifecycles. [View the verified run](https://github.com/biankazahirra/opsledger/actions/runs/52656767121). The application also includes scheduled contract-status updates and recycle-bin maintenance; run `php artisan schedule:work` during local development if you want to exercise those tasks.

## Public edition and limitations

- No real organization records, uploaded documents, database dumps, or credentials are distributed.
- Example reports are marked as sample documents. They are not official forms and do not constitute tax or accounting advice.
- The original operational data remains separate. This edition is intended for local evaluation, not a production-ready multi-tenant service.
- The application uses a Laravel server; static GitHub Pages alone cannot execute its backend.

