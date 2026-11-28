<?php
/* PRODUCT — SYD Product page, rebuilt from the Product desktop/tablet/mobile PDFs (2026-11-27).
   Capability tabs: all panels show without JavaScript; js/main.js (initCapabilityTabs) shows one at a time.
   Figures: every number is [NUMBER NEEDED — source required] until a verified source exists. */
require_once dirname(__DIR__) . '/php/bootstrap.php';
$page = [
    'id'          => 'product',
    'title'       => 'AI Bid and Proposal Software',
    'description' => 'SYD brings specialized government contracting expertise into opportunity discovery, bid qualification, capture strategy and proposal development.',
];
require SITE_ROOT . '/partials/head.php';
?>
<body>

<?php require SITE_ROOT . '/partials/header.php'; ?>

  <main id="main">

    <!-- Hero product (video) — navy hero: promise, demo button, product capture with play button -->
    <section class="section section--hero-product section--hero-plain section--dark" id="hero" aria-labelledby="hero-title">
      <div class="column hero-product">
        <div class="hero-product__text stack">
          <p class="eyebrow">AI bid and proposal software</p>
          <h1 id="hero-title">Pursue better-fit contracts. Build more competitive bids.</h1>
          <p class="lead">SYD brings specialized government contracting expertise into opportunity discovery, bid qualification, capture strategy, and proposal development.</p>
          <p class="hero-product__actions">
            <a class="btn btn--primary" href="<?= e(url('contact')) ?>">Book a demo</a>
          </p>
        </div>
        <div class="hero-product__visual">
          <figure class="capture">
            <img class="capture__img" src="<?= e(asset('assets/img/product-capture-mission-control.webp')) ?>"
                 alt="SYD product screen: mission control view with six Digital Experts" width="1195" height="671">
            <!-- TODO: product overview video (file or link pending); the play button links to it -->
            <a class="play-button" href="#overview-video" aria-label="Watch product overview"><svg class="icon icon--large" aria-hidden="true"><use href="<?= e(asset('assets/icons/sprite.svg')) ?>#icon-play"></use></svg></a>
          </figure>
          <p class="hero-product__caption"><a href="#overview-video">Watch product overview</a></p>
        </div>
      </div>
    </section>

    <!-- Feature list with panel (cobalt) — the SYD bid advantage: four benefits beside the Company DNA panel -->
    <section class="section section--advantage" id="advantage" aria-labelledby="advantage-title">
      <div class="column advantage">
        <div class="stack">
          <p class="eyebrow eyebrow--bar">The SYD bid advantage</p>
          <h2 id="advantage-title">Intelligence built around your business.</h2>
          <p>Bring past performance, capabilities, pricing, and approved company knowledge into bid decisions.</p>
          <ul class="icon-list">
            <li><span class="icon-list__icon"><svg class="icon icon--small" aria-hidden="true"><use href="<?= e(asset('assets/icons/sprite.svg')) ?>#icon-target"></use></svg></span><div><h3 class="icon-list__title">Better-fit opportunities</h3><p>Find contracts aligned with your capabilities and qualifications.</p></div></li>
            <li><span class="icon-list__icon"><svg class="icon icon--small" aria-hidden="true"><use href="<?= e(asset('assets/icons/sprite.svg')) ?>#icon-database"></use></svg></span><div><h3 class="icon-list__title">Smarter bid investment</h3><p>Identify gaps before committing time and resources.</p></div></li>
            <li><span class="icon-list__icon"><svg class="icon icon--small" aria-hidden="true"><use href="<?= e(asset('assets/icons/sprite.svg')) ?>#icon-trend"></use></svg></span><div><h3 class="icon-list__title">Stronger competitive positioning</h3><p>Build strategy around the strengths your team can demonstrate.</p></div></li>
            <li><span class="icon-list__icon"><svg class="icon icon--small" aria-hidden="true"><use href="<?= e(asset('assets/icons/sprite.svg')) ?>#icon-layers"></use></svg></span><div><h3 class="icon-list__title">Growing business intelligence</h3><p>Keep approved knowledge available for future pursuits.</p></div></li>
          </ul>
        </div>
        <div class="dna-panel">
          <h3 class="dna-panel__title">Company DNA</h3>
          <ul class="dna-panel__list">
            <li><svg class="icon icon--small" aria-hidden="true"><use href="<?= e(asset('assets/icons/sprite.svg')) ?>#icon-history"></use></svg><span>Past performance</span></li>
            <li><svg class="icon icon--small" aria-hidden="true"><use href="<?= e(asset('assets/icons/sprite.svg')) ?>#icon-receipt"></use></svg><span>Pricing and cost models</span></li>
            <li><svg class="icon icon--small" aria-hidden="true"><use href="<?= e(asset('assets/icons/sprite.svg')) ?>#icon-person-card"></use></svg><span>Human capital</span></li>
            <li><svg class="icon icon--small" aria-hidden="true"><use href="<?= e(asset('assets/icons/sprite.svg')) ?>#icon-cpu"></use></svg><span>Intellectual property and capabilities</span></li>
            <li><svg class="icon icon--small" aria-hidden="true"><use href="<?= e(asset('assets/icons/sprite.svg')) ?>#icon-document"></use></svg><span>Historical bids</span></li>
          </ul>
        </div>
      </div>
    </section>

    <!-- Capability tabs — seven capabilities: list of tabs on the left, product capture and Digital Expert card on the right -->
    <section class="section section--capabilities" id="capabilities" aria-labelledby="capabilities-title">
      <div class="column stack">
        <header class="section-head">
          <p class="eyebrow">Platform capabilities</p>
          <h2 id="capabilities-title">Expand your bid and proposal capabilities</h2>
          <p>Digital Experts support research, strategy, risk, pricing, and proposal development within one workflow.</p>
        </header>
        <div class="cap-tabs" data-js="cap-tabs">
          <div class="cap-tabs__list" role="tablist" aria-label="Platform capabilities" aria-orientation="vertical">
            <button class="cap-tabs__tab" type="button" role="tab" id="tab-opportunity-discovery" aria-controls="panel-opportunity-discovery" aria-selected="true" data-js="cap-tab"><svg class="icon icon--small" aria-hidden="true"><use href="<?= e(asset('assets/icons/sprite.svg')) ?>#icon-search"></use></svg><span>Opportunity Discovery</span></button>
            <button class="cap-tabs__tab" type="button" role="tab" id="tab-bid-qualification" aria-controls="panel-bid-qualification" aria-selected="false" data-js="cap-tab"><svg class="icon icon--small" aria-hidden="true"><use href="<?= e(asset('assets/icons/sprite.svg')) ?>#icon-check-circle"></use></svg><span>Bid Qualification</span></button>
            <button class="cap-tabs__tab" type="button" role="tab" id="tab-rfp-requirements" aria-controls="panel-rfp-requirements" aria-selected="false" data-js="cap-tab"><svg class="icon icon--small" aria-hidden="true"><use href="<?= e(asset('assets/icons/sprite.svg')) ?>#icon-clipboard"></use></svg><span>RFP &amp; Requirements Analysis</span></button>
            <button class="cap-tabs__tab" type="button" role="tab" id="tab-capture-strategy" aria-controls="panel-capture-strategy" aria-selected="false" data-js="cap-tab"><svg class="icon icon--small" aria-hidden="true"><use href="<?= e(asset('assets/icons/sprite.svg')) ?>#icon-trend"></use></svg><span>Capture Strategy</span></button>
            <button class="cap-tabs__tab" type="button" role="tab" id="tab-legal-risk" aria-controls="panel-legal-risk" aria-selected="false" data-js="cap-tab"><svg class="icon icon--small" aria-hidden="true"><use href="<?= e(asset('assets/icons/sprite.svg')) ?>#icon-scale"></use></svg><span>Legal &amp; Risk</span></button>
            <button class="cap-tabs__tab" type="button" role="tab" id="tab-financial-pricing" aria-controls="panel-financial-pricing" aria-selected="false" data-js="cap-tab"><svg class="icon icon--small" aria-hidden="true"><use href="<?= e(asset('assets/icons/sprite.svg')) ?>#icon-calculator"></use></svg><span>Financial &amp; Pricing</span></button>
            <button class="cap-tabs__tab" type="button" role="tab" id="tab-proposal-development" aria-controls="panel-proposal-development" aria-selected="false" data-js="cap-tab"><svg class="icon icon--small" aria-hidden="true"><use href="<?= e(asset('assets/icons/sprite.svg')) ?>#icon-edit"></use></svg><span>Proposal Development</span></button>
          </div>
          <div class="cap-tabs__panels">
            <div class="cap-tabs__panel" role="tabpanel" id="panel-opportunity-discovery" aria-labelledby="tab-opportunity-discovery" data-js="cap-panel">
              <figure class="capture capture--dark">
                <img class="capture__img" src="<?= e(asset('assets/img/product-capture-strategic-command.webp')) ?>" alt="SYD product screen: strategic command dashboard with pipeline value and project timeline" width="1195" height="671" loading="lazy">
              </figure>
              <div class="expert-card">
                <div class="expert-card__body stack">
                  <p class="eyebrow">Digital Experts · Seeker &amp; Market Researcher</p>
                  <h3>Find opportunities that fit your business.</h3>
                  <p>Discover government contracts matched to your company’s capabilities, past performance, qualifications and target markets.</p>
                  <ul class="list-plain"><li>Company DNA matching to SAM.gov opportunities</li><li>NAICS and set-aside filtering</li><li>Opportunity fit scoring</li><li>Opportunity monitoring</li></ul>
                </div>
                <span class="expert-card__portrait" aria-hidden="true"><svg class="icon icon--large" aria-hidden="true"><use href="<?= e(asset('assets/icons/sprite.svg')) ?>#icon-person-card"></use></svg></span>
              </div>
            </div>
            <div class="cap-tabs__panel" role="tabpanel" id="panel-bid-qualification" aria-labelledby="tab-bid-qualification" data-js="cap-panel">
              <figure class="capture capture--dark">
                <img class="capture__img" src="<?= e(asset('assets/img/product-capture-strategic-command.webp')) ?>" alt="SYD product screen: strategic command dashboard with pipeline value and project timeline" width="1195" height="671" loading="lazy">
              </figure>
              <div class="expert-card">
                <div class="expert-card__body stack">
                  <p class="eyebrow">Digital Experts · Market Researcher &amp; Analyst</p>
                  <h3>Know which bids are worth pursuing.</h3>
                  <p>Evaluate opportunities against your company’s capabilities, eligibility and readiness before committing valuable bid and proposal resources.</p>
                  <ul class="list-plain"><li>Bid readiness scoring</li><li>Contractor eligibility and qualification gaps</li><li>Go/No-Go assessment</li><li>Probability of Win (Pwin)</li></ul>
                </div>
                <span class="expert-card__portrait" aria-hidden="true"><svg class="icon icon--large" aria-hidden="true"><use href="<?= e(asset('assets/icons/sprite.svg')) ?>#icon-person-card"></use></svg></span>
              </div>
            </div>
            <div class="cap-tabs__panel" role="tabpanel" id="panel-rfp-requirements" aria-labelledby="tab-rfp-requirements" data-js="cap-panel">
              <figure class="capture capture--dark">
                <img class="capture__img" src="<?= e(asset('assets/img/product-capture-mission-control.webp')) ?>" alt="SYD product screen: mission control view with six Digital Experts" width="1195" height="671" loading="lazy">
              </figure>
              <div class="expert-card">
                <div class="expert-card__body stack">
                  <p class="eyebrow">Digital Expert · Analyst</p>
                  <h3>Understand complex requirements in less time.</h3>
                  <p>Break down lengthy solicitations into actionable requirements, identify response gaps and connect requirements to supporting evidence.</p>
                  <ul class="list-plain"><li>Solicitation summaries</li><li>Requirements and compliance matrices</li><li>Source references and evidence mapping</li><li>Ambiguity and contradiction detection</li></ul>
                </div>
                <span class="expert-card__portrait" aria-hidden="true"><svg class="icon icon--large" aria-hidden="true"><use href="<?= e(asset('assets/icons/sprite.svg')) ?>#icon-person-card"></use></svg></span>
              </div>
            </div>
            <div class="cap-tabs__panel" role="tabpanel" id="panel-capture-strategy" aria-labelledby="tab-capture-strategy" data-js="cap-panel">
              <figure class="capture capture--dark">
                <img class="capture__img" src="<?= e(asset('assets/img/product-capture-mission-control.webp')) ?>" alt="SYD product screen: mission control view with six Digital Experts" width="1195" height="671" loading="lazy">
              </figure>
              <div class="expert-card">
                <div class="expert-card__body stack">
                  <p class="eyebrow">Digital Expert · Performance Strategist</p>
                  <h3>Build a more competitive bid strategy.</h3>
                  <p>Evaluate your competitive position, identify differentiators and develop persuasive win themes aligned with solicitation requirements and company strengths.</p>
                  <ul class="list-plain"><li>Competitor and incumbent analysis</li><li>SWOT analysis</li><li>Win theme development</li><li>Competitive positioning and differentiation</li></ul>
                </div>
                <span class="expert-card__portrait" aria-hidden="true"><svg class="icon icon--large" aria-hidden="true"><use href="<?= e(asset('assets/icons/sprite.svg')) ?>#icon-person-card"></use></svg></span>
              </div>
            </div>
            <div class="cap-tabs__panel" role="tabpanel" id="panel-legal-risk" aria-labelledby="tab-legal-risk" data-js="cap-panel">
              <figure class="capture capture--dark">
                <img class="capture__img" src="<?= e(asset('assets/img/product-capture-audit-center.webp')) ?>" alt="SYD product screen: audit center with an empty approval queue" width="1195" height="671" loading="lazy">
              </figure>
              <div class="expert-card">
                <div class="expert-card__body stack">
                  <p class="eyebrow">Digital Expert · Legal Expert</p>
                  <h3>Identify contractual and regulatory risks earlier.</h3>
                  <p>Review solicitation terms, contractual obligations and regulatory requirements to surface potential risks and inform mitigation strategies.</p>
                  <ul class="list-plain"><li>Contract clause and regulatory analysis</li><li>Risk identification and mitigation strategies</li><li>Clarification questions</li><li>Required documentation identification</li></ul>
                </div>
                <span class="expert-card__portrait" aria-hidden="true"><svg class="icon icon--large" aria-hidden="true"><use href="<?= e(asset('assets/icons/sprite.svg')) ?>#icon-person-card"></use></svg></span>
              </div>
            </div>
            <div class="cap-tabs__panel" role="tabpanel" id="panel-financial-pricing" aria-labelledby="tab-financial-pricing" data-js="cap-panel">
              <figure class="capture capture--dark">
                <img class="capture__img" src="<?= e(asset('assets/img/product-capture-strategic-command.webp')) ?>" alt="SYD product screen: strategic command dashboard with pipeline value and project timeline" width="1195" height="671" loading="lazy">
              </figure>
              <div class="expert-card">
                <div class="expert-card__body stack">
                  <p class="eyebrow">Digital Expert · Financial and Pricing Expert</p>
                  <h3>Balance competitive pricing with profitability.</h3>
                  <p>Develop pricing strategies informed by company cost models, solicitation requirements and market intelligence to support commercially sound bids.</p>
                  <ul class="list-plain"><li>Cost breakdowns and margin analysis</li><li>Pricing scenarios and contingencies</li><li>Price-to-win analysis</li><li>Deterministic financial calculations</li></ul>
                </div>
                <span class="expert-card__portrait" aria-hidden="true"><svg class="icon icon--large" aria-hidden="true"><use href="<?= e(asset('assets/icons/sprite.svg')) ?>#icon-person-card"></use></svg></span>
              </div>
            </div>
            <div class="cap-tabs__panel" role="tabpanel" id="panel-proposal-development" aria-labelledby="tab-proposal-development" data-js="cap-panel">
              <figure class="capture capture--dark">
                <img class="capture__img" src="<?= e(asset('assets/img/product-capture-mission-control.webp')) ?>" alt="SYD product screen: mission control view with six Digital Experts" width="1195" height="671" loading="lazy">
              </figure>
              <div class="expert-card">
                <div class="expert-card__body stack">
                  <p class="eyebrow">Digital Expert · Writer and Proposal Architect</p>
                  <h3>Develop stronger proposals with less manual effort.</h3>
                  <p>Bring approved requirements, capture strategy, supporting evidence and pricing into a structured proposal aligned with the solicitation and your company’s voice.</p>
                  <ul class="list-plain"><li>Solicitation-aligned proposal generation</li><li>Evidence-backed proposal content</li><li>Company branding and writing style</li><li>Editable Microsoft Word export</li></ul>
                </div>
                <span class="expert-card__portrait" aria-hidden="true"><svg class="icon icon--large" aria-hidden="true"><use href="<?= e(asset('assets/icons/sprite.svg')) ?>#icon-person-card"></use></svg></span>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- Interactive AI + Meet the Digital Expert — tint band: two product captures, then the AI CEO teaser -->
    <section class="section section--interactive" id="interactive-ai" aria-labelledby="interactive-title">
      <div class="column stack">
        <header class="section-head">
          <p class="eyebrow">Interactive AI</p>
          <h2 id="interactive-title">Specialized expertise at your fingertips.</h2>
        </header>
        <div class="split">
          <div class="capture-stack">
            <figure class="capture capture--dark">
              <img class="capture__img" src="<?= e(asset('assets/img/product-capture-mission-control.webp')) ?>"
                   alt="SYD product screen: mission control view with six Digital Experts" width="1195" height="671" loading="lazy">
            </figure>
            <figure class="capture capture--dark capture-stack__inset">
              <img class="capture__img" src="<?= e(asset('assets/img/product-capture-audit-center.webp')) ?>"
                   alt="SYD product screen: audit center" width="1195" height="675" loading="lazy">
            </figure>
          </div>
          <div class="stack">
            <h3>Work directly with Digital Experts</h3>
            <p>Ask questions, discuss findings, and refine your approach throughout the bid and proposal process.</p>
            <p>Experts build on relevant findings from other stages so your team can review the work and decide how to proceed.</p>
          </div>
        </div>
        <div class="expert-teaser">
          <img class="expert-teaser__img" src="<?= e(asset('assets/img/product-ai-ceo-portrait.webp')) ?>"
               alt="Portrait of the AI CEO Digital Expert" width="900" height="681" loading="lazy">
          <div class="stack">
            <p class="eyebrow">Digital Expert</p>
            <h3>Meet the AI CEO</h3>
            <p>Get to know the Digital Expert who helps you see the whole bid pipeline.</p>
          </div>
          <a class="btn btn--primary btn--small" href="<?= e(url('ai-ceo')) ?>">View AI CEO profile <svg class="icon icon--small" aria-hidden="true"><use href="<?= e(asset('assets/icons/sprite.svg')) ?>#icon-arrow-right"></use></svg></a>
        </div>
      </div>
    </section>

    <!-- Issue cards + safeguards — verification: five issue cards (middle one highlighted), then three safeguards -->
    <section class="section section--verification" id="verification" aria-labelledby="verification-title">
      <div class="column stack">
        <header class="section-head">
          <p class="eyebrow">Verification and accountability</p>
          <h2 id="verification-title">Identify critical bid issues before submission</h2>
          <p>Trace requirements and proposed claims to evidence, then review gaps before sign-off.</p>
        </header>
        <ul class="grid grid--5 issue-grid">
          <li class="card card--lime-soft">
            <h3>Missing solicitation requirements</h3>
            <p>Identify requirements the proposal still needs to address.</p>
            <p class="card__link">Check coverage</p>
          </li>
          <li class="card card--lime-soft">
            <h3>Unsupported proposal statements</h3>
            <p>Flag claims without supporting company evidence.</p>
            <p class="card__link">Check evidence</p>
          </li>
          <li class="card card--lime-soft card--lime">
            <h3>Conflicting source information</h3>
            <p>Spot contradictions across solicitation, company, and proposal content.</p>
            <p class="card__link">Check consistency</p>
          </li>
          <li class="card card--lime-soft">
            <h3>Pricing discrepancies</h3>
            <p>Review inconsistencies in calculations, assumptions, and commitments.</p>
            <p class="card__link">Review pricing</p>
          </li>
          <li class="card card--lime-soft">
            <h3>Company policy conflicts</h3>
            <p>Check proposed commitments against approved company policies.</p>
            <p class="card__link">Review alignment</p>
          </li>
        </ul>
        <ul class="grid grid--3 safeguards">
          <li class="safeguard">
            <span class="icon-badge"><svg class="icon icon--small" aria-hidden="true"><use href="<?= e(asset('assets/icons/sprite.svg')) ?>#icon-shield-check"></use></svg></span>
            <h3>Separate AI review</h3>
            <p>Add a verification pass before finalizing the proposal.</p>
          </li>
          <li class="safeguard">
            <span class="icon-badge"><svg class="icon icon--small" aria-hidden="true"><use href="<?= e(asset('assets/icons/sprite.svg')) ?>#icon-user-check"></use></svg></span>
            <h3>Human approval</h3>
            <p>Keep approvals and corrections with the people who own the decision.</p>
          </li>
          <li class="safeguard">
            <span class="icon-badge"><svg class="icon icon--small" aria-hidden="true"><use href="<?= e(asset('assets/icons/sprite.svg')) ?>#icon-history"></use></svg></span>
            <h3>Documented audit trail</h3>
            <p>Keep a record of findings, approvals, and overrides.</p>
          </li>
        </ul>
      </div>
    </section>

    <!-- Security on image — dark architectural photo with four cards (second one dark) -->
    <section class="section section--security section--dark" id="security" aria-labelledby="security-title">
      <div class="column stack">
        <header class="section-head">
          <p class="eyebrow">Security and data privacy</p>
          <h2 id="security-title">Keep sensitive bid work under your control</h2>
          <p>Review how SYD handles proprietary information, uses supporting evidence, and structures the commercial model.</p>
        </header>
        <ul class="grid grid--4">
          <li class="card card--white">
            <span class="icon-badge"><svg class="icon icon--small" aria-hidden="true"><use href="<?= e(asset('assets/icons/sprite.svg')) ?>#icon-lock"></use></svg></span>
            <h3>Data protection</h3>
            <p>Review how proprietary information is handled in the client environment.</p>
          </li>
          <li class="card card--white card--navy">
            <span class="icon-badge"><svg class="icon icon--small" aria-hidden="true"><use href="<?= e(asset('assets/icons/sprite.svg')) ?>#icon-link"></use></svg></span>
            <h3>Evidence-backed outputs</h3>
            <p>Review the sources behind AI-generated material before it goes into a bid.</p>
          </li>
          <li class="card card--white">
            <span class="icon-badge"><svg class="icon icon--small" aria-hidden="true"><use href="<?= e(asset('assets/icons/sprite.svg')) ?>#icon-cpu"></use></svg></span>
            <h3>Proprietary AI</h3>
            <p>See how SYD’s AI environment supports company-specific bid workflows.</p>
          </li>
          <li class="card card--white">
            <span class="icon-badge"><svg class="icon icon--small" aria-hidden="true"><use href="<?= e(asset('assets/icons/sprite.svg')) ?>#icon-receipt"></use></svg></span>
            <h3>AI cost model</h3>
            <p>Review how pricing works as your team expands its use.</p>
          </li>
        </ul>
      </div>
    </section>

    <!-- Proposal output — white band: copy on the left, product capture with small inset and a figure note -->
    <section class="section section--output" id="proposal-output" aria-labelledby="output-title">
      <div class="column split">
        <div class="stack">
          <p class="eyebrow">Proposal output</p>
          <h2 id="output-title">Accelerate proposal development. Increase bid capacity.</h2>
          <p>Bring requirements, capture strategy, evidence, and pricing together in a structured proposal aligned with the solicitation and your company’s voice.</p>
          <p>Review, refine, and download your proposal for final preparation.</p>
        </div>
        <div class="capture-stack">
          <figure class="capture capture--dark">
            <img class="capture__img" src="<?= e(asset('assets/img/product-capture-mission-control.webp')) ?>"
                 alt="SYD product screen: mission control view with six Digital Experts" width="1195" height="671" loading="lazy">
          </figure>
          <figure class="capture capture--dark capture-stack__inset">
            <img class="capture__img" src="<?= e(asset('assets/img/product-capture-strategic-command.webp')) ?>"
                 alt="SYD product screen: strategic command dashboard" width="1195" height="671" loading="lazy">
          </figure>
          <p class="figure-note">[NUMBER NEEDED — source required]</p>
        </div>
      </div>
    </section>

    <!-- Closing call to action — same band as Home -->
    <section class="section section--cta section--cta-closing section--cta-left section--dark" id="contact" aria-labelledby="cta-title">
      <div class="column cta-closing">
        <div class="stack">
          <h2 id="cta-title">Pursue the right bids. Make every bid hour count.</h2>
          <p>See how SYD brings company knowledge, specialized AI, and proposal verification into your government contracting process.</p>
        </div>
        <p><a class="btn btn--primary" href="<?= e(url('contact')) ?>">Book a demo</a></p>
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
