# Quarrymill

Hotel Forecasting is the operating desk Quarrymill uses in Jakarta for hospitality work: customers, stock, money, and the people on the hotel.

![Dashboard of Quarrymill](docs/screenshots/dashboard.svg)

Hotel Forecasting is the hospitality desk Quarrymill runs in Jakarta, Indonesia. The public site, the admin, the six books, the settings, and the sample rows below belong to this business. Money is stored in IDR. Tax is seeded as PPN at 11%.

## Every feature in this app

- Public home, services, about, contact, blog, and knowledge base, branded for Quarrymill
- Admin at `/admin` with a dashboard that counts every book in IDR
- Six books, each with its own table, create, edit, delete, and search
- Settings that change the name, legal name, tagline, logo, brand color, country, city, address, timezone, locale, currency, tax name, tax rate, phone, email, WhatsApp, service area, and invoice prefix `QUAR-0593`
- Three roles: owner, lead, and floor
- Sample rows that name Quarrymill and are not the rows of another app
- Chat on the public site
- Indonesia profile: IDR, PPN 11%, timezone Asia/Jakarta, locale id_ID, address 693 Jalan Sudirman
- Installed packages: Laravel AI Hub, Laravel Unicode PDF, and Laravel Universal Slug

## The business this app runs

Quarrymill uses Hotel Forecasting to keep the day's work in Jakarta: the main record, the people who pay, the money in IDR, the crew, the suppliers, and the diary. The dashboard counts the live rows in every book. Saving Settings rewrites the public header, the footer, the logo, the color, and the admin brand.

## Settings that change the business

Open **Settings** in the admin. Saving there changes the public site and the admin brand. Nothing visual is locked to the old template.

- Company name, legal name, and tagline
- Logo upload and brand color
- Country, city, address, timezone, and locale
- Currency, PPN, and tax rate
- Phone, email, WhatsApp, and service area
- Invoice prefix `QUAR-0593`

This copy is seeded for Indonesia (IDR, PPN 11%). Choose another country in Settings and the currency, tax name, timezone, and locale follow that country. The sample rows in the six books belong to Quarrymill only.

## Books

### Hotel Forecasting

Table `b0593_record`.

- **Folio** (`folio_no`, string)
- **Room** (`room_code`, string)
- **Checked in** (`checked_in`, bool)
- **Amount** (`money_amount`, decimal)
- **Condition** (`condition_note`, text)
- **Renewal** (`renewal_on`, date)

Sample rows already loaded:

- Hotel Forecasting record 1 · Hana Park Quarrymill · Quarrymill · 1707.00
- Hotel Forecasting record 2 · Kenji Kim Quarrymill · Quarrymill · 1731.00
- Hotel Forecasting record 3 · Mei Park Quarrymill · Quarrymill · 1755.00
- Hotel Forecasting record 4 · Sora Kim Quarrymill · Quarrymill · 1779.00

### Accounts · Hotel Forecasting

Table `b0593_party`.

- **Guest** (`guest_name`, string)
- **Folio** (`folio_no`, string)
- **Nights** (`nights`, int)
- **Quantity** (`quantity_count`, int)
- **Source** (`source_name`, string)
- **Sequence** (`sequence_no`, int)

Sample rows already loaded:

- Hotel Forecasting party 1 · Minh Park Quarrymill · Quarrymill · 1718.00
- Hotel Forecasting party 2 · Aya Kim Quarrymill · Quarrymill · 1742.00
- Hotel Forecasting party 3 · Wei Park Quarrymill · Quarrymill · 1766.00
- Hotel Forecasting party 4 · Haruto Kim Quarrymill · Quarrymill · 1790.00

### Money · Quarrymill

Table `b0593_cash`.

- **Money record** (`money_title`, string)
- **Net** (`net_amount`, decimal)
- **Tax** (`tax_amount`, decimal)
- **Chase on** (`chase_on`, date)
- **Late fee** (`late_fee`, decimal)
- **Approved** (`approved_flag`, bool)

Sample rows already loaded:

- Hotel Forecasting cash 1 · Linh Park Quarrymill · Quarrymill · 1729.00
- Hotel Forecasting cash 2 · Jiwoo Kim Quarrymill · Quarrymill · 1753.00
- Hotel Forecasting cash 3 · An Park Quarrymill · Quarrymill · 1777.00
- Hotel Forecasting cash 4 · Riku Kim Quarrymill · Quarrymill · 1801.00

### Crew · Jakarta

Table `b0593_crew`.

- **Person** (`crew_name`, string)
- **Phone** (`phone_no`, string)
- **Active** (`active_crew`, bool)
- **Skill** (`skill_name`, string)
- **Crew note** (`crew_note`, text)
- **Language** (`language_name`, string)

Sample rows already loaded:

- Hotel Forecasting crew 1 · Hana Park Quarrymill · Quarrymill · 1740.00
- Hotel Forecasting crew 2 · Kenji Kim Quarrymill · Quarrymill · 1764.00
- Hotel Forecasting crew 3 · Mei Park Quarrymill · Quarrymill · 1788.00
- Hotel Forecasting crew 4 · Sora Kim Quarrymill · Quarrymill · 1812.00

