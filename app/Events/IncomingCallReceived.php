<?php

namespace App\Events;

use App\Models\CallLog;
use App\Models\User;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class IncomingCallReceived
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public function __construct(
        public CallLog $callLog,
        public ?User $caller = null,
    ) {}
}
