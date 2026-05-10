<?php
use App\Models\Product;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;

Route::view('/', 'landing')->name('home');





Route::get('/shop', function () {
    $products = Product::query()
        ->when(request('q'), fn($q) => $q->where('name', 'like', '%' . request('q') . '%'))
        ->when(request('category'), fn($q) => $q->where('category', request('category')))
        ->when(request('on_sale'), fn($q) => $q->where('on_sale', true))
        ->when(request('sort') === 'newest', fn($q) => $q->latest())
        ->paginate(12)
        ->withQueryString();

    return view('products.shop', compact('products'));
})->name('products.shop');





Route::get('/cart', function () {
    return view('cart.index');
})->name('cart.index');

Route::get('/orders', function () {
    return view('orders.index');
})->name('orders.index');

Route::get('/show', function () {
    return view('products.show');
})->name('products.show');

Route::get('/wishlist', function () {
    return view('wishlist.index');
})->name('wishlist.index');


Route::middleware(['auth', 'verified'])->group(function () {

    Route::get('/dashboard', function () {

        if (Auth::user()->role === 'buyer') {
            return redirect()->route('products.shop');
        }

        return view('dashboard');

    })->name('dashboard');

});

require __DIR__.'/settings.php';
