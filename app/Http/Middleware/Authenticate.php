<?php

namespace App\Http\Middleware;

use Illuminate\Auth\Middleware\Authenticate as Middleware;
use Gloudemans\Shoppingcart\Facades\Cart;

class Authenticate extends Middleware
{
    /**
     * Get the path the user should be redirected to when they are not authenticated.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return string|null
     */
    protected function redirectTo($request)
    {
        if (! $request->expectsJson()) {
            if (Cart::instance('wishlist')->content()->count() > 0 || Cart::instance('cart')->content()->count() > 0) {
                Cart::instance('cart')->destroy();
                Cart::instance('wishlist')->destroy();
            }
            return route('login');
        }
    }
}
