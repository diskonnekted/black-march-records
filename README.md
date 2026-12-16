<div align="center">

# ⚫ Black March Records

**Underground Black Metal & Extreme Music Records Shop**

A curated vinyl & CD shop for underground black metal, death metal, grindcore, and atmospheric releases — from classic Scandinavian second-wave BM to obscure Eastern-European cassettes.

Built with Laravel 12, Alpine.js & Tailwind CSS.

---

</div>

## About

Black March Records is an online record store specializing in **underground and extreme metal**. Each release is individually catalogued with full Discogs-grade metadata — tracklisting, matrix/runout identifiers, barcodes, labels, catalog numbers, and vinyl/CD grading (Goldmine standard) — plus embedded previews so buyers know exactly what they're getting.

The catalog is driven by the [Discogs API](https://www.discogs.com/developers): paste a release URL, and the shop pulls real-world release data, cover art, marketplace pricing, and official video streams.

## Features

- 🖤 **Catalog / Browse** — filterable product grid with high-res 1:1 cover art (600×600)
- 📀 **Detailed Product Pages** — full tracklist with side positions (A1/B1), format variants (2xLP, Picture Disc, Colored Vinyl), identifiers (Barcode, Matrix/Runout, SID codes)
- 🎚️ **Grading** — Goldmine standard media & sleeve condition (Near Mint, Mint, VG+, etc.)
- 🎵 **Media Previews** — embedded official YouTube streams, landscape 16:9
- 📱 **Share & SEO** — WhatsApp / Telegram social sharing + Open Graph meta tags for rich link previews
- 🛒 **Orders** — WhatsApp-based checkout with order management
- 🎛️ **Admin Panel** — manage products, categories, orders & shop settings
- 👑 **Featured / Hero** — curated featured releases on the homepage carousel

## Tech Stack

| Layer | Technology |
|-------|------------|
| Backend | [Laravel 12](https://laravel.com) (PHP 8.2+) |
| Frontend | [Blade](https://laravel.com/docs/blade), [Tailwind CSS](https://tailwindcss.com), [Alpine.js](https://alpinejs.dev) |
| Database | SQLite (production) / MySQL compatible |
| Auth | [Laravel Breeze](https://laravel.com/docs/starter-kits) |
| Data | [Discogs API v2](https://www.discogs.com/developers) |
| Asset Tooling | [Vite](https://vite.dev) |

## Requirements

- PHP **8.2+** with `ext-pdo`, `ext-mbstring`, `ext-gd` (image processing)
- [Composer](https://getcomposer.org)
- [Node.js](https://nodejs.org) **20+** & npm (front-end build)
- Python 3 + [Pillow](https://pillow.readthedocs.io) (cover image processing)

## Installation

```bash
# 1. Clone the repository
git clone https://github.com/diskonnekted/black-march-records.git
cd black-march-records

# 2. Install PHP dependencies
composer install

# 3. Configure environment
cp .env.example .env
php artisan key:generate

# 4. (Optional) Set your Discogs API token
#    Get one at https://www.discogs.com/settings/developers
# DISCOGS_TOKEN=your_token_here

# 5. Prepare the database
touch database/database.sqlite
php artisan migrate --seed

# 6. Link public storage (for cover art)
php artisan storage:link

# 7. Install & build front-end assets
npm install
npm run build

# 8. Run the dev server
php artisan serve
```

Visit `http://127.0.0.1:8000`.

> **Note:** Product cover images live under `storage/app/public/covers/` and are
> gitignored. New covers are fetched and generated on-demand when a release is
> imported via the Discogs workflow.

## Project Structure

```
app/
├── Http/Controllers/
│   ├── Admin/            # Product, Category, Order, Setting management
│   ├── HomeController    # Homepage, featured & catalog
│   └── ProductController # Product detail, sharing & meta
├── Models/
│   ├── Product           # Core catalog entity (specs, media, grading)
│   ├── Category          # Hierarchical genre/format categories
│   ├── Order             # WhatsApp-based orders
│   ├── ProductMedia      # Cover gallery
│   └── Setting           # Shop configuration
database/migrations/      # Schema (products, categories, orders, settings…)
resources/views/
├── frontend/             # Public storefront (home, product detail)
├── layouts/              # Base layouts + OG/SEO meta stacks
└── admin/                # Admin dashboard views
```

## Product Data Model

Each product stores a rich, Discogs-aligned `specs` payload:

| Field | Description |
|-------|-------------|
| `artist` / `album` | Release artist & title |
| `format` | Array — e.g. `["Vinyl", "LP", "Album", "Limited Edition"]` |
| `genre` / `style` | Rock + sub-genres (Black Metal, Death Metal, Grindcore…) |
| `label` / `catalog_number` | Label & cat# (e.g. `MOON 039`) |
| `year` / `country` | Release year & country of pressing |
| `identifiers[]` | Barcode, Matrix/Runout, SID codes (type/value pairs) |
| `tracklist[]` | Position (A1/B1), title, duration |
| `videos[]` | Official YouTube previews (`url`, `title`) |
| `media_grading` / `sleeve_grading` | Goldmine condition |

## Catalog Backup

The live catalog (products, categories, cover art) lives in the local SQLite
database (`blackmarchshop`) and `public/storage/covers/`, which are gitignored
as runtime data. To back up the inventory to git:

```bash
# 1. Export the catalog to a portable SQL snapshot (categories + products + media)
php database/snapshot.php

# 2. Commit the snapshot and cover art
git add database/snapshot.sql public/storage/covers
git commit -m "Snapshot catalog"
git push
```

**Restore** the catalog on another machine:

```bash
sqlite3 blackmarchshop < database/snapshot.sql
```

`database/snapshot.sql` is regenerated from the live DB each time you run
`php database/snapshot.php`, so it always reflects the latest inventory.

## License

Proprietary — © Black March Records. All rights reserved.

---

<div align="center">

*Stay grim. Support the underground.*

</div>
