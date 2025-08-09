<?php

namespace App\Http\Controllers\Wishlist;

use App\Http\Controllers\Controller;
use Gloudemans\Shoppingcart\Facades\Cart;
use App\Models\Prodect;
use Illuminate\Http\Request;

class WishlistController extends Controller
{
    public function getWishlist(){
        $wishlistItems = Cart::instance('wishlist')->content();
        return view('card.cart-wishlist', ['wishlistItems' => $wishlistItems]);
    }


    function addProductToWishlist(Request $request){
        $item = Cart::instance('wishlist')->search(function ($cartItem) use ($request) {
            return $cartItem->id === $request->id;
        });
        
        if ($item->isNotEmpty()) {
            return response()->json(['status' => 200, 'msg' => 'Product already in wishlist']);
        }

        Cart::instance('wishlist')->add(
            $request->id,
            $request->name,
            1,
            $request->price
        )->associate('App\Models\Prodect');

        return response()->json(['status' => 200, 'msg' => 'Product added to wishlist']);
    }

    public function getCartAndWishListCount(){
        return response()->json([
            'status' => 200,
            'cartCount' => Cart::instance('cart')->content()->count(),
            'wishlistCount' => Cart::instance('wishlist')->content()->count()
        ]);
    }

    public function delete_cart_item(Request $request){
        // return Cart::instance('wishlist')->search(fn ($cartItem, $rowId) => $rowId === $request->rowId);
        Cart::instance('wishlist')->remove($request->rowId);
        return  redirect()->route('wishlist.index');
    }

    public function clearWishlist(){
        Cart::instance('wishlist')->destroy();
        return redirect()->route('wishlist.index');
    }


    public function moveWishlistTOCart(Request $request){
        
        try{
            $item = Cart::instance('wishlist')->get($request->rowId);
            Cart::instance('wishlist')->remove($request->rowId);
            Cart::instance('cart')->add($item->id, $item->name, 1, $item->price)->associate('App\Models\Prodect');
            return redirect()->route('cart.index');
        }catch(\Exception $e){
            return redirect()->route('wishlist.index')->with('error', 'Something went wrong');
        }
    }
}
