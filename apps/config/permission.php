<?php

$permissions = [

    // ===== SUPER ADMIN PERMISSIONS =====
    ROLE_SUPER_ADMIN => [
        'system.manage',
        'system.security',
        'system.settings',
        'system.backup',
        'system.restore',
        'system.logs',

        'users.create',
        'users.update',
        'users.delete',
        'users.assign_roles',

        'content.create',
        'content.update',
        'content.publish',
        'content.delete',

        'database.manage',
        'server.manage',
        'system.ai',
    ],

    // ===== ADMIN PERMISSIONS =====
    ROLE_ADMIN => [
        'content.create',
        'content.update',
        'content.publish',
        'content.delete',

        'media.upload',
        'media.delete',

        'users.create',
        'users.update',
        'users.block',

        'seo.manage',
        'analytics.view',
        'ai.use',
    ],

    // ===== USER PERMISSIONS =====
    ROLE_USER => [
        'content.create',
        'content.update_own',
        'content.view',

        'profile.update',
        'comment.create'
    ]
];
