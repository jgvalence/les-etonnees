# Les Étonné.e.s — Site WordPress

Association website built on [Bedrock](https://roots.io/bedrock/) + [Sage 10](https://roots.io/sage/).

---

## Requirements

| Tool | Version |
|------|---------|
| PHP | ≥ 8.1 |
| Composer | ≥ 2 |
| Node.js | ≥ 20 (LTS) |
| MySQL / MariaDB | ≥ 8 / 10.6 |
| Local dev proxy | [Laragon](https://laragon.org), [Valet](https://laravel.com/docs/valet), or similar |

---

## Local setup

### 1. Clone and install PHP dependencies

```bash
git clone <repo-url> etonnes-wp
cd etonnes-wp
composer install
```

### 2. Configure environment

```bash
cp .env.example .env
```

Edit `.env` and fill in:

- `DB_NAME`, `DB_USER`, `DB_PASSWORD`, `DB_HOST`
- `WP_HOME` — your local URL, e.g. `http://etonnes.test`
- Auth keys and salts from **https://roots.io/salts.html**

### 3. Create the database

```sql
CREATE DATABASE etonnes_wp CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
```

### 4. Install WordPress

Point your local dev server at `web/` as the document root, then visit `http://etonnes.test/wp/wp-admin/install.php`.

### 5. Install and build the theme

```bash
cd web/app/themes/etonnes-theme
composer install
npm install
npm run dev       # watch mode
npm run build     # production build
```

### 6. Activate the theme

In WP Admin → Appearance → Themes, activate **Les Étonné.e.s**.

The `etonnes-core` mu-plugin is auto-loaded — no activation needed.

---

## Day-to-day development

```bash
# From theme directory
npm run dev    # hot reload via Bud
npm run build  # minified production assets
```

---

## Tech choices

| Layer | Choice | Why |
|-------|--------|-----|
| WP boilerplate | **Bedrock** | Composer-managed WP, `.env` config, clean folder structure |
| Theme | **Sage 10 + Blade** | Blade templating, View Composers keep logic out of templates |
| Asset pipeline | **Bud.js** | Fast, Webpack-based, first-class Sage integration |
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

After install, create these pages (slug → template note):

| Page title | Slug | Notes |
|---|---|---|
| Accueil | `/` | Set as static front page |
| Les cantines | `cantines` | List all `canteen` CPT posts |
| Événements | `evenements` | Archive at `/evenements/` |
| Ateliers | `ateliers` | Archive at `/ateliers/` |
| Calendrier | `calendrier` | Blade: `page-calendar` |
| Qui sommes-nous ? | `qui-sommes-nous` | Standard page |
| Nous soutenir | `nous-soutenir` | Blade: `page-support` |
| Archives | `archives` | Standard WP archive |
| Newsletter | `newsletter` | Blade: `page-newsletter` |

---

## Plugins installed

- **Yoast SEO** — meta, sitemap
- **Wordfence** — security, rate limiting
- **Carbon Fields** — custom fields (loaded via Composer)

---

## Deployment

1. Set `WP_ENV=production` in `.env`
2. Run `npm run build` in the theme before pushing
3. `composer install --no-dev --optimize-autoloader` on the server
4. Point server document root to `web/`

Never commit `.env`. Never push `web/wp/` or `vendor/`.
