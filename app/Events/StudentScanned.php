<?php

namespace App\Events;

use Illuminate\Broadcasting\Channel;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Contracts\Broadcasting\ShouldBroadcastNow; // Pakai Now agar instan
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class StudentScanned implements ShouldBroadcastNow
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public $data; // Data ini yang akan dikirim ke JS

    public function __construct($data)
    {
        $this->data = $data;
    }

    public function broadcastOn(): array
    {
        // Kita siaran di channel publik bernama 'dashboard-channel'
        return [
            new Channel('dashboard-channel'),
        ];
    }
    
    public function broadcastAs()
    {
        // Nama event yang akan didengar oleh Javascript
        return 'scan-event'; 
    }
}