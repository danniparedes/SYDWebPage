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

    <!-- Job detail — pale blue band holding one white card with title, requirements, tech stack, mindset and apply button -->
    <section class="section section--tint section--job" id="job" aria-labelledby="job-title">
      <div class="column">
        <article class="job-card stack stack--loose">
          <header class="stack">
            <p><a class="back-link back-link--blue" href="<?= e(url('careers')) ?>"><svg class="icon icon--small" aria-hidden="true"><use href="<?= e(asset('assets/icons/sprite.svg')) ?>#icon-arrow-left"></use></svg> Back to careers</a></p>
            <p class="eyebrow eyebrow--bar">Engineering &amp; Technology</p>
            <h1 id="job-title">AI Engineer</h1>
            <p>Language: Bilingual (English / Spanish)</p>
            <p>We are looking for an AI Engineer with a strong understanding of the open-source ecosystem and large language model (LLM) architecture.</p>
            <p>We’re looking for someone who learns quickly, keeps up with new technologies and wants to specialize in efficient AI model deployment.</p>
          </header>
          <section class="job-card__part stack" aria-labelledby="req-title">
            <h2 id="req-title">Requirements</h2>
            <p>Background and experience: Technical background in software engineering, computer science, machine learning or a related field, with hands-on experience working with AI APIs and open-source models.</p>
            <p>Languages: Advanced or fluent Spanish and native or fluent English.</p>
            <p>Communication skills: Bridge engineering and business stakeholders. Explain complex technical concepts and architecture in clear language for nontechnical audiences.</p>
          </section>
          <section class="job-card__part stack" aria-labelledby="stack-title">
            <h2 id="stack-title">Core Tech Stack</h2>
            <ul class="list-bullets"><li>Proficiency in Python.</li><li>Familiarity with ecosystems like Hugging Face.</li><li>Knowledge of open-source model management.</li><li>Understanding of inference engine orchestration. Experience with vLLM is a plus.</li><li>Understanding of LoRA adapters, quantization and retrieval-augmented generation (RAG).</li><li>Knowledge of operational fine-tuning.</li></ul>
          </section>
          <section class="job-card__part stack" aria-labelledby="mindset-title">
            <h2 id="mindset-title">Mindset</h2>
            <p>We’re looking for someone who enjoys researching and testing new technologies and can tackle unfamiliar challenges to find effective solutions.</p>
          </section>
          <!-- TODO: Apply now destination (mailbox or form) pending -->
          <p><a class="btn btn--primary btn--small" href="<?= e(url('contact')) ?>">Apply now</a></p>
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
