# BangaloreWeb Matrimony

A complete matrimonial / marriage matchmaking website built on **CodeIgniter 4 + MySQL** for **XAMPP**.

Theme: Royal **Red & Gold**. Mobile-first responsive. SEO-friendly URLs, sitemap, schema.org JSON-LD.

---

## What's inside

**Public site**
- Home (hero, search, featured profiles, plans, testimonials, blog teaser)
- Browse profiles (search + filter by religion, caste, mother tongue, city, age)
- Profile detail page
- Membership plans
- Wedding & matrimony blog (SEO-friendly slugs)
- About, Contact (with form), Privacy, Terms

**User dashboard**
- Profile (basic, physical, education, family — all editable)
- Photos (upload, set primary, delete)
- Partner preferences
- Horoscope details (gotra, star, raasi, manglik)
- Match suggestions (filtered by preferences)
- Send / accept / reject Interests
- 1-to-1 Chat after mutual acceptance

**Admin panel**
- Dashboard with stats
- Users list (search, verify, activate/suspend)
- Verification queue
- Plans (edit price, features, duration)
- Payments / subscriptions
- Blog posts (CRUD with SEO meta fields)
- Testimonials
- Contact form messages
- **Site Settings** — change hero text, stats, address, social links — no code edits needed

**SEO**
- Per-page `<title>`, meta description, keywords, Open Graph
- `LocalBusiness` JSON-LD schema (auto-injected on all pages)
- Dynamic `sitemap.xml` (static pages + blog posts + community filters + first 500 profiles)
- Friendly `robots.txt`

---

## Setup on XAMPP (Windows)

You have already cloned the project to `C:\xampp\htdocs\bangaloreweb`.

### 1. Start XAMPP

Open the XAMPP Control Panel and click **Start** for both **Apache** and **MySQL**.

### 2. Create the database

Open <http://localhost/phpmyadmin> and create a new database:

- Name: `bangaloreweb`
- Collation: `utf8mb4_unicode_ci`

### 3. Run migrations & seed sample data

Open a terminal **inside the project folder** and run:

```bash
cd C:\xampp\htdocs\bangaloreweb
php spark migrate
php spark db:seed InitialDataSeeder
```

This creates ~16 tables, 1 admin, 4 plans, 30 sample profiles, 4 testimonials, 6 blog posts, and default site settings.

> If `php` is not on your PATH, use the bundled one: `C:\xampp\php\php.exe spark migrate`

### 4. Visit the site

- Public site: **<http://localhost/bangaloreweb/>**
- Admin login: **<http://localhost/bangaloreweb/admin/login>**

### 5. Default logins

| What | Email | Password |
|---|---|---|
| Admin | `admin@bangaloreweb.local` | `admin123` |
| Sample user (any of the 30 seeded) | e.g. `aarav.sharma1@example.com` | `demo1234` |

**⚠️ Change both passwords before going live.** Update the admin password in phpMyAdmin or via a quick script.

---

## File map (where to find / edit things)

```
bangaloreweb/
├── .env                          ← DB connection, base URL, site name (EDIT THIS)
├── .htaccess                     ← Forwards / to /public/ so URLs are clean
├── app/
│   ├── Config/
│   │   ├── App.php               ← Site name, default phone, address (defaults; .env overrides)
│   │   ├── Routes.php            ← All URL routes
│   │   └── Filters.php           ← auth + admin filter aliases
│   ├── Controllers/              ← Home, Pages, Search, Profile, Blog, Auth, Dashboard, Admin, Sitemap
│   ├── Database/
│   │   ├── Migrations/           ← Schema (one file creates all tables)
│   │   └── Seeds/                ← Sample data
│   ├── Filters/                  ← AuthFilter (user-only), AdminFilter (admin-only)
│   ├── Models/                   ← One file per table
│   └── Views/
│       ├── layouts/              ← main (public), admin (admin shell)
│       ├── public/               ← Home, About, Contact, Plans, Search, Profile, Blog
│       ├── auth/                 ← register, login
│       ├── dashboard/            ← User-side pages + sidebar partial
│       └── admin/                ← Admin pages
└── public/
    ├── assets/css/app.css        ← Theme & all styles (red/gold). Hand-written, no npm needed.
    ├── uploads/photos/           ← User-uploaded photos go here
    ├── robots.txt
    └── index.php                 ← CI4 entry point
```

---

## How to change content (no coding required)

Login as admin → **Site Settings**. From there you can edit:
- Hero title & subtitle on the homepage
- Stats strip numbers
- About-page intro
- Contact email, phone, address
- Social media links

For more advanced changes:
- **Blog posts** → Admin → Blog → Edit / New
- **Plans & pricing** → Admin → Plans
- **Testimonials** → Admin → Testimonials
- **Site logo / favicon** → replace `public/favicon.ico` and the brand text in `app/Views/layouts/main.php`

---

## SEO checklist (already done for you)

- [x] Mobile responsive (tested down to 375px width)
- [x] Semantic HTML, descriptive `<h1>` per page
- [x] Per-page meta title (≤ 60 chars), description (≤ 160 chars), keywords
- [x] Open Graph (og:title, og:description, og:image, og:url)
- [x] Twitter Card (`summary_large_image`)
- [x] `LocalBusiness` JSON-LD on every page (Bangalore address, phone, email)
- [x] Dynamic XML sitemap at `/sitemap.xml`
- [x] `robots.txt` allows crawl, blocks `/admin/` and `/dashboard/`
- [x] Friendly URLs: `/profile/123`, `/blog/some-slug`, `/search?community=Brahmin`
- [x] Long-form blog content (6 seeded articles, 200+ words each)
- [x] Internal linking from footer to community-specific search pages
- [x] Cache-busted CSS (`?v=` filemtime)

**To go live (production checklist)**
1. Buy domain + hosting with PHP 8.1+ and MySQL.
2. Copy `bangaloreweb/` to your hosting account.
3. Edit `.env`: set `app.baseURL = 'https://yourdomain.com/'` and your live database credentials.
4. Set `CI_ENVIRONMENT = production`.
5. Point your hosting domain root to `bangaloreweb/public/` (preferred), or keep the root `.htaccess`.
6. Submit `https://yourdomain.com/sitemap.xml` to **Google Search Console**.
7. Add Google Analytics / Tag Manager in `app/Views/layouts/main.php` (just before `</head>`).

---

## Common issues

**"Database connection failed"**
- Check `.env`: `database.default.password` is empty by default (XAMPP root password is empty). Set it if you changed your MySQL root password.

**Migration says "already exists"**
- Drop the database in phpMyAdmin and recreate empty, then re-run `php spark migrate`.

**Photos don't upload**
- Make sure `public/uploads/photos/` is writable. On Windows + XAMPP it usually is.

**Pretty URLs don't work, see "Object not found"**
- Open `httpd.conf` (XAMPP → Apache → Config) and ensure `LoadModule rewrite_module modules/mod_rewrite.so` is uncommented and `AllowOverride All` is set for `htdocs`.

---

## License

The CodeIgniter 4 framework is MIT-licensed. The application code in this project is yours to use and modify freely for your business.
