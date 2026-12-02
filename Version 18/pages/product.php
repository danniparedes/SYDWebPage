<?php
/* PRODUCT — SYD Product page, rebuilt from the Product desktop/tablet/mobile PDFs (2026-11-27).
   Capability tabs: all panels show without JavaScript; js/main.js (initCapabilityTabs) shows one at a time.
   Figures: no sourced numbers on this page yet; any new number needs a source first, else [NUMBER NEEDED — source required]. */
require_once dirname(__DIR__) . '/php/bootstrap.php';
$page = [
    'id'          => 'product',
    'title'       => 'Defensible BID — AI Bid and Proposal Software',
    'description' => 'Defensible BID, built on SYD, brings specialized government contracting expertise into opportunity discovery, bid qualification, capture strategy and proposal development.',
];
require SITE_ROOT . '/partials/head.php';
?>
<body>

<?php require SITE_ROOT . '/partials/header.php'; ?>

  <main id="main">

    <!-- Hero product (video) — navy hero: promise, demo button, product capture with play button -->
    <section class="section hero hero--product" id="hero" aria-labelledby="hero-title">
      <div class="column">
        <div class="hero__text">
          <p class="eyebrow">AI bid and proposal software</p>
          <h1 id="hero-title">Pursue better-fit contracts. Build more competitive bids.</h1>
          <p class="lead">Defensible BID applies specialized government contracting AI expertise across opportunity discovery, bid qualification, capture strategy and proposal development, reducing bid preparation time and improving competitiveness.</p>
          <p class="hero__actions">
            <a class="btn btn--primary" href="<?= e(url('contact')) ?>">Ask us for more information</a>
            <a class="btn btn--outline" href="#overview-video">See how it works</a>
          </p>
        </div>
        <div class="hero__visual">
          <figure class="capture">
            <img class="capture__img" src="<?= e(asset('assets/img/product-capture-mission-control.webp')) ?>"
                 alt="SYD product screen: mission control view with the Digital Experts" width="1195" height="671">
            <!-- The play button opens the overview video (SYD SharePoint; see the note in #overview-video). -->
            <a class="play-button" href="<?= e(config('video.link')) ?>" target="_blank" rel="noopener" data-js="video-open" aria-label="Watch the overview video (opens in a new tab)"><svg class="icon icon--large" aria-hidden="true"><use href="<?= e(asset('assets/icons/sprite.svg')) ?>#icon-play"></use></svg></a>
          </figure>
          <p class="hero__caption"><a href="#overview-video">See how it works</a></p>
        </div>
      </div>
    </section>

    <!-- See how it works — target of every "See how it works" link: the overview video link plus a short written overview. -->
    <section class="section band--tight" id="overview-video" aria-labelledby="overview-title">
      <div class="column stack">
        <header class="section-head section-head--center">
          <p class="eyebrow">See how it works</p>
          <h2 id="overview-title">One coordinated workflow, from opportunity to proposal.</h2>
          <p class="section-head__text">A short overview of what Defensible BID does for your team. Watch the video, or read the steps below.</p>
        </header>
        <!-- Video lives on SYD's SharePoint (Sergio's OneDrive); address in config/site.php > video. With video.embed filled in, the buttons open a pop-up player; without it they open video.link in a new tab.
             CONFIRM before launch: visitors outside SYD must be able to open it ("Anyone with the link"), or host the .mp4 on the site. -->
        <div class="overview__video">
          <a class="btn btn--primary" href="<?= e(config('video.link')) ?>" target="_blank" rel="noopener" data-js="video-open">
            <svg class="icon icon--small" aria-hidden="true"><use href="<?= e(asset('assets/icons/sprite.svg')) ?>#icon-play"></use></svg>
            Watch the overview video <span class="visually-hidden">(opens in a new tab)</span>
          </a>
        </div>
        <ol class="overview__steps">
          <li><strong>Discover</strong> opportunities that fit your business.</li>
          <li><strong>Qualify</strong> each bid before you commit.</li>
          <li><strong>Plan and Team</strong> with strategy and the right partners.</li>
          <li><strong>Develop</strong> a competitive, evidence-backed proposal.</li>
          <li><strong>Verify and Prepare for Submission</strong>, then your team approves and submits.</li>
        </ol>
        <p class="overview__benefits">Benefits: more bid capacity with your existing team, lower proposal preparation costs, and better-qualified pursuits.</p>
      </div>
    </section>

    <!-- Feature list with panel — the SYD bid advantage: four benefits beside the Company DNA panel -->
    <section class="section" id="advantage" aria-labelledby="advantage-title">
      <div class="column advantage">
        <div class="stack">
          <p class="eyebrow eyebrow--bar">The Defensible BID advantage</p>
          <h2 id="advantage-title">Intelligence built around your business.</h2>
          <p>Defensible BID applies its embedded government contracting expertise to your company’s capabilities, past performance, technical differentiators, personnel and pricing models to inform smarter bid decisions.</p>
          <ul class="icon-list">
            <li><span class="icon-list__icon"><svg class="icon icon--small" aria-hidden="true"><use href="<?= e(asset('assets/icons/sprite.svg')) ?>#icon-target"></use></svg></span><div><h3 class="icon-list__title">Better-fit opportunities</h3><p>Identify contracts aligned with your company’s strengths and qualifications.</p></div></li>
            <li><span class="icon-list__icon"><svg class="icon icon--small" aria-hidden="true"><use href="<?= e(asset('assets/icons/sprite.svg')) ?>#icon-database"></use></svg></span><div><h3 class="icon-list__title">Smarter bid investment</h3><p>Identify qualification gaps before committing valuable resources.</p></div></li>
            <li><span class="icon-list__icon"><svg class="icon icon--small" aria-hidden="true"><use href="<?= e(asset('assets/icons/sprite.svg')) ?>#icon-trend"></use></svg></span><div><h3 class="icon-list__title">Stronger competitive positioning</h3><p>Build strategies and proposals around your proven differentiators.</p></div></li>
            <li><span class="icon-list__icon"><svg class="icon icon--small" aria-hidden="true"><use href="<?= e(asset('assets/icons/sprite.svg')) ?>#icon-layers"></use></svg></span><div><h3 class="icon-list__title">Growing business intelligence</h3><p>Preserve and build on valuable company knowledge across staff changes and future pursuits.</p></div></li>
          </ul>
        </div>
        <div class="dna-panel">
          <h3 class="dna-panel__title">Company DNA</h3>
          <ul class="dna-panel__list">
            <li><svg class="icon icon--small" aria-hidden="true"><use href="<?= e(asset('assets/icons/sprite.svg')) ?>#icon-history"></use></svg><span>Past Performance</span></li>
            <li><svg class="icon icon--small" aria-hidden="true"><use href="<?= e(asset('assets/icons/sprite.svg')) ?>#icon-receipt"></use></svg><span>Pricing &amp; Cost Models</span></li>
            <li><svg class="icon icon--small" aria-hidden="true"><use href="<?= e(asset('assets/icons/sprite.svg')) ?>#icon-person-card"></use></svg><span>Human Capital</span></li>
            <li><svg class="icon icon--small" aria-hidden="true"><use href="<?= e(asset('assets/icons/sprite.svg')) ?>#icon-cpu"></use></svg><span>IP &amp; Capabilities</span></li>
            <li><svg class="icon icon--small" aria-hidden="true"><use href="<?= e(asset('assets/icons/sprite.svg')) ?>#icon-document"></use></svg><span>Historical Bids</span></li>
          </ul>
        </div>
      </div>
    </section>

    <!-- Capability tabs — seven capabilities: list of tabs on the left, product capture and Digital Expert card on the right -->
    <section class="section" id="capabilities" aria-labelledby="capabilities-title">
      <div class="column stack">
        <header class="section-head section-head--center">
          <p class="eyebrow">Platform capabilities</p>
          <h2 id="capabilities-title">Expand Your Bid &amp; Proposal Capabilities</h2>
          <p>Pursue more opportunities with your existing team, supported by AI experts in research, strategy, pricing and proposal development.</p>
          <p class="label">Your team just got 6 Digital Experts stronger!</p>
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
                  <p class="eyebrow">Digital Expert · Opportunity Scout</p>
                  <h3>Find opportunities that fit your business.</h3>
                  <p>Discover government contracts matched to your company’s capabilities, past performance, qualifications and target markets.</p>
                  <ul class="list-plain"><li>Company DNA matching to SAM.gov opportunities</li><li>NAICS and set-aside filtering</li><li>Opportunity fit scoring</li><li>Opportunity monitoring</li></ul>
                </div>
                <span class="expert-card__portrait"><img src="<?= e(asset('assets/img/product-ai-opportunity-scout-portrait.webp')) ?>" alt="Opportunity Scout, Digital Expert" width="900" height="681" loading="lazy"></span>
              </div>
            </div>
            <div class="cap-tabs__panel" role="tabpanel" id="panel-bid-qualification" aria-labelledby="tab-bid-qualification" data-js="cap-panel">
              <figure class="capture capture--dark">
                <img class="capture__img" src="<?= e(asset('assets/img/product-capture-strategic-command.webp')) ?>" alt="SYD product screen: strategic command dashboard with pipeline value and project timeline" width="1195" height="671" loading="lazy">
              </figure>
              <div class="expert-card">
                <div class="expert-card__body stack">
                  <p class="eyebrow">Digital Expert · Capture Analyst</p>
                  <h3>Know which bids are worth pursuing.</h3>
                  <p>Evaluate opportunities against your company’s capabilities, eligibility and readiness before committing valuable bid and proposal resources.</p>
                  <ul class="list-plain"><li>Bid readiness scoring</li><li>Contractor eligibility and qualification gaps</li><li>Go/No-Go assessment</li><li>Probability of Win (Pwin)</li></ul>
                </div>
                <span class="expert-card__portrait"><img src="<?= e(asset('assets/img/product-ai-capture-analyst-portrait.webp')) ?>" alt="Capture Analyst, Digital Expert" width="900" height="681" loading="lazy"></span>
              </div>
            </div>
            <div class="cap-tabs__panel" role="tabpanel" id="panel-rfp-requirements" aria-labelledby="tab-rfp-requirements" data-js="cap-panel">
              <figure class="capture capture--dark">
                <img class="capture__img" src="<?= e(asset('assets/img/product-capture-mission-control.webp')) ?>" alt="SYD product screen: mission control view with the Digital Experts" width="1195" height="671" loading="lazy">
              </figure>
              <div class="expert-card">
                <div class="expert-card__body stack">
                  <p class="eyebrow">Digital Expert · Proposal Manager</p>
                  <h3>Understand complex requirements in less time.</h3>
                  <p>Break down lengthy solicitations into actionable requirements, identify response gaps and connect requirements to supporting evidence.</p>
                  <ul class="list-plain"><li>Solicitation summaries</li><li>Requirements and compliance matrices</li><li>Source references and evidence mapping</li><li>Ambiguity and contradiction detection</li></ul>
                </div>
                <span class="expert-card__portrait"><img src="<?= e(asset('assets/img/product-ai-proposal-manager-portrait.webp')) ?>" alt="Proposal Manager, Digital Expert" width="900" height="681" loading="lazy"></span>
              </div>
            </div>
            <div class="cap-tabs__panel" role="tabpanel" id="panel-capture-strategy" aria-labelledby="tab-capture-strategy" data-js="cap-panel">
              <figure class="capture capture--dark">
                <img class="capture__img" src="<?= e(asset('assets/img/product-capture-mission-control.webp')) ?>" alt="SYD product screen: mission control view with the Digital Experts" width="1195" height="671" loading="lazy">
              </figure>
              <div class="expert-card">
                <div class="expert-card__body stack">
                  <p class="eyebrow">Digital Expert · Capture Analyst</p>
                  <h3>Build a more competitive bid strategy.</h3>
                  <p>Evaluate your competitive position, identify differentiators and develop persuasive win themes aligned with solicitation requirements and company strengths.</p>
                  <ul class="list-plain"><li>Competitor and incumbent analysis</li><li>SWOT analysis</li><li>Win theme development</li><li>Competitive positioning and differentiation</li></ul>
                </div>
                <span class="expert-card__portrait"><img src="<?= e(asset('assets/img/product-ai-capture-analyst-portrait.webp')) ?>" alt="Capture Analyst, Digital Expert" width="900" height="681" loading="lazy"></span>
              </div>
            </div>
            <div class="cap-tabs__panel" role="tabpanel" id="panel-legal-risk" aria-labelledby="tab-legal-risk" data-js="cap-panel">
              <figure class="capture capture--dark">
                <img class="capture__img" src="<?= e(asset('assets/img/product-capture-audit-center.webp')) ?>" alt="SYD product screen: audit center with an empty approval queue" width="1195" height="671" loading="lazy">
              </figure>
              <div class="expert-card">
                <div class="expert-card__body stack">
                  <p class="eyebrow">Digital Expert · Pricing &amp; Contracts Specialist</p>
                  <h3>Identify contractual and regulatory risks earlier.</h3>
                  <p>Review solicitation terms, contractual obligations and regulatory requirements to surface potential risks and inform mitigation strategies.</p>
                  <ul class="list-plain"><li>Contract clause and regulatory analysis</li><li>Risk identification and mitigation strategies</li><li>Clarification questions</li><li>Required documentation identification</li></ul>
                </div>
                <span class="expert-card__portrait"><img src="<?= e(asset('assets/img/product-ai-pricing-contracts-specialist-portrait.webp')) ?>" alt="Pricing &amp; Contracts Specialist, Digital Expert" width="900" height="681" loading="lazy"></span>
              </div>
            </div>
            <div class="cap-tabs__panel" role="tabpanel" id="panel-financial-pricing" aria-labelledby="tab-financial-pricing" data-js="cap-panel">
              <figure class="capture capture--dark">
                <img class="capture__img" src="<?= e(asset('assets/img/product-capture-strategic-command.webp')) ?>" alt="SYD product screen: strategic command dashboard with pipeline value and project timeline" width="1195" height="671" loading="lazy">
              </figure>
              <div class="expert-card">
                <div class="expert-card__body stack">
                  <p class="eyebrow">Digital Expert · Pricing &amp; Contracts Specialist</p>
                  <h3>Balance competitive pricing with profitability.</h3>
                  <p>Develop pricing strategies informed by company cost models, solicitation requirements and market intelligence to support commercially sound bids.</p>
                  <ul class="list-plain"><li>Cost breakdowns and margin analysis</li><li>Pricing scenarios and contingencies</li><li>Price-to-win analysis</li><li>Deterministic financial calculations</li></ul>
                </div>
                <span class="expert-card__portrait"><img src="<?= e(asset('assets/img/product-ai-pricing-contracts-specialist-portrait.webp')) ?>" alt="Pricing &amp; Contracts Specialist, Digital Expert" width="900" height="681" loading="lazy"></span>
              </div>
            </div>
            <div class="cap-tabs__panel" role="tabpanel" id="panel-proposal-development" aria-labelledby="tab-proposal-development" data-js="cap-panel">
              <figure class="capture capture--dark">
                <img class="capture__img" src="<?= e(asset('assets/img/product-capture-mission-control.webp')) ?>" alt="SYD product screen: mission control view with the Digital Experts" width="1195" height="671" loading="lazy">
              </figure>
              <div class="expert-card">
                <div class="expert-card__body stack">
                  <p class="eyebrow">Digital Expert · Proposal Manager</p>
                  <h3>Develop stronger proposals with less manual effort.</h3>
                  <p>Bring approved requirements, capture strategy, supporting evidence and pricing into a structured proposal aligned with the solicitation and your company’s voice.</p>
                  <ul class="list-plain"><li>Solicitation-aligned proposal generation</li><li>Evidence-backed proposal content</li><li>Company branding and writing style</li><li>Editable Microsoft Word export</li></ul>
                </div>
                <span class="expert-card__portrait"><img src="<?= e(asset('assets/img/product-ai-proposal-manager-portrait.webp')) ?>" alt="Proposal Manager, Digital Expert" width="900" height="681" loading="lazy"></span>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- Interactive AI + Meet the Digital Experts — two product captures, then the expert accordion -->
    <section class="section" id="interactive-ai" aria-labelledby="interactive-title">
      <div class="column stack">
        <header class="section-head section-head--center">
          <p class="eyebrow">Interactive AI</p>
          <h2 id="interactive-title">Specialized expertise at your fingertips.</h2>
        </header>
        <div class="split">
          <div class="capture-stack">
            <figure class="capture capture--dark">
              <img class="capture__img" src="<?= e(asset('assets/img/product-capture-mission-control.webp')) ?>"
                   alt="SYD product screen: mission control view with the Digital Experts" width="1195" height="671" loading="lazy">
            </figure>
            <figure class="capture capture--dark capture-stack__inset">
              <img class="capture__img" src="<?= e(asset('assets/img/product-capture-audit-center.webp')) ?>"
                   alt="SYD product screen: audit center" width="1195" height="675" loading="lazy">
            </figure>
          </div>
          <div class="stack">
            <p>Engage directly with Digital Experts throughout the bid and proposal process. Ask questions, discuss findings, explore alternative strategies and refine recommendations.</p>
            <p>Each Digital Expert shares relevant findings and builds on the work of others, reducing duplication and maintaining consistency. Access the complete bid development team while keeping human control over all decisions and steps.</p>
          </div>
        </div>
        <!-- Meet the Digital Experts — tabs (reuses the tab behavior in js/main.js, data-js="cap-tabs";
             without JavaScript every profile card shows one after another). Content comes from config/experts.php. -->
        <div class="expert-tabs" id="meet-the-experts" data-js="cap-tabs">
          <h3 class="expert-tabs__title">Meet the Digital Experts</h3>
          <?php $experts = require SITE_ROOT . '/config/experts.php'; ?>
          <div class="expert-tabs__list" role="tablist" aria-label="Digital Experts" aria-orientation="vertical">
            <?php foreach ($experts as $expertKey => $expert): ?>
            <button class="expert-tabs__tab" type="button" role="tab" id="expert-tab-<?= e($expertKey) ?>" aria-controls="expert-panel-<?= e($expertKey) ?>" aria-selected="false" data-js="cap-tab">
              <?php if (!empty($expert['portrait'])): ?>
              <img class="expert-tabs__img" src="<?= e(asset($expert['portrait'])) ?>" alt="" width="64" height="64" loading="lazy">
              <?php else: ?>
              <!-- TODO: replace the placeholder tile with the approved portrait -->
              <span class="expert-tabs__img expert-tabs__img--placeholder" aria-hidden="true"><svg class="icon icon--small" aria-hidden="true"><use href="<?= e(asset('assets/icons/sprite.svg')) ?>#icon-person-card"></use></svg></span>
              <?php endif; ?>
              <span class="expert-tabs__name">
                <strong><?= e($expert['name']) ?></strong>
                <span><?= e($expert['traits'] !== '' ? $expert['traits'] : $expert['role']) ?></span>
              </span>
            </button>
            <?php endforeach; ?>
          </div>
          <div class="expert-tabs__panels">
            <?php foreach ($experts as $expertKey => $expert): ?>
            <div class="expert-tabs__panel stack" role="tabpanel" id="expert-panel-<?= e($expertKey) ?>" aria-labelledby="expert-tab-<?= e($expertKey) ?>" data-js="cap-panel">
              <?php if (!empty($expert['portrait'])): ?>
              <img class="expert-tabs__portrait" src="<?= e(asset($expert['portrait'])) ?>" alt="Portrait of <?= e($expert['name']) ?>" width="640" height="640" loading="lazy">
              <?php else: ?>
              <!-- TODO: replace the placeholder tile with the approved portrait -->
              <span class="expert-tabs__portrait expert-tabs__portrait--placeholder" aria-hidden="true"><svg class="icon" aria-hidden="true"><use href="<?= e(asset('assets/icons/sprite.svg')) ?>#icon-person-card"></use></svg></span>
              <?php endif; ?>
              <h4><?= e($expert['name']) ?></h4>
              <p class="expert-tabs__role"><?= e($expert['role']) ?></p>
              <p class="expert-tabs__quote">“<?= e($expert['quote']) ?>”</p>
              <p><a class="btn btn--blue btn--small" href="<?= e(url($expertKey)) ?>">View <?= e($expert['name']) ?> profile <svg class="icon icon--small" aria-hidden="true"><use href="<?= e(asset('assets/icons/sprite.svg')) ?>#icon-arrow-right"></use></svg></a></p>
            </div>
            <?php endforeach; ?>
          </div>
        </div>
      </div>
    </section>

    <!-- Issue cards + safeguards — verification: five issue cards (middle one highlighted), then three safeguards -->
    <section class="section" id="verification" aria-labelledby="verification-title">
      <div class="column stack">
        <header class="section-head section-head--center">
          <p class="eyebrow">Verification and accountability</p>
          <h2 id="verification-title">Identify Critical Bid Issues Before Submission</h2>
          <p>Defensible BID traces solicitation requirements and proposal statements to supporting evidence. Independent AI verification and comprehensive auditing identify gaps, inconsistencies and unsupported claims before submission.</p>
        </header>
        <ul class="grid grid--5 issue-grid">
          <li class="card">
            <h3>Missing solicitation requirements</h3>
            <p>Identify solicitation requirements that have not been addressed in the proposal.</p>
            <p class="card__link">Reduce disqualification risk</p>
          </li>
          <li class="card">
            <h3>Unsupported proposal statements</h3>
            <p>Flag proposal claims that lack supporting company evidence or documentation.</p>
            <p class="card__link">Strengthen credibility</p>
          </li>
          <li class="card card--lime">
            <h3>Conflicting source information</h3>
            <p>Identify contradictions across solicitation documents, company information and proposal content.</p>
            <p class="card__link">Improve consistency</p>
          </li>
          <li class="card">
            <h3>Pricing calculation discrepancies</h3>
            <p>Flag inconsistencies in pricing calculations, cost assumptions and proposed commitments.</p>
            <p class="card__link">Reduce financial risk</p>
          </li>
          <li class="card">
            <h3>Company policy conflicts</h3>
            <p>Identify potential conflicts between proposed commitments and approved company policies.</p>
            <p class="card__link">Protect business interests</p>
          </li>
        </ul>
        <ul class="grid grid--3 safeguards">
          <li class="safeguard">
            <span class="icon-badge"><svg class="icon icon--small" aria-hidden="true"><use href="<?= e(asset('assets/icons/sprite.svg')) ?>#icon-shield-check"></use></svg></span>
            <h3>Separate AI review</h3>
            <p>Additional verification before proposal finalization.</p>
          </li>
          <li class="safeguard">
            <span class="icon-badge"><svg class="icon icon--small" aria-hidden="true"><use href="<?= e(asset('assets/icons/sprite.svg')) ?>#icon-user-check"></use></svg></span>
            <h3>Human approval</h3>
            <p>Keep human control over all decisions, corrections and approvals.</p>
          </li>
          <li class="safeguard">
            <span class="icon-badge"><svg class="icon icon--small" aria-hidden="true"><use href="<?= e(asset('assets/icons/sprite.svg')) ?>#icon-history"></use></svg></span>
            <h3>Documented audit trail</h3>
            <p>Maintain a record of findings, approvals and overrides.</p>
          </li>
        </ul>
      </div>
    </section>

    <!-- Security on image — dark architectural photo with four cards (second one dark) -->
    <section class="section photo-band" id="security" aria-labelledby="security-title">
      <div class="column stack">
        <header class="section-head section-head--center">
          <p class="eyebrow">Security and data privacy</p>
          <h2 id="security-title">Adopt AI Without Compromising Security, Bid Integrity or Driving Up Costs</h2>
          <p>Defensible BID is built on SYD technology to protect proprietary company information, ground AI-generated outputs in supporting evidence and identify unsupported claims before they become costly business risks.</p>
        </header>
        <ul class="grid grid--4">
          <li class="card card--center">
            <span class="icon-badge"><svg class="icon icon--small" aria-hidden="true"><use href="<?= e(asset('assets/icons/sprite.svg')) ?>#icon-lock"></use></svg></span>
            <h3>Data protection</h3>
            <p>Isolate proprietary company information and protect sensitive business data.</p>
          </li>
          <li class="card card--center">
            <span class="icon-badge"><svg class="icon icon--small" aria-hidden="true"><use href="<?= e(asset('assets/icons/sprite.svg')) ?>#icon-link"></use></svg></span>
            <h3>Reliable intelligence</h3>
            <p>Reduce the risk of AI hallucinations, unsupported claims and costly proposal errors.</p>
          </li>
          <li class="card card--center">
            <span class="icon-badge"><svg class="icon icon--small" aria-hidden="true"><use href="<?= e(asset('assets/icons/sprite.svg')) ?>#icon-cpu"></use></svg></span>
            <h3>Proprietary AI</h3>
            <p>Reduce dependency on external AI model providers.</p>
          </li>
          <li class="card card--center">
            <span class="icon-badge"><svg class="icon icon--small" aria-hidden="true"><use href="<?= e(asset('assets/icons/sprite.svg')) ?>#icon-receipt"></use></svg></span>
            <h3>Predictable AI costs</h3>
            <p>Avoid escalating token-based costs as your AI usage grows, making it easier to scale your bid and proposal operations.</p>
          </li>
        </ul>
      </div>
    </section>

    <!-- Proposal output — copy on the left, product capture with small inset and a figure note -->
    <section class="section" id="proposal-output" aria-labelledby="output-title">
      <div class="column split">
        <div class="stack">
          <p class="eyebrow">Proposal output</p>
          <h2 id="output-title">Accelerate Proposal Development. Increase Bid Capacity.</h2>
          <p>Bring your requirements, capture strategy, supporting evidence and pricing together into a structured proposal aligned with the solicitation and your company’s voice.</p>
          <p>Review, refine and download your proposal. Your team makes the final submission.</p>
        </div>
        <div class="capture-stack">
          <figure class="capture capture--dark">
            <img class="capture__img" src="<?= e(asset('assets/img/product-capture-mission-control.webp')) ?>"
                 alt="SYD product screen: mission control view with the Digital Experts" width="1195" height="671" loading="lazy">
          </figure>
          <figure class="capture capture--dark capture-stack__inset">
            <img class="capture__img" src="<?= e(asset('assets/img/product-capture-strategic-command.webp')) ?>"
                 alt="SYD product screen: strategic command dashboard" width="1195" height="671" loading="lazy">
          </figure>
          <p class="figure-note">Bid readiness at a glance</p>
        </div>
      </div>
    </section>

    <!-- Closing call to action — band with the steel knob at the right -->
    <section class="section cta-band cta-band--knob cta-band--bar" id="contact" aria-labelledby="cta-title">
      <div class="column">
        <div class="stack">
          <h2 id="cta-title">Pursue the right bids. Make every bid hour count.</h2>
          <p>See how Defensible BID brings company intelligence, specialized AI functionality and proposal verification together to streamline your government contracting process.</p>
        </div>
        <p><a class="btn btn--primary" href="<?= e(url('contact')) ?>">Ask us for more information</a></p>
      </div>
    </section>

    <?php if (config('video.embed', '') !== ''): ?>
    <!-- Pop-up video player: the iframe loads only when opened and is cleared on close, so the video stops. Esc, the Close button or a click outside close it. -->
    <dialog class="video-dialog" id="video-dialog" aria-label="Product overview video" data-js="video-dialog">
      <div class="video-dialog__frame">
        <button class="video-dialog__close" type="button" data-js="video-close" aria-label="Close video">&times;</button>
        <iframe title="Product overview video" data-src="<?= e(config('video.embed')) ?>" src="about:blank" allow="autoplay; fullscreen" allowfullscreen></iframe>
      </div>
      <p class="video-dialog__fallback"><a href="<?= e(config('video.link')) ?>" target="_blank" rel="noopener">Open the video in a new tab</a></p>
    </dialog>
    <?php endif; ?>

  </main>

<?php
require SITE_ROOT . '/partials/footer.php';
require SITE_ROOT . '/partials/chat-bubble.php';
require SITE_ROOT . '/partials/scripts.php';
?>
</body>
</html>
