# Silvergate

Istanbul is where Silvergate put Professional KPI. The desk covers the sale, the work, the stock, and the staff rota.

![Dashboard of Silvergate](docs/screenshots/dashboard.svg)

Professional KPI is the professional services desk Silvergate runs in Istanbul, Turkey. The public site, the admin, the six books, the settings, and the sample rows below belong to this business. Money is stored in TRY. Tax is seeded as KDV at 20%.

## Every feature in this app

- Public home, services, about, contact, blog, and knowledge base, branded for Silvergate
- Admin at `/admin` with a dashboard that counts every book in TRY
- Six books, each with its own table, create, edit, delete, and search
- Settings that change the name, legal name, tagline, logo, brand color, country, city, address, timezone, locale, currency, tax name, tax rate, phone, email, WhatsApp, service area, and invoice prefix `SILV-0622`
- Three roles: owner, lead, and floor
- Sample rows that name Silvergate and are not the rows of another app
- Chat on the public site
- Turkey profile: TRY, KDV 20%, timezone Europe/Istanbul, locale tr_TR, address 722 Istiklal Caddesi
- Installed packages: Laravel AI Hub, Laravel Unicode PDF, and Laravel Universal Slug

## The business this app runs

Silvergate uses Professional KPI to keep the day's work in Istanbul: the main record, the people who pay, the money in TRY, the crew, the suppliers, and the diary. The dashboard counts the live rows in every book. Saving Settings rewrites the public header, the footer, the logo, the color, and the admin brand.

## Settings that change the business

Open **Settings** in the admin. Saving there changes the public site and the admin brand. Nothing visual is locked to the old template.

- Company name, legal name, and tagline
- Logo upload and brand color
- Country, city, address, timezone, and locale
- Currency, KDV, and tax rate
- Phone, email, WhatsApp, and service area
- Invoice prefix `SILV-0622`

This copy is seeded for Turkey (TRY, KDV 20%). Choose another country in Settings and the currency, tax name, timezone, and locale follow that country. The sample rows in the six books belong to Silvergate only.

## Books

### Professional KPI

Table `b0622_record`.

- **Matter** (`matter_code`, string)
- **Client** (`client_name`, string)
- **Tax** (`tax_amount`, decimal)
- **Balance** (`balance_due`, decimal)
- **Approved** (`approved_flag`, bool)
- **Condition** (`condition_note`, text)

Sample rows already loaded:

- Professional KPI record 1 · Omar Farouk Silvergate · Silvergate · 2258.00
- Professional KPI record 2 · Layla Rahal Silvergate · Silvergate · 2282.00
- Professional KPI record 3 · Hassan Farouk Silvergate · Silvergate · 2306.00
- Professional KPI record 4 · Yara Rahal Silvergate · Silvergate · 2330.00

### Accounts · Professional KPI

Table `b0622_party`.

- **Account** (`account_name`, string)
- **Contact** (`contact_name`, string)
- **Reference** (`reference_code`, string)
- **Channel** (`channel_name`, string)
- **Tax** (`tax_amount`, decimal)
- **Sequence** (`sequence_no`, int)

Sample rows already loaded:

- Professional KPI party 1 · Karim Farouk Silvergate · Silvergate · 2269.00
- Professional KPI party 2 · Hiba Rahal Silvergate · Silvergate · 2293.00
- Professional KPI party 3 · Samir Farouk Silvergate · Silvergate · 2317.00
- Professional KPI party 4 · Dina Rahal Silvergate · Silvergate · 2341.00

### Money · Silvergate

Table `b0622_cash`.

- **Money record** (`money_title`, string)
- **Paid** (`paid_amount`, decimal)
- **Money state** (`money_state`, select)
- **Reference** (`reference_code`, string)
- **Chase on** (`chase_on`, date)
- **Money note** (`money_note`, text)

Sample rows already loaded:

- Professional KPI cash 1 · Rashid Farouk Silvergate · Silvergate · 2280.00
- Professional KPI cash 2 · Salma Rahal Silvergate · Silvergate · 2304.00
- Professional KPI cash 3 · Farid Farouk Silvergate · Silvergate · 2328.00
- Professional KPI cash 4 · Amira Rahal Silvergate · Silvergate · 2352.00

### Crew · Istanbul

Table `b0622_crew`.

- **Person** (`crew_name`, string)
- **Active** (`active_crew`, bool)
- **Overtime ok** (`overtime_ok`, bool)
- **Badge** (`badge_code`, string)
- **Crew note** (`crew_note`, text)
- **Emergency contact** (`emergency_name`, string)

Sample rows already loaded:

- Professional KPI crew 1 · Omar Farouk Silvergate · Silvergate · 2291.00
- Professional KPI crew 2 · Layla Rahal Silvergate · Silvergate · 2315.00
- Professional KPI crew 3 · Hassan Farouk Silvergate · Silvergate · 2339.00
- Professional KPI crew 4 · Yara Rahal Silvergate · Silvergate · 2363.00

