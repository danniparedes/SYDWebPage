<?php
/* AI CEO — Digital Expert profile, from the Product page set (page 3 of the Product PDF, 2026-11-27). */
require_once dirname(__DIR__) . '/php/bootstrap.php';
$page = [
    'id'          => 'ai-ceo',
    'title'       => 'AI CEO — Strategic Command',
    'description' => 'Meet the AI CEO, the SYD Digital Expert who helps you see the whole bid pipeline.',
];
require SITE_ROOT . '/partials/head.php';
?>
<body>

<?php require SITE_ROOT . '/partials/header.php'; ?>

  <main id="main">

    <!-- Expert profile hero — navy band: back link, name, one-line promise, portrait with caption -->
    <section class="section section--dark section--expert-hero" id="hero" aria-labelledby="hero-title">
      <div class="column expert-hero">
        <div class="expert-hero__text stack">
          <p><a class="back-link" href="<?= e(url('product')) ?>"><svg class="icon icon--small" aria-hidden="true"><use href="<?= e(asset('assets/icons/sprite.svg')) ?>#icon-arrow-left"></use></svg> Back to Product</a></p>
          <p class="eyebrow">Digital Expert</p>
          <h1 id="hero-title">AI CEO</h1>
          <p class="expert-hero__tagline">See the whole bid pipeline.</p>
          <p class="lead">I help you step back from individual opportunities, see what’s in motion, and decide what deserves a closer look.</p>
        </div>
        <figure class="expert-hero__figure">
          <img src="<?= e(asset('assets/img/product-ai-ceo-portrait.webp')) ?>"
               alt="Portrait of the AI CEO Digital Expert" width="900" height="681">
          <figcaption>AI CEO · Strategic Command</figcaption>
        </figure>
      </div>
    </section>

    <!-- Three tint cards — what the expert helps you review -->
    <section class="section" id="review" aria-labelledby="review-title">
      <div class="column stack">
        <h2 id="review-title">What I help you review</h2>
        <ul class="grid grid--3">
          <li class="card card--tint card--bar">
            <h3>Pipeline at a glance</h3>
            <p>See active bids and pipeline indicators together before diving into individual opportunities.</p>
          </li>
          <li class="card card--tint card--bar">
            <h3>Where to focus</h3>
            <p>Use the pipeline view to spot opportunities or gaps that deserve a closer look.</p>
          </li>
          <li class="card card--tint card--bar">
            <h3>Questions for your team</h3>
            <p>Bring the right questions to your next bid review. Your team makes the final call.</p>
          </li>
        </ul>
      </div>
    </section>

    <!-- Example question — navy band: one quoted question and a button back to Product -->
    <section class="section section--dark section--example" id="example" aria-labelledby="example-title">
      <div class="column example-question">
        <div class="stack">
          <p class="eyebrow" id="example-title">Example question</p>
          <blockquote class="example-question__text">“Which active bids need a closer look before our next review?”</blockquote>
        </div>
        <p><a class="btn btn--primary btn--small" href="<?= e(url('product')) ?>">Back to Product</a></p>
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
