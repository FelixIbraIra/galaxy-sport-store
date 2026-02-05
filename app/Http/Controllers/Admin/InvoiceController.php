<?php

namespace App\Http\Controllers\Admin;

use App\Models\Order;
use Barryvdh\DomPDF\Facade\Pdf;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class InvoiceController extends Controller
{
    public function download($orderId)
    {
        $order = Order::with(['user', 'items.productVariant.product','shipment'])->findOrFail($orderId);

        $pdf = PDF::loadView('admin.invoices.print', compact('order'));

        return $pdf->stream('invoice-' . $order->id . '.pdf');

    }
}
