<?php
/**
 * ============================================
 * NovaTech Solutions — Company Configuration
 * ============================================
 * Edit data perusahaan di sini.
 * Semua template PHP akan membaca dari file ini.
 */

$company = [
    'name'    => 'NovaTech Solutions',
    'tagline' => 'Innovating the Future of Digital Transformation',
    'description' => 'Kami adalah perusahaan teknologi terdepan yang berfokus pada transformasi digital, pengembangan software, dan konsultasi IT untuk membantu bisnis Anda berkembang di era digital.',
    'email'   => 'hello@novatech.id',
    'phone'   => '+62 21 5555 7890',
    'address' => 'Sudirman Central Business District, Jl. Jend. Sudirman Kav. 52-53, Jakarta Selatan 12190',
    'year_founded' => 2015,
    'logo'    => 'NT',
];

$stats = [
    ['value' => 10,   'suffix' => '+', 'label' => 'Tahun Pengalaman'],
    ['value' => 250,  'suffix' => '+', 'label' => 'Klien Puas'],
    ['value' => 500,  'suffix' => '+', 'label' => 'Proyek Selesai'],
    ['value' => 50,   'suffix' => '+', 'label' => 'Tim Profesional'],
];

$services = [
    [
        'icon'  => '<svg xmlns="http://www.w3.org/2000/svg" width="40" height="40" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="16 18 22 12 16 6"></polyline><polyline points="8 6 2 12 8 18"></polyline></svg>',
        'title' => 'Software Development',
        'desc'  => 'Pengembangan aplikasi web & mobile custom yang scalable, aman, dan berkinerja tinggi sesuai kebutuhan bisnis Anda.',
    ],
    [
        'icon'  => '<svg xmlns="http://www.w3.org/2000/svg" width="40" height="40" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><path d="M12 2L2 7l10 5 10-5-10-5z"></path><path d="M2 17l10 5 10-5"></path><path d="M2 12l10 5 10-5"></path></svg>',
        'title' => 'Cloud Solutions',
        'desc'  => 'Migrasi dan pengelolaan infrastruktur cloud yang efisien dengan AWS, Google Cloud, dan Azure untuk performa optimal.',
    ],
    [
        'icon'  => '<svg xmlns="http://www.w3.org/2000/svg" width="40" height="40" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><rect x="2" y="3" width="20" height="14" rx="2" ry="2"></rect><line x1="8" y1="21" x2="16" y2="21"></line><line x1="12" y1="17" x2="12" y2="21"></line></svg>',
        'title' => 'UI/UX Design',
        'desc'  => 'Desain antarmuka yang intuitif dan menarik, berfokus pada pengalaman pengguna terbaik untuk meningkatkan engagement.',
    ],
    [
        'icon'  => '<svg xmlns="http://www.w3.org/2000/svg" width="40" height="40" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"></path></svg>',
        'title' => 'Cyber Security',
        'desc'  => 'Perlindungan data dan sistem IT Anda dengan solusi keamanan siber terkini, audit keamanan, dan penetration testing.',
    ],
    [
        'icon'  => '<svg xmlns="http://www.w3.org/2000/svg" width="40" height="40" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"></circle><line x1="2" y1="12" x2="22" y2="12"></line><path d="M12 2a15.3 15.3 0 0 1 4 10 15.3 15.3 0 0 1-4 10 15.3 15.3 0 0 1-4-10 15.3 15.3 0 0 1 4-10z"></path></svg>',
        'title' => 'Digital Marketing',
        'desc'  => 'Strategi pemasaran digital terintegrasi meliputi SEO, SEM, social media marketing, dan content marketing.',
    ],
    [
        'icon'  => '<svg xmlns="http://www.w3.org/2000/svg" width="40" height="40" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><path d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z"></path><polyline points="3.27 6.96 12 12.01 20.73 6.96"></polyline><line x1="12" y1="22.08" x2="12" y2="12"></line></svg>',
        'title' => 'IT Consulting',
        'desc'  => 'Konsultasi strategis untuk transformasi digital, arsitektur sistem, dan roadmap teknologi perusahaan Anda.',
    ],
];

$team = [
    [
        'name'     => 'Arya Wicaksono',
        'role'     => 'CEO & Founder',
        'bio'      => 'Visioner teknologi dengan 15+ tahun pengalaman di industri IT.',
        'image'    => 'assets/images/team-1.jpg',
        'initials' => 'AW',
        'linkedin' => '#',
        'twitter'  => '#',
    ],
    [
        'name'     => 'Sari Dewi Putri',
        'role'     => 'CTO',
        'bio'      => 'Ahli arsitektur software dan cloud infrastructure.',
        'image'    => 'assets/images/team-2.jpg',
        'initials' => 'SP',
        'linkedin' => '#',
        'twitter'  => '#',
    ],
    [
        'name'     => 'Bima Prasetyo',
        'role'     => 'Head of Design',
        'bio'      => 'Kreator desain UI/UX dengan passion di human-centered design.',
        'image'    => 'assets/images/team-3.jpg',
        'initials' => 'BP',
        'linkedin' => '#',
        'twitter'  => '#',
    ],
    [
        'name'     => 'Nadira Ramadhani',
        'role'     => 'Head of Marketing',
        'bio'      => 'Strategis digital marketing dengan track record luar biasa.',
        'image'    => 'assets/images/team-4.jpg',
        'initials' => 'NR',
        'linkedin' => '#',
        'twitter'  => '#',
    ],
];

$testimonials = [
    [
        'quote'   => 'NovaTech Solutions telah mentransformasi seluruh sistem IT kami. Hasilnya luar biasa — efisiensi operasional meningkat 40% dalam 6 bulan pertama.',
        'name'    => 'Rendra Mahardika',
        'role'    => 'CEO, PT Maju Bersama',
        'initials'=> 'RM',
    ],
    [
        'quote'   => 'Tim yang sangat profesional dan responsif. Aplikasi mobile yang mereka kembangkan berhasil meraih 100K+ download dalam 3 bulan.',
        'name'    => 'Anisa Safitri',
        'role'    => 'CMO, StartupHub Indonesia',
        'initials'=> 'AS',
    ],
    [
        'quote'   => 'Konsultasi strategis dari NovaTech membantu kami merencanakan roadmap teknologi 5 tahun ke depan dengan jelas dan terukur.',
        'name'    => 'Denny Pratama',
        'role'    => 'CTO, FinServe Group',
        'initials'=> 'DP',
    ],
    [
        'quote'   => 'Desain UI/UX yang mereka buat sangat intuitif. Tingkat kepuasan pengguna aplikasi kami meningkat drastis setelah redesign.',
        'name'    => 'Maya Kartika',
        'role'    => 'Product Manager, E-Mart ID',
        'initials'=> 'MK',
    ],
];

$social_links = [
    'linkedin'  => '#',
    'twitter'   => '#',
    'instagram' => '#',
    'github'    => '#',
];

$nav_items = [
    ['href' => '#home',         'label' => 'Home'],
    ['href' => '#about',        'label' => 'About'],
    ['href' => '#services',     'label' => 'Services'],
    ['href' => '#team',         'label' => 'Team'],
    ['href' => '#testimonials', 'label' => 'Testimonials'],
    ['href' => '#contact',      'label' => 'Contact'],
];
