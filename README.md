# Drydock PM — initial Laravel app

Maintenance lists (categories, services & rates, customers) + one project per customer job, each with a
Gantt chart comparing **planned vs actual** dates and progress.

This folder is an **overlay**: it contains only the app files, to be merged into a fresh Laravel project.

## Setup (PHP 8.2+, Composer, Laravel 11 or 12)

```bash
composer create-project laravel/laravel drydock-pm
# copy everything from this folder into drydock-pm/ (merge, overwrite routes/web.php and DatabaseSeeder.php)
cd drydock-pm
php artisan migrate      # the default SQLite database is fine to start with
php artisan db:seed      # imports your tariff: categories + services with UOM and rates
php artisan serve        # http://127.0.0.1:8000
```

Tailwind is loaded from a CDN so there is no `npm` build step. Switch to Vite/Tailwind later for production.

## How it works

| Screen | What you do |
|---|---|
| Services & rates | Add / edit / deactivate any service and its UOM and rate. Search and filter by category. |
| Categories | Add / rename / reorder categories. |
| Customers | One record per customer. "New project" starts a project for them. |
| Project | Add services from the tariff, set planned start/finish per service, then update **actual start / finish / % complete**. The Gantt shows the planned bar (grey) and the actual bar (coloured by status) with a today line. |

Design decisions worth knowing:

- Services added to a project **copy** the description, UOM and rate. Changing the tariff later does not change
  quotations of existing projects. The rate can be overridden per project.
- Entering an actual finish date sets the line to 100%. Setting 100% with no finish date uses today's date.
- Status rules: completed (on time / late), on track, behind (more than 10 points under the planned % for today, or past the planned finish),
  start overdue, not started.
- No login yet. Add Laravel Breeze (or Fortify) before exposing this on a network.
- Currency is shown as ₱. Change the `peso()` helper in `resources/views/projects/show.blade.php` if needed.

## Data import notes (Tariff-Table_2_0.xlsx)

The sheet was converted to `database/seeders/data/services.json` (35 categories, 352 service lines). Review in the app:

- Heading rows with no prices (for example "D. PROPELLER, TAILSHAFT and STERN GEAR WORKS") became empty categories. Delete or reuse them.
- Lines without a number (Actual cost, Prevailing cost, "+50% on above rates") are kept with the text in **Rate note** and no fixed rate.
- Some prices in the source look like typos. Check these: propeller cleaning 611–1220 mm (69,656; the pull-out line says 6,965),
  stern gland repack 151–200 mm (545; neighbours run in the thousands), hull marking "Port of Registry" (45,550 vs 3,150 and 4,550 above it).
- The "Vessel Type" legend (A / B / C) at the top of the sheet is not imported. Category names that end in A or B come straight from the sheet.
