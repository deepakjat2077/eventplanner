# Elegance Events — Wedding & Event Planner Website

A complete PHP website with an admin panel. No framework, no Composer, no build
step — plain PHP 8 and MySQL/MariaDB, so it runs on any shared hosting or XAMPP.

**Every URL is clean — there is no `.php` anywhere**
(`/services/destination-weddings`, `/admin/enquiries`, …).

---

## 1. Installation (XAMPP / localhost)

1. Copy this whole folder into `C:\xampp\htdocs\` — for example as
   `C:\xampp\htdocs\eventplanner`.
2. Start **Apache** and **MySQL** from the XAMPP Control Panel.
3. Open <http://localhost/phpmyadmin> → **Import** → choose `database.sql` → Go.
   (Or from a terminal: `mysql -u root -p --default-character-set=utf8mb4 < database.sql` — the charset flag matters on Windows, otherwise ₹ and — are imported mangled.)
4. Nothing to configure — `config/config.php` defaults to XAMPP's own settings
   (`root`, empty password, database `eventplanner`).
5. Visit <http://localhost/eventplanner/>

To point this machine at a different database, or to switch debug output on,
copy the example override; it is git-ignored, so your password stays local:

```
copy config\config.local.example.php config\config.local.php
```

On a server, set the same values as environment variables instead
(`DB_HOST`, `DB_PORT`, `DB_NAME`, `DB_USER`, `DB_PASS`, `DB_SSL`) — see
section 2b. Settings resolve in that order: the local override wins, then
environment variables, then the XAMPP defaults.

The base URL is detected automatically, so the site works at the domain root
and inside a sub-folder without any change.

### Admin login

| | |
|---|---|
| URL | `/admin` |
| Email | `admin@eventplanner.test` |
| Password | `Admin@123` |

**Change this password immediately** under *My Profile*, and change the email
address under *Admin Users*.

### Running without Apache

```powershell
php -S localhost:8000 server.php
```

## 2. Going live

1. Upload every file, keeping the folder structure.
2. Import `database.sql` on the server and update `config/config.php`.
3. Set `APP_DEBUG` to `false` in `config/config.php` — on a live site errors
   must never be shown to visitors.
4. Make sure `assets/uploads/` is writable by PHP (permission `755`, or `775`).
5. Confirm Apache has `mod_rewrite` enabled and that `AllowOverride All` is set
   for the folder, otherwise `.htaccess` is ignored and the clean URLs break.
6. Sign in, change the admin password, then fill in *Site Settings*.

### On Nginx instead of Apache

`.htaccess` is not read. Add this to the server block:

```nginx
location / {
    try_files $uri $uri/ /index.php?$query_string;
}
location ~* ^/(app|admin|config|views)/ { deny all; }
location ~* ^/assets/uploads/.*\.(php|phtml|pl|py|sh)$ { deny all; }
```

---

## 2b. Deploying with Docker (Render, Fly, any container host)

Render has no native PHP runtime, so the repo ships a `Dockerfile` based on
`php:8.2-apache`. It installs `pdo_mysql` and `gd`, enables `mod_rewrite`,
turns on `AllowOverride All` so the `.htaccess` files are honoured, and makes
Apache listen on the `$PORT` the host assigns.

**The database is separate.** Render only offers PostgreSQL, and this app is
MySQL throughout (`AUTO_INCREMENT`, `ENGINE=InnoDB`, `ON DUPLICATE KEY UPDATE`,
an `information_schema` lookup, and a `mysql:` PDO DSN). You need a MySQL
server somewhere else — Aiven, PlanetScale, Railway and Clever Cloud all have
one — and then import `database.sql` into it.

Settings for the Render service:

| Field | Value |
|---|---|
| Language | **Docker** (not Python) |
| Branch | `main` |
| Root Directory | *leave empty* |
| Dockerfile Path | `./Dockerfile` |

Environment variables to add (from your MySQL provider):

| Key | Example |
|---|---|
| `DB_HOST` | `mysql-xxxx.aivencloud.com` |
| `DB_PORT` | `3306` |
| `DB_NAME` | `eventplanner` |
| `DB_USER` | `avnadmin` |
| `DB_PASS` | *the provider's password* |
| `DB_SSL` | `true` — managed MySQL refuses plaintext |
| `APP_DEBUG` | `false` |

With `DB_SSL=true` the connection is encrypted but the server is not
authenticated. To verify it properly, download the provider's CA certificate,
add it to the repo (or as a Render *Secret File*), and point `DB_SSL_CA` at
its path.

`config/config.php` reads all of these, so nothing in the repo has to change.

**Two limits worth knowing before you rely on this:**

- **Uploads do not survive a deploy.** A container's filesystem is wiped each
  time, so photos uploaded through the admin panel disappear. Mount a
  persistent disk at `/var/www/html/assets/uploads` (a paid add-on), or move
  uploads to object storage.
- A container host plus a managed MySQL costs more than shared hosting. For a
  plain PHP + MySQL site, cPanel-style hosting needs no Docker and no code
  change — upload the files, import `database.sql`, set the credentials.

---

## 3. What the admin panel manages

| Screen | What it does |
|---|---|
| **Dashboard** | Counts, the latest enquiries, a monthly enquiry chart, quick actions |
| **Enquiries** | Every contact-form submission — filter by status, search, open, call/WhatsApp/email, mark New → Contacted → Booked → Closed, export to CSV |
| **Home Slider** | The rotating hero slides: label, heading, sub-text, background image, button |
| **Services** | Title, icon, "from" price, short and full description, banner, "show on home" toggle, order |
| **Portfolio** | Real projects: clients, venue, city, date, guest count, write-up, cover image — plus a **Photos** screen for bulk-uploading the project gallery |
| **Gallery Albums / Photos** | Album categories and the photos inside them (the public gallery filters by album) |
| **Testimonials** | Client reviews with a star rating and optional photo |
| **Team** | Staff profiles shown on the About page |
| **Blog Posts** | Articles with excerpt, body, featured image, author, publish date and SEO fields |
| **FAQs** | The accordion on the home, About and FAQ pages |
| **Site Settings** | Business name, tagline, phone, WhatsApp, email, address, map, social links, home-page counters and default SEO tags |
| **Admin Users** | Add editors or super admins (super admins only) |
| **My Profile** | Change your own name and password |

Everything on the public site comes from the database — there is no text you
have to edit in code.

### Roles

- **Super admin** — everything, including Site Settings and Admin Users.
- **Editor** — content only.

---

## 4. Public pages

| URL | Page |
|---|---|
| `/` | Home: hero slider, feature tiles, about, services, counters, portfolio, gallery, reviews, blog, FAQ + enquiry form |
| `/about` | Story, process, counters, team, FAQ |
| `/services`, `/services/{slug}` | Service list and detail |
| `/portfolio`, `/portfolio/{slug}` | Project list and detail with a photo lightbox |
| `/gallery`, `/gallery?c={album}` | Filterable photo gallery |
| `/blog`, `/blog/{slug}` | Journal with pagination and a sidebar |
| `/testimonials` | All reviews |
| `/faq` | FAQ, with FAQ schema for Google |
| `/contact` | Contact details, enquiry form, map |
| `/thank-you` | Shown after a successful enquiry |
| `/privacy-policy`, `/terms` | Legal pages |
| `/sitemap.xml` | Generated from the database automatically |

---

## 5. Security built in

- Every query uses **prepared statements** (PDO) — no SQL injection.
- Every form has a **CSRF token**; a bad token is rejected with HTTP 419.
- Passwords are stored with **bcrypt** (`password_hash`) and re-hashed on login
  when the algorithm changes.
- **Login throttling**: five failed attempts locks that session for 10 minutes.
- **Upload validation**: MIME type and `getimagesize()` are both checked, the
  filename is regenerated, and `assets/uploads/.htaccess` stops PHP from ever
  executing there. A `.php` file renamed to `.png` is rejected.
- All output is escaped with `e()`; rich-text fields allow a fixed tag list only.
- `app/`, `admin/`, `config/` and `views/` deny direct HTTP access, and each
  entry file refuses to run unless it was included by `index.php`.
- Form input is normalised to valid UTF-8, so malformed encoding cannot break a
  query.
- The contact form has a hidden **honeypot** field to absorb bots.
- Session cookies are `HttpOnly` + `SameSite=Lax`, and the session id is
  regenerated on login.

---

## 6. Project structure

```
index.php              Front controller — all clean URLs enter here
server.php             Router for `php -S` (Apache does not use it)
.htaccess              Clean URLs, compression, caching, protection
database.sql           Schema + realistic seed content
robots.txt

