# Growth

Who CryptoZing is for, what we tell them, where they search, and which channels we test. Public copy follows this doc and [`CONTENT_PROMISES.md`](CONTENT_PROMISES.md).

## 1. Audience

Independent sellers who bill in dollars and want Bitcoin paid straight to their own wallet.

Lead with the hosted open beta. CryptoZing is built for self-hosting, but nobody is known to run their own copy yet; early self-hosters are pioneers, and their feedback is welcome.

## 2. Positioning

### 2.1 Value statement

Invoice in dollars. Get paid in Bitcoin, straight to your own wallet.

### 2.2 Supporting claims

Each claim cites its [`CONTENT_PROMISES.md`](CONTENT_PROMISES.md) entries.

1. Your client sees a dollar amount; the Bitcoin amount updates to the current rate each time they open the invoice. (Major 4; Minor 3, 10)
2. Payments go straight to your wallet. CryptoZing only watches; it never holds your Bitcoin or your keys. (Minor 12, 17)
3. Each invoice gets its own Bitcoin address and QR code. (Minor 8, 9, 11)
4. You see when a payment arrives and when it confirms, without checking a block explorer. (Minor 5, 13)
5. Open source: anyone can read the code. (Minor 7)

### 2.3 Left out of claims

1. Fees: say "free during beta" only, never "no fees" (Major 1–2).
2. Lightning: not offered (Major 3).
3. How payments are matched when the same wallet is used elsewhere: don't imply it.
4. Manual payments (cash, check, wire): add a CONTENT_PROMISES entry before public copy uses them.

### 2.4 How CryptoZing differs

Competitor claims come from search result titles. Check each site before public copy uses one.

| Kind | Examples | Difference |
|---|---|---|
| Free invoice generators | oio.app, bitgill.com, cryptoinvoice.dev, payrequest.io | They make the invoice or payment link; CryptoZing also watches for the payment and marks it paid. |
| Custodial processors and big platforms | bitpay.com, coinbase.com, opennode.com, paypal.com, stripe.com | They take the payment first and pass it on; with CryptoZing it lands in your wallet. |
| Self-hosted | BTCPay Server | Use it hosted with nothing to run, or host your own copy without a full Bitcoin node. |
| Non-custodial gateways | blockonomics.co, aurpay.net, nakopay.com | They sell checkout for websites; CryptoZing sends invoices. Clients pay in Bitcoin, or by cash, check, or wire that you record. |
| Payroll and earn-crypto | bitwage.com, riseworks.io, cash.app | They pay you from an employer or task; CryptoZing bills your own clients. |
| Reviews, lists, and guides | alternativeto.net, g2.com, saashub.com, sourceforge.net | Not competitors: places to be listed or cited (§5). |

### 2.5 What an invoice recipient needs to see

1. Who it's from: the sender's name, branding, and contact email.
2. What it's for: invoice number, dates, and line items.
3. The amount in dollars, with the exact Bitcoin amount and the rate it used.
4. One address and QR code, and the exact amount to send.
5. The payment's status on the same link after paying: seen, then confirmed.
6. A reminder to check with the sender, using contact details they already have, before paying an invoice they didn't expect.

## 3. Search map

Learn: wants to understand. Compare: choosing between tools. Act: wants to do it now.

### 3.1 Groups

| # | Group | Intent | Lead term | Other terms |
|---|---|---|---|---|
| 1 | Make a Bitcoin invoice | act | bitcoin invoice | bitcoin invoice generator, crypto invoice generator, crypto invoice generator free, send crypto invoice |
| 2 | Invoice templates | act | bitcoin invoice template | crypto invoice template, bitcoin receipt template |
| 3 | Payment links | act | bitcoin payment link | create bitcoin payment link |
| 4 | Accept Bitcoin as a business | act | accept bitcoin payments | accept bitcoin payments for my business, how to accept bitcoin payments, accept crypto payments online, accept bitcoin small business |
| 5 | Invoice a client in Bitcoin | learn | how to invoice in bitcoin | how to invoice clients in crypto, client wants to pay in crypto, how to get paid in bitcoin as a freelancer, invoice in crypto |
| 6 | Receive Bitcoin | learn | how to receive bitcoin payment | how to receive crypto payments |
| 7 | What a Bitcoin invoice is | learn | what is a bitcoin invoice | — |
| 8 | Lightning invoices | learn | bitcoin lightning payment invoice | what is lightning invoice |
| 9 | Pending and confirmations | learn | bitcoin pending transaction | bitcoin pending, bitcoin transaction pending for hours, sent bitcoin but not received, what is a bitcoin confirmation, how many confirmations for bitcoin, bitcoin confirmation time |
| 10 | Custodial vs non-custodial | learn | non custodial crypto payments | — |
| 11 | Watch-only wallets | learn | xpub monitor balance | — |
| 12 | Checking an invoice is real | learn | bitcoin invoice scam | bitcoin invoice from paypal |
| 13 | Taxes on Bitcoin income | learn | getting paid in bitcoin taxes | — |
| 14 | Earning Bitcoin | act | get paid in bitcoin | get paid in crypto |
| 15 | Crypto invoicing tools | compare | crypto invoicing software | crypto invoice platform |
| 16 | BTCPay Server alternatives | compare | btcpay server alternative | — |
| 17 | Bitcoin payment processors | compare | bitcoin payment processor | — |
| 18 | Non-custodial gateways | compare | non custodial crypto payment gateway | — |
| 19 | Blockonomics | compare | blockonomics | — |
| 20 | Coinbase Commerce replacements | compare | coinbase commerce | — |
| 21 | PayPal alternatives | compare | paypal alternative for freelancers | — |

