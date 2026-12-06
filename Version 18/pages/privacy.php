<?php
/* PRIVACY — Privacy policy. Header, footer, menu and chat bubble come from partials/ and config/site.php.
   STRUCTURE ONLY: this is a starting outline, not legal advice. SYD (or its lawyer) confirms the
   final text; replace every [bracket] and delete what does not apply. Linked from the footer through
   config/site.php > legal. */
require_once dirname(__DIR__) . '/php/bootstrap.php';
$page = ['id' => 'privacy', 'title' => 'Privacy policy', 'description' => 'How the SYD corporate website handles the information you send us.'];
require SITE_ROOT . '/partials/head.php';
?>
<body>

<?php require SITE_ROOT . '/partials/header.php'; ?>

  <main id="main">

    <section class="section section--page-banner" id="page-banner" aria-labelledby="page-title">
      <div class="column stack">
        <nav aria-label="Breadcrumb">
          <ol class="breadcrumb">
            <li><a href="<?= url('index') ?>">Home</a></li>
            <li aria-current="page">Privacy policy</li>
          </ol>
        </nav>
        <h1 id="page-title">Privacy policy</h1>
        <p class="lead">What the SYD corporate website collects, why, and what you can ask of us.</p>
      </div>
    </section>

    <article class="section section--article" id="article" aria-label="Privacy policy">
      <div class="column stack stack--loose">
        <div class="prose">
          <p>Last updated: [Date: set when the final text is approved]</p>

          <h2>Scope of this policy</h2>
          <p>This policy applies only to the SYD corporate website. It explains what the website collects and why. It does not cover SYD Bid, customer data or AI processing: those are governed by separate documents, and nothing on this page describes how they work.</p>
          <?php /* Legal status (Diego, 2026-12-06): this page is limited to the corporate website. Any privacy policy or terms for SYD Bid,
               customer data or AI processing stays pending legal review and must not be added here. */ ?>

          <h2>Who we are</h2>
          <p>This website belongs to <?= e(config('company.name')) ?>. You can reach us at <a href="mailto:<?= e(config('company.email')) ?>"><?= e(config('company.email')) ?></a>.</p>

          <h2>What we collect, and why</h2>
          <ul>
            <li><strong>Contact form:</strong> your name, work email, company (optional), the inquiry type you choose and your message. We use it to answer your request and send it to the right person.</li>
            <li><strong>Careers application form:</strong> your name, email, phone (optional), the role you choose, your LinkedIn address (optional), your résumé file, an optional note, and your confirmation that we may use these details. We use them to review your application.</li>
            <li><strong>Spam protection:</strong> a scrambled code made from your internet address (never the address itself), kept for a short time to stop automatic abuse.</li>
          </ul>
          <p>We do not ask for payment details, government identity numbers or sensitive personal information through this website. Please do not include them in your message or résumé.</p>

          <h2>How we store it</h2>
          <p>Each message or application is emailed to <?= e(config('company.email')) ?> and a copy is saved on our web server, in a folder that visitors cannot open. Résumé files are stored the same way. We keep messages and applications for [how long, for example 12 months: to be confirmed]. [CONFIRM: if messages and applications also go to a CRM, name it here and describe who can see them.]</p>

          <h2>Who can see it</h2>
          <p>Our staff who answer messages and review applications ([roles]), and the companies that run our website and email ([hosting company], [email provider]). We do not sell your information.</p>

          <h2>Cookies and your browser</h2>
          <p>The site uses one technical cookie that keeps our forms safe. It is deleted when you close your browser. Your browser also remembers your light or dark display choice on your own device; we do not receive it.</p>
          <p>To show the site's fonts, your browser loads them from Google Fonts, so Google receives your internet address and browser details when a page opens.</p>
<?php $an = analytics_ids(); ?>
<?php if (analytics_enabled()): ?>
          <p>With your permission we also use:</p>
          <ul>
<?php if ($an['ga4'] !== ''): ?>
            <li><strong>Google Analytics</strong>, run by Google, to count visits and see which pages are used.</li>
<?php endif; ?>
<?php if ($an['meta_pixel'] !== ''): ?>
            <li><strong>Meta (Facebook) Pixel</strong>, run by Meta, to measure our advertising.</li>
<?php endif; ?>
          </ul>
          <p>They start only after you press Accept in the cookie banner. You can change your mind at any time with "Cookie settings" at the bottom of every page: Reject removes them.</p>
<?php else: ?>
          <p>The site does not use analytics or advertising cookies.</p>
<?php endif; ?>

          <h2>Links to other websites</h2>
          <p>Some links, such as the overview video, open pages run by other companies. Their own privacy policies apply there.</p>

          <h2>Your rights</h2>
          <p>You can ask to see, correct or delete the information we hold about you by writing to <a href="mailto:<?= e(config('company.email')) ?>"><?= e(config('company.email')) ?></a>. [Name the data-protection law that applies, with its extra rights: to be confirmed by SYD's lawyer.]</p>

          <h2>Changes</h2>
          <p>If we change this page, we update the date at the top.</p>
        </div>
      </div>
    </article>

  </main>

<?php
require SITE_ROOT . '/partials/footer.php';
require SITE_ROOT . '/partials/chat-bubble.php';
require SITE_ROOT . '/partials/scripts.php';
?>
</body>
</html>
