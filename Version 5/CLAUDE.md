# SYD website (Louise design) — project record

Last updated: 2026-11-27

## What this is
Rebuild of the SYD Technology Group website from Louise's design (7 PDFs: desktop 1920, tablet 834, mobile 390). Built from the agency PHP/HTML starter (`https://github.com/danniparedes/web-starter`), using the `web-starter-agency` skill. No WordPress, no database, no build step.

## Run locally
```
php -S localhost:8765 tools/dev-router.php
```
Pages use `index.php?p=<name>`. Names: `index`, `product`, `ai-ceo`, `about`, `careers`, `ai-engineer`, `contact`.

## Structure
- `index.php` front controller; `pages/*.php` content; `partials/` head, header, footer, scripts, consent, chat-bubble.
- `config/site.php` is the single settings file (name, logo, menu, company, legal, SEO). Secrets go in `config/site.local.php` (never commit).
- `css/` load order: tokens, base, layout, components, sections. All SYD work is appended to `css/sections.css` in labelled blocks.
- `js/main.js`: one `initX()` per behavior, hooked by `data-js` attributes.
- `assets/icons/sprite.svg`: 40 line-style symbols. Use `<svg class="icon" aria-hidden="true"><use href="…sprite.svg#icon-NAME"></use></svg>`.

## Brand tokens
- Navy `#0b192c`, panel `#102238`, cobalt `#2563eb`, lime `#eff02a`, tint `#eaf2ff`, lime-soft `#f3f7dd`, line `#426180`.
- Muted text: `#c4d4e8` on dark, `#475569` on light.
- Fonts: Montserrat (headings), Poppins (body), via Google Fonts. Approved by Daniel 2026-11-27.

## Done so far
- Home (approved by Daniel).
- Product (hero video, Company DNA panel, 7-tab capability section, AI CEO teaser, verification, security, proposal output, CTA).
- AI CEO, About, Careers, AI Engineer.
- Header redesign: Home link replaces Search; menu = Home, Products, Company (About, Careers), Contact; "Book a demo" button; logo tagline hidden on phones.
- Contact page: one invitation text plus one form (demo or meeting).
- Footer redesign: navy band, lime top line, brand + tagline + "Book a demo", Product and Company columns, legal line. Address block shows only when `config/site.php` has real values (no `[bracket]` text).
- Multi-page preview artifact (hash router) rebuilt after each change.

## Open items (do not ship until resolved)
- `[NUMBER NEEDED — source required]` placeholders: Home stats and customer proof, one on Product, one on About. No unsourced figures allowed.
- Leadership names and titles on About were read from the PDF image and are unverified (Yale Tankus, Diego Alvarez, Sergio Marin). Daniel must confirm.
- Leader and expert portraits are placeholders; LinkedIn links are `#`.
- "Watch product overview" has no video.
- "Send us your résumé", "Apply now" and every "Book a demo" go to Contact. HubSpot or inbox routing pending.
- Contact form handler: set the real inbox in `config/site.local.php` (mail driver is `log`).
- Footer and config company details still `[Street address, City, Country]`, `[Phone]`, `[Email]`; social URLs empty.
- Product captures show the old "AI Gov" logo. Needs approval.
- `seo.indexable` is false until launch. Favicon, apple-touch-icon and `share.jpg` missing.
- Tablet (834) screenshots not reviewed. Skill checklist, contrast tool and keyboard pass not run.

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
