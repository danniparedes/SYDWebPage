<?php
/* ==========================================================================
   SITE CONFIG — the one place you edit per project (PHP stage)
   What    : site name, contact details, menu, switches, mail, forms.
   Secrets : do NOT put passwords here. Put them in config/site.local.php
             (copy site.local.example.php). That file is never shared or
             committed, and its values replace the ones below.
   Pages   : in menu and links write the page name WITHOUT extension
             ('contact', not 'contact.php'). The page file is pages/contact.php.
   ========================================================================== */
return [

    'site_name'   => 'SYD Technology Group',
    'description' => 'SYD Bid brings opportunity discovery, bid qualification, capture strategy and proposal development into one workflow for government contractors.',
    'lang'        => 'en',
    /* How page links look:
       'query'  index.php?p=contact   works on ANY server (default)
       'pretty' /contact              needs the .htaccess rewrite (Apache) or an equivalent nginx rule */
    'routing'     => 'query',
    'base_path'   => null,            // null = detected. Set '/folder' only if detection is wrong

    /* ---- Search engines and link previews (all optional) ----
       site_url     Full address of the live site, no slash at the end: 'https://clientdomain.com'.
                    Needed for the canonical link, the share image and /sitemap.xml.
       indexable    true = search engines may list the site. Set false on test/staging copies:
                    adds noindex to every page and makes /robots.txt say "keep out".
       favicon      Browser tab icon: PNG or SVG in assets/img/ (tag is left out if the file is missing).
       apple_touch  iPhone home-screen icon: PNG, 180 x 180.
       share_image  Picture shown when a link is shared on WhatsApp, Facebook, LinkedIn: 1200 x 630. */
    'seo' => [
        'site_url'    => '',
        'indexable'   => false,
        'favicon'     => 'assets/img/favicon.png',
        'apple_touch' => 'assets/img/apple-touch-icon.png',
        'share_image' => 'assets/img/share.jpg',
    ],

    /* ---- Logo. Leave src empty to show the LOGO placeholder ---- */
    'logo' => ['src' => 'assets/img/syd-logo.png', 'src_dark' => 'assets/img/syd-logo-white.png', 'alt' => 'SYD Technology Group', 'width' => 76, 'height' => 24, 'tagline' => "TECHNOLOGY\nGROUP"],

    /* ---- Company details (footer) ---- */
    'company' => [
        'name'    => 'SYD Technology Group',
        'address' => '[Street address, City, Country]',
        'phone'   => '[Phone]',
        'email'   => 'info@sydtechgroup.com',   // general corporate mailbox (Diego, 2026-12-06)
    ],

    /* ---- Analytics (optional). An empty ID = that tool is off. Both empty = no tracking and no cookie banner.
          The tools start ONLY after the visitor presses Accept in the cookie banner (Reject = nothing loads).
          ga4         Google Analytics 4 measurement ID, like 'G-XXXXXXXXXX'
          meta_pixel  Meta (Facebook) pixel ID, digits only
          Put the client's own IDs in config/site.local.php if you prefer to keep them out of the shared file. ---- */
    'analytics' => [
        'ga4'        => '',
        'meta_pixel' => '',
    ],

    /* ---- Legal links (footer line). Pages: pages/privacy.php, pages/terms.php.
          Remove a line if the client does not need that page (and delete the page). ---- */
    'legal' => [
        ['label' => 'Privacy policy', 'href' => 'privacy'],
        ['label' => 'Terms of use',   'href' => 'terms'],
    ],

    /* ---- Social profiles (header + footer). Empty URL = icon not shown.
          Supported keys: facebook, instagram, linkedin ---- */
    'social' => [
        'facebook'  => '',
        'instagram' => '',
        'linkedin'  => '',
    ],

    /* ---- Overview video ("See how it works").
          link   page where the video plays; opens in a new tab. Used when 'embed' is empty.
          embed  address for a pop-up player. For SharePoint or OneDrive: open the video, Share > Embed, copy the
                 address inside src="..." (stream.aspx links cannot be shown inside a page). Empty = no pop-up. ---- */
    'video' => [
        'link'  => 'https://sydt-my.sharepoint.com/personal/smarin_sydtechgroup_com/_layouts/15/stream.aspx?id=%2Fpersonal%2Fsmarin%5Fsydtechgroup%5Fcom%2FDocuments%2Fsergiovideo2%2Emp4',
        'embed' => '',
    ],

    /* ---- Chat bubble (WhatsApp). number: digits only, country code first ---- */
    'whatsapp' => [
        'number' => '[WHATSAPP-NUMBER]',
        'text'   => 'Hello, I have a question.',
    ],

    /* ---- Main menu. One level of children only.
          Order: the visitor's journey (Home first). The Library group is A to Z: keep it that way.
          'footer' => false keeps an item out of the footer sitemap. ---- */
    'menu' => [
        ['label' => 'Home',     'href' => 'index'],
        ['label' => 'Products', 'href' => 'product'],
        ['label' => 'See how it works', 'href' => 'product#overview-video'],
        ['label' => 'Company',  'href' => 'about', 'children' => [
            ['label' => 'About',   'href' => 'about'],
            ['label' => 'Careers', 'href' => 'careers'],
        ]],
        ['label' => 'Contact',  'href' => 'contact'],
    ],

    /* ---- Switches: true = show, false = hide (same names as data-feature in the HTML) ---- */
    'features' => [
        'chatBubble'         => false,
        'proof'              => false,   // hidden until SYD has approved customer logos, testimonials and case studies
        'form.aboutYou'      => true,
        'form.request'       => true,
        'form.details'       => true,
        'form.preferences'   => true,
        'form.address'       => true,
        'form.attachment'    => true,
        'form.consent'       => true,
        'form.antispam'      => true,
        'newsletter'         => true,
        'store.filters'      => true,
        'store.cart'         => true,
        'store.trust'        => true,
        'post.author'        => true,
        'post.related'       => true,
        'admissions.dates'   => true,
        'admissions.tuition' => true,
        'admissions.faq'     => true,
        'admissions.form'    => true,
    ],

    /* ---- Mail ----
       driver: 'log'       writes emails to storage/logs/mail.log (testing; sends nothing)
               'mail'      PHP mail(): works on most shared hosting, weakest deliverability
               'phpmailer' real SMTP through the PHPMailer library (see docs, Conventions 21)
       from  : an address on YOUR domain (mail from other domains is often rejected). */
    'mail' => [
        'driver'    => 'log',
        'to'        => 'info@sydtechgroup.com',   // where form messages arrive
        'from'      => 'no-reply@example.com',
        'from_name' => 'SYD Technology Group',
        'smtp'      => ['host' => '', 'port' => 587, 'secure' => 'tls', 'user' => '', 'pass' => ''],
    ],

    /* ---- Forms: one entry per handler in php/. Any other field in the form is
          included in the email automatically (field names are the contract). ---- */
    'forms' => [
        'contact' => [
            'required' => ['first_name', 'last_name', 'email', 'topic', 'message'],
            'subject'  => 'New message from the website',
            'subject_prefix_field' => 'topic',   // the inquiry type leads the subject, so mail can be sorted and routed
            'success'  => 'Thank you! We received your message and will reply soon.',
            'store'    => true,        // keep a copy in storage/submissions/
            'uploads'  => true,        // accept the optional "attachment" file
        ],
        /* Careers application (Diego, 2026-12-06): résumé upload required. CRM link comes with the WordPress move;
           until then applications are emailed to mail.to and a copy is kept in storage/. A dedicated
           recruitment mailbox can be set here with 'to' if SYD creates one. */
        'careers' => [
            'required' => ['first_name', 'last_name', 'email', 'role', 'accept_terms'],
            'subject'  => 'New job application from the website',
            'subject_prefix_field' => 'role',
            'success'  => 'Thank you! We received your application and will be in touch if there is a fit.',
            'store'    => true,
            'uploads'  => true,
            'upload_required' => true,
            'max_bytes'  => 5242880,                       // 5 MB
            'extensions' => ['pdf', 'doc', 'docx'],
            // 'to'    => 'careers@sydtechgroup.com',      // optional: a dedicated recruitment mailbox
        ],
        'admissions' => [
            'required' => ['parent_name', 'email', 'phone', 'student_name', 'level', 'accept_terms'],
            'subject'  => 'New admissions inquiry',
            'success'  => 'Thank you! The admissions team will contact you soon.',
            'store'    => true,
            'uploads'  => false,
            // 'to'    => 'admissions@example.com',   // optional: a different recipient
        ],
        'newsletter' => [
            'type'     => 'subscribe', // saves unique emails to storage/newsletter.csv
            'required' => ['email'],
            'subject'  => 'New newsletter subscriber',
            'success'  => 'Thanks for subscribing!',
            'notify'   => false,       // true = also email each new subscriber to mail.to
        ],
    ],

    /* ---- Uploads (contact form "attachment") ---- */
    'uploads' => [
        'max_bytes'  => 2097152,       // DECIDE per project (2 MB here); also check the server's upload_max_filesize
        'extensions' => ['pdf', 'jpg', 'jpeg', 'png'],
    ],

    /* ---- Protection ---- */
    'security' => [
        'secret'       => 'change-me-in-site.local.php',   // random text; hashes visitor IPs
        'rate_max'     => 5,           // max submissions per visitor...
        'rate_window'  => 600,         // ...in this many seconds
        'check_origin' => true,        // reject forms posted from another website
    ],

    'debug' => false,                  // true only while developing: shows PHP errors
    'storage_dir' => dirname(__DIR__) . '/storage',
];
