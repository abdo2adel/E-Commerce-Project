<?php

namespace App\Http\Controllers\Card;

use App\Http\Controllers\Controller;
use Gloudemans\Shoppingcart\Facades\Cart;
use Illuminate\Http\Request;

class CardController extends Controller
{
    public function index()
    {   
        $cartItems = Cart::instance('cart')->content();
        return view('card.card-list',['cartItems'=>$cartItems]);
    }

    public function store(Request $request)
    {

        // return $request->all();
        // $request->validate([
        //     'name' => 'required',
        //     'price' => 'required',
        //     'quantity' => 'required',
        // ]);

        Cart::instance('cart')->add(
            $request->id,
            $request->name,
            $request->quantity,
            $request->price,
            ['image'=>$request->image]
        )->associate('App\Models\Product');

        return redirect()->route('card.index');
    }

    public function update(Request $request){
        Cart::instance('cart')->update($request->rowId,$request->quantity);
        return redirect()->route('card.index');
    }


    public function delete_cart_item(Request $request)
    {
        // return $request->all();
        Cart::instance('cart')->remove($request->rowId);
        return redirect()->route('card.index');
    }

    public function destroy(Request $request)
    {
        Cart::instance('cart')->destroy();
        return redirect()->route('card.index');
    }
}
