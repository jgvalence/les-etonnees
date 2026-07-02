# Les Étonné.e.s — Site WordPress

Association website built on [Bedrock](https://roots.io/bedrock/) + [Sage 10](https://roots.io/sage/).

---

## Requirements

| Tool | Version |
|------|---------|
| PHP | ≥ 8.2 |
| Composer | ≥ 2 |
| Node.js | ≥ 20 (LTS) |
| MySQL / MariaDB | ≥ 8 / 10.6 |
| Local web server | WAMP, Laragon, or similar |

---

## Local setup

### 1. Clone and install PHP dependencies

```bash
git clone <repo-url> asso-wp
cd asso-wp
composer install
```

The `composer install` step also generates `web/app/mu-plugins/bedrock-autoloader.php` (via the post-autoload-dump script). If that file is ever missing, run `composer dump-autoload` to regenerate it.

### 2. Configure environment

```bash
cp .env.example .env
```

Edit `.env` and fill in:

- `DB_NAME`, `DB_USER`, `DB_PASSWORD`, `DB_HOST`
- `WP_HOME` — your local URL, e.g. `http://localhost:8000`
- `WP_SITEURL` — leave as `${WP_HOME}/wp`
- Auth keys and salts from **https://roots.io/salts.html**

### 3. Create the database

In HeidiSQL (or any MySQL client):

- Connect to `127.0.0.1` **without specifying a database** (leave the "Bases de données" field empty)
- Once connected: right-click → **Create database**
  - Name: matches your `DB_NAME`
  - Collation: `utf8mb4_unicode_ci`

Or via SQL:

```sql
CREATE DATABASE les_etonnees CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
```

### 4. Start the local server

```bash
# From the project root
php -S localhost:8000 -t web
```

Keep this terminal open while developing.

### 5. Install WordPress

Visit `http://localhost:8000/wp/wp-admin/install.php` in your browser. WordPress will create all its tables and ask you to create an admin account.

### 6. Install and build the theme

In a second terminal:

```bash
cd web/app/themes/etonnes-theme
composer install
npm install
npm run build     # or: npm run dev (watch mode)
```

### 7. Activate the theme

WP Admin → Appearance → Themes → activate **Les Étonné.e.s**.

The `etonnes-core` mu-plugin is auto-loaded by Bedrock — no manual activation needed.

---

## Day-to-day development

```bash
# Start the PHP server (project root)
php -S localhost:8000 -t web

# In another terminal (theme directory)
npm run dev
```

---

## Tech choices

| Layer | Choice | Why |
|-------|--------|-----|
| WP boilerplate | **Bedrock** | Composer-managed WP, `.env` config, clean folder structure |
| Theme | **Sage 10 + Blade** | Blade templating, View Composers keep logic out of templates |
| Asset pipeline | **Vite + laravel-vite-plugin** | Fast, HMR, first-class Sage integration |
| CSS | **Tailwind CSS v4** | Utility-first, no config file needed |
| JS | **Alpine.js** | Lightweight reactivity for nav, banners, carousels |
| Custom fields | **Carbon Fields** | Free, no ACF licence needed, PHP-first API |
| Custom post types | **MU Plugin** (`etonnes-core`) | Registered in code, not in the DB — survives theme changes |
| Calendar | **FullCalendar** | Accessible, i18n, REST-API compatible |
| Newsletter | **MailChimp** | Client already uses it |
| Donations | **HelloAsso** | French non-profit platform, no commission |
| Accessibility | **RGAA 4.1** | French public-sector standard (WCAG 2.1 AA baseline) |

---

## Project structure

```
.
├── config/                  # Environment-specific WP config
│   └── environments/
├── web/
│   ├── app/
│   │   ├── mu-plugins/
│   │   │   └── etonnes-core/    # CPTs, taxonomies, Carbon Fields
│   │   ├── plugins/             # Composer-managed plugins (gitignored)
│   │   ├── themes/
│   │   │   └── etonnes-theme/   # Sage theme
│   │   └── uploads/             # Media (gitignored)
│   └── wp/                      # WP core (gitignored)
├── .env                         # Local config (gitignored)
├── .env.example                 # Template to copy
└── composer.json
```

---

## WordPress page setup

### 1. Permalink structure (do this first)

WP Admin → **Settings → Permalinks** → select **"Post name"**. Required for clean URLs.

### 2. Pages to create

Go to WP Admin → **Pages → Add New**. The Blade template is resolved from the page slug.

| Page title | Slug | URL | Notes |
|---|---|---|---|
| Calendrier | `calendrier` | `/calendrier/` | Uses `page-calendrier.blade.php` |
| Qui sommes-nous ? | `qui-sommes-nous` | `/qui-sommes-nous/` | Standard page template |
| Nous soutenir | `nous-soutenir` | `/nous-soutenir/` | Uses `page-nous-soutenir.blade.php` |
| Newsletter | `newsletter` | `/newsletter/` | Uses `page-newsletter.blade.php` |

No page needed for the homepage (`front-page.blade.php` is automatic) or for CPT archives:
- `/evenements/` — event archive, registered by the CPT
- `/cantines/` — canteen archive, registered by the CPT

### 3. Navigation menu

WP Admin → **Appearance → Menus**:
1. Create a menu named "Navigation principale"
2. Add links: homepage, `/evenements/`, `/cantines/`, `/calendrier/`, `/qui-sommes-nous/`, etc.
3. Assign it to the **"Navigation principale"** location

---

## Plugins installed

- **Yoast SEO** — meta, sitemap
- **Wordfence** — security, rate limiting
- **Carbon Fields** — custom fields (loaded via Composer, not as a WP plugin)

---

## Deployment

1. Set `WP_ENV=production` in `.env`
2. Run `npm run build` in the theme
3. `composer install --no-dev --optimize-autoloader` on the server
4. Point server document root to `web/`

Never commit `.env`. Never push `web/wp/` or `vendor/`.
