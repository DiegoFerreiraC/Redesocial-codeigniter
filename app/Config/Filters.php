<?php

namespace Config;

use CodeIgniter\Config\Filters as BaseFilters;
use CodeIgniter\Filters\CSRF;
use CodeIgniter\Filters\DebugToolbar;
use CodeIgniter\Filters\Honeypot;
use CodeIgniter\Filters\InvalidChars;
use CodeIgniter\Filters\SecureHeaders;
use CodeIgniter\Filters\ForceHTTPS;
use CodeIgniter\Filters\PageCache;
use CodeIgniter\Filters\PerformanceMetrics;

class Filters extends BaseFilters
{
    /**
     * Aliases
     */
    public array $aliases = [

        'csrf'          => CSRF::class,
        'toolbar'       => DebugToolbar::class,
        'honeypot'      => Honeypot::class,
        'invalidchars'  => InvalidChars::class,
        'secureheaders' => SecureHeaders::class,
        'forcehttps'    => ForceHTTPS::class,
        'pagecache'     => PageCache::class,
        'performance'   => PerformanceMetrics::class,

        // Seu filtro personalizado
        'auth'          => \App\Filters\AuthFilter::class,
    ];

    /**
     * Required Filters
     */
    public array $required = [

        'before' => [

        ],

        'after' => [
            'pagecache',
            'performance',
            'toolbar',
        ],
    ];

    /**
     * Globals
     */
    public array $globals = [

        'before' => [

        ],

        'after' => [
            'toolbar',
        ],
    ];

    /**
     * Method Filters
     */
    public array $methods = [];

    /**
     * Route Filters
     */
    public array $filters = [];
}