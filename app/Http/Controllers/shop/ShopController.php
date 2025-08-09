<?php

namespace App\Http\Controllers\shop;

use App\Http\Controllers\Controller;
use App\Models\Prodect;
use App\Models\Brand;
use App\Models\Category;
use Illuminate\Http\Request;

class ShopController extends Controller
{
    public function index(Request $request)
    {
        // return $request->all();
        $page = $request->query("page");
        $Psize=in_array($request->query('Psize'),[12,24,52,100])? $request->query('Psize') : 12;
        $order=$request->query('orderby') ?? 'newest' ;
        $brands=Brand::orderBy('name','asc')->get();
        $categories=Category::orderBy('name','asc')->get();
        $q_categories=$request->query('categories') ;
        $q_brands=$request->query('brands') ;
        $q_price=explode(',',$request->query('range'));
        $from=empty($q_price[0])? 0 : $q_price[0];
        $to=empty($q_price[1])? 500 : $q_price[1];
        
        $selectOption=Prodect::ORDER_BY_OPTIONS[$order] ?? Prodect::ORDER_BY_OPTIONS['newest'];
        $prodects=Prodect::where(function($query) use($q_brands){
            if(!empty($q_brands)){
                $query->whereIn('brand_id',explode(',',$q_brands));
            }
        })->where(function($query) use($q_categories){
            if(!empty($q_categories)){
                $query->whereIn('category_id',explode(',',$q_categories));
            }
        })->whereBetween('regular_price',[$from,$to])
        ->orderBy($selectOption['column'], $selectOption['order'])->paginate($Psize)->appends([
            'Psize' => $Psize,
            'orderby' => $order,
            'brands' => $q_brands,
            'q_categories'=>$q_categories,
            'range'=>$request->query('range'),
            'from'=>$from,
            'to'=>$to,
        ]);
        return view('home.shop',
        ['prodects'=>$prodects,
        'psize'=>$Psize,
        'order'=>$order,
        'brands'=>$brands,
        'q_brands'=>$q_brands,
        'categories'=>$categories,
        'q_categories'=>$q_categories,
        'from'=>$from,
        'to'=>$to,
        ]
        );
    }


    public function details($id)
    {
        $prodect=Prodect::with('images')->find($id);
        $RandomProdects=Prodect::where('id','!=',$id)-> inRandomOrder()->with('category')->limit(8)->get();
        return view('home.details',['prodect'=>$prodect],['RandomProdects'=>$RandomProdects]);
    }
}
