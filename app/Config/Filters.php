<?php

namespace Config;

use CodeIgniter\Config\BaseConfig;

class Filters extends BaseConfig
{
    // Makes reading things below nicer,
    // and simpler to change out script that's used.
    public $aliases = [
        'csrf'       => \CodeIgniter\Filters\CSRF::class,
        'toolbar'    => \CodeIgniter\Filters\DebugToolbar::class,
        'honeypot'   => \CodeIgniter\Filters\Honeypot::class,
        'login'      => \Myth\Auth\Filters\LoginFilter::class,
        'role'       => \Myth\Auth\Filters\RoleFilter::class,
        'permission' => \Myth\Auth\Filters\PermissionFilter::class,
    ];

    // Always applied before every request
    public $globals = [
        'before' => [
            'honeypot',
            'login' => ['except' => ['login', 'logout', 'auth/*']], 
            // CSRF is active globally, but we will exclude Ajax routes below to stop the infinite spinning
            'csrf'  => ['except' => ['ajax-jquery/*']], 
        ],
        'after'  => [
            'toolbar',
        ],
    ];

    // Works on all of a particular HTTP method
    public $methods = [];

    // List filter aliases and any before/after uri patterns
    public $filters = [
        // Ensure only logged-in users can access these sensitive areas
        'login' => ['before' => ['dashboard/*', 'builder/*', 'objects/*', 'ajax-jquery/*']],
    ];
}