### 3.2 Destinations

Page type is what ranks for the lead term. Each destination serves one group. Paths are under cryptozing.app.

| # | Page type | Destination | Call to action |
|---|---|---|---|
| 1 | tool | `/` | Create account |
| 2 | tool | gap | — |
| 3 | tool | gap | — |
| 4 | guide | `/learn/accepting-bitcoin-payments-freelancer-small-business/` | Create account |
| 5 | guide | `/learn/how-to-invoice-someone-in-bitcoin/` | Create account |
| 6 | guide | `/learn/how-to-receive-bitcoin/` | Read next: How to Invoice Someone in Bitcoin |
| 7 | guide | `/learn/what-is-a-bitcoin-invoice/` | Read next: How to Invoice Someone in Bitcoin |
| 8 | guide | `/learn/on-chain-vs-lightning/` | Read next: How to Invoice Someone in Bitcoin |
| 9 | guide | `/learn/bitcoin-pending-vs-confirmed-payments/` | Read next: How to Invoice Someone in Bitcoin |
| 10 | guide | `/learn/custodial-vs-noncustodial-bitcoin-payments/` | Create account |
| 11 | tool | gap | — |
| 12 | guide | gap | — |
| 13 | guide | gap | — |
| 14 | guide | not ours: jobs and earn-money searches | — |
| 15 | comparison | gap | — |
| 16 | comparison | `/learn/btcpay-server-alternatives/` | Create account |
| 17 | comparison | gap | — |
| 18 | tool | gap | — |
| 19 | tool | not ours: brand search | — |
| 20 | guide | gap | — |
| 21 | comparison | gap | — |

Pages for sellers ready to act get "Create account". Pages that mostly draw wallet users and learners point to the invoicing guide first.

### 3.3 Gaps, ranked

| Rank | Group | Page to make |
|---|---|---|
| 1 | 20 Coinbase Commerce replacements | migration guide for merchants after the shutdown |
| 2 | 12 Checking an invoice is real | general guide to checking a Bitcoin invoice before paying ([#236](https://github.com/n8bar/CryptoZing/issues/236)) |
| 3 | 15 Crypto invoicing tools | neutral comparison of invoicing tools |
| 4 | 2 Invoice templates | Bitcoin invoice template page |
| 5 | 11 Watch-only wallets | page on watching an xpub's payments with CryptoZing |
| 6 | 17 Bitcoin payment processors | comparison of processors, custodial and not |
| 7 | 3 Payment links | not now: CryptoZing doesn't make bare payment links |
| 8 | 21 PayPal alternatives | not now: most searchers want dollars |
| 9 | 13 Taxes on Bitcoin income | not now: tax advice is outside the product |
| 10 | 18 Non-custodial gateways | not now: they sell website checkout |

## 4. Identity

1. Name: **CryptoZing**: one word, capital C and Z.
2. Handle: `cryptozing` where it's free; `cryptozingapp` where it's taken. On Bluesky, use the domain handle `cryptozing.app`.
3. Tagline: "Invoice in dollars. Get paid in Bitcoin, straight to your own wallet."
4. Description, 140 characters to fit every bio: "Send invoices in dollars that clients pay in Bitcoin, straight to your own wallet. CryptoZing tracks each payment and never holds your keys."

## 5. Channel experiments

Running an experiment needs the owner's go-ahead. Search runs as SEO work, so it isn't ranked here. Also weighed and not picked: AI assistants, GitHub, Nostr, YouTube, and direct outreach.

### 5.1 Measures

1. Visit: an Umami visit that lands on a URL carrying the experiment's tag.
2. Sign-up: a new account during the experiment, leaving out our own and test accounts.
3. Active account: a new account that connects a wallet and sends an invoice within 30 days.

Umami counts visits only. Sign-ups and active accounts come from prod counts for the experiment's dates.

### 5.2 Ranked experiments

Nate owns each experiment; Claude drafts each listing, answer, or post.

1. Tool directories and curated lists (AlternativeTo, G2, SaaSHub, SourceForge)
   1. Time cap: 3 hours.
   2. Cost cap: $0, free listings only.
   3. After 8 weeks: keep going if listings sent 20 visits or 1 sign-up. Drop any listing under 5 visits.
   4. Tagged link: `https://cryptozing.app/?utm_source=<site>&utm_medium=directory&utm_campaign=m23-directories`
2. Bitcoin forum answers (r/freelance, r/Bitcoin, Bitcoin Stack Exchange, Stacker News)
   1. Time cap: 30 minutes a week for 6 weeks.
   2. Cost cap: 1,000 sats in Stacker News fees.
   3. After 6 weeks: keep going if answers sent 20 visits or 1 sign-up. Stop at once if a community calls it promotion.
   4. Tagged link: `https://cryptozing.app/learn/how-to-invoice-someone-in-bitcoin/?utm_source=<community>&utm_medium=forum&utm_campaign=m23-forums`
3. Show HN, after the home page update in [M23.3](strategies/23.3_SEO_STRATEGY_AND_REMEDIATION.md)
   1. Time cap: 4 hours, plus launch day.
   2. Cost cap: $0.
   3. After 7 days: try Product Hunt next if it sent 100 visits or 3 sign-ups.
   4. Tagged link: `https://cryptozing.app/?utm_source=hackernews&utm_medium=launch&utm_campaign=m23-show-hn`
