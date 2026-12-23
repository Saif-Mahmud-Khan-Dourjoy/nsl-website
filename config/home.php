<?php

/*
|--------------------------------------------------------------------------
| Home page static content
|--------------------------------------------------------------------------
| Copy from design/tokens.md. Image paths are relative to resources/images
| and resolved with Vite::asset() in the views.
*/

return [

    'services' => [
        'User Experience Design',
        'Mobile App Development',
        'Web Application Development',
        'Enterprise Application & SaaS Development',
        'AI/ML Applications',
        'Cloud & DevOps',
    ],

    'expertise' => [
        'intro' => 'From product discovery and experience design to software development, deployment and ongoing support, we deliver technology solutions tailored to your business needs.',
        'cards' => [
            ['title' => 'User Experience Design', 'lines' => ['User Experience', 'Design'], 'image' => 'expertise/ux-design.webp'],
            ['title' => 'Mobile App Development', 'lines' => ['Mobile App', 'Development'], 'image' => 'expertise/mobile-app.webp'],
            ['title' => 'Web Application Development', 'lines' => ['Web Application', 'Development'], 'image' => 'expertise/web-design.webp'],
            ['title' => 'Enterprise Application & SaaS Development', 'lines' => ['Enterprise Application', '& SaaS Development'], 'image' => 'expertise/saas.webp'],
            ['title' => 'AI/ML Applications', 'lines' => ['AI/ML', 'Applications'], 'image' => 'expertise/ai-ml.webp'],
            // Uses the old Enterprise image until a Cloud & DevOps image is supplied (design/MISSING.md).
            ['title' => 'Cloud & DevOps', 'lines' => ['Cloud &', 'DevOps'], 'image' => 'expertise/enterprise.webp'],
        ],
    ],

    'benefits' => [
        'plans' => [
            'title' => 'Flexible Project Engagement Solutions',
            'subtitle' => 'Choose an engagement model that fits your business needs and project goals.',
            'tabs' => [
                // Only Monthly is designed; Quarterly and Annually are placeholders (design/MISSING.md).
                // Kept free of cancellation and pricing claims until officially approved (content review 2026-12-20).
                'monthly' => ['label' => 'Monthly', 'bullets' => ['Short-term or evolving scope', 'Billed monthly']],
                'quarterly' => ['label' => 'Quarterly', 'bullets' => ['Three-month roadmap', 'Billed quarterly']],
                'annually' => ['label' => 'Annually', 'bullets' => ['Dedicated team all year', 'Billed yearly']],
            ],
        ],
        'revisions' => [
            'title' => 'Collaborative Development',
            'text' => 'Stay connected with our team through regular feedback and continuous improvements.',
            'channel' => 'landing-animation-feedback',
            'replies' => '3+',
            'messages' => [
                ['name' => 'Abid Hasan', 'time' => '2:47 PM', 'text' => 'Hey team — is the landing feedback finalized?', 'avatar' => 'avatars/chat-1.webp'],
                ['name' => 'Hafij Rahman', 'time' => '2:55 PM', 'text' => 'Yep, all set. Handing the build over today.', 'avatar' => 'avatars/chat-2.webp'],
                ['name' => 'Dana Whitcomb', 'time' => '3:03 PM', 'text' => 'Excited to see this rolled out.', 'avatar' => 'avatars/chat-3.webp'],
                ['name' => 'Hafij Rahman', 'time' => '2:55 PM', 'text' => 'Yep, all set. Handing the build over today.', 'avatar' => 'avatars/chat-4.webp'],
            ],
        ],
        'lifetime' => [
            'title' => 'Post Launch Support',
            'text' => 'Keep your solution running smoothly with ongoing maintenance, updates and technical support.',
            'checklist' => ['Ongoing maintenance', 'Regular updates', 'Technical support'],
        ],
        'skills' => [
            'title' => 'Multidisciplinary Expertise',
            // Disciplines with icons instead of sample people and stock photos (content review 2026-12-20).
            'disciplines' => [
                ['name' => 'Product & UX Design', 'role' => 'Research, UI/UX, prototyping', 'tags' => ['UX Research', 'Design System'], 'icon' => 'layers'],
                ['name' => 'Software Engineering', 'role' => 'Web, mobile and enterprise apps', 'tags' => ['Web', 'Mobile'], 'icon' => 'code'],
                ['name' => 'Cloud & DevOps', 'role' => 'Deployment and infrastructure', 'tags' => ['Cloud', 'CI/CD'], 'icon' => 'box'],
                ['name' => 'Quality Assurance', 'role' => 'Testing before every release', 'tags' => ['Manual', 'Automation'], 'icon' => 'check'],
            ],
        ],
        'team' => [
            'title' => 'Dedicated Project Team',
            'text' => 'Every project gets a dedicated team of specialists chosen for the problem, from kickoff to launch.',
            // Role chips instead of sample team photos (content review 2026-12-20).
            'roles' => ['Project Manager', 'Designers', 'Developers', 'QA Engineers'],
        ],
    ],

    // Defaults only: both are edited at the top of the admin Technologies page (settings table).
    'tech' => [
        'label' => 'Stack coverage',
        'text' => 'Forty-two technologies in house, mapped to the phase they belong in. We build against the stack you already trust — never around it.',
        // Technologies and phase cards are managed in the admin (Technologies, Phase cards).
    ],

    'contact' => [
        'intro' => 'Tell us about your project and our team will get back to you to discuss your goals, timeline and the best way to move forward.',
        'avatars' => ['avatars/kayum.webp', 'avatars/ashikur.webp', 'avatars/dourjoy.webp'],
        'more' => '5+',
        'referral_sources' => ['Google', 'Facebook', 'LinkedIn', 'Referral', 'Other'],
    ],

];
