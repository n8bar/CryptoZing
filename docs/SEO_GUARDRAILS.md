# SEO Strategy

How CryptoZing earns a place in search results and AI answers through 2027. It covers the app's public pages (`/`, `/help`, `/terms`, `/privacy`, `/donate`) and the content site (`/learn/`). Who we're writing for and which page answers which search live in [`GROWTH.md`](GROWTH.md). The sources behind each rule are in [`research/seo-2026-2027.md`](research/seo-2026-2027.md).

## 1. Technical

1. Crawl: `robots.txt` lets every crawler in (§5.1). Pages that shouldn't be found send `noindex`: sign-in, password reset, health, donate status, invoices, and staging.
2. Canonicals: each indexable page has one URL on `https://cryptozing.app` and a canonical tag pointing to itself. `www` and `http` redirect to it.
3. Sitemap: one sitemap lists every indexable page from the app and the site, canonical URLs only. Each `lastmod` is the page's last content change, not the build date.
4. IndexNow: each publish sends only the URLs added, updated, redirected, or removed since the last publish.
   1. Unchanged URLs aren't resent.
   2. Each response is recorded.
   3. After a 429, wait for Retry-After, at least 10 minutes.
   4. Failed sends go again on the next publish.
5. Page experience: each indexable page meets the Core Web Vitals "good" marks on mobile (LCP within 2.5 s, INP under 200 ms, CLS under 0.1) and follows [`UX_GUARDRAILS.md`](UX_GUARDRAILS.md).

## 2. Content

1. Each page answers one group in the search map ([GROWTH §3](GROWTH.md#3-search-map)), and only that group.
2. Each page passes Google's people-first questions: first-hand, a named author, checked facts, no padding, and no date changes without real changes.
3. Key facts come first, stated directly, in text. Things are named the same way throughout, per [GROWTH §4](GROWTH.md#4-identity).
4. Titles and descriptions are unique to each page and use the group's lead term in plain words.
5. Each article links to its group's destination and call to action ([GROWTH §3.2](GROWTH.md#32-destinations)) with descriptive link text.
6. New pages come from the ranked gaps ([GROWTH §3.3](GROWTH.md#33-gaps-ranked)) and follow [`CONTENT_PLAN.md`](CONTENT_PLAN.md). Each claim is checked against [`CONTENT_PROMISES.md`](CONTENT_PROMISES.md).
7. AI may draft; a person checks every word before publish, including titles, descriptions, structured data, and alt text. No pages made in bulk, and none written to sway AI answers.
8. Refresh:
   1. Review each article every six months, and whenever a competitor, price, or product fact it names changes.
   2. Change the visible date and `lastmod` only for real content changes.
   3. A retired page returns 404 or 410, or redirects to its closest replacement, and goes to IndexNow.

## 3. Structured data

| Page | Types |
|---|---|
| `/` | WebSite (site name), Organization, SoftwareApplication |
| `/learn/` articles | Article, BreadcrumbList |
| `/learn/` index | BreadcrumbList |
| `/help`, `/terms`, `/privacy`, `/donate` | none |

1. Markup matches what the page shows.
2. Article carries the headline, author (with a link to the about page), publish and update dates, image, and publisher.
3. Organization carries the name, logo, URL, and each profile we hold.
4. SoftwareApplication carries no price or ratings until they are real.
5. No FAQ or HowTo markup: Google no longer shows either.
6. Each changed page passes the Rich Results Test before publish.

## 4. Trust

1. An about page says who builds CryptoZing, what it is in the [GROWTH §4](GROWTH.md#4-identity) description, how to reach us, and where the source code is.
2. Each article names its author, links to the about page, and says in one line how it was made.
3. Links are earned only through the [GROWTH §5](GROWTH.md#5-channel-experiments) experiments: listings, forum answers, and launch posts. No bought links or link swaps. Every forum answer says we build CryptoZing.
4. Every profile uses the approved name, handle, tagline, and description.

## 5. AI answers

1. Crawler access: let every crawler in, training crawlers included. Being in training data helps assistants tell CryptoZing apart from same-named sites.
   1. No `__usage_ai-training` opt-out. If one is ever added, pair it with `User-agent: Google-Extended` / `Allow: /`, or Gemini citations stop.
   2. No Bing AI training or grounding restrictions; the defaults allow both.
2. Search Console AI features setting: leave it on include.
3. No `nosnippet`, `max-snippet`, or `data-nosnippet` on indexable pages.
4. No `llms.txt`: no assistant says it reads one, and Google says it neither helps nor hurts. Revisit if a vendor announces support.

## 6. Measurement

1. Google Search Console: clicks, impressions, and position per search-map group; AI Overviews and AI Mode by page; indexing; Core Web Vitals.
2. Bing Webmaster Tools: search performance; AI Performance citations per page and the phrases behind them; crawl and IndexNow errors.
3. Umami: visits referred by chatgpt.com, perplexity.ai, claude.ai, gemini.google.com, and copilot.microsoft.com, plus tagged experiment links.
4. A fixed set of 15 to 25 questions the audience asks AI assistants. At each review, run it in ChatGPT, Perplexity, Gemini, Copilot, Claude, and Google AI Mode.
   1. Record whether each answer mentions CryptoZing.
   2. Record which cryptozing.app page it cites, if any.

## 7. AI tools

| Job | Tool | A person checks |
|---|---|---|
| Query and topic research | Claude, with Bing Keyword Research | Nate picks the terms that join the search map |
| Content audits against the people-first questions | Claude | Nate reads each gap before it becomes an issue |
| Title and description drafts | Claude | Nate approves each before publish |
| Structured data drafts | Claude | the Rich Results Test passes and the markup matches the page |
| AI answer checks | each assistant, run by Claude in Nate's browser | Nate runs the ones that need his sign-in |

No AI tool publishes. Every public change goes through Nate.

## 8. Review dates

1. 2027-02-01: confirm Bing shows no AI restrictions on the site once its new settings take effect.
2. 2027-04-01, 2027-07-01, and 2027-10-01: quarterly review.
   1. Run the question set.
   2. Read the Search Console and Bing AI reports.
   3. Check Google's, Bing's, and the assistants' guidance for changes, and update the research doc.
   4. Update this strategy where the evidence calls for it.
3. 2027-12-01: full review, and write the 2028 strategy.
