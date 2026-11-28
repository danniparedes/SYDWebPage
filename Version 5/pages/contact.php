<?php
/* CONTACT — one invitation and one form (Daniel's brief, 2026-11-27): book a demo or ask for a meeting.
   BACKEND: the form posts to php/handlers/contact.php. Mail driver is "log" until SYD supplies the inbox
   (config/site.local.php). TODO: HubSpot form or inbox routing pending. */
require_once dirname(__DIR__) . '/php/bootstrap.php';
$page = [
    'id'          => 'contact',
    'title'       => 'Book a Demo or Meeting',
    'description' => 'Ask SYD for a demo or a meeting to see how company knowledge, specialized AI and proposal verification fit your government contracting process.',
];
require SITE_ROOT . '/partials/head.php';
?>
<body>

<?php require SITE_ROOT . '/partials/header.php'; ?>

  <main id="main">

    <!-- Contact invitation + form — navy band: invitation text on the left, white form card on the right -->
    <section class="section section--contact section--dark" id="contact" aria-labelledby="contact-title">
      <div class="column contact">
        <div class="contact__text stack">
          <p class="eyebrow">Contact</p>
          <h1 id="contact-title">See SYD in action.</h1>
          <p class="lead">Ask us for a demo or a meeting. See how SYD brings company knowledge, specialized AI, and proposal verification into your government contracting process.</p>
          <p>Tell us a little about your team and what you would like to see. We will take it from there.</p>
        </div>

        <div class="contact__card">
          <form class="form" action="php/handlers/contact.php" method="post" data-js="form">
            <div class="form__field">
              <label class="form__label" for="cf-interest">I would like to</label>
              <select class="form__control" id="cf-interest" name="interest">
                <option value="demo">Book a demo</option>
                <option value="meeting">Schedule a meeting</option>
              </select>
            </div>
            <div class="form__row">
              <div class="form__field">
                <label class="form__label form__label--required" for="cf-name">Name</label>
                <input class="form__control" id="cf-name" name="name" type="text" autocomplete="name" required>
              </div>
              <div class="form__field">
                <label class="form__label form__label--required" for="cf-email">Work email</label>
                <input class="form__control" id="cf-email" name="email" type="email" autocomplete="email" required>
              </div>
            </div>
            <div class="form__field">
              <label class="form__label" for="cf-company">Company</label>
              <input class="form__control" id="cf-company" name="company" type="text" autocomplete="organization">
            </div>
            <div class="form__field">
              <label class="form__label" for="cf-message">Message</label>
              <textarea class="form__control form__control--area" id="cf-message" name="message"></textarea>
            </div>
            <!-- Spam trap: hidden from people, bots tend to fill it. The PHP side
                 rejects any message where this field is not empty. -->
            <div class="visually-hidden" aria-hidden="true">
              <label>Leave this field empty <input name="website" type="text" tabindex="-1" autocomplete="off"></label>
            </div>
            <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
            <input type="hidden" name="source_page" value="<?= e($page['id']) ?>.php">
            <div class="form__status" role="status" data-js="form-status" hidden></div>
            <p><button class="btn btn--primary" type="submit" data-loading-label="Sending…">Send request</button></p>
          </form>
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
