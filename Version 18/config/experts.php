<?php
/* DIGITAL EXPERTS — one entry per expert. Feeds the Product accordion, the profile pages and the footer links.
   Name, traits and quote come from SYD (2026-11-30). Taglines, the three "help you review" cards and the example
   questions are DRAFT copy, written from the Product page capability wording: SYD to confirm each one.
   Portraits: one per expert (900 x 681 webp). A null portrait shows a placeholder tile. */
return [
    'ai-ceo' => [
        'name'     => 'AI CEO',
        'role'     => 'Strategic Command',
        'traits'   => '',
        'quote'    => 'I help you step back from individual opportunities, see what’s in motion, and decide what deserves a closer look.',
        'tagline'  => 'See the whole bid pipeline.',
        'portrait' => 'assets/img/product-ai-ceo-portrait.webp',
        'cards'    => [
            ['Pipeline at a glance',     'See active bids and pipeline indicators together before diving into individual opportunities.'],
            ['Where to focus',           'Use the pipeline view to spot opportunities or gaps that deserve a closer look.'],
            ['Questions for your team',  'Bring the right questions to your next bid review. Your team keeps human control over every decision and step.'],
        ],
        'example'  => 'Which active bids need a closer look before our next review?',
    ],
    'ai-opportunity-scout' => [
        'name'     => 'Opportunity Scout',
        'role'     => 'Opportunity discovery',
        'traits'   => 'Curious, selective',
        'quote'    => 'I find opportunities that fit your business and bring the strongest matches forward for review.',
        'tagline'  => 'Find the opportunities that fit.',
        'portrait' => 'assets/img/product-ai-opportunity-scout-portrait.webp',
        'cards'    => [
            ['Matched to your company',  'Compare SAM.gov opportunities with your Company DNA.'],
            ['Filtered to your market',  'Narrow results by NAICS code and set-aside.'],
            ['Strongest matches first',  'Review opportunity fit scores and keep watching the opportunities that matter.'],
        ],
        'example'  => 'Which new opportunities fit our capabilities this week?',
    ],
    'ai-capture-analyst' => [
        'name'     => 'Capture Analyst',
        'role'     => 'Bid qualification and capture',
        'traits'   => 'Analytical, candid',
        'quote'    => 'I assess eligibility, competitive fit, and team capacity so you can see what makes a pursuit worth considering.',
        'tagline'  => 'See what makes a pursuit worth considering.',
        'portrait' => 'assets/img/product-ai-capture-analyst-portrait.webp',
        'cards'    => [
            ['Eligibility',        'Review contractor eligibility and qualification gaps before you commit.'],
            ['Competitive fit',    'Look at competitor and incumbent analysis next to your own differentiators.'],
            ['Team capacity',      'Weigh readiness and capacity as part of a Go/No-Go assessment.'],
        ],
        'example'  => 'Is this pursuit a good fit for our team right now?',
    ],
    'ai-proposal-manager' => [
        'name'     => 'Proposal Manager',
        'role'     => 'Requirements and evidence',
        'traits'   => 'Organized, exacting',
        'quote'    => 'I connect solicitation requirements to your responses and supporting evidence, and flag changes before submission.',
        'tagline'  => 'Keep requirements, responses and evidence connected.',
        'portrait' => 'assets/img/product-ai-proposal-manager-portrait.webp',
        'cards'    => [
            ['Requirements mapped',  'Connect solicitation requirements to your responses.'],
            ['Evidence linked',      'Tie proposal statements to supporting company evidence.'],
            ['Changes flagged',      'Spot changes before submission so your team can respond.'],
        ],
        'example'  => 'Which requirements still lack a response or supporting evidence?',
    ],
    'ai-pricing-contracts-specialist' => [
        'name'     => 'Pricing & Contracts Specialist',
        'role'     => 'Pricing and contract terms',
        'traits'   => 'Precise, practical',
        'quote'    => 'I organize rates, costs, and pricing assumptions so your team can explain how the bid was priced.',
        'tagline'  => 'Explain how the bid was priced.',
        'portrait' => 'assets/img/product-ai-pricing-contracts-specialist-portrait.webp',
        'cards'    => [
            ['Rates and costs organized',  'Keep rates, costs and pricing assumptions in one place.'],
            ['Assumptions documented',     'Record the scenarios and contingencies behind the price.'],
            ['Contract terms in view',     'Review contract clauses and required documentation alongside pricing.'],
        ],
        'example'  => 'What assumptions sit behind our proposed price?',
    ],
    'ai-project-manager' => [
        'name'     => 'Project Manager',
        'role'     => 'From proposal to delivery',
        'traits'   => 'Steady, proactive',
        'quote'    => 'I carry proposal commitments into delivery and flag schedule, scope, or cost changes early.',
        'tagline'  => 'Carry commitments into delivery.',
        'portrait' => 'assets/img/product-ai-project-manager-portrait.webp',
        'cards'    => [
            ['Commitments carried forward',  'Bring proposal commitments into delivery planning.'],
            ['Schedule watched',             'Flag schedule changes early.'],
            ['Scope and cost watched',       'Flag scope or cost changes early.'],
        ],
        'example'  => 'Which proposal commitments are at risk in delivery?',
    ],
];
