# Primeroom

Primeroom's School Notification is the education record: a customer, a job, a price, and the person who did the work.

![Dashboard of Primeroom](docs/screenshots/dashboard.svg)

School Notification is the education desk Primeroom runs in Sydney, Australia. The public site, the admin, the six books, the settings, and the sample rows below belong to this business. Money is stored in AUD. Tax is seeded as GST at 10%.

## Every feature in this app

- Public home, services, about, contact, blog, and knowledge base, branded for Primeroom
- Admin at `/admin` with a dashboard that counts every book in AUD
- Six books, each with its own table, create, edit, delete, and search
- Settings that change the name, legal name, tagline, logo, brand color, country, city, address, timezone, locale, currency, tax name, tax rate, phone, email, WhatsApp, service area, and invoice prefix `PRIM-0367`
- Three roles: owner, lead, and floor
- Sample rows that name Primeroom and are not the rows of another app
- Chat on the public site
- Australia profile: AUD, GST 10%, timezone Australia/Sydney, locale en_AU, address 467 George Street
- Installed packages: Laravel AI Hub, Laravel Unicode PDF, and Laravel Universal Slug

## The business this app runs

Primeroom uses School Notification to keep the day's work in Sydney: the main record, the people who pay, the money in AUD, the crew, the suppliers, and the diary. The dashboard counts the live rows in every book. Saving Settings rewrites the public header, the footer, the logo, the color, and the admin brand.

## Settings that change the business

Open **Settings** in the admin. Saving there changes the public site and the admin brand. Nothing visual is locked to the old template.

- Company name, legal name, and tagline
- Logo upload and brand color
- Country, city, address, timezone, and locale
- Currency, GST, and tax rate
- Phone, email, WhatsApp, and service area
- Invoice prefix `PRIM-0367`

This copy is seeded for Australia (AUD, GST 10%). Choose another country in Settings and the currency, tax name, timezone, and locale follow that country. The sample rows in the six books belong to Primeroom only.

## Books

### School Notification

Table `b0367_record`.

- **Learner code** (`student_code`, string)
- **Course** (`course_name`, string)
- **Session date** (`session_on`, date)
- **Present** (`present_flag`, bool)
- **Location** (`location_name`, string)
- **External reference** (`external_ref`, string)

Sample rows already loaded:

- School Notification record 1 · Elena Vogel Primeroom · Primeroom · 2213.00
- School Notification record 2 · Jonas Novak Primeroom · Primeroom · 2237.00
- School Notification record 3 · Ines Vogel Primeroom · Primeroom · 2261.00
- School Notification record 4 · Hugo Novak Primeroom · Primeroom · 2285.00

### Accounts · School Notification

Table `b0367_party`.

- **Learner** (`learner_name`, string)
- **Guardian** (`guardian_name`, string)
- **Attendance** (`attendance_pct`, int)
- **Enrolled** (`enrolled_on`, date)
- **Renewal** (`renewal_on`, date)
- **Source** (`source_name`, string)

Sample rows already loaded:

- School Notification party 1 · Greta Vogel Primeroom · Primeroom · 2224.00
- School Notification party 2 · Luca Novak Primeroom · Primeroom · 2248.00
- School Notification party 3 · Freya Vogel Primeroom · Primeroom · 2272.00
- School Notification party 4 · Mateo Novak Primeroom · Primeroom · 2296.00

### Money · Primeroom

Table `b0367_cash`.

- **Reference** (`reference_code`, string)
- **Currency** (`currency_code`, string)
- **Due** (`due_on`, date)
- **Net** (`net_amount`, decimal)
- **Method** (`method_name`, select)
- **Money state** (`money_state`, select)

Sample rows already loaded:

- School Notification cash 1 · Clara Vogel Primeroom · Primeroom · 2235.00
- School Notification cash 2 · Soren Novak Primeroom · Primeroom · 2259.00
- School Notification cash 3 · Petra Vogel Primeroom · Primeroom · 2283.00
- School Notification cash 4 · Nolan Novak Primeroom · Primeroom · 2307.00

### Crew · Sydney

Table `b0367_crew`.

- **Phone** (`phone_no`, string)
- **Review** (`review_on`, date)
- **Badge** (`badge_code`, string)
- **Emergency contact** (`emergency_name`, string)
- **Language** (`language_name`, string)
- **Hourly rate** (`hourly_rate`, decimal)

Sample rows already loaded:

- School Notification crew 1 · Elena Vogel Primeroom · Primeroom · 2246.00
- School Notification crew 2 · Jonas Novak Primeroom · Primeroom · 2270.00
- School Notification crew 3 · Ines Vogel Primeroom · Primeroom · 2294.00
- School Notification crew 4 · Hugo Novak Primeroom · Primeroom · 2318.00