### Suppliers · Professional KPI

Table `b0622_supply`.

- **Item** (`item_name`, string)
- **Supplier SKU** (`sku_code`, string)
- **Pack quantity** (`pack_qty`, int)
- **Lead days** (`lead_days`, int)
- **Preferred** (`preferred`, bool)
- **Tax number** (`tax_number`, string)

Sample rows already loaded:

- Professional KPI supply 1 · Karim Farouk Silvergate · Silvergate · 2302.00
- Professional KPI supply 2 · Hiba Rahal Silvergate · Silvergate · 2326.00
- Professional KPI supply 3 · Samir Farouk Silvergate · Silvergate · 2350.00
- Professional KPI supply 4 · Dina Rahal Silvergate · Silvergate · 2374.00

### Diary · Silvergate

Table `b0622_diary`.

- **Owner** (`owner_name`, string)
- **File reference** (`attachment_ref`, string)
- **Minutes** (`minutes_spent`, int)
- **Visible to the team** (`public_flag`, bool)
- **Happened** (`happened_on`, date)
- **Time** (`happened_at`, datetime)

Sample rows already loaded:

- Professional KPI diary 1 · Rashid Farouk Silvergate · Silvergate · 2313.00
- Professional KPI diary 2 · Salma Rahal Silvergate · Silvergate · 2337.00
- Professional KPI diary 3 · Farid Farouk Silvergate · Silvergate · 2361.00
- Professional KPI diary 4 · Amira Rahal Silvergate · Silvergate · 2385.00


## Roles

| Person | Email | Password | What they run |
| --- | --- | --- | --- |
| Silvergate Owner | admin@example.com | password | Every book, settings, and users |
| Omar Farouk Silvergate | manager@professional-kpi.test | password | Money, crew, and suppliers |
| Layla Rahal Silvergate | staff@professional-kpi.test | password | Daily records and the diary |

## A working day

1. The owner signs in and checks the dashboard counts.
2. Floor staff add a row to **Professional KPI**. The first sample already there is “Professional KPI record 1 · Omar Farouk Silvergate · Silvergate”.
3. The lead checks **Money · Silvergate** and marks what was paid.
4. Crew changes go on **Crew · Istanbul**. Supplier changes go on **Suppliers · Professional KPI**.
5. The day closes with a line on **Diary · Silvergate**.
6. Settings is where the owner changes the logo, the Turkey tax, or the TRY label the public site shows.

## Packages installed

These three packages are required in `composer.json` for Silvergate.

### Laravel AI Hub

[imrandevbd/laravel-ai-hub](https://packagist.org/packages/imrandevbd/laravel-ai-hub) `1.7.3`

Silvergate uses it for the desk assistant: draft a reply, summarize **Diary · Silvergate**, or turn a professional services note into a customer message in the language of Turkey.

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

Silvergate uses it when a TRY document has to print in the script Istanbul actually uses. An invoice prefix `SILV-0622`, a diary line, or a supplier note can be a PDF without losing Bengali, Arabic, Hindi, Thai, CJK, or any other script.

- Unicode and RTL, with font fallback and locale presets
- Native PDF engine, plus optional Dompdf, mPDF, TCPDF, or Browsershot
- Download, stream, save, queue, cache, and attach to mail
- Watermark, encryption, headers, footers, and page numbers
- Artisan checks for fonts and a test render

### Laravel Universal Slug

[imrandevbd/laravel-universal-slug](https://packagist.org/packages/imrandevbd/laravel-universal-slug) `dev-main`

Public URLs for Professional KPI stay readable in the local script. A post, a knowledge article, or a record title from **Professional KPI** can become a unique slug without stripping letters that are not Latin.

- Unicode-preserving, transliterated, or ASCII-only slugs
- Eloquent trait and a `#[Slug]` attribute, with numeric, random, timestamp, or date suffixes when two titles collide
- Locale scope and tenant scope so the same title can exist in two languages
- Old slugs kept for a 301 redirect
- Reserved words skipped, stopwords for several languages, and `slug:generate`, `slug:regenerate`, `slug:prune`, `slug:audit`

## What this desk can do

- Run the public site and the admin for Silvergate in Istanbul
- Change every visual setting: logo, name, color, country, currency, and tax
- Add, edit, search, and delete rows on all six books
- Sign in as owner, lead, or floor, each with the password `password`
- Ask the AI hub about this professional services desk
- Print a Unicode PDF of a record in TRY
- Give blog posts and record titles a unique slug in the local language

The six books are lists with the columns above. They do not open a till, seat a table, or post a general-ledger entry by themselves. The packages add the assistant, the PDF, and the slug. The country list in Settings covers the seeded profile for Turkey and the other countries in the office catalog, so the owner can switch currency and tax without editing code.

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

