<?php

namespace App\Providers;

use App\Events\IncomingCallReceived;
use App\Listeners\NotifyAdminsAboutCall;
use Illuminate\Foundation\Support\Providers\EventServiceProvider as ServiceProvider;

class EventServiceProvider extends ServiceProvider
{
    protected $listen = [
        IncomingCallReceived::class => [
            NotifyAdminsAboutCall::class,
        ],
    ];
}
