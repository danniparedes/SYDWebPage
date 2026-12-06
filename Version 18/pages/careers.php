<?php
/* CAREERS — SYD Careers page, rebuilt from the Careers desktop/tablet/mobile PDFs (2026-11-27).
   Application form (#apply) with résumé upload added 2026-12-06 (Diego). */
require_once dirname(__DIR__) . '/php/bootstrap.php';
$page = [
    'id'          => 'careers',
    'title'       => 'Careers',
    'description' => 'Join SYD and help build proprietary AI technology and SYD Bid for government contracting.',
];
require SITE_ROOT . '/partials/head.php';
?>
<body>

<?php require SITE_ROOT . '/partials/header.php'; ?>

  <main id="main">

    <!-- Hero on photo (careers) — navy over office photo: label, title, one line, product capture -->
    <section class="section hero hero--careers" id="hero" aria-labelledby="hero-title">
      <div class="column">
        <div class="hero__text">
          <p class="eyebrow">Build the future with us</p>
          <h1 id="hero-title">Be Part of What’s Next in AI.</h1>
          <p class="lead">We’re building a new generation of intelligent technology that changes how businesses compete, operate and grow.</p>
        </div>
        <div class="hero__visual hero__visual--small">
          <figure class="capture">
            <img class="capture__img" src="<?= e(asset('assets/img/product-capture-mission-control.webp')) ?>" alt="SYD product screen: mission control view with the Digital Experts" width="1195" height="671">
          </figure>
        </div>
      </div>
    </section>

    <!-- Statement — one centered paragraph -->
    <section class="section band--tight statement-band" id="statement" aria-label="Why SYD hires">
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
          <li><span class="icon-list__icon"><svg class="icon icon--small" aria-hidden="true"><use href="<?= e(asset('assets/icons/sprite.svg')) ?>#icon-trend"></use></svg></span><div><h3 class="icon-list__title">Make an Impact</h3><p>Contribute to the development of a growing technology company where your ideas, expertise and contributions matter.</p></div></li>
          <li><span class="icon-list__icon"><svg class="icon icon--small" aria-hidden="true"><use href="<?= e(asset('assets/icons/sprite.svg')) ?>#icon-layers"></use></svg></span><div><h3 class="icon-list__title">Build What’s Next</h3><p>Collaborate with forward-thinking professionals across AI engineering, product development and business strategy.</p></div></li>
        </ul>
      </div>
    </section>

    <!-- Open roles — title left, one navy role card right -->
    <section class="section roles-band" id="open-roles" aria-labelledby="roles-title">
      <div class="column split split--top">
        <div class="stack">
          <p class="eyebrow">Open roles</p>
          <h2 id="roles-title">Explore Career Opportunities</h2>
        </div>
        <article class="role-card stack">
          <h3>AI Engineer (Inference &amp; Architecture Focus)</h3>
          <p class="eyebrow">Engineering &amp; Technology</p>
          <p>Language: Bilingual (English / Spanish)</p>
          <p>We are looking for an AI Engineer with a strong understanding of the Open Source ecosystem and Large Language Model (LLM) architecture.</p>
          <p>We need a professional with excellent learning agility who enjoys staying at the forefront of new technologies and wants to specialize in the efficient deployment of AI models.</p>
          <p><a class="role-card__link" href="<?= e(url('ai-engineer')) ?>">View opportunity <span aria-hidden="true">→</span></a></p>
        </article>
      </div>
    </section>

    <!-- Apply online (Diego, 2026-12-06): application form with résumé upload. Posts to php/handlers/careers.php.
         CRM integration (HubSpot) comes with the WordPress move; if it is not feasible, SYD creates a recruitment mailbox
         and sets forms.careers.to in config/site.php. -->
    <section class="section" id="apply" aria-labelledby="apply-title">
      <div class="column">
        <div class="section-head section-head--center">
          <p class="eyebrow">Apply online</p>
          <h2 id="apply-title">Send us your application</h2>
          <p class="section-head__text">Tell us about yourself and attach your résumé. We read every application.</p>
        </div>
        <div class="contact-card">
          <form class="form" action="php/handlers/careers.php" method="post" enctype="multipart/form-data" data-js="form"
                data-success="Thank you! We received your application and will be in touch if there is a fit.">
            <div class="form__row">
              <div class="form__field">
                <label class="form__label form__label--required" for="ap-first">First name</label>
                <input class="form__control" id="ap-first" name="first_name" type="text" autocomplete="given-name" placeholder="First name" required>
              </div>
              <div class="form__field">
                <label class="form__label form__label--required" for="ap-last">Last name</label>
                <input class="form__control" id="ap-last" name="last_name" type="text" autocomplete="family-name" placeholder="Last name" required>
              </div>
            </div>
            <div class="form__row">
              <div class="form__field">
                <label class="form__label form__label--required" for="ap-email">Email</label>
                <input class="form__control" id="ap-email" name="email" type="email" autocomplete="email" placeholder="you@email.com" required>
              </div>
              <div class="form__field">
                <label class="form__label" for="ap-phone">Phone</label>
                <input class="form__control" id="ap-phone" name="phone" type="tel" autocomplete="tel" placeholder="Phone number">
              </div>
            </div>
            <div class="form__field">
              <label class="form__label form__label--required" for="ap-role">Role</label>
              <select class="form__control" id="ap-role" name="role" required>
                <option value="" selected disabled>Select a role</option>
                <option>AI Engineer (Inference &amp; Architecture Focus)</option>
                <option>General application</option>
              </select>
            </div>
            <div class="form__field">
              <label class="form__label" for="ap-linkedin">LinkedIn profile</label>
              <input class="form__control" id="ap-linkedin" name="linkedin_url" type="url" placeholder="https://www.linkedin.com/in/your-name">
            </div>
            <div class="form__field">
              <label class="form__label form__label--required" for="ap-file">Résumé</label>
              <input class="form__control form__control--file" id="ap-file" name="attachment" type="file" accept=".pdf,.doc,.docx" required>
              <p class="form__hint">PDF, DOC or DOCX, up to 5 MB.</p>
            </div>
            <div class="form__field">
              <label class="form__label" for="ap-message">Anything you would like us to know</label>
              <textarea class="form__control form__control--area" id="ap-message" name="message" placeholder="Optional"></textarea>
            </div>
            <label class="form__check">
              <input type="checkbox" name="accept_terms" value="yes" required>
              <span>I agree that SYD may use these details to review my application, as described in the <a href="<?= e(url('privacy')) ?>">privacy policy</a>.</span>
            </label>
            <!-- Spam trap: hidden from people, bots tend to fill it. -->
            <div class="visually-hidden" aria-hidden="true">
              <label>Leave this field empty <input name="website" type="text" tabindex="-1" autocomplete="off"></label>
            </div>
            <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
            <input type="hidden" name="source_page" value="<?= e($page['id']) ?>.php">
            <div class="form__status" role="status" data-js="form-status" hidden></div>
            <p class="form__note">* Required fields</p>
            <p><button class="btn btn--primary btn--small" type="submit" data-loading-label="Sending…">Send application</button></p>
          </form>
        </div>
      </div>
    </section>

    <!-- Closing call to action — centered, one button -->
    <section class="section cta-band cta-band--knob cta-band--center" id="contact" aria-labelledby="cta-title">
      <div class="column">
        <div class="stack">
          <h2 id="cta-title">Interested in Joining Our Team?</h2>
          <p>If you’re excited about what we’re building, we’d love to hear from you, even if you don’t see a current opportunity that matches your expertise.</p>
        </div>
        <p class="cta-band__buttons"><a class="btn btn--primary btn--small" href="#apply">Apply Online</a></p>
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
