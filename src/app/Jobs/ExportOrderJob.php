<?php

namespace App\Jobs;

use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Facades\Log;
use App\Models\Order;
use Illuminate\Support\Facades\Http;

class ExportOrderJob implements ShouldQueue
{
    use Queueable;
    public $tries = 3;

    /**
     * Create a new job instance.
     */
    public function __construct(public int $orderId)
    {
        //
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        //throw new \Exception('Test retry');
        $order = Order::findOrFail($this->orderId);
        $response = Http::post(
            config('services.external_api.url'),
            [
                'id' => $order->id,
                'status_id' => $order->status_id,
                'total_amount' => $order->total_amount,
            ]
        );
        if ($response->successful()) {
            $data = $response->json();
            Log::info('Processing order: ' . json_encode($data));
        } else {
            logger()->error('External API error', [
                'status' => $response->status(),
                'body' => $response->body(),
            ]);
        }
    }
}
