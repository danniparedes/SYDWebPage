<?php
/* INDEX — SYD Home page, rebuilt from the team's new Home layouts (PC, tablet, mobile; 2026-11-30).
   Header, footer, menu and chat bubble come from partials/ and config/site.php.
   The new layout has no figures: the stats strip and customer proof were dropped. */
require_once dirname(__DIR__) . '/php/bootstrap.php';
$page = [
    'id'          => 'index',
    'title'       => 'AI for Government Contracting',
    'description' => 'SYD brings opportunity discovery, bid qualification, capture strategy and proposal development into one workflow.',
];
require SITE_ROOT . '/partials/head.php';
?>
<body>

<?php require SITE_ROOT . '/partials/header.php'; ?>

  <main id="main">

    <!-- Hero with product screen — centered promise, two actions, framed product capture, two small notes -->
    <section class="section hero hero--home" id="hero" aria-labelledby="hero-title">
      <div class="column">
        <div class="hero__text">
          <p class="eyebrow">AI for government contracting</p>
          <h1 id="hero-title">Find the right opportunities.<br> <span class="hero__soft-break">Bid smarter.</span> Win more contracts.</h1>
          <p class="lead">SYD brings opportunity discovery, bid qualification, capture strategy, and proposal development into one workflow.</p>
          <p class="hero__actions">
            <a class="btn btn--primary" href="<?= e(url('contact')) ?>">Book a demo</a>
            <a class="btn btn--outline" href="#how-it-works">See how it works</a>
          </p>
        </div>
        <div class="hero__visual">
          <figure class="capture">
            <img class="capture__img" src="<?= e(asset('assets/img/product-capture-strategic-command.webp')) ?>"
                 alt="SYD product screen: strategic command dashboard with pipeline indicators"
                 width="1195" height="671">
          </figure>
          <p class="hero__notes"><span>Bid Fit · Ready for review</span><span>Evidence Linked · Requirements and sources</span></p>
        </div>
      </div>
    </section>

    <!-- Triple benefits — three short promises, each under a hairline -->
    <section class="section band--tight" id="benefits" aria-label="What SYD does for your team">
      <div class="column cols">
        <article class="col">
          <h2>Qualify bids before you commit</h2>
          <p>Compare eligibility, fit, and delivery capacity before committing resources.</p>
        </article>
        <article class="col">
          <h2>Expand bid and proposal capabilities</h2>
          <p>Give your team support across research, strategy, pricing, and drafting.</p>
        </article>
        <article class="col">
          <h2>Protect business knowledge</h2>
          <p>Keep proprietary evidence and human review in the proposal workflow.</p>
        </article>
      </div>
    </section>

    <!-- Process steps with capture — five steps beside a product screen -->
    <section class="section" id="how-it-works" aria-labelledby="process-title">
      <div class="column stack stack--loose">
        <header class="section-head">
          <p class="eyebrow">How it works</p>
          <h2 id="process-title">From opportunity to proposal. One connected process.</h2>
        </header>
        <div class="split split--top">
          <ol class="flow">
            <li class="flow__item flow__item--active">
              <h3>Discover and qualify opportunities</h3>
              <p>Check opportunities against company capabilities and delivery capacity.</p>
            </li>
            <li class="flow__item">
              <h3>Analyze requirements and develop strategy</h3>
              <p>Identify gaps and map solicitation requirements to the pursuit plan.</p>
            </li>
            <li class="flow__item">
              <h3>Develop pricing and evidence-backed proposals</h3>
              <p>Connect pricing, technical inputs, and supporting evidence during drafting.</p>
            </li>
            <li class="flow__item">
              <h3>Verify compliance and review</h3>
              <p>Check requirements and evidence before human approval.</p>
            </li>
            <li class="flow__item">
              <h3>Build company intelligence</h3>
              <p>Keep approved knowledge available for future pursuits.</p>
            </li>
          </ol>
          <figure class="capture">
            <img class="capture__img" src="<?= e(asset('assets/img/product-capture-mission-control.webp')) ?>"
                 alt="SYD product screen: mission control with expert panels" width="1195" height="671" loading="lazy">
          </figure>
        </div>
        <p><a class="btn btn--outline" href="<?= e(url('about')) ?>">Learn more about SYD</a></p>
      </div>
    </section>

    <!-- Who it is for + why bids go wrong — photo beside the promise, then two rows of three columns -->
    <section class="section" id="who-its-for" aria-labelledby="audience-title">
      <div class="column stack stack--loose">
        <div class="split">
          <div class="stack">
            <p class="eyebrow">Who it’s for</p>
            <h2 id="audience-title">Every bid is an investment. Make sure it’s worth pursuing.</h2>
            <p class="section-head__text">Evaluate fit before you commit your team’s time and budget.</p>
          </div>
          <img class="photo" src="<?= e(asset('assets/img/about-story-foreground.webp')) ?>"
               alt="Colleagues pointing at building plans on a table" width="1376" height="768" loading="lazy">
        </div>
        <div class="cols">
          <article class="col">
            <h3>Prime contractors</h3>
            <p>Qualify pursuits and keep capture, technical, staffing, and pricing teams aligned.</p>
          </article>
          <article class="col">
            <h3>Subcontractors</h3>
            <p>Assess fit, document past performance, and support prime submissions with evidence.</p>
          </article>
          <article class="col">
            <h3>Small and mid-sized firms</h3>
            <p>Coordinate bidding work across a lean team and reuse approved company knowledge.</p>
          </article>
        </div>
        <header class="section-head">
          <h2>Why bids go wrong</h2>
          <p class="section-head__text">Common problems that surface after the team has already invested time and money.</p>
        </header>
        <div class="cols">
          <article class="col">
            <h3>Costly pursuits</h3>
            <p>Check fit and delivery capacity before committing your bid budget.</p>
          </article>
          <article class="col">
            <h3>Eligibility gaps</h3>
            <p>Surface requirements your team may need to address before bidding.</p>
          </article>
          <article class="col">
            <h3>Evidence gaps</h3>
            <p>Check whether you can support proposal claims with documented evidence.</p>
          </article>
        </div>
      </div>
    </section>

    <!-- Outcomes — three photo cards, then three short promises -->
    <section class="section" id="outcomes" aria-labelledby="outcomes-title">
      <div class="column stack stack--loose">
        <header class="section-head">
          <p class="eyebrow">Better business outcomes</p>
          <h2 id="outcomes-title">Make better-informed bid decisions.</h2>
          <p class="section-head__text">Build stronger proposals with evidence your team can review.</p>
        </header>
        <div class="photo-cards">
          <article>
            <img src="<?= e(asset('assets/img/home-outcome-opportunity-fit.webp')) ?>"
                 alt="Row of tall doorways with one open to bright blue light" width="1376" height="768" loading="lazy">
            <h3>Put your bid budget where it counts</h3>
            <p>Focus your time and budget on pursuits that match your capabilities and capacity.</p>
          </article>
          <article>
            <img src="<?= e(asset('assets/img/home-outcome-evidence-review.webp')) ?>"
                 alt="Panels of glass in a row with metal fixings" width="1376" height="768" loading="lazy">
            <h3>Build bids with evidence</h3>
            <p>Link requirements and proposal claims to source evidence so reviewers can spot gaps.</p>
          </article>
          <article>
            <img src="<?= e(asset('assets/img/home-outcome-data-protection.webp')) ?>"
                 alt="Frosted glass door set in a pale stone wall" width="1376" height="768" loading="lazy">
            <h3>Keep your knowledge protected</h3>
            <p>Give your team access to approved company knowledge within the bid workflow.</p>
          </article>
        </div>
        <div class="cols">
          <article class="col">
            <h3>Spend less</h3>
            <p>Avoid spending on poor-fit pursuits.</p>
          </article>
          <article class="col">
            <h3>Bid more</h3>
            <p>Increase pursuit capacity with your existing team.</p>
          </article>
          <article class="col">
            <h3>Move faster</h3>
            <p>Reduce manual work during proposal development.</p>
          </article>
        </div>
      </div>
    </section>

    <!-- Difference rows — five rows: name left, one line right -->
    <section class="section" id="difference" aria-labelledby="difference-title">
      <div class="column stack stack--loose">
        <header class="section-head">
          <p class="eyebrow">The SYD difference</p>
          <h2 id="difference-title">AI built for government contracting.</h2>
          <p class="section-head__text">Specialized bid and proposal support, with review and approval built into the workflow.</p>
        </header>
        <ul class="rows">
          <li class="rows__item">
            <h3>Connected digital experts</h3>
            <p>Coordinate research, strategy, pricing, and writing in one workspace.</p>
          </li>
          <li class="rows__item">
            <h3>Independent verification</h3>
            <p>Review evidence, requirements gaps, and unsupported claims before submission.</p>
          </li>
          <li class="rows__item">
            <h3>Human sign-off</h3>
            <p>Keep final decisions, overrides, and approvals with your team.</p>
          </li>
          <li class="rows__item">
            <h3>Predictable pricing</h3>
            <p>Explain the pricing model and what the client receives.</p>
          </li>
          <li class="rows__item">
            <h3>Private AI environment</h3>
            <p>Show how proprietary information is handled in a client environment.</p>
          </li>
        </ul>
      </div>
    </section>

    <!-- Image + text — why the AI architecture matters -->
    <section class="section band--tight" id="technology" aria-labelledby="technology-title">
      <div class="column feature-media">
        <img class="photo" src="<?= e(asset('assets/img/home-technology-architecture.webp')) ?>"
             alt="Steel and glass building structure seen from below" width="1376" height="768" loading="lazy">
        <div class="stack">
          <h2 id="technology-title">Why AI architecture matters</h2>
          <p>See how SYD approaches private AI environments, evidence verification, and human approval throughout the bid process.</p>
          <p><a class="btn btn--blue" href="<?= e(url('product')) ?>">Explore technology</a></p>
        </div>
      </div>
    </section>

    <!-- Call to action — closing band -->
    <section class="section cta-band" id="contact" aria-labelledby="cta-title">
      <div class="column">
        <div class="stack">
          <h2 id="cta-title">Pursue the right contracts. Build a better bid with less work.</h2>
          <p>Make better pursuit decisions and develop evidence-backed proposals with the team you have.</p>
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
