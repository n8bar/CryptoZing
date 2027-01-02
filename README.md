# CryptoZing

**Invoice Bitcoin today - track payments on-chain.**

CryptoZing is a Bitcoin invoicing app built for people who want clear USD-denominated invoices, straightforward Bitcoin payment flows, and reliable on-chain payment tracking.

Create an invoice in USD, present a live BTC quote and QR code your client can trust, assign a unique payment address, and let CryptoZing watch the chain for payment activity from send to settle. No manual checking. No guesswork. Just clean invoices, an easy payment path, and real on-chain signals.

Website: <https://cryptozing.app/>


## Why CryptoZing?

CryptoZing is built around a simple idea:

**Bitcoin invoicing should feel clear, modern, and dependable.**

That means:

- **USD-first quoting** so invoices stay familiar and readable
- **Live BTC pricing** so clients see a current quote
- **Unique invoice addresses** so payments are easier to attribute
- **On-chain tracking** so status updates reflect actual payment activity
- **Client-friendly delivery** with public links, QR codes, and receipts

## Core features

### Invoice Bitcoin with clarity
- Create invoices in USD
- Store a BTC snapshot alongside the invoice
- Show a BIP21 payment URI and scannable QR code
- Auto-generate invoice numbers
- Add due dates, notes, and branding overrides

### Track payments on-chain
- Assign a unique Bitcoin address to each invoice
- Watch invoice addresses for incoming payments
- Detect partial payments
- Track sats received, confirmations, and payment history
- Update invoice status automatically as payment activity arrives

### Make it easy for clients to pay
- Share public invoice links
- Rotate or disable public links at any time
- Support expiration windows for shared links
- Send invoice emails
- Track delivery and receipt flows when invoices are paid

### Stay in control
- Connect a wallet account public key
- Validate wallet keys before saving
- Keep payment tracking tied to your own wallet lineage
- Review deliveries, alerts, and payment corrections inside the app

## Product highlights

- **Wallet-ready** - account public key support with on-chain watching
- **Client-friendly** - public links, QR payments, and receipts
- **Accurate** - USD-first quoting with partial payment awareness
- **On-chain aware** - payment visibility from send to settle
- **Delivery-ready** - email sends with status logging
- **Built to self-host** - we don't know of anyone running their own copy yet; if you try, you're a pioneer, and we'd love to hear how it goes

## How it works

1. Connect a wallet account public key
2. Create a client
3. Create an invoice in USD
4. CryptoZing derives a unique payment address for that invoice
5. Share the invoice using email or a public link
6. The client pays by scanning the QR code or using the Bitcoin URI
7. CryptoZing watches the chain, records payment activity, and updates invoice state

## Built for practical Bitcoin invoicing

CryptoZing is not trying to be a wallet.

It is an invoicing layer that helps you:

- quote cleanly
- collect cleanly
- verify cleanly
- communicate cleanly

The goal is a smoother path between **invoice created** and **invoice settled**.

## Stack

- **Laravel 13**
- **PHP 8.3+**
- **MySQL 8**
- **Blade + Alpine.js + Tailwind CSS**
- **Vite**
- **Laravel Sail / Docker Compose**
- **bitcoinjs-lib / bip32 / tiny-secp256k1**
- **simple-qrcode**

## Quick start

### Clone the repo

```bash
git clone https://github.com/n8bar/CryptoZing.git
cd CryptoZing
```

### Copy your environment file

```bash
cp .env.example .env
```

### Bootstrap dependencies

```bash
composer install
```

Run this once to install vendor dependencies and make `./vendor/bin/sail` available. After that, use Sail for Composer, npm, and Artisan commands in this repo.

### Start the app with Sail

```bash
./vendor/bin/sail up -d
```

### Install frontend dependencies with Sail

```bash
./vendor/bin/sail npm install
```

### Generate the app key and run migrations

```bash
./vendor/bin/sail artisan key:generate
./vendor/bin/sail artisan migrate
```

### Build frontend assets

```bash
./vendor/bin/sail npm run build
```

Then open the app in your browser.

## Development

### Run the dev stack

```bash
./vendor/bin/sail npm run dev
```

### Run tests

```bash
./vendor/bin/sail artisan test
```

### Run the payment watcher

```bash
./vendor/bin/sail artisan wallet:watch-payments
```

## Wallet setup notes

CryptoZing expects an **account-level public key** for invoice receiving.

Important:

- Do **not** paste a seed phrase
- Prefer a **dedicated receiving account**
- CryptoZing derives invoice addresses from that account key
- Reusing the same account elsewhere can make payment attribution less reliable

## Email and sharing

CryptoZing supports queued email delivery for invoice sends, receipts, owner notices, and client alerts.

Public invoice links are tokenized and can be:

- enabled
- disabled
- rotated
- set to expire

## Project structure

```text
app/         Application code
config/      Laravel configuration
database/    Migrations and seeders
docs/        Product, ops, and milestone docs
public/      Public web root
resources/   Blade views and frontend assets
routes/      Web routes
tests/       Feature and unit tests
docker/      Container setup
```

## Documentation & Specs

