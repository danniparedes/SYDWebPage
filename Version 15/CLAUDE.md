# SYD website (Louise design) — project record

Last updated: 2026-11-30 (team layouts adopted: dark/light themes)

## What this is
Rebuild of the SYD Technology Group website. Current design: the team's layouts of 2026-11-30 (PDFs mobile, tablet, pc; each page in dark and light). Earlier design (Louise, 2026-11) is backed up and replaced. Built from the agency PHP/HTML starter (`https://github.com/danniparedes/web-starter`), using the `web-starter-agency` skill. No WordPress, no database, no build step.

## Run locally
```
php -S localhost:8765 tools/dev-router.php
```
Pages use `index.php?p=<name>`. Names: `index`, `product`, `ai-ceo`, `about`, `careers`, `ai-engineer`, `contact`.

## Structure
- `index.php` front controller; `pages/*.php` content; `partials/` head, header, footer, scripts, consent, chat-bubble.
- `config/site.php` is the single settings file (name, logo, menu, company, legal, SEO). Secrets go in `config/site.local.php` (never commit).
- `css/` load order: tokens, base, layout, components, sections. SYD look lives in `css/syd.css` (loaded last); theme colors in the SYD THEME blocks at the end of `css/tokens.css`. `css/sections.css` holds template sections only.
- `js/main.js`: one `initX()` per behavior, hooked by `data-js` attributes.
- `assets/icons/sprite.svg`: 40 line-style symbols. Use `<svg class="icon" aria-hidden="true"><use href="…sprite.svg#icon-NAME"></use></svg>`.

## Theme system
- `<html data-theme="dark|light">`. Inline script in `partials/head.php` sets it from `localStorage 'syd-theme'` (default dark) before paint. No JS = dark.
- Header toggle `data-js="theme-toggle"` (`initThemeToggle()` in `js/main.js`).
- Roles: `--color-bg/surface/text/text-muted/primary/border` plus `--t-card`, `--t-card-border`, `--t-line`, `--t-accent` (lime dark, cobalt light), `--t-header-bg`, `--t-hero-wash`, `--t-input-bg`, `--t-frame`, `--t-photo-wash`.
- Logo: `render_logo()` outputs dark (white logo) and light (`syd-logo.png`) images; CSS shows one. Footer does the same.
- Buttons: `.btn--primary` lime with navy text in both themes; `.btn--blue` cobalt.
- Shared classes in `syd.css`: `.hero` (+ page modifiers), `.cols/.col`, `.flow`, `.photo-cards`, `.rows`, `.feature-media`, `.cta-band` (+ `--knob` from tablet up, `--bar`, `--center`), `.photo-band`, `.job-band`, `.contact-card`.

## Brand tokens
- Navy `#0b192c`, panel `#102238`, cobalt `#2563eb`, lime `#eff02a`, tint `#eaf2ff`, lime-soft `#f3f7dd`, line `#426180`.
- Muted text: `#c4d4e8` on dark, `#475569` on light.
- Fonts: Montserrat (headings), Poppins (body), via Google Fonts. Approved by Daniel 2026-11-27.

