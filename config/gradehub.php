<?php

return [
    'ui_only' => false, // Authentication is always required for application routes.
    'university' => 'The Fisher Valley College Inc.',
    'menu' => [
        [
            'title' => 'File Maintenance',
            'icon' => 'folder',
            'items' => [
                ['title' => 'Account Management', 'route' => 'accounts.index', 'active' => 'accounts.*'],
                ['title' => 'Role Management', 'route' => 'roles.index', 'active' => 'roles.*'],
                ['title' => 'Student Management', 'route' => 'students.index', 'active' => 'students.*'],
                ['title' => 'Class Management', 'route' => 'classes.index', 'active' => 'classes.*'],
                ['title' => 'Subject Management', 'route' => 'subjects.index', 'active' => 'subjects.*'],
                ['title' => 'Grade Formula', 'route' => 'formula.index', 'active' => 'formula.*'],
                ['title' => 'Academic Terms', 'route' => 'terms.index', 'active' => 'terms.*', 'new' => true],
                ['title' => 'Programs & Departments', 'route' => 'programs.index', 'active' => 'programs.*', 'new' => true],
            ],
        ],
        [
            'title' => 'Process',
            'icon' => 'flow',
            'items' => [
                ['title' => 'Grade Encoding', 'route' => 'encode.index', 'active' => 'encode.*', 'badge' => 12],
                ['title' => 'Distribute Students', 'route' => 'distribute.index', 'active' => 'distribute.*'],
                ['title' => 'Class Workspace', 'route' => 'classmgmt.index', 'active' => 'classmgmt.*'],
                ['title' => 'Chat', 'route' => 'chat.index', 'active' => 'chat.*', 'badge' => 5],
            ],
        ],
        [
            'title' => 'Output',
            'icon' => 'file',
            'items' => [
                ['title' => 'View Grades', 'route' => 'grades.index', 'active' => 'grades.*'],
                ['title' => 'Announcements', 'route' => 'announce.index', 'active' => 'announce.*', 'badge' => 3],
                ['title' => 'Reports & Export', 'route' => 'reports.index', 'active' => 'reports.*', 'new' => true],
            ],
        ],
        [
            'title' => 'System',
            'icon' => 'gear',
            'items' => [
                ['title' => 'Audit Logs', 'route' => 'audit.index', 'active' => 'audit.*', 'new' => true],
            ],
        ],
    ],
];
