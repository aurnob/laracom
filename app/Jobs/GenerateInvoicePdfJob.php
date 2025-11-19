<?php
namespace App\Jobs;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use App\Models\Order;

class GenerateInvoicePdfJob implements ShouldQueue
{
    use InteractsWithQueue, Queueable, SerializesModels;

    protected $orderId;

    public function __construct($orderId)
    {
        $this->orderId = $orderId;
    }

    public function handle()
    {
        $order = Order::with('items')->find($this->orderId);
        if (!$order) return;
        // Here you would generate a PDF using a library like DomPDF
        // For the assignment, we'll simulate by creating a text file
        $path = storage_path('app/invoices');
        if (!file_exists($path)) mkdir($path, 0755, true);
        $filename = "invoice_{$order->id}.txt";
        $content = "Invoice for order {$order->id} - total: {$order->total_amount}\n";
        foreach ($order->items as $it) {
            $content .= " - variant {$it->product_variant_id} x {$it->quantity} @ {$it->price}\n";
        }
        file_put_contents($path . '/' . $filename, $content);
        $order->invoice_path = 'invoices/' . $filename;
        $order->save();
    }
}
