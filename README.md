# Studio Dentale — Laravel App

Laravel 12 / PHP 8.2 app powering the Studio Dentale website: a Pages + Blog
CMS with a custom Bootstrap admin panel. See `SPEC.md` for the full build
spec (schema, models, routes, template mapping, WordPress import behavior).

## Setup

Requires PHP 8.2+, Composer, and a local MySQL server (none of this has been
run in the environment this app was built in — follow these steps on a
machine that actually has PHP/Composer/MySQL installed).

1. **Install dependencies.** `vendor/` was already copied over from the
   reference app, so this mostly just confirms/updates rather than installing
   from scratch:
   ```bash
   composer install
   ```

2. **Create your `.env`:**
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```

3. **Create a local MySQL database** named `studiodentale`, then fill in the
   `DB_*` values in `.env` with your local MySQL credentials (host, port,
   username, password — `DB_DATABASE=studiodentale` already matches the name
   above by default).

4. **Run migrations:**
   ```bash
   php artisan migrate
   ```

5. **Seed the database:**
   ```bash
   php artisan db:seed
   ```
   This creates the `templates` rows the frontend/admin template pickers
   depend on and exactly one admin user:
   - email: `admin@studiodentale.org`
   - password: `Password123!`

   **Change this password** (via the admin panel's user management, or a
   fresh `Hash::make()` value in the database) before this ever runs anywhere
   reachable outside your own machine — it's a placeholder for local dev only.

6. **Import content from WordPress** (optional, but this is how the ~69 pages
   and ~110 blog posts get populated — the 11 bespoke local page designs
   under `resources/views/frontend/` don't depend on this step). Dry-run
   first to see what would happen without writing anything:
   ```bash
   php artisan import:wordpress --dry-run
   php artisan import:wordpress
   ```
   Safe to re-run any time — it upserts by slug throughout.

7. **`storage:link` is NOT needed.** Unlike a typical Laravel app, this one
   deliberately avoids the `storage/app/public` disk + symlink pattern (see
   `SPEC.md`'s note on the source app's own documented preference for direct
   file placement over symlinks on shared hosting). Uploaded/imported images
   are written straight to `public/uploads/...` and served directly — no
   symlink, no `Storage` disk indirection.

8. **Serve the app:**
   ```bash
   php artisan serve
   ```
   Visit `http://localhost:8000` for the public site, or
   `http://localhost:8000/admin/login` for the admin panel (log in with the
   seeded admin credentials above).

## Design assets

`public/css/`, `public/js/`, and `public/assets/` are a **point-in-time
copy** of the static site's design assets from
`/home/dipeshstorm/Office-Projects/studiodentale/{css,js,assets}/`. If that
static site's design changes later, re-copy these three directories into
`public/` to pick up the changes:

```bash
rm -rf public/css public/js public/assets
cp -r ../css public/css
cp -r ../js public/js
cp -r ../assets public/assets
```

(Adjust the source path if the static site has moved.)

## Frontend architecture notes

- `resources/views/layouts/app.blade.php` is the shared `<head>`/`<body>`
  shell (title/meta from the view composer in `AppServiceProvider`, links
  `css/style.css` + `js/main.js`, includes the header/footer partials).
- `resources/views/layouts/content.blade.php` resolves a `$post`'s
  `template()` relation to a Blade view under `resources/views/frontend/` and
  includes it; falls back to raw `post_content` or a "coming soon" panel if
  no template matches.
- `resources/views/frontend/page.blade.php` is the generic fallback template
  (`template_url = 'page'`) used by the ~58 WordPress pages with no bespoke
  local design.
- `resources/views/frontend/treatment-detail.blade.php` and
  `doctor-profile.blade.php` are generalized/data-driven so they can be
  reused for every WP-imported treatment page and team-member page
  respectively, not just Teeth Whitening / Dr. Nikita Agarwal.
- `resources/views/frontend/partials/enquiry-form.blade.php` is a shared
  partial for the repeated Quick Enquiry form (`POST /enquiry` →
  `LeadController::store`), backed by the new `leads` table.

### Known follow-up: enquiry form JS wiring

The static site's `js/main.js` `initEnquiryForm()` does **client-side-only**
validation and calls `e.preventDefault()` — it never actually submits
anywhere. The Blade forms here render real `<form method="POST"
action="{{ route('lead.store') }}">` markup with `@csrf`, so a plain
(non-JS) browser submit works correctly end-to-end today. `js/main.js`
itself was left untouched (per spec, it's shared with the still-live static
site), so until someone updates it, submitting the form still gets
intercepted by `initEnquiryForm()`'s `preventDefault()` and shows only the
client-side "Thank you" message without actually POSTing. Wiring an actual
`fetch()` call into `initEnquiryForm()` (or removing `preventDefault()` for
a plain form submit) is a small, deliberately-deferred follow-up — see the
build summary for the full reasoning.
