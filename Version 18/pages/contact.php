<?php
/* CONTACT — one invitation and one form (Daniel's brief, 2026-11-27): ask for more information or a meeting.
   BACKEND: the form posts to php/handlers/contact.php. Mail driver is "log" until SYD supplies the inbox
   (config/site.local.php). TODO: HubSpot form or inbox routing pending. */
require_once dirname(__DIR__) . '/php/bootstrap.php';
$page = [
    'id'          => 'contact',
    'title'       => 'Ask Us for More Information',
    'description' => 'Ask SYD for more information or a meeting to see how company knowledge, specialized AI and proposal verification fit your government contracting process.',
];
require SITE_ROOT . '/partials/head.php';
?>
<body>

<?php require SITE_ROOT . '/partials/header.php'; ?>

  <main id="main">

    <!-- Contact — centered invitation, then one form card (topic, name, work email, company, message) -->
    <section class="section hero hero--contact" id="contact" aria-labelledby="contact-title">
      <div class="column">
        <div class="hero__text">
          <p class="eyebrow">Contact SYD</p>
          <h1 id="contact-title">Let’s talk.</h1>
          <p class="lead">Ask about SYD Bid, request more information, or tell us how we can help.</p>
        </div>

        <div class="contact-card">
          <h2>Send us a message</h2>
          <form class="form" action="php/handlers/contact.php" method="post" data-js="form">
            <div class="form__row">
              <div class="form__field">
                <label class="form__label form__label--required" for="cf-first">First name</label>
                <input class="form__control" id="cf-first" name="first_name" type="text" autocomplete="given-name" placeholder="First name" required>
              </div>
              <div class="form__field">
                <label class="form__label form__label--required" for="cf-last">Last name</label>
                <input class="form__control" id="cf-last" name="last_name" type="text" autocomplete="family-name" placeholder="Last name" required>
              </div>
            </div>
            <div class="form__row">
              <div class="form__field">
                <label class="form__label form__label--required" for="cf-email">Work email</label>
                <input class="form__control" id="cf-email" name="email" type="email" autocomplete="email" placeholder="you@company.com" required>
              </div>
              <div class="form__field">
                <label class="form__label" for="cf-company">Company</label>
                <input class="form__control" id="cf-company" name="company" type="text" autocomplete="organization" placeholder="Company name">
              </div>
            </div>
            <div class="form__field">
              <label class="form__label form__label--required" for="cf-topic">Inquiry type</label>
              <!-- Eight categories approved by Diego (2026-12-06). The choice leads the email subject so messages can be routed;
                   CRM classification and routing come with the WordPress move. -->
              <select class="form__control" id="cf-topic" name="topic" required>
                <option value="" selected disabled>Select an inquiry type</option>
                <option>Product Information</option>
                <option>Sales and Pricing</option>
                <option>Strategic Partnerships</option>
                <option>Investor Relations</option>
                <option>Technical Support</option>
                <option>Careers</option>
                <option>General Inquiries</option>
                <option>Early Access and Pilot Programs</option>
              </select>
            </div>
            <div class="form__field">
              <label class="form__label form__label--required" for="cf-message">Message</label>
              <textarea class="form__control form__control--area" id="cf-message" name="message" placeholder="Tell us how we can help" required></textarea>
            </div>
            <!-- Spam trap: hidden from people, bots tend to fill it. The PHP side
                 rejects any message where this field is not empty. -->
            <div class="visually-hidden" aria-hidden="true">
              <label>Leave this field empty <input name="website" type="text" tabindex="-1" autocomplete="off"></label>
            </div>
            <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
            <input type="hidden" name="source_page" value="<?= e($page['id']) ?>.php">
            <div class="form__status" role="status" data-js="form-status" hidden></div>
            <p class="form__note">* Required fields</p>
            <p><button class="btn btn--primary btn--small" type="submit" data-loading-label="Sending…">Send message</button></p>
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
