<?php
/* AI ENGINEER — job detail page, rebuilt from the AI Engineer desktop PDF (2026-11-27). Apply button: TODO destination pending. */
require_once dirname(__DIR__) . '/php/bootstrap.php';
$page = [
    'id'          => 'ai-engineer',
    'title'       => 'AI Engineer',
    'description' => 'AI Engineer (Inference and Architecture Focus), bilingual English and Spanish, at SYD.',
];
require SITE_ROOT . '/partials/head.php';
?>
<body>

<?php require SITE_ROOT . '/partials/header.php'; ?>

  <main id="main">

    <!-- Job detail — one card with title, requirements, tech stack, mindset and apply button -->
    <section class="section job-band" id="job" aria-labelledby="job-title">
      <div class="column">
        <article class="job-card stack stack--loose">
          <header class="stack">
            <p><a class="back-link" href="<?= e(url('careers')) ?>"><svg class="icon icon--small" aria-hidden="true"><use href="<?= e(asset('assets/icons/sprite.svg')) ?>#icon-arrow-left"></use></svg> Back to careers</a></p>
            <p class="eyebrow eyebrow--bar">Engineering &amp; Technology</p>
            <h1 id="job-title">AI Engineer</h1>
            <p>Language: Bilingual (English / Spanish)</p>
            <p>We are looking for an AI Engineer with a strong understanding of the Open Source ecosystem and Large Language Model (LLM) architecture.</p>
            <p>We need a professional with excellent learning agility who enjoys staying at the forefront of new technologies and wants to specialize in the efficient deployment of AI models.</p>
          </header>
          <section class="job-card__part stack" aria-labelledby="req-title">
            <h2 id="req-title">Requirements</h2>
            <p><strong>Background/Experience:</strong> Technical background (Software Engineering, Computer Science, ML Engineer, or related fields) with hands-on experience working with AI APIs and open-source models.</p>
            <p><strong>Languages:</strong> Bilingual (Advanced/Fluent Spanish and Native/Fluent English).</p>
            <p><strong>Communication Skills:</strong> Ability to act as a bridge between the engineering team and stakeholders. You must be able to translate complex technical concepts and architecture details into clear, everyday language for non-technical audiences.</p>
          </section>
          <section class="job-card__part stack" aria-labelledby="stack-title">
            <h2 id="stack-title">Core Tech Stack</h2>
            <ul class="list-bullets"><li>Proficiency in Python.</li><li>Familiarity with ecosystems like Hugging Face.</li><li>Knowledge of open-source model management.</li><li>Conceptual and/or practical understanding of inference engine orchestration (vLLM is a huge plus).</li><li>Clear understanding of concepts such as LoRA adapters, Quantization, and RAG.</li><li>Knowledge of operational fine-tuning.</li></ul>
          </section>
          <section class="job-card__part stack" aria-labelledby="mindset-title">
            <h2 id="mindset-title">Mindset</h2>
            <p><strong>High learning agility (Learnability).</strong> We are looking for someone who enjoys researching, testing new technologies, and has the ability to tackle unknown challenges to find effective solutions.</p>
          </section>
          <!-- TODO: Apply now destination (mailbox or form) pending -->
          <p><a class="btn btn--primary btn--small" href="<?= e(url('contact')) ?>">Apply Now <span aria-hidden="true">→</span></a></p>
        </article>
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