## Done so far
- Home restructured to the new layout (hero capture, benefits, how it works, who it's for, outcomes, difference, technology, CTA).
- Product (hero video, Company DNA panel, 7-tab capability section, AI CEO teaser, verification, security, proposal output, CTA).
- AI CEO, About, Careers, AI Engineer.
- Header (team layout): logo, menu (Home, Products, Company [About, Careers], Contact), theme toggle, "Book a demo". No search (removed by Daniel 2026-11-30).
- Contact page: "Let's talk." plus a card form (first/last name, work email, company, topic, message). Topic options are invented: confirm.
- Footer (own design, themed; the PDFs show a simpler one): brand + tagline + "Book a demo", Product and Company columns, legal line. Address block shows only when `config/site.php` has real values (no `[bracket]` text).
- Multi-page preview artifact (hash router) rebuilt after each change.

## Open items (do not ship until resolved)
- `[NUMBER NEEDED — source required]` placeholders: one on Product, one on About (Home has none now). No unsourced figures allowed.
- Leadership names and titles on About were read from the PDF image and are unverified (Yale Tankus, Diego Alvarez, Sergio Marin). Daniel must confirm.
- LinkedIn links are `#`.
- "Watch product overview" has no video.
- "Send us your résumé", "Apply now" and every "Book a demo" go to Contact. HubSpot or inbox routing pending.
- Contact form handler: set the real inbox in `config/site.local.php` (mail driver is `log`).
- Footer and config company details still `[Street address, City, Country]`, `[Phone]`, `[Email]`; social URLs empty.
- Product captures show the old "AI Gov" logo. Needs approval.
- `seo.indexable` is false until launch. Favicon, apple-touch-icon and `share.jpg` missing.
- Skill checklist, contrast tool and keyboard pass not run. Tablet/mobile checked visually in both themes.
- Contact copy mentions "Defensible Bid" (from design): confirm product name.

## Rules
- No statistic, price or figure without a checked primary source. Use `[NUMBER NEEDED — source required]`.
- Header, footer, menu and settings are edited in `partials/` and `config/site.php`, not per page.
- Keep `'routing' => 'query'` unless the host passes the launch test.
- Private folders (`config`, `pages`, `partials`, `storage`, `php/lib`, `php/vendor`, `php/bootstrap.php`) must be refused by the server.
- Never commit `config/site.local.php` or `storage/*` (except `.htaccess`, `.gitkeep`).
- File names: `YYYY-MM-DD_Descriptive Name.ext`. Replaced files move to `_archive/`, never deleted.
- Code must stay readable by a human developer: consistent naming, comments for decisions, no dead code.

## Sync workflow
Edit in the cloud container, check with Playwright screenshots, republish the preview, then write changed files to `D:\ClaudeCowork\SYD-Louise-Site\05-Website`. Earlier builds sit in `05-Website/_archive/`.

## Copy and section order (2026-11-30)
Home, Product, About, Careers and AI Engineer copy and section order follow Louise's Canva wireframe. Layouts unchanged.
Sourced figures (checked 2026-11-30) are drawn as infographics on Home (stat band, "Why bids go wrong"); any new number needs a source, else `[NUMBER NEEDED — source required]`. Open: proof section on Home (no copy supplied, "[Headline pending]"), AI CEO teaser on Product (not in wireframe).
2026-12-01 per Louise's email: the three-title benefits row under the hero was removed (copy dropped) and its titles became callouts over the hero product screen; "Why bids go wrong" is three full-width rows. Section order otherwise unchanged. Not yet re-checked against the Canva wireframe after these edits.

## Digital Experts (2026-11-30)
All expert content lives in `config/experts.php` (name, traits, quote, tagline, 3 cards, example question, portrait). One template, `partials/expert-profile.php`, renders every `pages/ai-*.php`. The Product page tabs reads the same file. Add an expert: add an entry, copy a small `pages/ai-*.php`, add it to `build_preview.py`.
Name, traits and quote are from SYD; taglines, cards and example questions are DRAFT until SYD confirms. The six experts in config/experts.php have portraits (AI-generated, 900 x 681 webp); SYD approval pending.

## 2026-12-01 team review round (Diego) — items A and B applied
- "Book a demo" is now "Ask us for more information" (Contact); "See how it works" links to `product#overview-video` (written overview placeholder until the video exists).
- Home order: hero, outcome boxes (More Bids / Spend Less / Win More, no numbers), Why AI architecture matters, Defensible BID, Who it's for (Go/No-Go example + teaming message), Measure what matters, outcomes photo cards, AI built for government contracting, How it works, proof, CTA.
- Dark-theme logo: Y is yellow (old white-Y file kept in assets/img/_archive/).
- Waiting on confirmation: Sergio (architecture wording), partner discovery, metric status (Available/Planned), step 1-5 copy under How it works was drafted by us.
- Held numbers: "at least 25%", "50%", win-rate figure.

## 2026-12-01 team review round (Diego) — item C (partial)
- Proof placeholders hidden (`features.proof` false). Privacy and terms pages rewritten for SYD (no admissions or newsletter text); brackets remain for SYD's lawyer. Preview routes /privacy and /terms to their own pages.
- Mobile hero buttons stack. Keyboard order, focus rings and mobile menu checked on Home.
- Contact form validates; delivery needs `mail.to`/`from` in config/site.local.php (log driver until then). Video link points to SYD SharePoint (confirm public access). Roster count is 6. Indexing waits for the WordPress move.