### Suppliers · Hotel Forecasting

Table `b0593_supply`.

- **Supplier** (`supplier_name`, string)
- **Lead days** (`lead_days`, int)
- **Next delivery** (`next_delivery`, date)
- **Supplier contact** (`contact_name`, string)
- **Quality ok** (`quality_ok`, bool)
- **Ships from** (`warehouse_name`, string)

Sample rows already loaded:

- Hotel Forecasting supply 1 · Minh Park Quarrymill · Quarrymill · 1751.00
- Hotel Forecasting supply 2 · Aya Kim Quarrymill · Quarrymill · 1775.00
- Hotel Forecasting supply 3 · Wei Park Quarrymill · Quarrymill · 1799.00
- Hotel Forecasting supply 4 · Haruto Kim Quarrymill · Quarrymill · 1823.00

### Diary · Quarrymill

Table `b0593_diary`.

- **Entry** (`entry_title`, string)
- **Follow up** (`follow_up_on`, date)
- **Severity** (`severity`, select)
- **Minutes** (`minutes_spent`, int)
- **Next step** (`next_step`, string)
- **Extra note** (`diary_note`, text)

Sample rows already loaded:

- Hotel Forecasting diary 1 · Linh Park Quarrymill · Quarrymill · 1762.00
- Hotel Forecasting diary 2 · Jiwoo Kim Quarrymill · Quarrymill · 1786.00
- Hotel Forecasting diary 3 · An Park Quarrymill · Quarrymill · 1810.00
- Hotel Forecasting diary 4 · Riku Kim Quarrymill · Quarrymill · 1834.00


## Roles

| Person | Email | Password | What they run |
| --- | --- | --- | --- |
| Quarrymill Owner | admin@example.com | password | Every book, settings, and users |
| Hana Park Quarrymill | manager@hotel-forecasting.test | password | Money, crew, and suppliers |
| Kenji Kim Quarrymill | staff@hotel-forecasting.test | password | Daily records and the diary |

## A working day

1. The owner signs in and checks the dashboard counts.
2. Floor staff add a row to **Hotel Forecasting**. The first sample already there is “Hotel Forecasting record 1 · Hana Park Quarrymill · Quarrymill”.
3. The lead checks **Money · Quarrymill** and marks what was paid.
4. Crew changes go on **Crew · Jakarta**. Supplier changes go on **Suppliers · Hotel Forecasting**.
5. The day closes with a line on **Diary · Quarrymill**.
6. Settings is where the owner changes the logo, the Indonesia tax, or the IDR label the public site shows.

## Packages installed

These three packages are required in `composer.json` for Quarrymill.

### Laravel AI Hub

[imrandevbd/laravel-ai-hub](https://packagist.org/packages/imrandevbd/laravel-ai-hub) `1.7.3`

Quarrymill uses it for the desk assistant: draft a reply, summarize **Diary · Quarrymill**, or turn a hospitality note into a customer message in the language of Indonesia.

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

Quarrymill uses it when a IDR document has to print in the script Jakarta actually uses. An invoice prefix `QUAR-0593`, a diary line, or a supplier note can be a PDF without losing Bengali, Arabic, Hindi, Thai, CJK, or any other script.

- Unicode and RTL, with font fallback and locale presets
- Native PDF engine, plus optional Dompdf, mPDF, TCPDF, or Browsershot
- Download, stream, save, queue, cache, and attach to mail
- Watermark, encryption, headers, footers, and page numbers
- Artisan checks for fonts and a test render

### Laravel Universal Slug

[imrandevbd/laravel-universal-slug](https://packagist.org/packages/imrandevbd/laravel-universal-slug) `dev-main`

Public URLs for Hotel Forecasting stay readable in the local script. A post, a knowledge article, or a record title from **Hotel Forecasting** can become a unique slug without stripping letters that are not Latin.

- Unicode-preserving, transliterated, or ASCII-only slugs
- Eloquent trait and a `#[Slug]` attribute, with numeric, random, timestamp, or date suffixes when two titles collide
- Locale scope and tenant scope so the same title can exist in two languages
- Old slugs kept for a 301 redirect
- Reserved words skipped, stopwords for several languages, and `slug:generate`, `slug:regenerate`, `slug:prune`, `slug:audit`

## What this desk can do

- Run the public site and the admin for Quarrymill in Jakarta
- Change every visual setting: logo, name, color, country, currency, and tax
- Add, edit, search, and delete rows on all six books
- Sign in as owner, lead, or floor, each with the password `password`
- Ask the AI hub about this hospitality desk
- Print a Unicode PDF of a record in IDR
- Give blog posts and record titles a unique slug in the local language

The six books are lists with the columns above. They do not open a till, seat a table, or post a general-ledger entry by themselves. The packages add the assistant, the PDF, and the slug. The country list in Settings covers the seeded profile for Indonesia and the other countries in the office catalog, so the owner can switch currency and tax without editing code.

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

