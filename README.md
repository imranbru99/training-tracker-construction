# Vividforge

For construction in Lisbon, Vividforge uses Training Tracker Construction instead of a notebook, a spreadsheet, and a separate till.

![Dashboard of Vividforge](docs/screenshots/dashboard.svg)

Training Tracker Construction is the construction desk Vividforge runs in Lisbon, Portugal. The public site, the admin, the six books, the settings, and the sample rows below belong to this business. Money is stored in EUR. Tax is seeded as IVA at 23%.

## Every feature in this app

- Public home, services, about, contact, blog, and knowledge base, branded for Vividforge
- Admin at `/admin` with a dashboard that counts every book in EUR
- Six books, each with its own table, create, edit, delete, and search
- Settings that change the name, legal name, tagline, logo, brand color, country, city, address, timezone, locale, currency, tax name, tax rate, phone, email, WhatsApp, service area, and invoice prefix `VIVI-0248`
- Three roles: owner, lead, and floor
- Sample rows that name Vividforge and are not the rows of another app
- Chat on the public site
- Portugal profile: EUR, IVA 23%, timezone Europe/Lisbon, locale pt_PT, address 348 Avenida da Liberdade
- Installed packages: Laravel AI Hub, Laravel Unicode PDF, and Laravel Universal Slug

## The business this app runs

Vividforge uses Training Tracker Construction to keep the day's work in Lisbon: the main record, the people who pay, the money in EUR, the crew, the suppliers, and the diary. The dashboard counts the live rows in every book. Saving Settings rewrites the public header, the footer, the logo, the color, and the admin brand.

## Settings that change the business

Open **Settings** in the admin. Saving there changes the public site and the admin brand. Nothing visual is locked to the old template.

- Company name, legal name, and tagline
- Logo upload and brand color
- Country, city, address, timezone, and locale
- Currency, IVA, and tax rate
- Phone, email, WhatsApp, and service area
- Invoice prefix `VIVI-0248`

This copy is seeded for Portugal (EUR, IVA 23%). Choose another country in Settings and the currency, tax name, timezone, and locale follow that country. The sample rows in the six books belong to Vividforge only.

## Books

### Training Tracker Construction

Table `b0248_record`.

- **Job code** (`job_code`, string)
- **Site** (`site_name`, string)
- **Percent done** (`percent_done`, int)
- **Handler** (`handler_name`, string)
- **Condition** (`condition_note`, text)
- **Source** (`source_name`, string)

Sample rows already loaded:

- Training Tracker Construction record 1 · Elena Lind Vividforge · Vividforge · 4752.00
- Training Tracker Construction record 2 · Jonas Keller Vividforge · Vividforge · 4776.00
- Training Tracker Construction record 3 · Ines Lind Vividforge · Vividforge · 4800.00
- Training Tracker Construction record 4 · Hugo Keller Vividforge · Vividforge · 4824.00

### Accounts · Training Tracker Construction

Table `b0248_party`.

- **Account** (`account_name`, string)
- **Contact** (`contact_name`, string)
- **Open balance** (`open_balance`, decimal)
- **Customer since** (`since_on`, date)
- **Credit ok** (`credit_ok`, bool)
- **Channel** (`channel_name`, string)

Sample rows already loaded:

- Training Tracker Construction party 1 · Greta Lind Vividforge · Vividforge · 4763.00
- Training Tracker Construction party 2 · Luca Keller Vividforge · Vividforge · 4787.00
- Training Tracker Construction party 3 · Freya Lind Vividforge · Vividforge · 4811.00
- Training Tracker Construction party 4 · Mateo Keller Vividforge · Vividforge · 4835.00

### Money · Vividforge

Table `b0248_cash`.

- **Payer** (`payer_name`, string)
- **Net** (`net_amount`, decimal)
- **Method** (`method_name`, select)
- **Chase on** (`chase_on`, date)
- **Late fee** (`late_fee`, decimal)
- **Money note** (`money_note`, text)

Sample rows already loaded:

- Training Tracker Construction cash 1 · Clara Lind Vividforge · Vividforge · 4774.00
- Training Tracker Construction cash 2 · Soren Keller Vividforge · Vividforge · 4798.00
- Training Tracker Construction cash 3 · Petra Lind Vividforge · Vividforge · 4822.00
- Training Tracker Construction cash 4 · Nolan Keller Vividforge · Vividforge · 46.00

### Crew · Lisbon

Table `b0248_crew`.

- **Role title** (`role_title`, string)
- **Hired** (`hired_on`, date)
- **Hours this week** (`hours_week`, int)
- **Skill** (`skill_name`, string)
- **Review** (`review_on`, date)
- **Overtime ok** (`overtime_ok`, bool)

Sample rows already loaded:

- Training Tracker Construction crew 1 · Elena Lind Vividforge · Vividforge · 4785.00
- Training Tracker Construction crew 2 · Jonas Keller Vividforge · Vividforge · 4809.00
- Training Tracker Construction crew 3 · Ines Lind Vividforge · Vividforge · 4833.00
- Training Tracker Construction crew 4 · Hugo Keller Vividforge · Vividforge · 57.00