### Suppliers · School Notification

Table `b0367_supply`.

- **Ships from** (`warehouse_name`, string)
- **Supply note** (`supply_note`, text)
- **Pack quantity** (`pack_qty`, int)
- **Lead days** (`lead_days`, int)
- **Preferred** (`preferred`, bool)
- **Contract until** (`contract_until`, date)

Sample rows already loaded:

- School Notification supply 1 · Greta Vogel Primeroom · Primeroom · 2257.00
- School Notification supply 2 · Luca Novak Primeroom · Primeroom · 2281.00
- School Notification supply 3 · Freya Vogel Primeroom · Primeroom · 2305.00
- School Notification supply 4 · Mateo Novak Primeroom · Primeroom · 2329.00

### Diary · Primeroom

Table `b0367_diary`.

- **Owner** (`owner_name`, string)
- **Closed** (`closed_flag`, bool)
- **What happened** (`entry_body`, text)
- **File reference** (`attachment_ref`, string)
- **Next step** (`next_step`, string)
- **Extra note** (`diary_note`, text)

Sample rows already loaded:

- School Notification diary 1 · Clara Vogel Primeroom · Primeroom · 2268.00
- School Notification diary 2 · Soren Novak Primeroom · Primeroom · 2292.00
- School Notification diary 3 · Petra Vogel Primeroom · Primeroom · 2316.00
- School Notification diary 4 · Nolan Novak Primeroom · Primeroom · 2340.00


## Roles

| Person | Email | Password | What they run |
| --- | --- | --- | --- |
| Primeroom Owner | admin@example.com | password | Every book, settings, and users |
| Elena Vogel Primeroom | manager@school-notification.test | password | Money, crew, and suppliers |
| Jonas Novak Primeroom | staff@school-notification.test | password | Daily records and the diary |

## A working day

1. The owner signs in and checks the dashboard counts.
2. Floor staff add a row to **School Notification**. The first sample already there is “School Notification record 1 · Elena Vogel Primeroom · Primeroom”.
3. The lead checks **Money · Primeroom** and marks what was paid.
4. Crew changes go on **Crew · Sydney**. Supplier changes go on **Suppliers · School Notification**.
5. The day closes with a line on **Diary · Primeroom**.
6. Settings is where the owner changes the logo, the Australia tax, or the AUD label the public site shows.

## Packages installed

These three packages are required in `composer.json` for Primeroom.

### Laravel AI Hub

[imrandevbd/laravel-ai-hub](https://packagist.org/packages/imrandevbd/laravel-ai-hub) `1.7.3`

Primeroom uses it for the desk assistant: draft a reply, summarize **Diary · Primeroom**, or turn a education note into a customer message in the language of Australia.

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

Primeroom uses it when a AUD document has to print in the script Sydney actually uses. An invoice prefix `PRIM-0367`, a diary line, or a supplier note can be a PDF without losing Bengali, Arabic, Hindi, Thai, CJK, or any other script.

- Unicode and RTL, with font fallback and locale presets
- Native PDF engine, plus optional Dompdf, mPDF, TCPDF, or Browsershot
- Download, stream, save, queue, cache, and attach to mail
- Watermark, encryption, headers, footers, and page numbers
- Artisan checks for fonts and a test render

### Laravel Universal Slug

[imrandevbd/laravel-universal-slug](https://packagist.org/packages/imrandevbd/laravel-universal-slug) `dev-main`

Public URLs for School Notification stay readable in the local script. A post, a knowledge article, or a record title from **School Notification** can become a unique slug without stripping letters that are not Latin.

- Unicode-preserving, transliterated, or ASCII-only slugs
- Eloquent trait and a `#[Slug]` attribute, with numeric, random, timestamp, or date suffixes when two titles collide
- Locale scope and tenant scope so the same title can exist in two languages
- Old slugs kept for a 301 redirect
- Reserved words skipped, stopwords for several languages, and `slug:generate`, `slug:regenerate`, `slug:prune`, `slug:audit`

## What this desk can do

- Run the public site and the admin for Primeroom in Sydney
- Change every visual setting: logo, name, color, country, currency, and tax
- Add, edit, search, and delete rows on all six books
- Sign in as owner, lead, or floor, each with the password `password`
- Ask the AI hub about this education desk
- Print a Unicode PDF of a record in AUD
- Give blog posts and record titles a unique slug in the local language

The six books are lists with the columns above. They do not open a till, seat a table, or post a general-ledger entry by themselves. The packages add the assistant, the PDF, and the slug. The country list in Settings covers the seeded profile for Australia and the other countries in the office catalog, so the owner can switch currency and tax without editing code.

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

