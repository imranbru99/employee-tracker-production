# Metrohouse

Employee Tracker Production is the operating desk Metrohouse uses in Lagos for manufacturing work: customers, stock, money, and the people on the plant.

![Dashboard of Metrohouse](docs/screenshots/dashboard.svg)

Employee Tracker Production is the manufacturing desk Metrohouse runs in Lagos, Nigeria. The public site, the admin, the six books, the settings, and the sample rows below belong to this business. Money is stored in NGN. Tax is seeded as VAT at 7.5%.

## Every feature in this app

- Public home, services, about, contact, blog, and knowledge base, branded for Metrohouse
- Admin at `/admin` with a dashboard that counts every book in NGN
- Six books, each with its own table, create, edit, delete, and search
- Settings that change the name, legal name, tagline, logo, brand color, country, city, address, timezone, locale, currency, tax name, tax rate, phone, email, WhatsApp, service area, and invoice prefix `METR-0169`
- Three roles: owner, lead, and floor
- Sample rows that name Metrohouse and are not the rows of another app
- Chat on the public site
- Nigeria profile: NGN, VAT 7.5%, timezone Africa/Lagos, locale en_NG, address 269 Adeola Odeku
- Installed packages: Laravel AI Hub, Laravel Unicode PDF, and Laravel Universal Slug

## The business this app runs

Metrohouse uses Employee Tracker Production to keep the day's work in Lagos: the main record, the people who pay, the money in NGN, the crew, the suppliers, and the diary. The dashboard counts the live rows in every book. Saving Settings rewrites the public header, the footer, the logo, the color, and the admin brand.

## Settings that change the business

Open **Settings** in the admin. Saving there changes the public site and the admin brand. Nothing visual is locked to the old template.

- Company name, legal name, and tagline
- Logo upload and brand color
- Country, city, address, timezone, and locale
- Currency, VAT, and tax rate
- Phone, email, WhatsApp, and service area
- Invoice prefix `METR-0169`

This copy is seeded for Nigeria (NGN, VAT 7.5%). Choose another country in Settings and the currency, tax name, timezone, and locale follow that country. The sample rows in the six books belong to Metrohouse only.

## Books

### Employee Tracker Production

Table `b0169_record`.

- **Work order** (`work_order_no`, string)
- **Batch** (`batch_code`, string)
- **Good quantity** (`qty_good`, int)
- **Released** (`released`, bool)
- **Opened** (`opened_on`, date)
- **Source** (`source_name`, string)

Sample rows already loaded:

- Employee Tracker Production record 1 · Amara Adebayo Metrohouse · Metrohouse · 3251.00
- Employee Tracker Production record 2 · Chika Abebe Metrohouse · Metrohouse · 3275.00
- Employee Tracker Production record 3 · Kwame Adebayo Metrohouse · Metrohouse · 3299.00
- Employee Tracker Production record 4 · Amina Abebe Metrohouse · Metrohouse · 3323.00

### Accounts · Employee Tracker Production

Table `b0169_party`.

- **Account** (`account_name`, string)
- **Contact** (`contact_name`, string)
- **City** (`city_name`, string)
- **Credit ok** (`credit_ok`, bool)
- **External reference** (`external_ref`, string)
- **Sequence** (`sequence_no`, int)

Sample rows already loaded:

- Employee Tracker Production party 1 · Jelani Adebayo Metrohouse · Metrohouse · 3262.00
- Employee Tracker Production party 2 · Zuri Abebe Metrohouse · Metrohouse · 3286.00
- Employee Tracker Production party 3 · Kofi Adebayo Metrohouse · Metrohouse · 3310.00
- Employee Tracker Production party 4 · Ayo Abebe Metrohouse · Metrohouse · 3334.00

### Money · Metrohouse

Table `b0169_cash`.

- **Payer** (`payer_name`, string)
- **Issued** (`issued_on`, date)
- **Due** (`due_on`, date)
- **Paid** (`paid_amount`, decimal)
- **Reference** (`reference_code`, string)
- **Chase on** (`chase_on`, date)

Sample rows already loaded:

- Employee Tracker Production cash 1 · Imani Adebayo Metrohouse · Metrohouse · 3273.00
- Employee Tracker Production cash 2 · Thabo Abebe Metrohouse · Metrohouse · 3297.00
- Employee Tracker Production cash 3 · Nia Adebayo Metrohouse · Metrohouse · 3321.00
- Employee Tracker Production cash 4 · Sefu Abebe Metrohouse · Metrohouse · 3345.00

### Crew · Lagos

Table `b0169_crew`.

- **Role title** (`role_title`, string)
- **Shift** (`shift_name`, select)
- **Phone** (`phone_no`, string)
- **Hired** (`hired_on`, date)
- **Skill** (`skill_name`, string)
- **Badge** (`badge_code`, string)

Sample rows already loaded:

- Employee Tracker Production crew 1 · Amara Adebayo Metrohouse · Metrohouse · 3284.00
- Employee Tracker Production crew 2 · Chika Abebe Metrohouse · Metrohouse · 3308.00
- Employee Tracker Production crew 3 · Kwame Adebayo Metrohouse · Metrohouse · 3332.00
- Employee Tracker Production crew 4 · Amina Abebe Metrohouse · Metrohouse · 3356.00

### Suppliers · Employee Tracker Production

Table `b0169_supply`.

- **Item** (`item_name`, string)
- **Supplier SKU** (`sku_code`, string)
- **Last cost** (`last_cost`, decimal)
- **Quality ok** (`quality_ok`, bool)
- **Ships from** (`warehouse_name`, string)
- **Currency** (`currency_code`, string)

Sample rows already loaded:

- Employee Tracker Production supply 1 · Jelani Adebayo Metrohouse · Metrohouse · 3295.00
- Employee Tracker Production supply 2 · Zuri Abebe Metrohouse · Metrohouse · 3319.00
- Employee Tracker Production supply 3 · Kofi Adebayo Metrohouse · Metrohouse · 3343.00
- Employee Tracker Production supply 4 · Ayo Abebe Metrohouse · Metrohouse · 3367.00

### Diary · Metrohouse

Table `b0169_diary`.

- **Witness** (`witness_name`, string)
- **Visible to the team** (`public_flag`, bool)
- **Happened** (`happened_on`, date)
- **Time** (`happened_at`, datetime)
- **Closed** (`closed_flag`, bool)
- **What happened** (`entry_body`, text)

Sample rows already loaded:

- Employee Tracker Production diary 1 · Imani Adebayo Metrohouse · Metrohouse · 3306.00
- Employee Tracker Production diary 2 · Thabo Abebe Metrohouse · Metrohouse · 3330.00
- Employee Tracker Production diary 3 · Nia Adebayo Metrohouse · Metrohouse · 3354.00
- Employee Tracker Production diary 4 · Sefu Abebe Metrohouse · Metrohouse · 3378.00


## Roles

| Person | Email | Password | What they run |
| --- | --- | --- | --- |
| Metrohouse Owner | admin@example.com | password | Every book, settings, and users |
| Amara Adebayo Metrohouse | manager@employee-tracker-production.test | password | Money, crew, and suppliers |
| Chika Abebe Metrohouse | staff@employee-tracker-production.test | password | Daily records and the diary |

## A working day

1. The owner signs in and checks the dashboard counts.
2. Floor staff add a row to **Employee Tracker Production**. The first sample already there is “Employee Tracker Production record 1 · Amara Adebayo Metrohouse · Metrohouse”.
3. The lead checks **Money · Metrohouse** and marks what was paid.
4. Crew changes go on **Crew · Lagos**. Supplier changes go on **Suppliers · Employee Tracker Production**.
5. The day closes with a line on **Diary · Metrohouse**.
6. Settings is where the owner changes the logo, the Nigeria tax, or the NGN label the public site shows.

## Packages installed

These three packages are required in `composer.json` for Metrohouse.

### Laravel AI Hub

