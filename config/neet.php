<?php

/*
|--------------------------------------------------------------------------
| NEET Model Examination Portal: UI settings
|--------------------------------------------------------------------------
| Institution details, sidebar menus and the sample users / notifications
| shown in the dashboard top bar. Read with config('neet.…').
| When the backend is built, replace 'users' and 'notifications' with
| auth()->user() and the notifications table.
*/

return [

    'org' => [
        'name'    => 'Macnus NEET Academy',
        'short'   => 'Macnus NEET',
        'tagline' => 'Model Examination',
        'phone'   => '+91 98765 43210',
        'email'   => 'exams@macnusneet.in',
        'address' => '2nd Floor, Gandhi Road, Erode, Tamil Nadu 638001',
    ],

    'nav' => [
        'student' => [
            ['heading' => 'Overview'],
            ['label' => 'Dashboard',          'icon' => 'bi-grid-1x2',             'route' => 'student.dashboard'],
            ['label' => 'My Profile',         'icon' => 'bi-person-badge',         'route' => 'student.profile'],
            ['label' => 'My Registration',    'icon' => 'bi-card-checklist',       'route' => 'student.registration'],
            ['heading' => 'Payments'],
            ['label' => 'Payment History',    'icon' => 'bi-wallet2',              'route' => 'student.payments'],
            ['label' => 'Download Invoice',   'icon' => 'bi-receipt',              'route' => 'invoice'],
            ['heading' => 'Examination'],
            ['label' => 'My Examination',     'icon' => 'bi-journal-text',         'route' => 'student.exams'],
            ['label' => 'Exam Instructions',  'icon' => 'bi-list-check',           'route' => 'student.instructions'],
            ['label' => 'Live Exam',          'icon' => 'bi-broadcast',            'route' => 'exam.live', 'badge' => 'LIVE'],
            ['heading' => 'Results'],
            ['label' => 'My Results',         'icon' => 'bi-trophy',               'route' => 'student.results'],
            ['label' => 'Download Scorecard', 'icon' => 'bi-file-earmark-medical', 'route' => 'scorecard'],
            ['label' => 'Notifications',      'icon' => 'bi-bell',                 'route' => 'student.notifications', 'badge' => 3],
        ],
        'admin' => [
            ['heading' => 'Main'],
            ['label' => 'Dashboard',               'icon' => 'bi-speedometer2',         'route' => 'admin.dashboard'],
            ['heading' => 'Students'],
            ['label' => 'Student Management',      'icon' => 'bi-people',               'route' => 'admin.students'],
            ['label' => 'Registration Management', 'icon' => 'bi-person-plus',          'route' => 'admin.registrations', 'badge' => 4],
            ['label' => 'Payment Management',      'icon' => 'bi-credit-card-2-front',  'route' => 'admin.payments'],
            ['heading' => 'Question Bank'],
            ['label' => 'Question Bank',           'icon' => 'bi-patch-question',       'route' => 'admin.questions'],
            ['label' => 'Question Categories',     'icon' => 'bi-diagram-3',            'route' => 'admin.categories'],
            ['heading' => 'Examinations'],
            ['label' => 'Batch Management',        'icon' => 'bi-collection',           'route' => 'admin.batches'],
            ['label' => 'Examination Management',  'icon' => 'bi-journal-medical',      'route' => 'admin.exams'],
            ['label' => 'Live Exam Control',       'icon' => 'bi-broadcast-pin',        'route' => 'admin.live-control', 'badge' => 'LIVE'],
            ['label' => 'Exam Monitoring',         'icon' => 'bi-display',              'route' => 'admin.monitoring'],
            ['heading' => 'Results'],
            ['label' => 'Result Management',       'icon' => 'bi-clipboard-data',       'route' => 'admin.results'],
            ['label' => 'Scorecard Management',    'icon' => 'bi-file-earmark-medical', 'route' => 'admin.scorecards'],
            ['heading' => 'Communication'],
            ['label' => 'Notifications',           'icon' => 'bi-bell',                 'route' => 'admin.notifications'],
            ['label' => 'Email Management',        'icon' => 'bi-envelope-paper',       'route' => 'admin.emails'],
            ['heading' => 'System'],
            ['label' => 'Reports',                 'icon' => 'bi-bar-chart-line',       'route' => 'admin.reports'],
            ['label' => 'Settings',                'icon' => 'bi-gear',                 'route' => 'admin.settings'],
        ],
    ],

    'users' => [
        'admin'   => ['name' => 'Dr. S. Ramya',   'role' => 'Super Administrator',      'initials' => 'DS', 'color' => '#0fa89a'],
        'student' => ['name' => 'Aarav Krishnan', 'role' => 'NMX26-00142 · Batch 02',   'initials' => 'AK', 'color' => '#123274'],
    ],

    'notifications' => [
        'admin' => [
            ['icon' => 'bi-person-plus', 'tone' => 'ico-navy',   'title' => 'New registration', 'text' => 'Aarav Krishnan registered — NMX26-00142', 'time' => '2 min ago',  'unread' => true],
            ['icon' => 'bi-credit-card', 'tone' => 'ico-green',  'title' => 'Payment captured', 'text' => '₹1,499 received from Diya Ramesh',        'time' => '18 min ago', 'unread' => true],
            ['icon' => 'bi-x-octagon',   'tone' => 'ico-rose',   'title' => 'Payment failed',   'text' => 'Ananya Iyer — card declined',             'time' => '1 hr ago',   'unread' => false],
            ['icon' => 'bi-send-check',  'tone' => 'ico-violet', 'title' => 'Exam submission',  'text' => '96 students submitted NMX-02',            'time' => '2 hr ago',   'unread' => false],
        ],
        'student' => [
            ['icon' => 'bi-broadcast',       'tone' => 'ico-rose',   'title' => 'Examination started',   'text' => 'NEET Model Examination 02 is now LIVE',  'time' => 'Just now',   'unread' => true],
            ['icon' => 'bi-calendar-event',  'tone' => 'ico-teal',   'title' => 'Examination scheduled', 'text' => 'Model Exam 04 on 21 Dec, 2:00 PM',       'time' => '1 hr ago',   'unread' => true],
            ['icon' => 'bi-trophy',          'tone' => 'ico-violet', 'title' => 'Result published',      'text' => 'Model Exam 03 result is now available',  'time' => '2 days ago', 'unread' => false],
            ['icon' => 'bi-check2-circle',   'tone' => 'ico-green',  'title' => 'Payment successful',    'text' => '₹1,499 — INV-2026-0142',                 'time' => '2 days ago', 'unread' => false],
        ],
    ],

];
