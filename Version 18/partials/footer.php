<?php
/* FOOTER — navy band with a lime top line: brand + invitation, two link columns, legal line.
   Links are written here (not read from the menu) so the footer can group them by topic.
   Company address, phone and email show only once real values are in config/site.php (no [bracket] text). */
$current = $page['id'] ?? '';
$co = config('company', []);
$real = function ($v) { return $v !== '' && strpos((string) $v, '[') === false; };
$cols = [
    'Product' => [
        ['Overview',          'product'],
        ['See how it works',   'product#overview-video'],
        ['Ask us for more information', 'contact'],
    ],
    'Company' => [
        ['About',             'about'],
        ['Careers',           'careers'],
        ['AI Engineer role',  'ai-engineer'],
        ['Contact',           'contact'],
    ],
];
?>
  <footer class="section section--footer">
    <div class="column footer">

      <div class="footer__brand stack">
        <a class="logo" href="<?= e(url('index')) ?>" aria-label="<?= e(config('site_name')) ?> home">
          <img class="logo__img--dark" src="<?= e(asset('assets/img/syd-logo-white.png')) ?>" alt="<?= e(config('site_name')) ?>" width="140" height="44">
          <img class="logo__img--light" src="<?= e(asset('assets/img/syd-logo.png')) ?>" alt="" width="140" height="44">
        </a>
        <p class="footer__tagline">SYD Bid: AI bid and proposal software for government contracting, built on SYD technology.</p>
        <p><a class="btn btn--primary btn--small" href="<?= e(url('contact')) ?>">Ask us for more information</a></p>
      </div>

<?php foreach ($cols as $title => $links): ?>
      <nav class="footer__col" aria-label="<?= e($title) ?>">
        <p class="footer__heading"><?= e($title) ?></p>
        <ul class="footer__list">
<?php foreach ($links as [$label, $href]): ?>
          <li><a class="footer__link" href="<?= e(url($href)) ?>"<?= $href === $current ? ' aria-current="page"' : '' ?>><?= e($label) ?></a></li>
<?php endforeach; ?>
        </ul>
      </nav>
<?php endforeach; ?>

<?php if ($real($co['address'] ?? '') || $real($co['phone'] ?? '') || $real($co['email'] ?? '')): ?>
      <address class="footer__col footer__address">
        <p class="footer__heading"><?= e($co['name'] ?? '') ?></p>
<?php if ($real($co['address'] ?? '')): ?>        <?= e($co['address']) ?><br>
<?php endif; ?>
<?php if ($real($co['phone'] ?? '')): ?>        <a href="tel:<?= e(preg_replace('/[^0-9+]/', '', (string) $co['phone'])) ?>"><?= e($co['phone']) ?></a><br>
<?php endif; ?>
<?php if ($real($co['email'] ?? '')): ?>        <a href="mailto:<?= e($co['email']) ?>"><?= e($co['email']) ?></a>
<?php endif; ?>
      </address>
<?php endif; ?>

    </div>

    <div class="column">
      <p class="legal footer__legal">&copy; <span data-js="year"><?= e(date('Y')) ?></span> <?= e(config('site_name')) ?>. All rights reserved.<?php foreach (config('legal', []) as $l): ?> &middot; <a href="<?= e(url((string) $l['href'])) ?>"><?= e($l['label']) ?></a><?php endforeach; ?><?php if (analytics_enabled()): ?> &middot; <button class="consent-link" type="button" data-js="consent-open">Cookie settings</button><?php endif; ?></p>
    </div>
  </footer>