[imrandevbd/laravel-ai-hub](https://packagist.org/packages/imrandevbd/laravel-ai-hub) `1.7.3`

Metrohouse uses it for the desk assistant: draft a reply, summarize **Diary · Metrohouse**, or turn a manufacturing note into a customer message in the language of Nigeria.

- One hub for OpenAI, Gemini, Claude, Grok, DeepSeek, Mistral, Groq, Ollama, OpenRouter, Azure OpenAI, Together, Fireworks, and Perplexity
- Studio at `/ai-hub`: playground, model choice, light and dark mode, saved keys, budgets, and templates
- Failover across providers, retries on rate limits, JSON repair, and cost tracking in USD
- Spend caps per month, per provider, and per job
- Filament sidebar link and an optional dashboard widget
- Keys can be typed in Studio and stored encrypted, or set in `.env` as `AI_HUB_PROVIDER`, `GEMINI_API_KEY`, `OPENAI_API_KEY`, `ANTHROPIC_API_KEY`, `GROK_API_KEY`, and the other provider keys

Publish and migrate after install:

```bash
php artisan vendor:publish --tag=ai-hub-config
php artisan migrate
```

### Laravel Unicode PDF

[imrandevbd/laravel-unicode-pdf](https://packagist.org/packages/imrandevbd/laravel-unicode-pdf) `dev-main`

Metrohouse uses it when a NGN document has to print in the script Lagos actually uses. An invoice prefix `METR-0169`, a diary line, or a supplier note can be a PDF without losing Bengali, Arabic, Hindi, Thai, CJK, or any other script.

- Unicode and RTL, with font fallback and locale presets
- Native PDF engine, plus optional Dompdf, mPDF, TCPDF, or Browsershot
- Download, stream, save, queue, cache, and attach to mail
- Watermark, encryption, headers, footers, and page numbers
- Artisan checks for fonts and a test render

### Laravel Universal Slug

[imrandevbd/laravel-universal-slug](https://packagist.org/packages/imrandevbd/laravel-universal-slug) `dev-main`

Public URLs for Employee Tracker Production stay readable in the local script. A post, a knowledge article, or a record title from **Employee Tracker Production** can become a unique slug without stripping letters that are not Latin.

- Unicode-preserving, transliterated, or ASCII-only slugs
- Eloquent trait and a `#[Slug]` attribute, with numeric, random, timestamp, or date suffixes when two titles collide
- Locale scope and tenant scope so the same title can exist in two languages
- Old slugs kept for a 301 redirect
- Reserved words skipped, stopwords for several languages, and `slug:generate`, `slug:regenerate`, `slug:prune`, `slug:audit`

## What this desk can do

- Run the public site and the admin for Metrohouse in Lagos
- Change every visual setting: logo, name, color, country, currency, and tax
- Add, edit, search, and delete rows on all six books
- Sign in as owner, lead, or floor, each with the password `password`
- Ask the AI hub about this manufacturing desk
- Print a Unicode PDF of a record in NGN
- Give blog posts and record titles a unique slug in the local language

The six books are lists with the columns above. They do not open a till, seat a table, or post a general-ledger entry by themselves. The packages add the assistant, the PDF, and the slug. The country list in Settings covers the seeded profile for Nigeria and the other countries in the office catalog, so the owner can switch currency and tax without editing code.

## Install

```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate --seed
php artisan storage:link
php artisan vendor:publish --tag=ai-hub-config
php artisan migrate
php artisan serve
```

The three packages are already named in `composer.json`:

```bash
composer require imrandevbd/laravel-ai-hub:1.7.3 imrandevbd/laravel-unicode-pdf:dev-main imrandevbd/laravel-universal-slug:dev-main
```

`storage:link` makes an uploaded logo visible. The seeded logo is `public/brand/logo.svg`. Open `/admin` as `admin@example.com` / `password`, and `/ai-hub` after a provider key is saved. This copy is on disk for later publication. It is not on GitHub yet.

## Contact & portfolio

**Imran Ahmed** — Senior Full-Stack & AI Engineer

- Portfolio: https://imrandev.bd/
- Email: me@imrandev.bd
- GitHub: https://github.com/imranbru99
- X: https://x.com/imranbru99

