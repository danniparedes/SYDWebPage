# SYD website (Louise design) — project record

Last updated: 2026-12-01 (Diego round items 1-5 done, spacing and tint pass, email lists to the team drafted)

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
Waiting on others (questions are in the email to the SYD team):
- Sergio: confirm the five "Why AI architecture matters" points against launch capabilities.
- Partner discovery: can SYD Bid find NEW teaming partners, or only manage existing ones? ("Build the right team" card on Home.)
- Metrics: which of the six "Measure what matters" items are available now vs planned. The status tags were removed from the page; add an Available/Planned tag per row only if the team wants it shown.
- Held numbers: "at least 25%", "50%" and any win-rate figure stay off the site until SYD has sourced results.
- Diego: approve the drafted step 1-5 descriptions under How it works. Answered 2026-12-01: the platform never submits proposals; the client's team submits (site text updated).
- Video: embed link with "Anyone with the link" access, or an mp4 to host. Until then the pop-up shows "Open the video in a new tab".
- Lawyer text for privacy and terms (brackets remain).
- SYD review of the six experts' drafted taglines, cards and example questions.
- Product captures show the old "AI Gov" logo; updated screenshots needed.
- Louise has not been told yet that Diego removed the charts and competitor references she asked for (note drafted, Daniel to send with before screenshots).
For Daniel or the site build:
- LinkedIn URLs are `#`; leadership names/titles on About are unverified (Yale Tankus, Diego Alvarez, Sergio Marin).
- Resume, Apply now, header/footer CTAs and the contact form need the real destination (mailbox or HubSpot form); mail driver is `log`. Handled when the site moves to WordPress/Elementor.
- Company address, phone, email and WhatsApp in `config/site.php` are still bracketed; social URLs empty.
- `seo.indexable` is false until launch (indexing waits for WordPress). Favicon, apple-touch-icon and `share.jpg` missing.
- Contact topic list is invented: confirm with the team.
- Skill checklist and contrast tool not run. Keyboard, overflow and tap-size checks pass on every page (2026-12-01).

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
Name, traits and quote are from SYD; taglines, cards and example questions are DRAFT until SYD confirms. 2026-12-07: Compliance Analyst (platform name Legal) and Proposal Auditor (platform name Auditor) added, human job titles like the rest (Product menu now 8; "8 Digital Experts stronger" line). Their copy is DRAFT; portraits supplied by Daniel 2026-12-07. Remaining platform roles (Seeker, Researcher, Analyst, Strategist, Financial) were not added: Daniel chose Auditor and Legal only.
The first six experts in config/experts.php have portraits (AI-generated, 900 x 681 webp); SYD approval pending.

## 2026-12-01 team review round (Diego) — items A and B applied
- "Book a demo" is now "Ask us for more information" (Contact); "See how it works" links to `product#overview-video` (written overview placeholder until the video exists).
- Home order: hero, outcome boxes (More Bids / Spend Less / Win More, no numbers), Why AI architecture matters, SYD Bid, Who it's for (Go/No-Go example + teaming message), Measure what matters, outcomes photo cards, AI built for government contracting, How it works, proof, CTA.
- Dark-theme logo: Y is yellow (old white-Y file kept in assets/img/_archive/).
- Waiting on confirmation: Sergio (architecture wording), partner discovery, metric status (Available/Planned), step 1-5 copy under How it works was drafted by us.
- Held numbers: "at least 25%", "50%", win-rate figure.

## 2026-12-01 team review round (Diego) — item C (partial)
- Proof placeholders hidden (`features.proof` false). Privacy and terms pages rewritten for SYD (no admissions or newsletter text); brackets remain for SYD's lawyer. Preview routes /privacy and /terms to their own pages.
- Mobile hero buttons stack. Keyboard order, focus rings and mobile menu checked on Home.
- Contact form validates; delivery needs `mail.to`/`from` in config/site.local.php (log driver until then). Video link points to SYD SharePoint (confirm public access). Roster count is 6. Indexing waits for the WordPress move.

