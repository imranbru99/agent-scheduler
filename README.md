# Velvettable

Auckland is where Velvettable put Agent Scheduler. The desk covers the sale, the work, the stock, and the staff rota.

![Dashboard of Velvettable](docs/screenshots/dashboard.svg)

Agent Scheduler is the real estate desk Velvettable runs in Auckland, New Zealand. The public site, the admin, the six books, the settings, and the sample rows below belong to this business. Money is stored in NZD. Tax is seeded as GST at 15%.

## Every feature in this app

- Public home, services, about, contact, blog, and knowledge base, branded for Velvettable
- Admin at `/admin` with a dashboard that counts every book in NZD
- Six books, each with its own table, create, edit, delete, and search
- Settings that change the name, legal name, tagline, logo, brand color, country, city, address, timezone, locale, currency, tax name, tax rate, phone, email, WhatsApp, service area, and invoice prefix `VELV-0414`
- Three roles: owner, lead, and floor
- Sample rows that name Velvettable and are not the rows of another app
- Chat on the public site
- New Zealand profile: NZD, GST 15%, timezone Pacific/Auckland, locale en_NZ, address 514 Queen Street
- Installed packages: Laravel AI Hub, Laravel Unicode PDF, and Laravel Universal Slug

## The business this app runs

Velvettable uses Agent Scheduler to keep the day's work in Auckland: the main record, the people who pay, the money in NZD, the crew, the suppliers, and the diary. The dashboard counts the live rows in every book. Saving Settings rewrites the public header, the footer, the logo, the color, and the admin brand.

## Settings that change the business

Open **Settings** in the admin. Saving there changes the public site and the admin brand. Nothing visual is locked to the old template.

- Company name, legal name, and tagline
- Logo upload and brand color
- Country, city, address, timezone, and locale
- Currency, GST, and tax rate
- Phone, email, WhatsApp, and service area
- Invoice prefix `VELV-0414`

This copy is seeded for New Zealand (NZD, GST 15%). Choose another country in Settings and the currency, tax name, timezone, and locale follow that country. The sample rows in the six books belong to Velvettable only.

## Books

### Agent Scheduler

Table `b0414_record`.

- **Property** (`property_code`, string)
- **Address** (`address_line`, string)
- **Agent** (`agent_name`, string)
- **Due** (`due_on`, date)
- **Handler** (`handler_name`, string)
- **Window end** (`window_end`, datetime)

Sample rows already loaded:

- Agent Scheduler record 1 · Elena Moreau Velvettable · Velvettable · 3106.00
- Agent Scheduler record 2 · Jonas Costa Velvettable · Velvettable · 3130.00
- Agent Scheduler record 3 · Ines Moreau Velvettable · Velvettable · 3154.00
- Agent Scheduler record 4 · Hugo Costa Velvettable · Velvettable · 3178.00

### Accounts · Agent Scheduler

Table `b0414_party`.

- **Account** (`account_name`, string)
- **Contact** (`contact_name`, string)
- **Customer since** (`since_on`, date)
- **Priority** (`priority_band`, select)
- **Tax** (`tax_amount`, decimal)
- **Balance** (`balance_due`, decimal)

Sample rows already loaded:

- Agent Scheduler party 1 · Greta Moreau Velvettable · Velvettable · 3117.00
- Agent Scheduler party 2 · Luca Costa Velvettable · Velvettable · 3141.00
- Agent Scheduler party 3 · Freya Moreau Velvettable · Velvettable · 3165.00
- Agent Scheduler party 4 · Mateo Costa Velvettable · Velvettable · 3189.00

### Money · Velvettable

Table `b0414_cash`.

- **Currency** (`currency_code`, string)
- **Late fee** (`late_fee`, decimal)
- **Money note** (`money_note`, text)
- **Net** (`net_amount`, decimal)
- **Tax** (`tax_amount`, decimal)
- **Receipt sent** (`receipt_sent`, bool)

Sample rows already loaded:

- Agent Scheduler cash 1 · Clara Moreau Velvettable · Velvettable · 3128.00
- Agent Scheduler cash 2 · Soren Costa Velvettable · Velvettable · 3152.00
- Agent Scheduler cash 3 · Petra Moreau Velvettable · Velvettable · 3176.00
- Agent Scheduler cash 4 · Nolan Costa Velvettable · Velvettable · 3200.00

### Crew · Auckland

Table `b0414_crew`.

- **Phone** (`phone_no`, string)
- **Hours this week** (`hours_week`, int)
- **Review** (`review_on`, date)
- **Crew note** (`crew_note`, text)
- **Emergency contact** (`emergency_name`, string)
- **Language** (`language_name`, string)

Sample rows already loaded:

- Agent Scheduler crew 1 · Elena Moreau Velvettable · Velvettable · 3139.00
- Agent Scheduler crew 2 · Jonas Costa Velvettable · Velvettable · 3163.00
- Agent Scheduler crew 3 · Ines Moreau Velvettable · Velvettable · 3187.00
- Agent Scheduler crew 4 · Hugo Costa Velvettable · Velvettable · 3211.00

