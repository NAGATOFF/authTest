<?php

namespace App\Http;

use Illuminate\Foundation\Http\Kernel as HttpKernel;

class Kernel extends HttpKernel
{
    /**
     * Global HTTP middleware stack.
     *
     * These middleware are run during every request to your application.
     *
     * @var array<int, class-string|string>
     */


    /**
     * The application's route middleware groups.
     *
     * @var array<string, array<int, class-string|string>>
   */

    /**
     * The application's route middleware.
     *
     * These middleware may be assigned to groups or used individually.
     *
     * @var array<string, class-string|string>
     */
    protected $routeMiddleware = [


        // ✅ Your custom middleware
        'authh' => \App\Http\Middleware\Auth::class,
    ];
}
