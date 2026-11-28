<?php
/* CAREERS — SYD Careers page, rebuilt from the Careers desktop/tablet/mobile PDFs (2026-11-27).
   Résumé button: TODO route to the hiring mailbox or form once SYD supplies it. */
require_once dirname(__DIR__) . '/php/bootstrap.php';
$page = [
    'id'          => 'careers',
    'title'       => 'Careers',
    'description' => 'Join SYD and help build proprietary AI technology for government contracting.',
];
require SITE_ROOT . '/partials/head.php';
?>
<body>

<?php require SITE_ROOT . '/partials/header.php'; ?>

  <main id="main">

    <!-- Hero on photo (careers) — navy over office photo: label, title, one line, product capture -->
    <section class="section section--hero-product section--careers-hero section--dark" id="hero" aria-labelledby="hero-title">
      <div class="column hero-product">
        <div class="hero-product__text stack">
          <p class="eyebrow">Build the future with us</p>
          <h1 id="hero-title">Be Part of What’s Next in AI</h1>
          <p class="lead">We’re building a new generation of intelligent technology that changes how businesses compete, operate and grow.</p>
        </div>
        <div class="hero-product__visual">
          <figure class="capture">
            <img class="capture__img" src="<?= e(asset('assets/img/product-capture-mission-control.webp')) ?>" alt="SYD product screen: mission control view with six Digital Experts" width="1195" height="671">
          </figure>
        </div>
      </div>
    </section>

    <!-- Statement band (lime) — one centered paragraph -->
    <section class="section section--lime-band section--statement" id="statement" aria-label="Why SYD hires">
      <div class="column">
        <p class="statement">At SYD, we’re bringing together talented people who are passionate about AI innovation, solving complex business challenges and creating technology that makes a meaningful impact.</p>
      </div>
    </section>

    <!-- Title left, icon list right — three reasons to join -->
    <section class="section" id="why-join" aria-labelledby="why-title">
      <div class="column split split--top">
        <div class="stack">
          <p class="eyebrow">Careers</p>
          <h2 id="why-title">Why Join SYD?</h2>
        </div>
        <ul class="icon-list icon-list--dark">
          <li><span class="icon-list__icon"><svg class="icon icon--small" aria-hidden="true"><use href="<?= e(asset('assets/icons/sprite.svg')) ?>#icon-target"></use></svg></span><div><h3 class="icon-list__title">Innovate with Purpose</h3><p>Work on proprietary AI technology designed to solve real-world business challenges.</p></div></li>
          <li><span class="icon-list__icon"><svg class="icon icon--small" aria-hidden="true"><use href="<?= e(asset('assets/icons/sprite.svg')) ?>#icon-trend"></use></svg></span><div><h3 class="icon-list__title">Make an Impact</h3><p>Contribute to a growing technology company where your ideas, expertise and contributions matter.</p></div></li>
          <li><span class="icon-list__icon"><svg class="icon icon--small" aria-hidden="true"><use href="<?= e(asset('assets/icons/sprite.svg')) ?>#icon-layers"></use></svg></span><div><h3 class="icon-list__title">Build What’s Next</h3><p>Collaborate across AI engineering, product development and business strategy.</p></div></li>
        </ul>
      </div>
    </section>

    <!-- Open roles (tint) — title left, one navy role card right -->
    <section class="section section--tint" id="open-roles" aria-labelledby="roles-title">
      <div class="column split split--top">
        <div class="stack">
          <p class="eyebrow">Open roles</p>
          <h2 id="roles-title">Explore Career Opportunities</h2>
        </div>
        <article class="role-card stack">
          <h3>AI Engineer (Inference &amp; Architecture Focus)</h3>
          <p class="eyebrow">Engineering &amp; Technology</p>
          <p>Bilingual role · English and Spanish</p>
          <p>We’re looking for an AI Engineer with a strong understanding of the open-source ecosystem and large language model (LLM) architecture.</p>
          <p>The role calls for someone who learns quickly, enjoys testing new technologies and wants to specialize in efficient AI model deployment.</p>
          <p><a class="role-card__link" href="<?= e(url('ai-engineer')) ?>">View opportunity <span aria-hidden="true">→</span></a></p>
        </article>
      </div>
    </section>

    <!-- Closing call to action — centered, one button -->
    <section class="section section--cta section--cta-closing section--dark" id="contact" aria-labelledby="cta-title">
      <div class="column cta-closing cta-closing--two">
        <div class="stack">
          <h2 id="cta-title">Interested in Joining Our Team?</h2>
          <p>If you’re excited about what we’re building, we’d love to hear from you, even if there’s no current opportunity that matches your expertise.</p>
        </div>
        <!-- TODO: résumé destination (mailbox or form) pending -->
        <p class="cta-closing__buttons"><a class="btn btn--primary btn--small" href="<?= e(url('contact')) ?>">Send us your résumé</a></p>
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
