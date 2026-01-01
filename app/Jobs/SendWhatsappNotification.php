<?php

namespace App\Jobs;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class SendWhatsappNotification implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    protected $target;
    protected $message;

    /**
     * Create a new job instance.
     * @param string $target Nomor HP Tujuan (08xx / 62xx)
     * @param string $message Isi Pesan
     */
    public function __construct($target, $message)
    {
        $this->target = $target;
        $this->message = $message;
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        // Token Fonnte sebaiknya ditaruh di .env (FONNTE_TOKEN)
        $token = env('FONNTE_TOKEN', 'TOKEN_FONNTE_ANDA_DISINI'); 

        try {
            $response = Http::withHeaders([
                'Authorization' => $token,
            ])->post('https://api.fonnte.com/send', [
                'target' => $this->target,
                'message' => $this->message,
                'countryCode' => '62', // Otomatis ubah 08 ke 62
            ]);

            if ($response->failed()) {
                Log::error('Gagal kirim WA ke ' . $this->target . ': ' . $response->body());
            } else {
                Log::info('Sukses kirim WA ke ' . $this->target);
            }

        } catch (\Exception $e) {
            Log::error('Exception WA Fonnte: ' . $e->getMessage());
        }
    }
}