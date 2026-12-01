<?php
/* HEADER — skip link + site header: logo | menu | search, theme toggle, Book a demo.
   Menu, logo and company details come from config/site.php. */
$current = $page['id'] ?? '';
$sprite  = asset('assets/icons/sprite.svg');
?>
  <a class="skip-link" href="#main">Skip to main content</a>

  <header class="section section--header">
    <div class="column">

      <?= render_logo() ?>

      <nav class="nav" aria-label="Main">
        <button class="nav__toggle" type="button"
                aria-expanded="false" aria-controls="nav-list"
                data-js="nav-toggle">Menu</button>
        <?= render_menu(config('menu', []), $current) ?>
      </nav>

      <div class="header-actions">
        <!-- TODO: Search is in the design but not built; the link goes nowhere until a search page exists -->
        <a class="header-search" href="#">Search</a>
        <button class="theme-toggle" type="button" data-js="theme-toggle" aria-label="Switch to light theme" aria-pressed="false">
          <svg class="theme-toggle__icon theme-toggle__icon--sun icon" aria-hidden="true"><use href="<?= e($sprite) ?>#icon-sun"></use></svg>
          <svg class="theme-toggle__icon theme-toggle__icon--moon icon" aria-hidden="true"><use href="<?= e($sprite) ?>#icon-moon"></use></svg>
        </button>
        <!-- TODO: Book a demo routes to HubSpot (link pending) -->
        <a class="btn btn--primary btn--small" href="<?= e(url('contact')) ?>">Book a demo</a>
      </div>

    </div>
  </header>
