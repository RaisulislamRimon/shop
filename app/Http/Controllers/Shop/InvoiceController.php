<?php

namespace App\Http\Controllers\Shop;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;

class InvoiceController extends Controller
{
    public function download(Request $request, Order $order)
    {
        abort_unless(
            $order->user_id === $request->user()->id || $request->user()->is_admin,
            403
        );

        $order->load('items');

        $number = $order->order_number ?: 'order-'.$order->getKey();

        return Pdf::loadView('invoices.order', ['order' => $order])
            ->setPaper('a4')
            ->download('invoice-'.$number.'.pdf');
    }
}
