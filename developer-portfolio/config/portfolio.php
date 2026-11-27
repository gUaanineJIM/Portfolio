<?php

// Edit this file to personalize the entire journal. Use null for unavailable links.
// Images and resume paths are relative to public/. Never put private files here.
return [
    'name' => 'Janine Ishe Moral Matamorosa',
    'initials' => 'JIMM',
    'title' => 'Backend Developer | Web Developer | Database Developer | Systems Quality Assurance Analyst',
    'tagline' => 'Thoughtful code. Meaningful solutions.',
    'intro' => 'Turning complex problems into thoughtful, reliable applications — one line of code at a time.',
    'bio' => 'I’m [Janine Ishe Moral Matamorosa], an Information Technology student with a curiosity for how things work behind the screen. I enjoy building dependable web applications and giving data a clear, useful structure.',
    'objective' => 'To grow as a developer on a collaborative team, contribute to useful software, and keep learning through real-world challenges.',
    'interests' => 'Backend architecture, web development, relational databases, and the small details that make software easier to use.',
    'portrait' => 'images/portrait.svg',
    'email' => null,
    'github' => null,
    'linkedin' => null,
    'resume' => 'files/resume.pdf',
    'summary' => 'An aspiring backend, web, and database developer with project experience in Laravel, PHP, TypeScript, and relational databases. Interested in building practical systems with clear APIs, reliable data, and maintainable code.',
    'education' => [
        'degree' => 'Bachelor of Science in Information Technology',
        'university' => '[University name]',
        'year' => '[Graduation year]',
        'certifications' => ['[Certification title · Issuer · Year]'],
        'training' => ['[Training or workshop · Provider · Year]'],
        'achievements' => ['[Academic achievement · Year]'],
    ],
    'skills' => [
        'Languages' => ['PHP', 'JavaScript', 'TypeScript', 'HTML', 'CSS'],
        'Frameworks' => ['Laravel', 'Next.js', 'NestJS', 'Tailwind CSS'],
        'Databases & tools' => ['MySQL', 'PostgreSQL', 'Supabase', 'Git', 'GitHub', 'Postman'],
        'In practice' => ['Database design', 'REST API development', 'Manual testing', 'Troubleshooting', 'Technical documentation', 'Problem solving'],
    ],
    'projects' => [
        [
            'name' => 'iKwenta', 'subtitle' => 'Real-Time Debt Management System',
            'category' => 'WEB APPLICATION', 'image' => 'images/ikwenta.svg',
            // Add a second gallery entry for two photos. Paths are relative to public/.
            'gallery' => [
                ['src' => 'images/ikwenta.svg', 'alt' => 'iKwenta illustrative screenshot placeholder', 'caption' => 'Application preview · Screenshot placeholder'],
            ],
            'description' => 'A practical debt and store management application for sari-sari stores, bringing customers, debts, payments, products, and transaction records together.',
            'stack' => ['Laravel', 'PHP', 'MySQL', 'JavaScript'],
            'features' => ['Customer management', 'Debt tracking', 'Payment records', 'Product management', 'Transaction records', 'Activity logs', 'Dashboards'],
            'github' => null, 'demo' => null,
        ],
        [
            'name' => 'HRIS', 'subtitle' => 'Human Resource Information System',
            'category' => 'OJT PROJECT', 'image' => 'images/hris.svg',
            'gallery' => [
                ['src' => 'images/hris.svg', 'alt' => 'HRIS illustrative screenshot placeholder', 'caption' => 'Application preview · Screenshot placeholder'],
            ],
            'description' => 'A human resource information system developed during OJT, supporting the everyday workflows of employees and HR teams.',
            'stack' => ['Next.js', 'NestJS', 'TypeScript', 'Drizzle ORM', 'Supabase'],
            'features' => ['Employee management', 'Attendance monitoring', 'Leave management', 'Project management', 'Notifications', 'Audit logs'],
            'github' => null, 'demo' => null,
        ],
    ],
    'journey' => [
        ['date' => '[Start year]', 'title' => 'A foundation in technology', 'description' => 'Began BS Information Technology studies, exploring programming, systems, and the fundamentals of databases.'],
        ['date' => '[Academic project dates]', 'title' => 'Learning by building', 'description' => 'Applied classroom learning to academic software projects, including iKwenta and practical web applications.'],
        ['date' => '[OJT dates]', 'title' => 'From classroom to collaboration', 'description' => 'Contributed to HRIS development during OJT using Next.js, NestJS, TypeScript, Drizzle ORM, and Supabase.'],
        ['date' => '[Development dates]', 'title' => 'Working behind the scenes', 'description' => 'Worked with backend development, databases, API integration, manual testing, and troubleshooting.'],
        ['date' => 'Present', 'title' => 'The next chapter', 'description' => 'Continuing personal projects and strengthening skills in web development and database design.'],
    ],
];
