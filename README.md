# Primehouse

Primehouse's Defect Tracker is the manufacturing record: a customer, a job, a price, and the person who did the work.

![Dashboard of Primehouse](docs/screenshots/dashboard.svg)

Defect Tracker is the manufacturing desk Primehouse runs in Casablanca, Morocco. The public site, the admin, the six books, the settings, and the sample rows below belong to this business. Money is stored in MAD. Tax is seeded as VAT at 20%.

## Every feature in this app

- Public home, services, about, contact, blog, and knowledge base, branded for Primehouse
- Admin at `/admin` with a dashboard that counts every book in MAD
- Six books, each with its own table, create, edit, delete, and search
- Settings that change the name, legal name, tagline, logo, brand color, country, city, address, timezone, locale, currency, tax name, tax rate, phone, email, WhatsApp, service area, and invoice prefix `PRIM-0167`
- Three roles: owner, lead, and floor
- Sample rows that name Primehouse and are not the rows of another app
- Chat on the public site
- Morocco profile: MAD, VAT 20%, timezone Africa/Casablanca, locale fr_MA, address 267 Boulevard Zerktouni
- Installed packages: Laravel AI Hub, Laravel Unicode PDF, and Laravel Universal Slug

## The business this app runs

Primehouse uses Defect Tracker to keep the day's work in Casablanca: the main record, the people who pay, the money in MAD, the crew, the suppliers, and the diary. The dashboard counts the live rows in every book. Saving Settings rewrites the public header, the footer, the logo, the color, and the admin brand.

## Settings that change the business

Open **Settings** in the admin. Saving there changes the public site and the admin brand. Nothing visual is locked to the old template.

- Company name, legal name, and tagline
- Logo upload and brand color
- Country, city, address, timezone, and locale
- Currency, VAT, and tax rate
- Phone, email, WhatsApp, and service area
- Invoice prefix `PRIM-0167`

This copy is seeded for Morocco (MAD, VAT 20%). Choose another country in Settings and the currency, tax name, timezone, and locale follow that country. The sample rows in the six books belong to Primehouse only.

## Books

### Defect Tracker

Table `b0167_record`.

- **Work order** (`work_order_no`, string)
- **Batch** (`batch_code`, string)
- **Good quantity** (`qty_good`, int)
- **Released** (`released`, bool)
- **Reference** (`reference_code`, string)
- **Sequence** (`sequence_no`, int)

Sample rows already loaded:

- Defect Tracker record 1 · Amara Nkrumah Primehouse · Primehouse · 3213.00
- Defect Tracker record 2 · Chika Mensah Primehouse · Primehouse · 3237.00
- Defect Tracker record 3 · Kwame Nkrumah Primehouse · Primehouse · 3261.00
- Defect Tracker record 4 · Amina Mensah Primehouse · Primehouse · 3285.00

### Accounts · Defect Tracker

Table `b0167_party`.

- **Account** (`account_name`, string)
- **Contact** (`contact_name`, string)
- **City** (`city_name`, string)
- **Credit ok** (`credit_ok`, bool)
- **Window start** (`window_start`, datetime)
- **External reference** (`external_ref`, string)

Sample rows already loaded:

- Defect Tracker party 1 · Jelani Nkrumah Primehouse · Primehouse · 3224.00
- Defect Tracker party 2 · Zuri Mensah Primehouse · Primehouse · 3248.00
- Defect Tracker party 3 · Kofi Nkrumah Primehouse · Primehouse · 3272.00
- Defect Tracker party 4 · Ayo Mensah Primehouse · Primehouse · 3296.00

### Money · Primehouse

Table `b0167_cash`.

- **Payer** (`payer_name`, string)
- **Issued** (`issued_on`, date)
- **Due** (`due_on`, date)
- **Tax** (`tax_amount`, decimal)
- **Reference** (`reference_code`, string)
- **Currency** (`currency_code`, string)

Sample rows already loaded:

- Defect Tracker cash 1 · Imani Nkrumah Primehouse · Primehouse · 3235.00
- Defect Tracker cash 2 · Thabo Mensah Primehouse · Primehouse · 3259.00
- Defect Tracker cash 3 · Nia Nkrumah Primehouse · Primehouse · 3283.00
- Defect Tracker cash 4 · Sefu Mensah Primehouse · Primehouse · 3307.00

### Crew · Casablanca

Table `b0167_crew`.

- **Role title** (`role_title`, string)
- **Shift** (`shift_name`, select)
- **Hourly rate** (`hourly_rate`, decimal)
- **Overtime ok** (`overtime_ok`, bool)
- **Badge** (`badge_code`, string)
- **Language** (`language_name`, string)

Sample rows already loaded:

- Defect Tracker crew 1 · Amara Nkrumah Primehouse · Primehouse · 3246.00
- Defect Tracker crew 2 · Chika Mensah Primehouse · Primehouse · 3270.00
- Defect Tracker crew 3 · Kwame Nkrumah Primehouse · Primehouse · 3294.00
- Defect Tracker crew 4 · Amina Mensah Primehouse · Primehouse · 3318.00