config/config.php      Database credentials, debug flag, paths

app/
  bootstrap.php        Boots config, session, DB, view engine
  Database.php         PDO wrapper (all, one, value, insert, update, delete)
  Auth.php             Login, throttling, roles
  helpers.php          e(), url(), img(), uploads, CSRF, flash, settings…
  forms.php            Public enquiry + newsletter handling
  sitemap.php          /sitemap.xml

views/                 Public templates
  layout/              main, header, footer
  partials/            enquiry-form
  errors/404.php

admin/
  router.php           All admin routes
  modules.php          CRUD definitions — ADD A TABLE HERE, NOT IN CODE
  views/               layout, login, dashboard, list, form, enquiries…

assets/
  css/style.css        Public stylesheet
  css/admin.css        Admin stylesheet
  js/main.js           Slider, mobile nav, FAQ, lightbox, reveal
  img/                 Logo, placeholder
  uploads/             Everything uploaded from the admin panel
```

### Adding a new managed section

Add one entry to `adminModules()` in `admin/modules.php` with its table, the
list columns and the form fields. The list screen, add/edit form, validation,
image handling, publish toggle, pagination and delete are all generated from
that definition — `admin/router.php` does not need to change.

---

## 7. Images and video

The site ships with **hand-drawn SVG artwork** so it never looks unfinished
before you have photographs:

- `assets/img/bg/hero-1..3.svg` — the three hero backgrounds (mandap, palace
  skyline, mandala). Used automatically on any slide with no uploaded image.
- `assets/img/bg/pagehead.svg` — the ornamental banner behind every page title.
- `assets/img/ph/ph-1..4.svg` — light artwork for blog, gallery and team cards.
- `assets/img/ph/dk-1..4.svg` — dark artwork for portfolio tiles, which carry
  white text over the image.

Which artwork a record gets is derived from its id or slug, so a grid shows a
mix rather than the same tile repeated, and it stays stable between visits.
Upload a real photo in the admin panel and it replaces the artwork instantly —
no code change, no settings.

**Recommended sizes:** hero slide 1920 × 1080, portfolio cover 1000 × 1250
(portrait), gallery 1200 × 1200 (square), blog 1200 × 750, team 600 × 800.

### The baraat band

`views/partials/baraat.php` renders an animated procession that walks across
the page — the groom on a mare under a chhatri, shehnai players, dhol drummers,
dancers, umbrella and flag bearers, and a camel. It sits on the home page just
above the FAQ section.

Drop it on any other page with:

```php
<?php require VIEW_DIR . '/partials/baraat.php'; ?>
```

How it works: the artwork is one wide SVG (`assets/img/art/baraat.svg`) repeated
five times in a flex track. The track slides by exactly one copy's width and
snaps back, so the loop has no seam; five copies are used because a single copy
is only ~870px wide at its rendered height and would leave a gap on a wide
monitor. The legs, arms, drum hands, umbrellas and flags are animated by CSS
*inside* the SVG file, so the strip animates on its own wherever it is used.

Hovering pauses the walk, and the whole thing freezes for anyone who has
"reduce motion" turned on. To regenerate or restyle the artwork, edit the
figure functions in the generator and re-run it — it is plain Python with no
dependencies:

```
python tools/gen_baraat.py assets/img/art/baraat.svg
```

---

### Hero background video

Each slide can play a muted looping video behind the text:

1. Put an `.mp4` in `assets/uploads/` (FTP, or your hosting file manager —
   the admin uploader accepts images only).
2. Admin → **Home Slider** → edit the slide → *Background video (MP4 URL)* →
   enter `/assets/uploads/your-file.mp4`.
3. Also set the slide's **Background image**: it is used as the poster frame
   and as the fallback on phones and slow connections.

Keep it under about 5 MB and 10–15 seconds. The video is muted, looped and
`playsinline`, so it autoplays everywhere without blocking the page.

---

## 8. Replacing the demo content

The seed data is realistic placeholder copy for a Jaipur wedding planner. To
make the site yours:

1. **Site Settings** — name, phone, WhatsApp, email, address, map, socials.
2. **Home Slider** — upload three landscape images (1600 × 900 or larger).
3. **Services** — edit the eight seeded services, or delete and add your own.
4. **Portfolio** — replace the six demo projects with real weddings and upload
   their photos.
5. **Testimonials** — the seeded reviews are examples; replace them with real
   client feedback.
6. **Gallery** — create albums and upload photos.
7. **Blog** — the four seeded articles are genuinely useful starting drafts.

Images show a placeholder graphic until you upload a real one, so nothing ever
appears broken.

---

## 9. Requirements

- PHP 8.0 or newer, with `pdo_mysql`, `mbstring`, `fileinfo` and `gd`
- MySQL 5.7+ or MariaDB 10.3+
- Apache with `mod_rewrite` (or Nginx with the rules above)
