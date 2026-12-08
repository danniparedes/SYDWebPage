<?php
/* INDEX — SYD Home page, rebuilt from the team's new Home layouts (PC, tablet, mobile; 2026-11-30).
   Header, footer, menu and chat bubble come from partials/ and config/site.php.
   Copy and section order follow Louise's Canva wireframe (2026-11-30): above the fold, relevance and problem, value,
   differentiation, how it works, proof, call to action.
   Team review 2026-12-01 (Diego): SYD technology first, then SYD Bid; outcome boxes carry no numbers until SYD has its own results;
   "Why bids go wrong" replaced by "Measure what matters". Any number shown needs a source first, else [NUMBER NEEDED — source required].
   Items waiting on product confirmation are marked CONFIRM in comments. */
require_once dirname(__DIR__) . '/php/bootstrap.php';
$page = [
    'id'          => 'index',
    'title'       => 'SYD — AI-Powered Government Contracting Software',
    'description' => 'SYD technology powers SYD Bid, specialized government contracting AI that streamlines opportunity discovery, bid qualification, capture strategy and proposal development.',
];
require SITE_ROOT . '/partials/head.php';
?>
<body>

<?php require SITE_ROOT . '/partials/header.php'; ?>

  <main id="main">

    <!-- 01 Above the fold — hero with product screen and three callouts, stat band, then the AI architecture message -->
    <section class="section hero hero--home" id="hero" aria-labelledby="hero-title">
      <!-- Background loop: muted and decorative. The poster image shows while it loads and for visitors who prefer reduced motion. -->
      <video class="hero__video" autoplay muted loop playsinline preload="auto" aria-hidden="true" tabindex="-1"
             poster="<?= e(asset('assets/img/home-hero-background.webp')) ?>">
        <source src="<?= e(asset('assets/video/home-hero-background.mp4')) ?>" type="video/mp4">
      </video>
      <div class="column">
        <div class="hero__text">
          <p class="eyebrow">AI-powered government contracting software</p>
          <h1 id="hero-title">Find the right opportunities.<br> <span class="hero__soft-break">Bid smarter.</span> Win more contracts.</h1>
          <p class="lead">SYD delivers specialized government contracting AI to streamline opportunity discovery, bid qualification, capture strategy and proposal development.</p>
          <p class="hero__actions">
            <a class="btn btn--primary" href="<?= e(url('contact')) ?>">Ask us for more information</a>
            <a class="btn btn--outline" href="<?= e(url('product#overview-video')) ?>">See how it works</a>
          </p>
        </div>
        <div class="hero__visual">
          <!-- Callouts: the three promises sit over the product screen's edges (copy lives lower on the page) -->
          <div class="hero__stage">
            <figure class="capture">
              <img class="capture__img" src="<?= e(asset('assets/img/product-capture-strategic-command.webp')) ?>"
                   alt="SYD product screen: strategic command dashboard with pipeline indicators"
                   width="1195" height="671">
            </figure>
            <ul class="callouts" aria-label="What SYD does for your team">
              <li class="callout callout--a">Qualify bids before you commit</li>
              <li class="callout callout--b">Expand bid and proposal capabilities</li>
              <li class="callout callout--c">Protect your business. Reduce bid risk.</li>
            </ul>
          </div>
          <p class="hero__notes"><span>Bid Fit · Ready for review</span><span>Evidence Linked · Requirements and sources</span></p>
        </div>
      </div>
    </section>

    <!-- Outcome boxes — More Bids, Spend Less, Win More. Each carries ONE external industry benchmark (Diego, 2026-12-06), labeled as an
         industry benchmark and never as a SYD result. Sources are kept here in PHP comments (not sent to the browser) and in the project doc
         "SYD Benchmark Sources"; they are not shown on the site. Re-check each source before launch and at each Clarity release.
         Still held until SYD has its own results: "Increase your bids by at least 25%", "Reduce proposal costs by 50%", any SYD win-rate figure. -->
    <?php
    /* BENCHMARK SOURCES (internal, checked 2026-12-06 by opening each page)
       More Bids : "Eighty-three percent of contractors missed opportunities in 2025 because they discovered them too late"
                   Deltek, 2026 Clarity Government Contracting Study (917 contractors), article dated 2026-07-15
                   https://www.deltek.com/resources/articles/deltek-govcon-clarity-2026-aerospace-and-defense-contracting/
                   Note: the same page says "up from 50% the previous year", while Deltek's DoD page gives 50% in 2024 for a different measure
                   (5+ missed opportunities). Do not quote any year-over-year change.
       Spend Less: "A single RFP response can take up to 84 hours to prepare."  Deltek, article dated 2026-07-15
                   https://www.deltek.com/resources/articles/deltek-govcon-clarity-2026-pricing-and-estimating/
                   Note: "up to", so the site says "can take up to". Not an average.
       Win More  : "72% vs. 48%, Top Performer Win Rate vs. Industry Average"  Deltek, same article as Spend Less
                   Note: survey self-reported; Deltek defines top performers as the top 10% of self-reported new-bid win rates in its 2025 study
                   (https://www.deltek.com/company/news/deltek-unveils-16th-annual-clarity-government-contracting-study/); 2026 definition not confirmed.
       All three come from Deltek's own Clarity study, a vendor-run survey. Treat them as industry benchmarks, not independent audits. */
    ?>
    <section class="section band--tight" id="results" aria-label="What SYD helps you achieve">
      <div class="column stack">
        <!-- Image tiles: photo fills the card, a dark gradient keeps the white text readable on any image (and in both themes) -->
        <ul class="outcome-tiles">
          <li class="outcome-col">
            <div class="outcome-tile">
              <img src="<?= e(asset('assets/img/home-outcome-more-bids.webp')) ?>" alt="" width="900" height="1196" loading="lazy">
              <div class="outcome-tile__body">
                <p class="outcome-tile__label">More Bids</p>
                <p class="outcome-tile__line">Increase bid capacity with your existing team.</p>
              </div>
            </div>
            <article class="stat">
              <p class="stat__label">Industry benchmark</p>
              <p class="stat__big">83%<span> of contractors missed opportunities in 2025 because they found them too late</span></p>
              <!-- 100 blocks = 100% of contractors; 83 lit. -->
              <div class="viz viz--grid" role="img" aria-label="83 of every 100 contractors missed opportunities because they found them too late">
                <?php for ($block = 1; $block <= 100; $block++): ?><i class="<?= $block <= 83 ? 'is-on' : '' ?>"></i><?php endfor; ?>
              </div>
              <p class="viz__caption">Each block is 1% of contractors.</p>
            </article>
          </li>
          <li class="outcome-col">
            <div class="outcome-tile">
              <img src="<?= e(asset('assets/img/home-outcome-win-more.webp')) ?>" alt="" width="900" height="1196" loading="lazy">
              <div class="outcome-tile__body">
                <p class="outcome-tile__label">Spend Less</p>
                <p class="outcome-tile__line">Reduce the cost of preparing proposals.</p>
              </div>
            </div>
            <article class="stat">
              <p class="stat__label">Industry benchmark</p>
              <p class="stat__big">Up to 84<span> hours to prepare a single RFP response</span></p>
              <!-- 84 blocks = 84 hours, one block per hour. "Up to": a maximum, not an average. -->
              <div class="viz viz--hours viz--hours-84" role="img" aria-label="Up to 84 hours, shown as 84 one-hour blocks">
                <?php for ($hour = 1; $hour <= 84; $hour++): ?><i class="is-on"></i><?php endfor; ?>
              </div>
              <p class="viz__caption">Each block is one hour.</p>
            </article>
          </li>
          <li class="outcome-col">
            <div class="outcome-tile">
              <img src="<?= e(asset('assets/img/home-outcome-spend-less.webp')) ?>" alt="" width="900" height="1196" loading="lazy">
              <div class="outcome-tile__body">
                <p class="outcome-tile__label">Win More</p>
                <p class="outcome-tile__line">Improve your chances with better-qualified pursuits and stronger proposals.</p>
              </div>
            </div>
            <article class="stat">
              <p class="stat__label">Industry benchmark</p>
              <p class="stat__big">72%<span> win rate reported by top performers</span></p>
              <!-- Bar widths are the real figures on one 0–100% scale. -->
              <div class="viz viz--bars" role="img" aria-label="Industry average win rate: 48%. Top performers: 72%">
              <div class="bar"><span class="bar__name">Industry average</span><span class="bar__track"><b class="bar__fill" style="--w: 48%"></b></span><span class="bar__value">48%</span></div>
              <div class="bar bar--hi"><span class="bar__name">Top performers</span><span class="bar__track"><b class="bar__fill" style="--w: 72%"></b></span><span class="bar__value">72%</span></div>
              </div>
              <p class="viz__caption">Bar length is the win rate on a 0–100% scale.</p>
            </article>
          </li>
        </ul>
        <!-- Benchmark infographic under each tile (same column). Figures: Deltek, see source comment above.
             The graphics only draw the sourced numbers. Block grids: one block per percent or per hour. -->
        <p class="outcome-note">Benchmarks come from published industry research. They describe the market, not results achieved with SYD Bid.</p>
      </div>
    </section>

    <!-- SYD technology — why the AI architecture matters, in plain language (CONFIRM: Sergio to verify wording against launch capabilities).
         Safeguards are described, never promised as "no hallucinations". -->
    <section class="section band--tight" id="technology" aria-labelledby="technology-title">
      <div class="column feature-media">
        <img class="photo" src="<?= e(asset('assets/img/home-technology-architecture.webp')) ?>"
             alt="Two colleagues direct a glowing AI core inside a secure glass tower, with modular panels docking around it" width="1376" height="768" loading="lazy">
        <div class="stack">
          <h2 id="technology-title">Why AI architecture matters</h2>
          <p>SYD brings specialized Digital Experts together in a private environment, with independent verification, traceable work and human control throughout the process.</p>
          <ul class="points">
            <li><strong>Private company intelligence.</strong> Keep each organization’s proprietary information isolated.</li>
            <li><strong>Specialized Digital Experts.</strong> Give each function a defined role within a coordinated workflow.</li>
            <li><strong>Independent verification.</strong> Check outputs against evidence, calculations and applicable requirements, and block outputs that fail verification.</li>
            <li><strong>Traceable work.</strong> Maintain a record of sources, checks and approvals.</li>
            <li><strong>Predictable pricing.</strong> Avoid variable per-token billing.</li>
          </ul>
        </div>
      </div>
    </section>

    <!-- SYD Bid — the government contracting product built on SYD technology -->
    <section class="section band--tight" id="syd-bid" aria-labelledby="syd-bid-title">
      <div class="column split">
        <div class="stack">
          <p class="eyebrow">SYD Bid</p>
          <h2 id="syd-bid-title">The government contracting product built on SYD.</h2>
          <p class="section-head__text">Built on SYD’s proprietary AI technology, SYD Bid brings opportunity discovery, bid qualification, capture strategy and proposal development into one coordinated platform.</p>
          <ul class="cards-stack">
            <li class="card card--bar">
              <h3>Expand bid and proposal capabilities</h3>
              <p>Pursue more opportunities with your existing team, supported by AI experts in research, strategy, pricing and proposal development.</p>
            </li>
            <li class="card card--bar">
              <h3>Protect your business and reduce bid risk</h3>
              <p>Keep proprietary company data private and verify AI-generated outputs against supporting evidence.</p>
            </li>
          </ul>
          <p><a class="btn btn--blue" href="<?= e(url('product')) ?>">Explore SYD Bid</a></p>
        </div>
        <figure class="capture capture--dark">
          <img class="capture__img" src="<?= e(asset('assets/img/product-capture-audit-center.webp')) ?>"
               alt="SYD Bid product screen: audit center" width="1195" height="675" loading="lazy">
        </figure>
      </div>
    </section>

    <!-- 02 Relevance — who it is for: a Go/No-Go assessment (illustrative) and one teaming message -->
    <section class="section" id="who-its-for" aria-labelledby="audience-title">
      <div class="column stack stack--loose">
        <div class="split">
          <div class="stack">
            <p class="eyebrow">Who it’s for</p>
            <h2 id="audience-title">Every bid is an investment. Make sure it’s worth pursuing.</h2>
            <p class="section-head__text">Whether you prime or subcontract, every bid commits valuable time and resources. SYD helps you identify the opportunities worth pursuing before you commit.</p>
          </div>
          <!-- Go/No-Go example. Ratings are illustrative, not real results, and carry no numbers. -->
          <div class="gonogo card" role="group" aria-labelledby="gonogo-title">
            <div class="gonogo__head">
              <p class="label" id="gonogo-title">Go / No-Go assessment</p>
              <span class="gonogo__example">Example</span>
            </div>
            <ul class="gonogo__list">
              <li><span>Eligibility</span><span class="gonogo__meter" data-level="high"><i></i><i></i><i></i></span><span class="gonogo__word">Strong</span></li>
              <li><span>Capability fit</span><span class="gonogo__meter" data-level="high"><i></i><i></i><i></i></span><span class="gonogo__word">Strong</span></li>
              <li><span>Past performance</span><span class="gonogo__meter" data-level="mid"><i></i><i></i><i></i></span><span class="gonogo__word">Partial</span></li>
              <li><span>Team readiness</span><span class="gonogo__meter" data-level="mid"><i></i><i></i><i></i></span><span class="gonogo__word">Partial</span></li>
              <li><span>Bid investment</span><span class="gonogo__meter" data-level="low"><i></i><i></i><i></i></span><span class="gonogo__word">Review</span></li>
            </ul>
            <p class="gonogo__result"><strong>Recommendation:</strong> Go, after the open items are reviewed.</p>
            <p class="source-note">Illustrative example, not real bid data.</p>
          </div>
        </div>
        <!-- Teaming message (CONFIRM: partner-discovery capability before publishing this wording) -->
        <div class="callout-card stack">
          <h3>Build the right team for every opportunity</h3>
          <p>SYD Bid helps you manage existing teaming partners, identify potential new partners and assess which combination best fits an opportunity—all in one place.</p>
        </div>
      </div>
    </section>

    <!-- 02b Measure what matters — six metrics (CONFIRM: product to say which metrics are available now and which are planned; a status tag is added per row only if the team wants one shown) -->
    <section class="section band--tight photo-fade" id="measure" aria-labelledby="measure-title">
      <div class="column stack stack--loose">
        <header class="section-head">
          <p class="eyebrow">Bid metrics</p>
          <h2 id="measure-title">Measure what matters in every bid</h2>
          <p class="section-head__text">Understand where your team spends time and money, identify gaps earlier, and track proposal readiness.</p>
        </header>
        <ul class="rows">
          <li class="rows__item"><h3>Proposal cost</h3><div><p>Track internal effort and external spending per bid.</p></div></li>
          <li class="rows__item"><h3>Preparation time</h3><div><p>Measure time from qualification to a submission-ready proposal.</p></div></li>
          <li class="rows__item"><h3>Requirements coverage</h3><div><p>Identify missing responses and supporting evidence.</p></div></li>
          <li class="rows__item"><h3>Teaming readiness</h3><div><p>Assess partner capabilities, gaps and responsibilities.</p></div></li>
          <li class="rows__item"><h3>Submission readiness</h3><div><p>Check required forms, formats, attachments and page limits.</p></div></li>
          <li class="rows__item"><h3>Win rate</h3><div><p>Track outcomes and use lessons learned to improve future pursuits.</p></div></li>
        </ul>
      </div>
    </section>

    <!-- 03 The value — three photo cards -->
    <section class="section" id="outcomes" aria-labelledby="outcomes-title">
      <div class="column stack stack--loose">
        <header class="section-head">
          <p class="eyebrow">Better business outcomes</p>
          <h2 id="outcomes-title">Make better-informed bid decisions.</h2>
          <p class="section-head__text">Submit stronger proposals backed by evidence.</p>
        </header>
        <!-- Overlap layout: each text card sits over the lower edge of its photo; the label is the pill on the card edge. -->
        <div class="photo-cards">
          <article>
            <img src="<?= e(asset('assets/img/home-outcome-bid-economics-people.webp')) ?>"
                 alt="A man at a desk reviewing a glowing glass panel of bid costs beside rolled plans and a hard hat" width="1376" height="768" loading="lazy">
            <div class="photo-cards__card">
              <p class="label">Better bid economics</p>
              <h3>Put your bid budget where you can win.</h3>
              <p>Spend your time and money on credible opportunities, not long shots, so your team works the pursuits that fit your capabilities and capacity.</p>
            </div>
          </article>
          <article>
            <img src="<?= e(asset('assets/img/home-outcome-evidence-review-people.webp')) ?>"
                 alt="A woman reviewing a floating glass panel of source evidence over a printed plan, with one passage highlighted" width="1376" height="768" loading="lazy">
            <div class="photo-cards__card">
              <p class="label">Bid intelligence</p>
              <h3>Evidence-backed bids, with fewer surprises.</h3>
              <p>Requirements and proposal statements stay tied to source evidence, so gaps, conflicts and unsupported claims are caught before release, not at final review.</p>
            </div>
          </article>
          <article>
            <img src="<?= e(asset('assets/img/home-outcome-data-protection-people.webp')) ?>"
                 alt="A man in a data center holding a glowing shield and padlock on a glass panel" width="1376" height="768" loading="lazy">
            <div class="photo-cards__card">
              <p class="label">Data protection</p>
              <h3>Keep your knowledge protected.</h3>
              <p>Put your approved company knowledge to work across every pursuit. Retain valuable business intelligence while keeping proprietary information private.</p>
            </div>
          </article>
        </div>
      </div>
    </section>

    <!-- 04 Differentiation — five rows: name left, line and tags right -->
    <section class="section" id="difference" aria-labelledby="difference-title">
      <div class="column stack stack--loose">
        <header class="section-head">
          <p class="eyebrow">The SYD difference</p>
          <h2 id="difference-title">AI built for government contracting.</h2>
          <p class="section-head__text">Your team of Digital Experts, each trained for a specific function, works through coordinated steps to achieve your desired outcome logically and efficiently.</p>
        </header>
        <ul class="rows">
          <li class="rows__item">
            <h3>Connected digital experts</h3>
            <div>
              <p>Specialized AI roles with embedded government contracting expertise work together across the bid and proposal process.</p>
              <ul class="tags"><li>Increased bid capacity</li><li>Unified team workspace</li></ul>
            </div>
          </li>
          <li class="rows__item">
            <h3>Independent AI verification</h3>
            <div>
              <p>Automated review flags requirements gaps and unsupported claims.</p>
              <ul class="tags"><li>Pre-submission audit</li><li>Independent validation</li></ul>
            </div>
          </li>
          <li class="rows__item">
            <h3>Human sign-off</h3>
            <div>
              <p>Keep human control over all decisions and steps, from critical decisions and overrides to final approvals.</p>
              <ul class="tags"><li>Full accountability</li><li>Human-in-the-loop</li></ul>
            </div>
          </li>
          <li class="rows__item">
            <h3>Predictable pricing</h3>
            <div>
              <p>Fixed subscription model with zero per-token budgeting or credit tracking.</p>
              <ul class="tags"><li>No token tracking</li><li>Predictable budget</li></ul>
            </div>
          </li>
          <li class="rows__item">
            <h3>Private AI environment</h3>
            <div>
              <p>Private client enclaves ensure zero cross-client model training on proprietary data.</p>
              <ul class="tags"><li>Protected data</li><li>Zero cross-training</li></ul>
            </div>
          </li>
        </ul>
      </div>
    </section>

    <!-- 05 Product introduction — five steps beside a product screen -->
    <section class="section" id="how-it-works" aria-labelledby="process-title">
      <div class="column stack stack--loose">
        <header class="section-head">
          <p class="eyebrow">How it works</p>
          <h2 id="process-title">From finding the right opportunity to preparing your proposal for submission, one app to manage the process.</h2>
        </header>
        <!-- Tabs: reuses the capability-tabs behavior (js/main.js, data-js="cap-tabs") -->
        <div class="steps" data-js="cap-tabs">
          <div class="steps__list" role="tablist" aria-label="From opportunity to proposal" aria-orientation="vertical">
            <button class="steps__tab" type="button" role="tab" id="step-tab-1" aria-controls="step-panel-1" aria-selected="true" data-js="cap-tab">Discover</button>
            <button class="steps__tab" type="button" role="tab" id="step-tab-2" aria-controls="step-panel-2" aria-selected="false" data-js="cap-tab">Qualify</button>
            <button class="steps__tab" type="button" role="tab" id="step-tab-3" aria-controls="step-panel-3" aria-selected="false" data-js="cap-tab">Plan and Team</button>
            <button class="steps__tab" type="button" role="tab" id="step-tab-4" aria-controls="step-panel-4" aria-selected="false" data-js="cap-tab">Develop</button>
            <button class="steps__tab" type="button" role="tab" id="step-tab-5" aria-controls="step-panel-5" aria-selected="false" data-js="cap-tab">Verify and Prepare for Submission</button>
          </div>
          <div class="steps__stage">
            <div class="steps__panel" role="tabpanel" id="step-panel-1" aria-labelledby="step-tab-1" data-js="cap-panel">
              <p class="steps__count">Step 1 of 5</p>
              <p>Finds opportunities that match your company’s capabilities, past performance and target markets.</p>
            </div>
            <div class="steps__panel" role="tabpanel" id="step-panel-2" aria-labelledby="step-tab-2" data-js="cap-panel">
              <p class="steps__count">Step 2 of 5</p>
              <p>Assesses each opportunity against your company-specific capabilities and delivery capacity, so you decide which bids are worth pursuing.</p>
            </div>
            <div class="steps__panel" role="tabpanel" id="step-panel-3" aria-labelledby="step-tab-3" data-js="cap-panel">
              <p class="steps__count">Step 3 of 5</p>
              <p>Analyzes solicitation requirements, identifies gaps, develops capture strategy and helps you assess the teaming partners that best fit the opportunity.</p>
            </div>
            <div class="steps__panel" role="tabpanel" id="step-panel-4" aria-labelledby="step-tab-4" data-js="cap-panel">
              <p class="steps__count">Step 4 of 5</p>
              <p>Brings specialized AI expertise and company insight to build the technical response, staffing and pricing into a competitive proposal.</p>
            </div>
            <div class="steps__panel" role="tabpanel" id="step-panel-5" aria-labelledby="step-tab-5" data-js="cap-panel">
              <p class="steps__count">Step 5 of 5</p>
              <p>Checks proposal content against requirements and supporting evidence, then prepares it for submission. SYD Bid never submits anything: a member of your team reviews, approves and submits the final proposal.</p>
            </div>
            <figure class="capture">
              <img class="capture__img" src="<?= e(asset('assets/img/product-capture-mission-control.webp')) ?>"
                   alt="SYD product screen: mission control with expert panels" width="1195" height="671" loading="lazy">
            </figure>
          </div>
        </div>
        <!-- Ongoing benefit, not a step: company intelligence grows underneath the whole process -->
        <p class="steps__ongoing"><strong>Ongoing:</strong> Company intelligence. SYD builds and retains company knowledge from approved information, validated feedback and contract wins for continuous improvement.</p>
        <p><a class="btn btn--outline" href="<?= e(url('about')) ?>">Learn more about SYD</a></p>
      </div>
    </section>

    <!-- 06 Proof — hidden until SYD has real customers. Switch on with features.proof in config/site.php.
         Only approved, real content goes here: customer logos, testimonials, measurable results, case studies, security credentials.
         Nothing is invented. Replace each TODO with approved copy first. -->
    <?php if (!empty(config('features', [])['proof'])): ?>
    <section class="section" id="proof" aria-labelledby="proof-title">
      <div class="column stack">
        <header class="section-head section-head--center">
          <p class="eyebrow">Proof</p>
          <h2 id="proof-title">[Headline pending]</h2>
          <p class="section-head__text">Review placeholder: nothing below is real customer content yet.</p>
        </header>
        <!-- Each slot waits for approved, real content with written permission. Nothing is invented. -->
        <ul class="grid grid--3 proof-slots">
          <li class="card"><p class="label">Customer logos</p><p>[Placeholder: logo bar, pending customers]</p></li>
          <li class="card"><p class="label">Testimonials</p><p>[Placeholder: customer quote, name, role and company, pending written permission]</p></li>
          <li class="card"><p class="label">Results and case studies</p><p>[Placeholder: measurable results, each with a source]</p></li>
        </ul>
      </div>
    </section>
    <?php endif; ?>

    <!-- 07 Conversion — closing band -->
    <section class="section cta-band" id="contact" aria-labelledby="cta-title">
      <div class="column">
        <div class="stack">
          <p class="label">Find your next contract.</p>
          <h2 id="cta-title">Pursue the right contracts. Build a better bid and proposal with less work.</h2>
          <p>Make better pursuit decisions and develop more consistent, evidence-backed proposals without building a large internal bid team.</p>
          <p><a class="btn btn--primary" href="<?= e(url('contact')) ?>">Ask us for more information</a></p>
        </div>
      </div>
    </section>

  </main>

<?php
require SITE_ROOT . '/partials/footer.php';
require SITE_ROOT . '/partials/chat-bubble.php';
require SITE_ROOT . '/partials/scripts.php';
?>
</body>
</html>
