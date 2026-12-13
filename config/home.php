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
        'Mobile App Design & Development',
        'Web Design & Development',
        'SaaS Design & Development',
        'AI/ML Applications',
        'Enterprise Applications',
    ],

    'expertise' => [
        'intro' => 'From product thinking and experience design to development and launch, our specialists work together to move your digital product forward',
        'cards' => [
            ['title' => 'User Experience Design', 'lines' => ['User Experience', 'Design'], 'image' => 'expertise/ux-design.webp'],
            ['title' => 'Mobile App Design & Development', 'lines' => ['Mobile App Design &', 'Development'], 'image' => 'expertise/mobile-app.webp'],
            ['title' => 'Web Design & Development', 'lines' => ['Web Design &', 'Development'], 'image' => 'expertise/web-design.webp'],
            ['title' => 'SaaS Design & Development', 'lines' => ['SaaS Design &', 'Development'], 'image' => 'expertise/saas.webp'],
            ['title' => 'AI/ML Applications', 'lines' => ['AI/ML', 'Applications'], 'image' => 'expertise/ai-ml.webp'],
            ['title' => 'Enterprise Applications', 'lines' => ['Enterprise', 'Applications'], 'image' => 'expertise/enterprise.webp'],
        ],
    ],

    'benefits' => [
        'plans' => [
            'title' => 'Flexible engagement plans',
            'subtitle' => 'Pay your way',
            'tabs' => [
                // Only Monthly is designed; Quarterly and Annually are placeholders (design/MISSING.md).
                'monthly' => ['label' => 'Monthly', 'bullets' => ['No commitment', 'Billed monthly, cancel any time']],
                'quarterly' => ['label' => 'Quarterly', 'bullets' => ['Three-month roadmap', 'Billed quarterly, lower monthly rate']],
                'annually' => ['label' => 'Annually', 'bullets' => ['Dedicated team all year', 'Billed yearly, best rate']],
            ],
        ],
        'revisions' => [
            'title' => 'Unlimited revisions',
            'text' => 'Revise as often as the work needs it, with lifetime support after handoff.',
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
            'title' => 'Lifetime support',
            'text' => 'We stay on after launch — fixes, updates, and a team that still knows your product.',
            'checklist' => ['Ongoing updates', 'Priority response', 'Quarterly health check'],
        ],
        'skills' => [
            'title' => 'Diverse skill set',
            'people' => [
                ['name' => 'Sourov Dhali', 'role' => 'Product Designer', 'tags' => ['UX Specialist', 'Design System'], 'avatar' => 'avatars/contact-3.webp'],
                ['name' => 'Tanvir Ahmed', 'role' => 'Creative Director', 'tags' => ['Brand Design', 'Direction'], 'avatar' => 'avatars/skill-1.webp'],
                ['name' => 'Azaz Ahamed', 'role' => 'Sr Product Designer', 'tags' => ['UX Consultant', 'SaaS Design'], 'avatar' => 'avatars/chat-4.webp'],
                ['name' => 'Tanvir Ahmed', 'role' => 'Creative Director', 'tags' => ['Brand Design', 'Direction'], 'avatar' => 'avatars/skill-1.webp'],
            ],
        ],
        'team' => [
            'title' => 'Hand-picked team',
            'text' => 'Every engagement gets specialists chosen for the problem, not whoever is free.',
            'more' => '9+',
            'avatars' => ['avatars/team-1.webp', 'avatars/team-2.webp', 'avatars/team-3.webp'],
        ],
    ],

    'tech' => [
        'label' => 'Stack coverage',
        'text' => 'Forty-two technologies in house, mapped to the phase they belong in. We build against the stack you already trust — never around it.',
        'rows' => [
            ['java', 'next-js', 'typescript', 'go', 'rust', 'python', 'java', 'php', 'laravel', 'net', 'kotlin'],
            ['kafka', 'graphql', 'kubernetes', 'docker', 'terraform', 'aws', 'azure', 'google-cloud', 'kafka', 'spark', 'snowflake'],
        ],
        'names' => [
            'java' => 'Java', 'next-js' => 'Next.js', 'typescript' => 'TypeScript', 'go' => 'Go', 'rust' => 'Rust',
            'python' => 'Python', 'php' => 'PHP', 'laravel' => 'Laravel', 'net' => '.NET', 'kotlin' => 'Kotlin',
            'kafka' => 'Kafka', 'graphql' => 'GraphQL', 'kubernetes' => 'Kubernetes', 'docker' => 'Docker',
            'terraform' => 'Terraform', 'aws' => 'AWS', 'azure' => 'Azure', 'google-cloud' => 'Google Cloud',
            'spark' => 'Spark', 'snowflake' => 'Snowflake', 'figma' => 'Figma', 'grafana' => 'Grafana', 'dbt' => 'dbt',
            'react' => 'React', 'node-js' => 'Node.js', 'postgresql' => 'PostgreSQL',
        ],
        'cards' => [
            ['number' => '01', 'title' => 'Discover & strategy', 'tools' => ['figma', 'grafana', 'dbt'], 'produces' => ['Discovery report', 'User personas', 'Scoped plan']],
            ['number' => '02', 'title' => 'Design', 'tools' => ['figma', 'react', 'typescript', 'next-js'], 'produces' => ['Visual direction', 'UI screens', 'Design system']],
            ['number' => '03', 'title' => 'Build', 'tools' => ['go', 'node-js', 'postgresql', 'kubernetes'], 'produces' => ['Codebase', 'CMS integration', 'CI pipeline']],
            ['number' => '04', 'title' => 'Optimise', 'tools' => ['grafana', 'snowflake', 'aws'], 'produces' => ['Experiment plan', 'Perf budget', 'Launch report']],
        ],
    ],

    'contact' => [
        'intro' => 'You’ve scrolled this far, so we clearly have your attention. Now, let’s help you grab your customers’ attention with something they can’t ignore.',
        'avatars' => ['avatars/contact-1.webp', 'avatars/contact-2.webp', 'avatars/contact-3.webp'],
        'more' => '5+',
        'referral_sources' => ['Google', 'Facebook', 'LinkedIn', 'Referral', 'Other'],
    ],

];
