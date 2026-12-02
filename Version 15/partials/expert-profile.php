<?php
/* EXPERT PROFILE — shared body of every Digital Expert page.
   Each pages/ai-*.php sets $expertKey (a key of config/experts.php) and requires this file.
   Layout: hero (name, tagline, quote, portrait) -> three cards -> example question. */
$experts = require SITE_ROOT . '/config/experts.php';
$expert  = $experts[$expertKey];
$portrait = $expert['portrait'] ?? null;
?>
<body>

<?php require SITE_ROOT . '/partials/header.php'; ?>

  <main id="main">

    <!-- Expert profile hero — back link, name, tagline, the expert's own words, portrait with caption -->
    <section class="section hero hero--left hero--product" id="hero" aria-labelledby="hero-title">
      <div class="column expert-hero">
        <div class="expert-hero__text stack">
          <p><a class="back-link" href="<?= e(url('product')) ?>"><svg class="icon icon--small" aria-hidden="true"><use href="<?= e(asset('assets/icons/sprite.svg')) ?>#icon-arrow-left"></use></svg> Back to Product</a></p>
          <p class="eyebrow">Digital Expert<?= $expert['traits'] !== '' ? ' · ' . e($expert['traits']) : '' ?></p>
          <h1 id="hero-title"><?= e($expert['name']) ?></h1>
          <p class="expert-hero__tagline"><?= e($expert['tagline']) ?></p>
          <p class="lead">“<?= e($expert['quote']) ?>”</p>
        </div>
        <figure class="expert-hero__figure">
          <?php if ($portrait): ?>
          <img src="<?= e(asset($portrait)) ?>" alt="Portrait of the <?= e($expert['name']) ?> Digital Expert" width="900" height="681">
          <?php else: ?>
          <!-- TODO: replace the placeholder tile with the approved portrait -->
          <span class="expert-hero__placeholder" aria-hidden="true"><svg class="icon icon--large" aria-hidden="true"><use href="<?= e(asset('assets/icons/sprite.svg')) ?>#icon-person-card"></use></svg></span>
          <?php endif; ?>
          <figcaption><?= e($expert['name']) ?> · <?= e($expert['role']) ?></figcaption>
        </figure>
      </div>
    </section>

    <!-- Three cards — what the expert helps you review -->
    <section class="section" id="review" aria-labelledby="review-title">
      <div class="column stack">
        <h2 id="review-title">What I help you review</h2>
        <ul class="grid grid--3">
          <?php foreach ($expert['cards'] as [$cardTitle, $cardText]): ?>
          <li class="card card--bar">
            <h3><?= e($cardTitle) ?></h3>
            <p><?= e($cardText) ?></p>
          </li>
          <?php endforeach; ?>
        </ul>
      </div>
    </section>

    <!-- Example question — one quoted question and a button back to Product -->
    <section class="section" id="example" aria-labelledby="example-title">
      <div class="column example-question">
        <div class="stack">
          <p class="eyebrow" id="example-title">Example question</p>
          <blockquote class="example-question__text">“<?= e($expert['example']) ?>”</blockquote>
        </div>
        <p><a class="btn btn--blue btn--small" href="<?= e(url('product')) ?>">Back to Product</a></p>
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