### Suppliers · Agent Scheduler

Table `b0414_supply`.

- **Ships from** (`warehouse_name`, string)
- **Supply note** (`supply_note`, text)
- **Tax number** (`tax_number`, string)
- **Currency** (`currency_code`, string)
- **Last cost** (`last_cost`, decimal)
- **Quality ok** (`quality_ok`, bool)

Sample rows already loaded:

- Agent Scheduler supply 1 · Greta Moreau Velvettable · Velvettable · 3150.00
- Agent Scheduler supply 2 · Luca Costa Velvettable · Velvettable · 3174.00
- Agent Scheduler supply 3 · Freya Moreau Velvettable · Velvettable · 3198.00
- Agent Scheduler supply 4 · Mateo Costa Velvettable · Velvettable · 3222.00

### Diary · Velvettable

Table `b0414_diary`.

- **Witness** (`witness_name`, string)
- **File reference** (`attachment_ref`, string)
- **Extra note** (`diary_note`, text)
- **Follow up** (`follow_up_on`, date)
- **What happened** (`entry_body`, text)
- **Severity** (`severity`, select)

Sample rows already loaded:

- Agent Scheduler diary 1 · Clara Moreau Velvettable · Velvettable · 3161.00
- Agent Scheduler diary 2 · Soren Costa Velvettable · Velvettable · 3185.00
- Agent Scheduler diary 3 · Petra Moreau Velvettable · Velvettable · 3209.00
- Agent Scheduler diary 4 · Nolan Costa Velvettable · Velvettable · 3233.00


## Roles

| Person | Email | Password | What they run |
| --- | --- | --- | --- |
| Velvettable Owner | admin@example.com | password | Every book, settings, and users |
| Elena Moreau Velvettable | manager@agent-scheduler.test | password | Money, crew, and suppliers |
| Jonas Costa Velvettable | staff@agent-scheduler.test | password | Daily records and the diary |

## A working day

1. The owner signs in and checks the dashboard counts.
2. Floor staff add a row to **Agent Scheduler**. The first sample already there is “Agent Scheduler record 1 · Elena Moreau Velvettable · Velvettable”.
3. The lead checks **Money · Velvettable** and marks what was paid.
4. Crew changes go on **Crew · Auckland**. Supplier changes go on **Suppliers · Agent Scheduler**.
5. The day closes with a line on **Diary · Velvettable**.
6. Settings is where the owner changes the logo, the New Zealand tax, or the NZD label the public site shows.

## Packages installed

These three packages are required in `composer.json` for Velvettable.

### Laravel AI Hub

[imrandevbd/laravel-ai-hub](https://packagist.org/packages/imrandevbd/laravel-ai-hub) `1.7.3`

Velvettable uses it for the desk assistant: draft a reply, summarize **Diary · Velvettable**, or turn a real estate note into a customer message in the language of New Zealand.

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

Velvettable uses it when a NZD document has to print in the script Auckland actually uses. An invoice prefix `VELV-0414`, a diary line, or a supplier note can be a PDF without losing Bengali, Arabic, Hindi, Thai, CJK, or any other script.

- Unicode and RTL, with font fallback and locale presets
- Native PDF engine, plus optional Dompdf, mPDF, TCPDF, or Browsershot
- Download, stream, save, queue, cache, and attach to mail
- Watermark, encryption, headers, footers, and page numbers
- Artisan checks for fonts and a test render

### Laravel Universal Slug

[imrandevbd/laravel-universal-slug](https://packagist.org/packages/imrandevbd/laravel-universal-slug) `dev-main`

Public URLs for Agent Scheduler stay readable in the local script. A post, a knowledge article, or a record title from **Agent Scheduler** can become a unique slug without stripping letters that are not Latin.

- Unicode-preserving, transliterated, or ASCII-only slugs
- Eloquent trait and a `#[Slug]` attribute, with numeric, random, timestamp, or date suffixes when two titles collide
- Locale scope and tenant scope so the same title can exist in two languages
- Old slugs kept for a 301 redirect
- Reserved words skipped, stopwords for several languages, and `slug:generate`, `slug:regenerate`, `slug:prune`, `slug:audit`

## What this desk can do

- Run the public site and the admin for Velvettable in Auckland
- Change every visual setting: logo, name, color, country, currency, and tax
- Add, edit, search, and delete rows on all six books
- Sign in as owner, lead, or floor, each with the password `password`
- Ask the AI hub about this real estate desk
- Print a Unicode PDF of a record in NZD
- Give blog posts and record titles a unique slug in the local language

The six books are lists with the columns above. They do not open a till, seat a table, or post a general-ledger entry by themselves. The packages add the assistant, the PDF, and the slug. The country list in Settings covers the seeded profile for New Zealand and the other countries in the office catalog, so the owner can switch currency and tax without editing code.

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

