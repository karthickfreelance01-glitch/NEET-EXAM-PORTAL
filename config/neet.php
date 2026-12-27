<?php

/*
|--------------------------------------------------------------------------
| TESTIFY: brand, contact details, menus and sample users
|--------------------------------------------------------------------------
| Institution details, sidebar menus and the sample users / notifications
| shown in the dashboard top bar. Read with config('neet.…').
| When the backend is built, replace 'users' and 'notifications' with
| auth()->user() and the notifications table.
*/

return [

    // Change this after editing files in public/assets, so browsers load the new version
    'version' => '2.1',

    'org' => [
        'name'    => 'TESTIFY',
        'short'   => 'TESTIFY',
        'tagline' => 'Learn. Practice. Achieve.',
        'platform' => 'Online Examination & Assessment Platform',
        'phone'   => '+91 98765 43210',
        'email'   => 'exams@testify.in',
        'address' => '2nd Floor, Gandhi Road, Erode, Tamil Nadu 638001',
        'gstin'   => '33ABCDE1234F1Z5',
    ],

    'nav' => [
        // 'also' keeps the menu item highlighted on pages that open from it
        'student' => [
            ['label' => 'Dashboard',          'icon' => 'icon-layout-dashboard', 'route' => 'student.dashboard'],
            ['label' => 'My Profile',         'icon' => 'icon-id-card',          'route' => 'student.profile'],
            ['label' => 'My Registration',    'icon' => 'icon-clipboard-list',   'route' => 'student.registration'],
            ['label' => 'Payment History',    'icon' => 'icon-wallet',           'route' => 'student.payments'],
            ['label' => 'My Examinations',    'icon' => 'icon-notebook-text',    'route' => 'student.exams', 'also' => ['student.instructions'], 'badge' => 'LIVE'],
            // Shows every PDF the admin uploads
            ['label' => 'Question Bank',      'icon' => 'icon-book-open-text',   'route' => 'student.question-bank'],
            ['label' => 'Question Practice',  'icon' => 'icon-brain',            'route' => 'student.practice'],
            ['label' => 'My Results',         'icon' => 'icon-trophy',           'route' => 'student.results'],
            ['label' => 'Notifications',      'icon' => 'icon-bell',             'route' => 'student.notifications', 'badge' => 'UNREAD'],
            ['label' => 'Download Scorecard', 'icon' => 'icon-file-badge',       'route' => 'scorecard'],
            ['label' => 'Logout',             'icon' => 'icon-log-out',          'route' => 'login'],
        ],
        'admin' => [
            ['heading' => 'Main'],
            ['label' => 'Dashboard',               'icon' => 'icon-gauge',         'route' => 'admin.dashboard'],
            ['label' => 'Student Management',      'icon' => 'icon-users',               'route' => 'admin.students'],
            ['label' => 'Registration Management', 'icon' => 'icon-user-plus',          'route' => 'admin.registrations'],
            ['label' => 'Payment Management',      'icon' => 'icon-credit-card',  'route' => 'admin.payments'],
            ['heading' => 'Question Bank'],
            ['label' => 'Question Bank',           'icon' => 'icon-circle-question-mark',       'route' => 'admin.questions'],
            ['label' => 'Add Questions',           'icon' => 'icon-square-plus',          'route' => 'admin.questions.create'],
            ['label' => 'Question PDFs',           'icon' => 'icon-file-text',            'route' => 'admin.questions.pdfs'],
            ['label' => 'Question Images',         'icon' => 'icon-image-up',             'route' => 'admin.questions.images'],
            ['label' => 'Import Questions',        'icon' => 'icon-file-up', 'route' => 'admin.questions.import'],
            ['label' => 'Categories',              'icon' => 'icon-network',            'route' => 'admin.categories'],
            ['heading' => 'Exam Management'],
            ['label' => 'Batch Management',        'icon' => 'icon-layers',           'route' => 'admin.batches'],
            ['label' => 'Examination Scheduling',  'icon' => 'icon-calendar-plus',        'route' => 'admin.exams.schedule'],
            // 'also' keeps the menu item highlighted on pages that open from it
            ['label' => 'Examination Management',  'icon' => 'icon-clipboard-plus',      'route' => 'admin.exams', 'also' => ['admin.exams.questions']],
            ['label' => 'Live Exam Control',       'icon' => 'icon-radio-tower',        'route' => 'admin.live-control', 'badge' => 'LIVE'],
            ['label' => 'Exam Monitoring',         'icon' => 'icon-monitor',              'route' => 'admin.monitoring'],
            ['heading' => 'Result Management'],
            ['label' => 'Result Calculation',      'icon' => 'icon-calculator',           'route' => 'admin.results.calculate'],
            ['label' => 'Review Results',          'icon' => 'icon-clipboard-check',      'route' => 'admin.results', 'also' => ['admin.results.answers']],
            ['label' => 'Publish Results',         'icon' => 'icon-megaphone',            'route' => 'admin.results.publish'],
            ['label' => 'Scorecard Management',    'icon' => 'icon-file-badge', 'route' => 'admin.scorecards'],
            ['heading' => 'System'],
            ['label' => 'Notifications',           'icon' => 'icon-bell',                 'route' => 'admin.notifications', 'badge' => 'UNREAD'],
            ['label' => 'Email Management',        'icon' => 'icon-mails',       'route' => 'admin.emails'],
            ['label' => 'Reports',                 'icon' => 'icon-chart-column',       'route' => 'admin.reports'],
            ['label' => 'Settings',                'icon' => 'icon-settings',                 'route' => 'admin.settings'],
        ],
    ],

    'users' => [
        'admin'   => ['name' => 'Dr. S. Ramya',   'role' => 'Super Administrator',      'initials' => 'DS', 'color' => '#E5A323'],
        'student' => ['name' => 'Aarav Krishnan', 'role' => 'STU26-00142 · Batch 02',   'initials' => 'AK', 'color' => '#102D52'],
    ],

    'notifications' => [
        'admin' => [
            ['icon' => 'icon-user-plus', 'tone' => 'ico-navy',   'title' => 'New registration', 'text' => 'Aarav Krishnan registered — NMX26-00142', 'time' => '2 min ago',  'unread' => true],
            ['icon' => 'icon-credit-card', 'tone' => 'ico-green',  'title' => 'Payment captured', 'text' => '₹1,499 received from Diya Ramesh',        'time' => '18 min ago', 'unread' => true],
            ['icon' => 'icon-octagon-x',   'tone' => 'ico-rose',   'title' => 'Payment failed',   'text' => 'Ananya Iyer — card declined',             'time' => '1 hr ago',   'unread' => false],
            ['icon' => 'icon-send',  'tone' => 'ico-violet', 'title' => 'Exam submission',  'text' => '96 students submitted NMX-02',            'time' => '2 hr ago',   'unread' => false],
        ],
        'student' => [
            ['icon' => 'icon-radio',       'tone' => 'ico-rose',   'title' => 'Examination started',   'text' => 'NEET Model Examination 02 is now LIVE',  'time' => 'Just now',   'unread' => true],
            ['icon' => 'icon-calendar-clock',  'tone' => 'ico-teal',   'title' => 'Examination scheduled', 'text' => 'Model Exam 04 on 17 Jan, 2:00 PM',       'time' => '1 hr ago',   'unread' => true],
            ['icon' => 'icon-trophy',          'tone' => 'ico-violet', 'title' => 'Result published',      'text' => 'Model Exam 01 result is now available',  'time' => '2 days ago', 'unread' => false],
            ['icon' => 'icon-circle-check',   'tone' => 'ico-green',  'title' => 'Payment successful',    'text' => '₹1,499 — INV-2026-0142',                 'time' => '2 days ago', 'unread' => false],
        ],
    ],

];
