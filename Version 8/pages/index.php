<?php
/* INDEX — SYD Home page, rebuilt from the team's new Home layouts (PC, tablet, mobile; 2026-11-30).
   Header, footer, menu and chat bubble come from partials/ and config/site.php.
   Copy and section order follow Louise's Canva wireframe (2026-11-30): above the fold, relevance and problem, value,
   differentiation, how it works, proof, call to action.
   Figures: every number shown (stat band, problem cards) is sourced and checked 2026-11-30; infographics draw only those figures. Any new number needs a source first, else [NUMBER NEEDED — source required]. */
require_once dirname(__DIR__) . '/php/bootstrap.php';
$page = [
    'id'          => 'index',
    'title'       => 'AI-Powered Government Contracting Software',
    'description' => 'SYD delivers specialized government contracting AI to streamline opportunity discovery, bid qualification, capture strategy and proposal development.',
];
require SITE_ROOT . '/partials/head.php';
?>
<body>

<?php require SITE_ROOT . '/partials/header.php'; ?>

  <main id="main">

    <!-- 01 Above the fold — hero with product screen and three callouts, stat band, then the AI architecture message -->
    <section class="section hero hero--home" id="hero" aria-labelledby="hero-title">
      <div class="column">
        <div class="hero__text">
          <p class="eyebrow">AI-powered government contracting software</p>
          <h1 id="hero-title">Find the right opportunities.<br> <span class="hero__soft-break">Bid smarter.</span> Win more contracts.</h1>
          <p class="lead">SYD delivers specialized government contracting AI to streamline opportunity discovery, bid qualification, capture strategy and proposal development.</p>
          <p class="hero__actions">
            <a class="btn btn--primary" href="<?= e(url('contact')) ?>">Book a demo</a>
            <a class="btn btn--outline" href="#how-it-works">See how it works</a>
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

    <!-- Stat band — three industry benchmarks, each with a linked primary source (checked 2026-11-30).
         These are benchmarks, not SYD results: SYD's own avoided-spend, extra-RFP and turnaround figures stay unpublished until validated. -->
    <section class="section band--tight" id="results" aria-label="Industry benchmarks">
      <div class="column stack">
        <!-- Benchmark infographics. Every figure is sourced (checked 2026-11-30); the graphics only draw those figures. -->
        <div class="stat-band">
          <article class="stat">
            <p class="stat__label">Spend less</p>
            <p class="stat__big">1–3%<span> of contract value</span></p>
            <!-- 100 blocks = a contract value of 100. Block 1 is the low end of the range, blocks 2–3 the high end. -->
            <div class="viz viz--grid" role="img" aria-label="Of every 100 units of contract value, 1 to 3 go to preparing the bid">
              <?php for ($block = 1; $block <= 100; $block++): ?><i class="<?= $block === 1 ? 'is-on' : ($block <= 3 ? 'is-range' : '') ?>"></i><?php endfor; ?>
            </div>
            <p class="viz__caption">Each block is 1% of contract value.</p>
            <p>Proposal consultancy OCI’s rule of thumb for what a complex, stand-alone bid costs to prepare. Bids you can’t win are spend you can avoid.</p>
            <p class="source-note">Industry benchmark. <a href="https://ociwins.com/c51-proposal-management/cost-of-preparing-proposals/" target="_blank" rel="noopener">OCI estimate</a>, checked 2026-11-30.</p>
          </article>
          <article class="stat">
            <p class="stat__label">Bid more</p>
            <p class="stat__big">+10<span> RFPs per year</span></p>
            <!-- Bar widths are the real figures on one scale starting at zero: 166 and 176 out of 176. -->
            <div class="viz viz--bars" role="img" aria-label="Survey average: 166 RFPs per year. Teams using RFP software: 176 RFPs per year">
              <div class="bar"><span class="bar__name">Survey average</span><span class="bar__track"><b class="bar__fill" style="--w: <?= round(166 / 176 * 100, 1) ?>%"></b></span><span class="bar__value">166</span></div>
              <div class="bar bar--hi"><span class="bar__name">Teams using RFP software</span><span class="bar__track"><b class="bar__fill" style="--w: 100%"></b></span><span class="bar__value">176</span></div>
            </div>
            <p>Loopio reports that teams using RFP software submit 10 more RFPs per year than the survey average (176 vs. 166).</p>
            <p class="source-note">Industry benchmark for RFP software, not an SYD result. <a href="https://loopio.com/blog/rfp-statistics-win-rates/" target="_blank" rel="noopener">Loopio 2026 survey</a>, checked 2026-11-30.</p>
          </article>
          <article class="stat">
            <p class="stat__label">Win faster</p>
            <p class="stat__big">33<span> hours per RFP response</span></p>
            <!-- 33 blocks = 33 hours, one block per hour. -->
            <div class="viz viz--hours" role="img" aria-label="33 hours, shown as 33 one-hour blocks">
              <?php for ($hour = 1; $hour <= 33; $hour++): ?><i class="is-on"></i><?php endfor; ?>
            </div>
            <p class="viz__caption">Each block is one hour.</p>
            <p>Loopio reports the average time teams spend on a single RFP response. Faster proposal development starts from this baseline.</p>
            <p class="source-note">Industry benchmark, not an SYD result. <a href="https://loopio.com/blog/rfp-statistics-win-rates/" target="_blank" rel="noopener">Loopio 2026 survey</a>, checked 2026-11-30.</p>
          </article>
        </div>
      </div>
    </section>

    <!-- AI story — image + text: why the AI architecture matters (the point for technical readers) -->
    <section class="section band--tight" id="technology" aria-labelledby="technology-title">
      <div class="column feature-media">
        <img class="photo" src="<?= e(asset('assets/img/home-technology-architecture.webp')) ?>"
             alt="Steel and glass building structure seen from below" width="1376" height="768" loading="lazy">
        <div class="stack">
          <h2 id="technology-title">Why AI architecture matters</h2>
          <p>AI agent wrappers introduce security vulnerabilities and unverified outputs. SYD’s proprietary AI architecture delivers isolated intelligence, enhanced cryptographic certification and forensically defensible proposals that off-the-shelf AI agents simply can’t replicate.</p>
          <p><a class="btn btn--blue" href="<?= e(url('product')) ?>">Explore technology</a></p>
        </div>
      </div>
    </section>

    <!-- 02 Relevance and problem — who it is for, then why bids go wrong -->
    <section class="section" id="who-its-for" aria-labelledby="audience-title">
      <div class="column stack stack--loose">
        <div class="split">
          <div class="stack">
            <p class="eyebrow">Who it’s for</p>
            <h2 id="audience-title">Every bid is an investment. Make sure it’s worth pursuing.</h2>
            <p class="section-head__text">Whether you prime or subcontract, every bid commits valuable time and resources. SYD helps you identify the opportunities worth pursuing before you commit.</p>
          </div>
          <img class="photo" src="<?= e(asset('assets/img/home-audience-team-review.webp')) ?>"
               alt="Three colleagues reviewing printed bid documents around a table" width="1376" height="768" loading="lazy">
        </div>
        <ul class="grid grid--3">
          <li class="card">
            <span class="icon-badge"><svg class="icon icon--small" aria-hidden="true"><use href="<?= e(asset('assets/icons/sprite.svg')) ?>#icon-target"></use></svg></span>
            <h3>Prime contractors</h3>
            <p>Qualify pursuits and keep capture, technical, staffing and pricing teams aligned.</p>
          </li>
          <li class="card">
            <span class="icon-badge"><svg class="icon icon--small" aria-hidden="true"><use href="<?= e(asset('assets/icons/sprite.svg')) ?>#icon-history"></use></svg></span>
            <h3>Subcontractors</h3>
            <p>Assess fit, demonstrate past performance and support prime submissions with evidence.</p>
          </li>
          <li class="card">
            <span class="icon-badge"><svg class="icon icon--small" aria-hidden="true"><use href="<?= e(asset('assets/icons/sprite.svg')) ?>#icon-layers"></use></svg></span>
            <h3>Small and mid-sized firms</h3>
            <p>Get coordinated bid expertise without a full capture team, and reuse what your company already knows.</p>
          </li>
        </ul>
      </div>
    </section>

    <!-- 02b Problem — three costly surprises, each: the problem, then what SYD does about it -->
    <section class="section band--tight photo-fade" id="why-bids-go-wrong" aria-labelledby="problem-title">
      <div class="column stack stack--loose">
        <header class="section-head section-head--center">
          <p class="eyebrow">The problem</p>
          <h2 id="problem-title">Why bids go wrong</h2>
          <p class="section-head__text">Three costly surprises that hit after you’ve already spent the money.</p>
        </header>
        <ol class="problems">
          <li class="card problem">
            <div class="problem__graphic">
              <p class="label">Thousands spent per bid</p>
              <p class="problem__figure">$30K–$90K</p>
              <!-- Scale $0 to $90K. The lit segment runs from $30K (1% of $3M) to $90K (3% of $3M). -->
              <div class="viz viz--bars" role="img" aria-label="Estimated bid preparation cost for a $3 million contract: between $30,000 and $90,000">
                <div class="bar">
                  <span class="bar__track bar__track--range"><b class="bar__fill" style="--from: <?= round(30 / 90 * 100, 1) ?>%; --w: <?= round(60 / 90 * 100, 1) ?>%"></b></span>
                  <span class="bar__scale"><span>$0</span><span>$30K</span><span>$90K</span></span>
                </div>
              </div>
            </div>
            <div class="problem__body">
              <p>is the estimated cost to prepare a complex, stand-alone federal proposal for a $3M contract, using proposal consultancy OCI’s cost guideline (1–3% of contract value). Across industries, Loopio’s survey found teams spend 33 hours per RFP response on average.</p>
              <p class="source-note">Illustration calculated from OCI’s guideline. <a href="https://ociwins.com/c51-proposal-management/cost-of-preparing-proposals/" target="_blank" rel="noopener">OCI</a> · <a href="https://loopio.com/blog/rfp-statistics-win-rates/" target="_blank" rel="noopener">Loopio</a></p>
              <p class="problem__fix"><strong>SYD</strong> qualifies the opportunity before you commit the budget.</p>
            </div>
          </li>
          <li class="card problem">
            <div class="problem__graphic">
              <p class="label">Eligibility can cost you the bid</p>
              <p class="problem__figure">38%</p>
              <!-- Full bar = all surveyed defense contractors; the lit part is the 38% share. -->
              <div class="viz viz--bars" role="img" aria-label="38 percent of surveyed defense contractors lost work or were disqualified over a CMMC Level 2 requirement">
                <div class="bar bar--hi">
                  <span class="bar__name">Lost work or were disqualified</span>
                  <span class="bar__track"><b class="bar__fill" style="--w: 38%"></b></span>
                  <span class="bar__value">38%</span>
                </div>
              </div>
            </div>
            <div class="problem__body">
              <p>of defense contractors surveyed by Kiteworks reported losing work or being disqualified over a CMMC Level 2 requirement in the prior year.</p>
              <p class="source-note"><a href="https://www.kiteworks.com/cmmc-compliance/cmmc-2-0-dib-compliance-report/" target="_blank" rel="noopener">Kiteworks survey</a> · <a href="https://info.kiteworks.com/the-cmmc-2.0-suspension" target="_blank" rel="noopener">Survey timeframe</a></p>
              <p class="problem__fix"><strong>SYD</strong> surfaces eligibility gaps before you bid.</p>
            </div>
          </li>
          <li class="card problem">
            <div class="problem__graphic">
              <p class="label">“Ready” until review</p>
              <p class="problem__figure">29% · 96%</p>
              <!-- Two-point line chart on one 0–100% axis: the line between the dots is the gap between readiness and confidence.
               x = 20 + 4.4 * percent. Gridlines only mark the scale; no extra figures are shown. -->
              <?php $x29 = 20 + 4.4 * 29; $x96 = 20 + 4.4 * 96; ?>
              <div class="viz viz--line" role="img" aria-label="On a 0 to 100 percent scale: 29 percent had both a current SPRS submission and a FedRAMP-authorized platform; 96 percent were confident their SPRS score would hold up">
                <svg viewBox="0 0 480 120" aria-hidden="true" focusable="false">
                  <?php foreach ([0, 25, 50, 75, 100] as $tick): $x = 20 + 4.4 * $tick; ?>
                  <line class="viz__grid" x1="<?= $x ?>" y1="14" x2="<?= $x ?>" y2="74"/>
                  <text class="viz__tick" x="<?= $x ?>" y="96" text-anchor="middle"><?= $tick ?>%</text>
                  <?php endforeach; ?>
                  <line class="viz__link" x1="<?= $x29 ?>" y1="44" x2="<?= $x96 ?>" y2="44"/>
                  <circle class="viz__dot" cx="<?= $x29 ?>" cy="44" r="9"/>
                  <circle class="viz__dot viz__dot--ring" cx="<?= $x96 ?>" cy="44" r="9"/>
                </svg>
                <ul class="viz__legend">
                  <li><span class="viz__key"></span>29% had a current SPRS submission and a FedRAMP-authorized platform</li>
                  <li><span class="viz__key viz__key--ring"></span>96% were confident their SPRS score would hold up</li>
                </ul>
              </div>
            </div>
            <div class="problem__body">
              <p>29% of defense contractors surveyed by Kiteworks had both a current SPRS submission and a FedRAMP-authorized platform. 96% were confident their self-reported SPRS score would hold up under review.</p>
              <p class="source-note"><a href="https://www.kiteworks.com/cmmc-compliance/cmmc-2-0-dib-compliance-report/" target="_blank" rel="noopener">Kiteworks survey</a></p>
              <p class="problem__fix"><strong>SYD</strong> checks eligibility against your documented evidence, not assumptions.</p>
            </div>
          </li>
        </ol>
        <!-- Checked 2026-11-30 against the live pages. Kiteworks: vendor survey, n=273 organizations confirmed to do business with the DoW, fielded July 17–31, 2026. -->
        <p class="source-note">Industry survey figures, not SYD results. Kiteworks survey of 273 defense contractors (fielded July 17–31, 2026); OCI and Loopio figures as cited. All sources checked 2026-11-30.</p>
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
                 alt="A woman studying a printed spreadsheet at her desk" width="1376" height="768" loading="lazy">
            <div class="photo-cards__card">
              <p class="label">Better bid economics</p>
              <h3>Put your bid budget where you can win.</h3>
              <p>Spend your time and money on credible opportunities, not long shots, so your team works the pursuits that fit your capabilities and capacity.</p>
            </div>
          </article>
          <article>
            <img src="<?= e(asset('assets/img/home-outcome-evidence-review-people.webp')) ?>"
                 alt="A man marking up a printed proposal with a pencil" width="1376" height="768" loading="lazy">
            <div class="photo-cards__card">
              <p class="label">Bid intelligence</p>
              <h3>Evidence-backed bids, with fewer surprises.</h3>
              <p>Requirements and proposal statements stay tied to source evidence, so gaps, conflicts and unsupported claims are caught before release, not at final review.</p>
            </div>
          </article>
          <article>
            <img src="<?= e(asset('assets/img/home-outcome-data-protection-people.webp')) ?>"
                 alt="A woman working quietly at a laptop in a calm office" width="1376" height="768" loading="lazy">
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
          <p class="section-head__text">SYD applies specialized government contracting AI expertise to coordinate every stage of the bid and proposal process, reducing manual effort and improving bid decisions.</p>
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
              <p>Keep critical decisions, overrides and final approvals firmly under human control.</p>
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
          <h2 id="process-title">From opportunity to proposal. One connected process.</h2>
        </header>
        <!-- Tabs: reuses the capability-tabs behavior (js/main.js, data-js="cap-tabs") -->
        <div class="steps" data-js="cap-tabs">
          <div class="steps__list" role="tablist" aria-label="From opportunity to proposal" aria-orientation="vertical">
            <button class="steps__tab" type="button" role="tab" id="step-tab-1" aria-controls="step-panel-1" aria-selected="true" data-js="cap-tab">Discover and qualify opportunities</button>
            <button class="steps__tab" type="button" role="tab" id="step-tab-2" aria-controls="step-panel-2" aria-selected="false" data-js="cap-tab">Analyze RFP requirements and develop strategy</button>
            <button class="steps__tab" type="button" role="tab" id="step-tab-3" aria-controls="step-panel-3" aria-selected="false" data-js="cap-tab">Develop pricing and evidence-backed proposals</button>
            <button class="steps__tab" type="button" role="tab" id="step-tab-4" aria-controls="step-panel-4" aria-selected="false" data-js="cap-tab">Verify compliance and review</button>
            <button class="steps__tab" type="button" role="tab" id="step-tab-5" aria-controls="step-panel-5" aria-selected="false" data-js="cap-tab">Build company intelligence</button>
          </div>
          <div class="steps__stage">
            <div class="steps__panel" role="tabpanel" id="step-panel-1" aria-labelledby="step-tab-1" data-js="cap-panel">
              <p class="steps__count">Step 1 of 5</p>
              <p>Finds and qualifies opportunities against company-specific capabilities and delivery capacity.</p>
            </div>
            <div class="steps__panel" role="tabpanel" id="step-panel-2" aria-labelledby="step-tab-2" data-js="cap-panel">
              <p class="steps__count">Step 2 of 5</p>
              <p>Understands solicitation requirements in relation to your company DNA, while identifying gaps and developing strategy.</p>
            </div>
            <div class="steps__panel" role="tabpanel" id="step-panel-3" aria-labelledby="step-tab-3" data-js="cap-panel">
              <p class="steps__count">Step 3 of 5</p>
              <p>Brings specialized AI expertise and company insight to build strategy, technical response, staffing and pricing to construct a competitive proposal.</p>
            </div>
            <div class="steps__panel" role="tabpanel" id="step-panel-4" aria-labelledby="step-tab-4" data-js="cap-panel">
              <p class="steps__count">Step 4 of 5</p>
              <p>Checks proposal content against requirements, supporting evidence with human approval before release.</p>
            </div>
            <div class="steps__panel" role="tabpanel" id="step-panel-5" aria-labelledby="step-tab-5" data-js="cap-panel">
              <p class="steps__count">Step 5 of 5</p>
              <p>Builds and retains company knowledge from approved information, validated feedback and contract wins for continuous improvement.</p>
            </div>
            <figure class="capture">
              <img class="capture__img" src="<?= e(asset('assets/img/product-capture-mission-control.webp')) ?>"
                   alt="SYD product screen: mission control with expert panels" width="1195" height="671" loading="lazy">
            </figure>
          </div>
        </div>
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
          <p><a class="btn btn--primary" href="<?= e(url('contact')) ?>">Book a demo</a></p>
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
