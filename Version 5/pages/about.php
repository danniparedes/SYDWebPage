<?php
/* ABOUT — SYD About page, rebuilt from the About desktop/tablet/mobile PDFs (2026-11-27).
   Leadership names are read from the PDF image: confirm spelling and titles with SYD. Portraits and LinkedIn links are pending. */
require_once dirname(__DIR__) . '/php/bootstrap.php';
$page = [
    'id'          => 'about',
    'title'       => 'About SYD',
    'description' => 'SYD brings specialized government contracting AI expertise and proprietary technology to businesses of all sizes.',
];
require SITE_ROOT . '/partials/head.php';
?>
<body>

<?php require SITE_ROOT . '/partials/header.php'; ?>

  <main id="main">

    <!-- Text hero on photo — navy band over a dark architectural photo: label and title left, two paragraphs right -->
    <section class="section section--about-hero section--dark" id="hero" aria-labelledby="hero-title">
      <div class="column about-hero">
        <div class="stack">
          <p class="eyebrow">About SYD</p>
          <h1 id="hero-title">Bringing Specialized AI Expertise to Government Contracting</h1>
        </div>
        <div class="stack about-hero__text">
          <p>We believe businesses of all sizes should have access to the intelligence, expertise and technology they need to compete effectively for government contracts.</p>
          <p>SYD was created to transform the way contractors discover opportunities, evaluate pursuits and develop proposals. By combining specialized government contracting AI expertise with proprietary technology, we help businesses expand their capabilities, make better-informed decisions and compete with greater confidence.</p>
        </div>
      </div>
    </section>

    <!-- Story with overlapping photos (tint) — two photos overlap on the left, story and button on the right, three short paragraphs below -->
    <section class="section section--story" id="story" aria-labelledby="story-title">
      <div class="column stack stack--loose">
        <div class="split">
          <div class="photo-pair">
            <img class="photo-pair__back" src="<?= e(asset('assets/img/about-story-background.webp')) ?>" alt="Modern office building with glass and steel" width="1376" height="768" loading="lazy">
            <img class="photo-pair__front" src="<?= e(asset('assets/img/about-story-foreground.webp')) ?>" alt="Two professionals reviewing plans together at a table" width="1376" height="768" loading="lazy">
          </div>
          <div class="stack">
            <p class="eyebrow">Our story</p>
            <h2 id="story-title">Built from Real Government Contracting Experience</h2>
            <p>SYD was born out of firsthand experience with the complexities of government contracting. Identifying relevant opportunities, interpreting solicitation documents, evaluating competition, developing pricing strategies and preparing proposals requires time, resources and specialized expertise.</p>
            <p><a class="btn btn--primary btn--small" href="<?= e(url('product')) ?>">Explore product</a></p>
          </div>
        </div>
        <div class="grid grid--3 story-notes">
          <p>We began exploring how AI experts could support government contracting. Accuracy gaps, disconnected workflows, and rising token-based costs showed us we needed a different approach.</p>
          <p>This led to the development of SYD, a purpose-built AI platform that brings specialized government contracting intelligence, coordinated Digital Experts and company-specific knowledge together in one environment.</p>
          <p>Our goal is to give contractors the capabilities of a coordinated bid and proposal team, supported by technology they can trust.</p>
        </div>
      </div>
    </section>

    <!-- Approach cards (dark) — four principles in a two-by-two grid, white and navy cards alternating -->
    <section class="section section--security section--dark section--approach" id="approach" aria-labelledby="approach-title">
      <div class="column stack">
        <header class="section-head">
          <p class="eyebrow">Intelligence you can trust</p>
          <h2 id="approach-title">Our Approach to AI</h2>
          <p>We believe AI should strengthen human expertise, support informed decisions and protect the proprietary knowledge that gives businesses their competitive advantage.</p>
        </header>
        <ul class="grid grid--2">
          <li class="card card--white">
            <span class="icon-badge"><svg class="icon icon--small" aria-hidden="true"><use href="<?= e(asset('assets/icons/sprite.svg')) ?>#icon-cpu"></use></svg></span>
            <h3>Specialized Intelligence</h3>
            <p>Purpose-built AI with embedded industry knowledge, professional expertise and best practices.</p>
          </li>
          <li class="card card--white card--navy">
            <span class="icon-badge"><svg class="icon icon--small" aria-hidden="true"><use href="<?= e(asset('assets/icons/sprite.svg')) ?>#icon-lock"></use></svg></span>
            <h3>Data Sovereignty</h3>
            <p>Private, isolated intelligence environments designed to protect proprietary company information and knowledge.</p>
          </li>
          <li class="card card--white">
            <span class="icon-badge"><svg class="icon icon--small" aria-hidden="true"><use href="<?= e(asset('assets/icons/sprite.svg')) ?>#icon-shield-check"></use></svg></span>
            <h3>Integrity &amp; Accountability</h3>
            <p>Evidence-backed intelligence, separate AI verification and traceable decisions.</p>
          </li>
          <li class="card card--white card--navy">
            <span class="icon-badge"><svg class="icon icon--small" aria-hidden="true"><use href="<?= e(asset('assets/icons/sprite.svg')) ?>#icon-user-check"></use></svg></span>
            <h3>Human Empowerment</h3>
            <p>Technology that expands human capabilities while keeping critical decisions and approvals under human control.</p>
          </li>
        </ul>
      </div>
    </section>

    <!-- Leadership (tint) — three people: portrait, name, title, focus, LinkedIn -->
    <section class="section section--tint" id="leadership" aria-labelledby="leadership-title">
      <div class="column stack">
        <header class="section-head">
          <h2 id="leadership-title">Our Leadership</h2>
          <p>SYD’s leadership brings together experience in government contracting, advanced AI architecture, business strategy and operational leadership.</p>
        </header>
        <ul class="grid grid--3 leaders">
          <li class="leader">
            <!-- TODO: replace the placeholder tile with the approved portrait -->
            <span class="leader__portrait" aria-hidden="true"><svg class="icon icon--large" aria-hidden="true"><use href="<?= e(asset('assets/icons/sprite.svg')) ?>#icon-person-card"></use></svg></span>
            <h3>Yale Tankus</h3>
            <p class="leader__role">Chief Executive Officer</p>
            <p>Business growth, operational leadership, strategy and execution.</p>
            <!-- TODO: LinkedIn profile link pending -->
            <p><a class="leader__link" href="#">LinkedIn <span aria-hidden="true">↗</span><span class="visually-hidden"> (profile of Yale Tankus)</span></a></p>
          </li>
          <li class="leader">
            <!-- TODO: replace the placeholder tile with the approved portrait -->
            <span class="leader__portrait" aria-hidden="true"><svg class="icon icon--large" aria-hidden="true"><use href="<?= e(asset('assets/icons/sprite.svg')) ?>#icon-person-card"></use></svg></span>
            <h3>Diego Alvarez</h3>
            <p class="leader__role">CFO, Federal Markets &amp; Strategy</p>
            <p>Government contracting, compliance frameworks, data analytics and federal market strategy.</p>
            <!-- TODO: LinkedIn profile link pending -->
            <p><a class="leader__link" href="#">LinkedIn <span aria-hidden="true">↗</span><span class="visually-hidden"> (profile of Diego Alvarez)</span></a></p>
          </li>
          <li class="leader">
            <!-- TODO: replace the placeholder tile with the approved portrait -->
            <span class="leader__portrait" aria-hidden="true"><svg class="icon icon--large" aria-hidden="true"><use href="<?= e(asset('assets/icons/sprite.svg')) ?>#icon-person-card"></use></svg></span>
            <h3>Sergio Marin</h3>
            <p class="leader__role">Chief AI Officer</p>
            <p>AI architecture, technology innovation and scalable, secure AI systems.</p>
            <!-- TODO: LinkedIn profile link pending -->
            <p><a class="leader__link" href="#">LinkedIn <span aria-hidden="true">↗</span><span class="visually-hidden"> (profile of Sergio Marin)</span></a></p>
          </li>
        </ul>
      </div>
    </section>

    <!-- Vision — white band: title, product capture with inset and figure note, two paragraphs -->
    <section class="section" id="vision" aria-labelledby="vision-title">
      <div class="column stack">
        <header class="section-head">
          <p class="eyebrow">Our vision</p>
          <h2 id="vision-title">A New Standard for AI in Government Contracting</h2>
        </header>
        <div class="split">
          <div class="capture-stack">
            <figure class="capture capture--dark">
              <img class="capture__img" src="<?= e(asset('assets/img/product-capture-strategic-command.webp')) ?>" alt="SYD product screen: strategic command dashboard" width="1195" height="671" loading="lazy">
            </figure>
            <figure class="capture capture--dark capture-stack__inset capture-stack__inset--left">
              <img class="capture__img" src="<?= e(asset('assets/img/product-capture-mission-control.webp')) ?>" alt="SYD product screen: mission control view" width="1195" height="671" loading="lazy">
            </figure>
            <p class="figure-note figure-note--top">[NUMBER NEEDED — source required]</p>
          </div>
          <div class="stack">
            <p>We envision a future where businesses can compete for government contracts based on their capabilities, expertise and value, supported by intelligent technology that makes the contracting process more accessible, efficient and accountable.</p>
            <p>We are building toward that future through proprietary AI, specialized intelligence and a commitment to data sovereignty, reliability and human empowerment.</p>
          </div>
        </div>
      </div>
    </section>

    <!-- Careers band (lime) — one line, one button -->
    <section class="section section--lime-band" id="careers-band" aria-labelledby="careers-band-title">
      <div class="column band-row">
        <div class="stack">
          <h2 id="careers-band-title">Be Part of What’s Next in AI</h2>
          <p>We’re bringing together people passionate about AI innovation, solving complex business challenges and creating technology that makes a meaningful impact.</p>
        </div>
        <p><a class="btn btn--navy btn--small" href="<?= e(url('careers')) ?>">Explore career opportunities</a></p>
      </div>
    </section>

    <!-- Closing call to action — centered, two buttons -->
    <section class="section section--cta section--cta-closing section--dark" id="contact" aria-labelledby="cta-title">
      <div class="column cta-closing cta-closing--two">
        <div class="stack">
          <h2 id="cta-title">Building the Future of Intelligent Government Contracting</h2>
          <p>Discover how SYD can transform your bid and proposal capabilities.</p>
        </div>
        <p class="cta-closing__buttons">
          <a class="btn btn--outline btn--small" href="<?= e(url('product')) ?>">Explore the platform</a>
          <a class="btn btn--primary btn--small" href="<?= e(url('contact')) ?>">Book a demo</a>
        </p>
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
