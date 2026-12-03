# Swifthouse

Swifthouse's Manufacturing Budget is the manufacturing record: a customer, a job, a price, and the person who did the work.

![Dashboard of Swifthouse](docs/screenshots/dashboard.svg)

Manufacturing Budget is the manufacturing desk Swifthouse runs in Shanghai, China. The public site, the admin, the six books, the settings, and the sample rows below belong to this business. Money is stored in CNY. Tax is seeded as VAT at 13%.

## Every feature in this app

- Public home, services, about, contact, blog, and knowledge base, branded for Swifthouse
- Admin at `/admin` with a dashboard that counts every book in CNY
- Six books, each with its own table, create, edit, delete, and search
- Settings that change the name, legal name, tagline, logo, brand color, country, city, address, timezone, locale, currency, tax name, tax rate, phone, email, WhatsApp, service area, and invoice prefix `SWIF-0175`
- Three roles: owner, lead, and floor
- Sample rows that name Swifthouse and are not the rows of another app
- Chat on the public site
- China profile: CNY, VAT 13%, timezone Asia/Shanghai, locale zh_CN, address 275 Nanjing Road
- Installed packages: Laravel AI Hub, Laravel Unicode PDF, and Laravel Universal Slug

## The business this app runs

Swifthouse uses Manufacturing Budget to keep the day's work in Shanghai: the main record, the people who pay, the money in CNY, the crew, the suppliers, and the diary. The dashboard counts the live rows in every book. Saving Settings rewrites the public header, the footer, the logo, the color, and the admin brand.

## Settings that change the business

Open **Settings** in the admin. Saving there changes the public site and the admin brand. Nothing visual is locked to the old template.

- Company name, legal name, and tagline
- Logo upload and brand color
- Country, city, address, timezone, and locale
- Currency, VAT, and tax rate
- Phone, email, WhatsApp, and service area
- Invoice prefix `SWIF-0175`

This copy is seeded for China (CNY, VAT 13%). Choose another country in Settings and the currency, tax name, timezone, and locale follow that country. The sample rows in the six books belong to Swifthouse only.

## Books

### Manufacturing Budget

Table `b0175_record`.

- **Budget name** (`budget_name`, string)
- **Period** (`period_label`, string)
- **Planned** (`planned_amt`, decimal)
- **Good quantity** (`qty_good`, int)
- **Unit cost** (`unit_cost`, decimal)
- **Released** (`released`, bool)

Sample rows already loaded:

- Manufacturing Budget record 1 · Hana Tan Swifthouse · Swifthouse · 3365.00
- Manufacturing Budget record 2 · Kenji Pham Swifthouse · Swifthouse · 3389.00
- Manufacturing Budget record 3 · Mei Tan Swifthouse · Swifthouse · 3413.00
- Manufacturing Budget record 4 · Sora Pham Swifthouse · Swifthouse · 3437.00

### Accounts · Manufacturing Budget

Table `b0175_party`.

- **Account** (`account_name`, string)
- **Contact** (`contact_name`, string)
- **City** (`city_name`, string)
- **Account note** (`account_note`, text)
- **Channel** (`channel_name`, string)
- **Condition** (`condition_note`, text)

Sample rows already loaded:

- Manufacturing Budget party 1 · Minh Tan Swifthouse · Swifthouse · 3376.00
- Manufacturing Budget party 2 · Aya Pham Swifthouse · Swifthouse · 3400.00
- Manufacturing Budget party 3 · Wei Tan Swifthouse · Swifthouse · 3424.00
- Manufacturing Budget party 4 · Haruto Pham Swifthouse · Swifthouse · 3448.00

### Money · Swifthouse

Table `b0175_cash`.

- **Payer** (`payer_name`, string)
- **Issued** (`issued_on`, date)
- **Due** (`due_on`, date)
- **Currency** (`currency_code`, string)
- **Late fee** (`late_fee`, decimal)
- **Money note** (`money_note`, text)

Sample rows already loaded:

- Manufacturing Budget cash 1 · Linh Tan Swifthouse · Swifthouse · 3387.00
- Manufacturing Budget cash 2 · Jiwoo Pham Swifthouse · Swifthouse · 3411.00
- Manufacturing Budget cash 3 · An Tan Swifthouse · Swifthouse · 3435.00
- Manufacturing Budget cash 4 · Riku Pham Swifthouse · Swifthouse · 3459.00

### Crew · Shanghai

Table `b0175_crew`.

- **Role title** (`role_title`, string)
- **Shift** (`shift_name`, select)
- **Phone** (`phone_no`, string)
- **Station** (`station_name`, string)
- **Crew note** (`crew_note`, text)
- **Language** (`language_name`, string)

Sample rows already loaded:

- Manufacturing Budget crew 1 · Hana Tan Swifthouse · Swifthouse · 3398.00
- Manufacturing Budget crew 2 · Kenji Pham Swifthouse · Swifthouse · 3422.00
- Manufacturing Budget crew 3 · Mei Tan Swifthouse · Swifthouse · 3446.00
- Manufacturing Budget crew 4 · Sora Pham Swifthouse · Swifthouse · 3470.00