- Plan: [`docs/PLAN.md`](docs/PLAN.md)
- Product spec: [`docs/PRODUCT_SPEC.md`](docs/PRODUCT_SPEC.md)
- Backlog: [`docs/BACKLOG.md`](docs/BACKLOG.md)
- Growth: [`docs/GROWTH.md`](docs/GROWTH.md)
- SEO guardrails: [`docs/SEO_GUARDRAILS.md`](docs/SEO_GUARDRAILS.md)
- Changelog: [`docs/CHANGELOG.log`](docs/CHANGELOG.log)
- Quick start: [`docs/ops/get-live/QUICK_START.md`](docs/ops/get-live/QUICK_START.md)
- Self-host guide: [`docs/ops/get-live/README.md`](docs/ops/get-live/README.md)
- Running a server & halt procedure: [`docs/ops/RUNNING_THE_SERVER.md`](docs/ops/RUNNING_THE_SERVER.md)
- Upcoming draft: [`docs/milestones/23_OPEN_BETA_PRODUCT_GROWTH.md`](docs/milestones/23_OPEN_BETA_PRODUCT_GROWTH.md) (M23; growth and later product selection). Closed: [`docs/milestones/x22_LINE_ITEMS_DEVELOPER_API.md`](docs/milestones/x22_LINE_ITEMS_DEVELOPER_API.md) (M22), [`docs/milestones/x21_OB_DEPLOYMENT.md`](docs/milestones/x21_OB_DEPLOYMENT.md) (M21)
- M23 phase strategies (drafts): [Discovery baseline and surface audit](docs/strategies/x23.1_DISCOVERY_BASELINE_SURFACE_AUDIT.md), [Audience, positioning, and channels](docs/strategies/x23.2_AUDIENCE_POSITIONING_CHANNELS.md), [SEO strategy and remediation](docs/strategies/23.3_SEO_STRATEGY_AND_REMEDIATION.md), [Recurring practice and handoff](docs/strategies/23.4_RECURRING_PRACTICE_HANDOFF.md), [Backlog selection and specs](docs/strategies/23.5_BACKLOG_SELECTION_SPECS.md), [Dev build and verification](docs/strategies/23.6_DEV_BUILD_AND_VERIFICATION.md), [Production rollout](docs/strategies/23.7_PRODUCTION_ROLLOUT.md)
- M21 phase strategies: [Prepare the in-place release](docs/strategies/x21.1_PRE_DEPLOY_VERIFICATION.md), [Switch to the apex and open beta](docs/strategies/x21.2_DEPLOY_AND_CUTOVER.md), [Verify the public result and sign off](docs/strategies/x21.3_ROLLOUT_VERIFICATION_SIGNOFF.md)
- Retrospective milestone history: [MS1](docs/milestones/x1_OWNERSHIP_ACCESS.md), [MS2](docs/milestones/x2_INVOICE_UX_FOUNDATIONS.md), [MS3](docs/milestones/x3_TEST_HARDENING.md), [MS4](docs/milestones/x4_RATE_CURRENCY_CORRECTNESS.md), [MS5](docs/milestones/x5_WALLET_ONBOARDING_DERIVED_ADDRESSES.md), [MS6](docs/milestones/x6_BLOCKCHAIN_PAYMENT_DETECTION.md), [MS7](docs/milestones/x7_PARTIAL_PAYMENTS_OUTSTANDING_SUMMARIES.md), [MS8](docs/milestones/x8_INVOICE_DELIVERY_AUTO_RECEIPTS.md), [MS9](docs/milestones/x9_PRINT_PUBLIC_POLISH.md), [MS10](docs/milestones/x10_USER_SETTINGS.md), [MS11](docs/milestones/x11_OBSERVABILITY_SAFETY.md), [MS12](docs/milestones/x12_PAYMENT_ADDRESS_ACCURACY.md)
- Onboarding Part 1 spec: [`docs/specs/ONBOARD_SPEC.md`](docs/specs/ONBOARD_SPEC.md)
- Post-payment onboarding spec: [`docs/specs/POST_PAYMENT_ONBOARDING.md`](docs/specs/POST_PAYMENT_ONBOARDING.md)
- Notifications spec: [`docs/specs/NOTIFICATIONS.md`](docs/specs/NOTIFICATIONS.md)
- Payment corrections spec: [`docs/specs/PAYMENT_CORRECTIONS.md`](docs/specs/PAYMENT_CORRECTIONS.md)
- Partial payments spec: [`docs/specs/PARTIAL_PAYMENTS+CONFIRMATIONS.md`](docs/specs/PARTIAL_PAYMENTS+CONFIRMATIONS.md)
- Partial payments audit & test plan: [`docs/qa/AUDIT_PARTIAL_PAYMENTS+CONFIRMATIONS.md`](docs/qa/AUDIT_PARTIAL_PAYMENTS+CONFIRMATIONS.md)
- Donations spec: [`docs/specs/DONATIONS.md`](docs/specs/DONATIONS.md)
- Line items spec: [`docs/specs/LINE_ITEMS.md`](docs/specs/LINE_ITEMS.md)
- Developer API spec: [`docs/specs/DEVELOPER_API.md`](docs/specs/DEVELOPER_API.md)
- API reference: [`docs/API.md`](docs/API.md)

For coding conventions, workflow expectations, and environment reminders, see [`AGENTS.md`](AGENTS.md).

## Who this is for

CryptoZing is for freelancers, builders, merchants, and Bitcoin-friendly operators who want a better way to send invoices and track payments without handing the whole flow to a custodial processor.

## Philosophy

CryptoZing aims to be:

- **clear for senders**
- **easy for clients**
- **grounded in real on-chain activity**
- **simple to self-host**

Invoice Bitcoin today. Track payments on-chain.

Remember: Not your keys, not your coins

## License

MIT
