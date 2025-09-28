<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Order;

class OrderController extends Controller
{
    public function index()
    {
        // Obtener pedidos del día actual
        $today = now()->format('Y-m-d');
        $orders = Order::where('fechaEntrega', $today)
                      ->orderBy('horaEntrega', 'asc')
                      ->get();
        
        return view('welcome', compact('orders'));
    }
}