### Suppliers · Defect Tracker

Table `b0167_supply`.

- **Item** (`item_name`, string)
- **Supplier SKU** (`sku_code`, string)
- **Last cost** (`last_cost`, decimal)
- **Supplier contact** (`contact_name`, string)
- **Quality ok** (`quality_ok`, bool)
- **Currency** (`currency_code`, string)

Sample rows already loaded:

- Defect Tracker supply 1 · Jelani Nkrumah Primehouse · Primehouse · 3257.00
- Defect Tracker supply 2 · Zuri Mensah Primehouse · Primehouse · 3281.00
- Defect Tracker supply 3 · Kofi Nkrumah Primehouse · Primehouse · 3305.00
- Defect Tracker supply 4 · Ayo Mensah Primehouse · Primehouse · 3329.00

### Diary · Primehouse

Table `b0167_diary`.

- **Witness** (`witness_name`, string)
- **File reference** (`attachment_ref`, string)
- **Extra note** (`diary_note`, text)
- **Happened** (`happened_on`, date)
- **Time** (`happened_at`, datetime)
- **Follow up** (`follow_up_on`, date)

Sample rows already loaded:

- Defect Tracker diary 1 · Imani Nkrumah Primehouse · Primehouse · 3268.00
- Defect Tracker diary 2 · Thabo Mensah Primehouse · Primehouse · 3292.00
- Defect Tracker diary 3 · Nia Nkrumah Primehouse · Primehouse · 3316.00
- Defect Tracker diary 4 · Sefu Mensah Primehouse · Primehouse · 3340.00


## Roles

| Person | Email | Password | What they run |
| --- | --- | --- | --- |
| Primehouse Owner | admin@example.com | password | Every book, settings, and users |
| Amara Nkrumah Primehouse | manager@defect-tracker.test | password | Money, crew, and suppliers |
| Chika Mensah Primehouse | staff@defect-tracker.test | password | Daily records and the diary |

## A working day

1. The owner signs in and checks the dashboard counts.
2. Floor staff add a row to **Defect Tracker**. The first sample already there is “Defect Tracker record 1 · Amara Nkrumah Primehouse · Primehouse”.
3. The lead checks **Money · Primehouse** and marks what was paid.
4. Crew changes go on **Crew · Casablanca**. Supplier changes go on **Suppliers · Defect Tracker**.
5. The day closes with a line on **Diary · Primehouse**.
6. Settings is where the owner changes the logo, the Morocco tax, or the MAD label the public site shows.

## Packages installed

These three packages are required in `composer.json` for Primehouse.

### Laravel AI Hub

[imrandevbd/laravel-ai-hub](https://packagist.org/packages/imrandevbd/laravel-ai-hub) `1.7.3`

Primehouse uses it for the desk assistant: draft a reply, summarize **Diary · Primehouse**, or turn a manufacturing note into a customer message in the language of Morocco.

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

Primehouse uses it when a MAD document has to print in the script Casablanca actually uses. An invoice prefix `PRIM-0167`, a diary line, or a supplier note can be a PDF without losing Bengali, Arabic, Hindi, Thai, CJK, or any other script.

- Unicode and RTL, with font fallback and locale presets
- Native PDF engine, plus optional Dompdf, mPDF, TCPDF, or Browsershot
- Download, stream, save, queue, cache, and attach to mail
- Watermark, encryption, headers, footers, and page numbers
- Artisan checks for fonts and a test render

### Laravel Universal Slug

[imrandevbd/laravel-universal-slug](https://packagist.org/packages/imrandevbd/laravel-universal-slug) `dev-main`

Public URLs for Defect Tracker stay readable in the local script. A post, a knowledge article, or a record title from **Defect Tracker** can become a unique slug without stripping letters that are not Latin.

- Unicode-preserving, transliterated, or ASCII-only slugs
- Eloquent trait and a `#[Slug]` attribute, with numeric, random, timestamp, or date suffixes when two titles collide
- Locale scope and tenant scope so the same title can exist in two languages
- Old slugs kept for a 301 redirect
- Reserved words skipped, stopwords for several languages, and `slug:generate`, `slug:regenerate`, `slug:prune`, `slug:audit`

## What this desk can do

- Run the public site and the admin for Primehouse in Casablanca
- Change every visual setting: logo, name, color, country, currency, and tax
- Add, edit, search, and delete rows on all six books
- Sign in as owner, lead, or floor, each with the password `password`
- Ask the AI hub about this manufacturing desk
- Print a Unicode PDF of a record in MAD
- Give blog posts and record titles a unique slug in the local language

The six books are lists with the columns above. They do not open a till, seat a table, or post a general-ledger entry by themselves. The packages add the assistant, the PDF, and the slug. The country list in Settings covers the seeded profile for Morocco and the other countries in the office catalog, so the owner can switch currency and tax without editing code.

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