### Suppliers · Training Tracker Construction

Table `b0248_supply`.

- **Item** (`item_name`, string)
- **Lead days** (`lead_days`, int)
- **Minimum order** (`min_order`, int)
- **Contract until** (`contract_until`, date)
- **Ships from** (`warehouse_name`, string)
- **Tax number** (`tax_number`, string)

Sample rows already loaded:

- Training Tracker Construction supply 1 · Greta Lind Vividforge · Vividforge · 4796.00
- Training Tracker Construction supply 2 · Luca Keller Vividforge · Vividforge · 4820.00
- Training Tracker Construction supply 3 · Freya Lind Vividforge · Vividforge · 44.00
- Training Tracker Construction supply 4 · Mateo Keller Vividforge · Vividforge · 68.00

### Diary · Vividforge

Table `b0248_diary`.

- **Witness** (`witness_name`, string)
- **Minutes** (`minutes_spent`, int)
- **Cost impact** (`cost_impact`, decimal)
- **Visible to the team** (`public_flag`, bool)
- **Happened** (`happened_on`, date)
- **Closed** (`closed_flag`, bool)

Sample rows already loaded:

- Training Tracker Construction diary 1 · Clara Lind Vividforge · Vividforge · 4807.00
- Training Tracker Construction diary 2 · Soren Keller Vividforge · Vividforge · 4831.00
- Training Tracker Construction diary 3 · Petra Lind Vividforge · Vividforge · 55.00
- Training Tracker Construction diary 4 · Nolan Keller Vividforge · Vividforge · 79.00


## Roles

| Person | Email | Password | What they run |
| --- | --- | --- | --- |
| Vividforge Owner | admin@example.com | password | Every book, settings, and users |
| Elena Lind Vividforge | manager@training-tracker-construction.test | password | Money, crew, and suppliers |
| Jonas Keller Vividforge | staff@training-tracker-construction.test | password | Daily records and the diary |

## A working day

1. The owner signs in and checks the dashboard counts.
2. Floor staff add a row to **Training Tracker Construction**. The first sample already there is “Training Tracker Construction record 1 · Elena Lind Vividforge · Vividforge”.
3. The lead checks **Money · Vividforge** and marks what was paid.
4. Crew changes go on **Crew · Lisbon**. Supplier changes go on **Suppliers · Training Tracker Construction**.
5. The day closes with a line on **Diary · Vividforge**.
6. Settings is where the owner changes the logo, the Portugal tax, or the EUR label the public site shows.

## Packages installed

These three packages are required in `composer.json` for Vividforge.

### Laravel AI Hub

[imrandevbd/laravel-ai-hub](https://packagist.org/packages/imrandevbd/laravel-ai-hub) `1.7.3`

Vividforge uses it for the desk assistant: draft a reply, summarize **Diary · Vividforge**, or turn a construction note into a customer message in the language of Portugal.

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

Vividforge uses it when a EUR document has to print in the script Lisbon actually uses. An invoice prefix `VIVI-0248`, a diary line, or a supplier note can be a PDF without losing Bengali, Arabic, Hindi, Thai, CJK, or any other script.

- Unicode and RTL, with font fallback and locale presets
- Native PDF engine, plus optional Dompdf, mPDF, TCPDF, or Browsershot
- Download, stream, save, queue, cache, and attach to mail
- Watermark, encryption, headers, footers, and page numbers
- Artisan checks for fonts and a test render

### Laravel Universal Slug

[imrandevbd/laravel-universal-slug](https://packagist.org/packages/imrandevbd/laravel-universal-slug) `dev-main`

Public URLs for Training Tracker Construction stay readable in the local script. A post, a knowledge article, or a record title from **Training Tracker Construction** can become a unique slug without stripping letters that are not Latin.

- Unicode-preserving, transliterated, or ASCII-only slugs
- Eloquent trait and a `#[Slug]` attribute, with numeric, random, timestamp, or date suffixes when two titles collide
- Locale scope and tenant scope so the same title can exist in two languages
- Old slugs kept for a 301 redirect
- Reserved words skipped, stopwords for several languages, and `slug:generate`, `slug:regenerate`, `slug:prune`, `slug:audit`

## What this desk can do

- Run the public site and the admin for Vividforge in Lisbon
- Change every visual setting: logo, name, color, country, currency, and tax
- Add, edit, search, and delete rows on all six books
- Sign in as owner, lead, or floor, each with the password `password`
- Ask the AI hub about this construction desk
- Print a Unicode PDF of a record in EUR
- Give blog posts and record titles a unique slug in the local language

The six books are lists with the columns above. They do not open a till, seat a table, or post a general-ledger entry by themselves. The packages add the assistant, the PDF, and the slug. The country list in Settings covers the seeded profile for Portugal and the other countries in the office catalog, so the owner can switch currency and tax without editing code.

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