### Suppliers · Manufacturing Budget

Table `b0175_supply`.

- **Item** (`item_name`, string)
- **Supplier SKU** (`sku_code`, string)
- **Lead days** (`lead_days`, int)
- **Minimum order** (`min_order`, int)
- **Ships from** (`warehouse_name`, string)
- **Supply note** (`supply_note`, text)

Sample rows already loaded:

- Manufacturing Budget supply 1 · Minh Tan Swifthouse · Swifthouse · 3409.00
- Manufacturing Budget supply 2 · Aya Pham Swifthouse · Swifthouse · 3433.00
- Manufacturing Budget supply 3 · Wei Tan Swifthouse · Swifthouse · 3457.00
- Manufacturing Budget supply 4 · Haruto Pham Swifthouse · Swifthouse · 3481.00

### Diary · Swifthouse

Table `b0175_diary`.

- **Witness** (`witness_name`, string)
- **File reference** (`attachment_ref`, string)
- **Minutes** (`minutes_spent`, int)
- **Happened** (`happened_on`, date)
- **Time** (`happened_at`, datetime)
- **What happened** (`entry_body`, text)

Sample rows already loaded:

- Manufacturing Budget diary 1 · Linh Tan Swifthouse · Swifthouse · 3420.00
- Manufacturing Budget diary 2 · Jiwoo Pham Swifthouse · Swifthouse · 3444.00
- Manufacturing Budget diary 3 · An Tan Swifthouse · Swifthouse · 3468.00
- Manufacturing Budget diary 4 · Riku Pham Swifthouse · Swifthouse · 3492.00


## Roles

| Person | Email | Password | What they run |
| --- | --- | --- | --- |
| Swifthouse Owner | admin@example.com | password | Every book, settings, and users |
| Hana Tan Swifthouse | manager@manufacturing-budget.test | password | Money, crew, and suppliers |
| Kenji Pham Swifthouse | staff@manufacturing-budget.test | password | Daily records and the diary |

## A working day

1. The owner signs in and checks the dashboard counts.
2. Floor staff add a row to **Manufacturing Budget**. The first sample already there is “Manufacturing Budget record 1 · Hana Tan Swifthouse · Swifthouse”.
3. The lead checks **Money · Swifthouse** and marks what was paid.
4. Crew changes go on **Crew · Shanghai**. Supplier changes go on **Suppliers · Manufacturing Budget**.
5. The day closes with a line on **Diary · Swifthouse**.
6. Settings is where the owner changes the logo, the China tax, or the CNY label the public site shows.

## Packages installed

These three packages are required in `composer.json` for Swifthouse.

### Laravel AI Hub

[imrandevbd/laravel-ai-hub](https://packagist.org/packages/imrandevbd/laravel-ai-hub) `1.7.3`

Swifthouse uses it for the desk assistant: draft a reply, summarize **Diary · Swifthouse**, or turn a manufacturing note into a customer message in the language of China.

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

Swifthouse uses it when a CNY document has to print in the script Shanghai actually uses. An invoice prefix `SWIF-0175`, a diary line, or a supplier note can be a PDF without losing Bengali, Arabic, Hindi, Thai, CJK, or any other script.

- Unicode and RTL, with font fallback and locale presets
- Native PDF engine, plus optional Dompdf, mPDF, TCPDF, or Browsershot
- Download, stream, save, queue, cache, and attach to mail
- Watermark, encryption, headers, footers, and page numbers
- Artisan checks for fonts and a test render

### Laravel Universal Slug

[imrandevbd/laravel-universal-slug](https://packagist.org/packages/imrandevbd/laravel-universal-slug) `dev-main`

Public URLs for Manufacturing Budget stay readable in the local script. A post, a knowledge article, or a record title from **Manufacturing Budget** can become a unique slug without stripping letters that are not Latin.

- Unicode-preserving, transliterated, or ASCII-only slugs
- Eloquent trait and a `#[Slug]` attribute, with numeric, random, timestamp, or date suffixes when two titles collide
- Locale scope and tenant scope so the same title can exist in two languages
- Old slugs kept for a 301 redirect
- Reserved words skipped, stopwords for several languages, and `slug:generate`, `slug:regenerate`, `slug:prune`, `slug:audit`

## What this desk can do

- Run the public site and the admin for Swifthouse in Shanghai
- Change every visual setting: logo, name, color, country, currency, and tax
- Add, edit, search, and delete rows on all six books
- Sign in as owner, lead, or floor, each with the password `password`
- Ask the AI hub about this manufacturing desk
- Print a Unicode PDF of a record in CNY
- Give blog posts and record titles a unique slug in the local language

The six books are lists with the columns above. They do not open a till, seat a table, or post a general-ledger entry by themselves. The packages add the assistant, the PDF, and the slug. The country list in Settings covers the seeded profile for China and the other countries in the office catalog, so the owner can switch currency and tax without editing code.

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

