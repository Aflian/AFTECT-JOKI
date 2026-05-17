<?php

use App\Models\Order;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::match(['get', 'post'], '/cek-struk', function () {
    $order = null;

    if (request()->isMethod('post')) {
        request()->validate([
            'order_number' => ['required', 'string'],
        ]);

        $order = Order::with(['service', 'paymentMethod', 'revisis', 'orderfiles'])
            ->where('order_number', request('order_number'))
            ->first();

        if (! $order) {
            return back()->withErrors(['not_found' => true])->withInput();
        }
    }

    return view('cek-struk', compact('order'));
})->name('cek-struk');