## 2026-12-01 Diego round, items 1-5 and polish
- Naming rule: SYD = company and technology; SYD Bid = the product (renamed from Defensible BID on 2026-12-04). Applied to Product, About, Careers, page titles and descriptions, footer tagline, `config/site.php` description and expert page descriptions.
- Human control wording ("human control over all decisions and steps") on Product, About, the AI CEO page cards and Home step 5; repeated lines trimmed.
- Product capability panels use the six real experts (eyebrow "Digital Expert · <name>" and matching portrait). Two repeat by design: Capture Analyst (Bid qualification, Capture strategy) and Pricing & Contracts Specialist (Legal & risk, Pricing). Daniel approved.
- Spacing: all `main > section` use the same vertical padding (4.5rem mobile, 6rem tablet, 8rem desktop via `--section-padding-block`); `.band--tight`, hero and cta-band follow it. Do not add per-section padding overrides.
- Tint rhythm: every even plain section gets a faint tint plus hairlines (end of `css/syd.css`). Sections with their own background are excluded: `.hero`, `.photo-band`, `.job-band`, `.cta-band`, `.statement-band`, `.roles-band`. Add new photo sections to that exclusion list.
- Careers: statement text enlarged with network background; Open roles has the grid background; icon-list icons 30% larger; "Back to" links 44px tap height.
- Closing CTA band uses one background image (the duplicate `::after` image was removed). Footer has a darker tint in both themes. Go/No-Go card no longer overflows on mobile. The yellow left border on the teaming callout card was removed.

## 2026-12-06 Diego round (items 1-5; item 6 is Sergio's)
- Outcome tiles: one external industry benchmark each (83% missed opportunities, up to 84 hours per RFP, 72% vs 48% win rate), all from Deltek's 2026 Clarity study; labeled "Industry benchmark" with a note that they are not SYD results. Sources are in PHP comments in `pages/index.php` (not sent to the browser) and in the project doc "2026-12-06_SYD Benchmark Sources". Never show the source on the site (Diego).
- How It Works headline already matches the approved line.
- Careers: online application form at `careers#apply` (résumé PDF/DOC/DOCX up to 5 MB, required) posting to `php/handlers/careers.php`; `forms.careers` in `config/site.php`. CRM link comes with WordPress; if not feasible SYD creates a recruitment mailbox (set `forms.careers.to`). Ai-engineer "Apply Now" opens the form.
- Contact form: eight approved inquiry types (Product Information, Sales and Pricing, Strategic Partnerships, Investor Relations, Technical Support, Careers, General Inquiries, Early Access and Pilot Programs). The chosen type leads the email subject. CRM routing comes with WordPress.
- Contact details: email `info@sydtechgroup.com` (company email and `mail.to`; SYD still has to create the mailbox). Address and phone are Diego's personal ones, NOT yet supplied: the footer hides them until real values are in `config/site.php`. WhatsApp is off: `partials/chat-bubble.php` prints nothing while `features.chatBubble` is false or the number is a placeholder.
- Privacy and terms: scope is the corporate website only. Anything for SYD Bid, customer data or AI processing stays pending legal review and is not added there. Retention period, CRM, hosting/email providers, applicable law and the date are still brackets for SYD's lawyer.
- Overview video pop-up: do it in WordPress (Diego).
- Open with Sergio: five architecture claims, new teaming partners, which of six metrics are available at launch, six Digital Experts' copy.

## Sync workflow (current)
Edit in `/home/claude/syd-site`, check with Playwright, rebuild the preview (`build_preview.py`), copy changed files into the `Version N` folder of the GitHub repo `danniparedes/SYDWebPage` (branch `main`, also refresh the repo-root `index.html`), push, then republish the "SYD Site Preview" artifact (private). Latest folder: `Version 18`. Tag pushes get 403, so versions are folders, not tags. Never delete files; archive instead.
