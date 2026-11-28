<?php
/* INDEX — SYD Home page, rebuilt from the Home desktop/tablet/mobile PDFs (2026-11-27).
   Header, footer, menu and chat bubble come from partials/ and config/site.php.
   Figures: every number is [NUMBER NEEDED — source required] until a verified source exists. */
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

    <!-- Hero product — navy hero: promise, two actions, product capture with two floating cards -->
    <section class="section section--hero-product section--dark" id="hero" aria-labelledby="hero-title">
      <div class="column hero-product">
        <div class="hero-product__text stack">
          <p class="eyebrow">AI for government contracting</p>
          <h1 id="hero-title">Find the right opportunities. Bid smarter. Win more contracts.</h1>
          <p class="lead">SYD brings opportunity discovery, bid qualification, capture strategy, and proposal development into one workflow.</p>
          <p class="hero-product__actions">
            <a class="btn btn--primary" href="<?= e(url('contact')) ?>">Book a demo</a>
            <a class="btn btn--outline" href="#how-it-works">See how it works</a>
          </p>
        </div>

        <div class="hero-product__visual">
          <figure class="capture">
            <img class="capture__img" src="<?= e(asset('assets/img/product-capture-strategic-command.webp')) ?>"
                 alt="SYD product screen: strategic command dashboard with pipeline indicators"
                 width="1195" height="671">
          </figure>
          <div class="float-note float-note--status">
            <p class="float-note__title">Bid Fit</p>
            <p class="status-pill">Ready for review</p>
          </div>
          <div class="float-note float-note--evidence">
            <p class="float-note__title">Evidence Linked</p>
            <p class="float-note__text">Requirements and sources</p>
          </div>
        </div>
      </div>
    </section>

    <!-- Triple benefits — lime band: three short promises under the hero -->
    <section class="section section--benefits" id="benefits" aria-label="What SYD does for your team">
      <div class="column benefits">
        <article class="benefit">
          <h2 class="benefit__title">Qualify bids before you commit</h2>
          <p>Compare eligibility, fit, and delivery capacity before committing resources.</p>
        </article>
        <article class="benefit">
          <h2 class="benefit__title">Expand bid and proposal capabilities</h2>
          <p>Give your team support across research, strategy, pricing, and drafting.</p>
        </article>
        <article class="benefit">
          <h2 class="benefit__title">Protect business knowledge</h2>
          <p>Keep proprietary evidence and human review in the proposal workflow.</p>
        </article>
      </div>
    </section>

    <!-- Stats strip — pale band: three outcomes, each waiting for a verified figure -->
    <section class="section section--stats section--tint" id="outcomes-strip" aria-label="Outcomes">
      <div class="column stats-strip">
        <div class="stat-block">
          <h2 class="stat-block__title">Spend less</h2>
          <p class="stat-block__figure">[NUMBER NEEDED — source required]</p>
          <p>Avoid spending on poor-fit pursuits.</p>
        </div>
        <div class="stat-block">
          <h2 class="stat-block__title">Bid more</h2>
          <p class="stat-block__figure">[NUMBER NEEDED — source required]</p>
          <p>Increase pursuit capacity with your existing team.</p>
        </div>
        <div class="stat-block">
          <h2 class="stat-block__title">Move faster</h2>
          <p class="stat-block__figure">[NUMBER NEEDED — source required]</p>
          <p>Reduce manual work during proposal development.</p>
        </div>
      </div>
    </section>

    <!-- Image + text cobalt — why the AI architecture matters -->
    <section class="section section--technology" id="technology" aria-labelledby="technology-title">
      <div class="column halves">
        <div class="stack">
          <h2 id="technology-title">Why AI architecture matters</h2>
          <p>See how SYD approaches private AI environments, evidence verification, and human approval throughout the bid process.</p>
          <!-- TODO: link to the Product page when it exists -->
          <p><a class="btn btn--light" href="<?= e(url('product')) ?>">Explore technology</a></p>
        </div>
        <figure class="figure figure--rounded">
          <img class="figure__img" src="<?= e(asset('assets/img/home-technology-architecture.webp')) ?>"
               alt="Steel and glass building structure seen from below" width="1376" height="768" loading="lazy">
        </figure>
      </div>
    </section>

    <!-- Features grid — who it is for -->
    <section class="section section--audience" id="who-its-for" aria-labelledby="audience-title">
      <div class="column stack stack--loose">
        <header class="section-head">
          <p class="eyebrow">Who it’s for</p>
          <h2 id="audience-title">Every bid is an investment. Make sure it’s worth pursuing.</h2>
          <p class="section-head__text">Evaluate fit before you commit your team’s time and budget.</p>
        </header>
        <div class="grid grid--3">
          <article class="card card--tint">
            <h3 class="card__title">Prime contractors</h3>
            <p>Qualify pursuits and keep capture, technical, staffing, and pricing teams aligned.</p>
          </article>
          <article class="card card--tint">
            <h3 class="card__title">Subcontractors</h3>
            <p>Assess fit, document past performance, and support prime submissions with evidence.</p>
          </article>
          <article class="card card--tint">
            <h3 class="card__title">Small and mid-sized firms</h3>
            <p>Coordinate bidding work across a lean team and reuse approved company knowledge.</p>
          </article>
        </div>
      </div>
    </section>

    <!-- Problem cards — lime cards: where bids go wrong -->
    <section class="section section--problems" id="problems" aria-labelledby="problems-title">
      <div class="column stack stack--loose">
        <header class="section-head">
          <h2 id="problems-title">Why bids go wrong</h2>
          <p class="section-head__text">Common problems that surface after the team has already invested time and money.</p>
        </header>
        <div class="grid grid--3">
          <article class="card card--lime">
            <p class="card__figure">[NUMBER NEEDED — source required]</p>
            <h3 class="card__title">Costly pursuits</h3>
            <p>Check fit and delivery capacity before committing your bid budget.</p>
          </article>
          <article class="card card--lime">
            <p class="card__figure">[NUMBER NEEDED — source required]</p>
            <h3 class="card__title">Eligibility gaps</h3>
            <p>Surface requirements your team may need to address before bidding.</p>
          </article>
          <article class="card card--lime">
            <p class="card__figure">[NUMBER NEEDED — source required]</p>
            <h3 class="card__title">Evidence gaps</h3>
            <p>Check whether you can support proposal claims with documented evidence.</p>
          </article>
        </div>
      </div>
    </section>

    <!-- Outcome cards — pale band: three cards with a photo, the middle one dark -->
    <section class="section section--outcomes section--tint" id="outcomes" aria-labelledby="outcomes-title">
      <div class="column stack stack--loose">
        <header class="section-head">
          <p class="eyebrow">Better business outcomes</p>
          <h2 id="outcomes-title">Make better-informed bid decisions.</h2>
          <p class="section-head__text">Build stronger proposals with evidence your team can review.</p>
        </header>
        <div class="grid grid--3">
          <article class="card card--photo">
            <h3 class="card__title">Put your bid budget where it counts</h3>
            <img class="card__img" src="<?= e(asset('assets/img/home-outcome-opportunity-fit.webp')) ?>"
                 alt="Row of tall doorways with one open to bright blue light" width="1376" height="768" loading="lazy">
            <p>Focus your time and budget on pursuits that match your capabilities and capacity.</p>
          </article>
          <article class="card card--photo theme-dark">
            <h3 class="card__title">Build bids with evidence</h3>
            <img class="card__img" src="<?= e(asset('assets/img/home-outcome-evidence-review.webp')) ?>"
                 alt="Panels of glass in a row with metal fixings" width="1376" height="768" loading="lazy">
            <p>Link requirements and proposal claims to source evidence so reviewers can spot gaps.</p>
          </article>
          <article class="card card--photo">
            <h3 class="card__title">Keep your knowledge protected</h3>
            <img class="card__img" src="<?= e(asset('assets/img/home-outcome-data-protection.webp')) ?>"
                 alt="Frosted glass door set in a pale stone wall" width="1376" height="768" loading="lazy">
            <p>Give your team access to approved company knowledge within the bid workflow.</p>
          </article>
        </div>
      </div>
    </section>

    <!-- Difference cards — dark band: five white cards with an icon -->
    <section class="section section--difference section--dark" id="difference" aria-labelledby="difference-title">
      <div class="column stack stack--loose">
        <header class="section-head">
          <p class="eyebrow">The SYD difference</p>
          <h2 id="difference-title">AI built for government contracting.</h2>
          <p class="section-head__text">Specialized bid and proposal support, with review and approval built into the workflow.</p>
        </header>
        <div class="grid grid--5">
          <article class="card card--white">
            <img class="card__icon" src="<?= e(asset('assets/icons/home/connected-digital-experts.svg')) ?>" alt="" width="48" height="48">
            <h3 class="card__title">Connected digital experts</h3>
            <p>Coordinate research, strategy, pricing, and writing in one workspace.</p>
          </article>
          <article class="card card--white">
            <img class="card__icon" src="<?= e(asset('assets/icons/home/independent-verification.svg')) ?>" alt="" width="48" height="48">
            <h3 class="card__title">Independent verification</h3>
            <p>Review evidence, requirements gaps, and unsupported claims before submission.</p>
          </article>
          <article class="card card--white">
            <img class="card__icon" src="<?= e(asset('assets/icons/home/human-sign-off.svg')) ?>" alt="" width="48" height="48">
            <h3 class="card__title">Human sign-off</h3>
            <p>Keep final decisions, overrides, and approvals with your team.</p>
          </article>
          <article class="card card--white">
            <img class="card__icon" src="<?= e(asset('assets/icons/home/predictable-pricing.svg')) ?>" alt="" width="48" height="48">
            <h3 class="card__title">Predictable pricing</h3>
            <p>Explain the pricing model and what the client receives.</p>
          </article>
          <article class="card card--white">
            <img class="card__icon" src="<?= e(asset('assets/icons/home/private-ai-environment.svg')) ?>" alt="" width="48" height="48">
            <h3 class="card__title">Private AI environment</h3>
            <p>Show how proprietary information is handled in a client environment.</p>
          </article>
        </div>
      </div>
    </section>

    <!-- Process steps with capture — five numbered steps beside a product screen -->
    <section class="section section--process" id="how-it-works" aria-labelledby="process-title">
      <div class="column stack stack--loose">
        <header class="section-head">
          <p class="eyebrow">How it works</p>
          <h2 id="process-title">From opportunity to proposal. One connected process.</h2>
        </header>
        <div class="halves halves--top">
          <ol class="process-steps">
            <li class="process-steps__item process-steps__item--active">
              <h3 class="process-steps__title">Discover and qualify opportunities</h3>
              <p>Check opportunities against company capabilities and delivery capacity.</p>
            </li>
            <li class="process-steps__item">
              <h3 class="process-steps__title">Analyze requirements and develop strategy</h3>
              <p>Identify gaps and map solicitation requirements to the pursuit plan.</p>
            </li>
            <li class="process-steps__item">
              <h3 class="process-steps__title">Develop pricing and evidence-backed proposals</h3>
              <p>Connect pricing, technical inputs, and supporting evidence during drafting.</p>
            </li>
            <li class="process-steps__item">
              <h3 class="process-steps__title">Verify compliance and review</h3>
              <p>Check requirements and evidence before human approval.</p>
            </li>
            <li class="process-steps__item">
              <h3 class="process-steps__title">Build company intelligence</h3>
              <p>Keep approved knowledge available for future pursuits.</p>
            </li>
          </ol>
          <figure class="capture capture--dark">
            <img class="capture__img" src="<?= e(asset('assets/img/product-capture-mission-control.webp')) ?>"
                 alt="SYD product screen: mission control with expert panels" width="1195" height="671" loading="lazy">
          </figure>
        </div>
        <!-- TODO: link to the About page when it exists -->
        <p><a class="btn btn--outline-dark" href="<?= e(url('about')) ?>">Learn more about SYD</a></p>
      </div>
    </section>

    <!-- Customer proof — lime band: placeholders until approved logos, quotes and credentials arrive -->
    <section class="section section--proof" id="proof" aria-labelledby="proof-title">
      <div class="column stack stack--loose">
        <header class="section-head">
          <h2 id="proof-title">Customer proof</h2>
          <p class="section-head__text">Use approved customer examples, quotes, or credentials here.</p>
        </header>
        <div class="grid grid--3">
          <div class="proof-tile">
            <p class="proof-tile__title">Customer logos</p>
            <p class="proof-tile__text">Approved logos</p>
          </div>
          <div class="proof-tile proof-tile--cobalt">
            <p class="proof-tile__title">Customer quote or case study</p>
            <p class="proof-tile__text">Approved quote or link</p>
          </div>
          <div class="proof-tile">
            <p class="proof-tile__title">Credentials</p>
            <p class="proof-tile__text">Verified credentials or industry expertise</p>
          </div>
        </div>
      </div>
    </section>

    <!-- Call to action — closing band with the steel-knob image on the right -->
    <section class="section section--cta section--cta-closing section--dark" id="contact" aria-labelledby="cta-title">
      <div class="column cta-closing">
        <div class="stack">
          <h2 id="cta-title">Pursue the right contracts. Build a better bid with less work.</h2>
          <p>Make better pursuit decisions and develop evidence-backed proposals with the team you have.</p>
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
