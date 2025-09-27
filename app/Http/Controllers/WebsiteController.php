<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Category;
// use App\Models\Brand;

class WebsiteController extends Controller
{
    public function login(Request $request){
        return view('login');
    }

    public function register(Request $request){
        return view('register');
    }

    public function index(Request $request){
        $highSale = Product::where('high_sale',1)->where('status' , 1)->get();
        $featured = Product::where('status' , 1)->where('featured' , 1)->limit(6)->orderBy('id' , "DESC")->get();
        return view('index' , compact('highSale' , 'featured'));
    }

    public function shop(Request $request){
        $pages = 9;
        $data = Product::where('thumbnail_status', 'show')->paginate($pages);
        return view('shop', compact('data'));
    }

    public function cart(Request $request){
        return view('cart');
    }

    public function wishlist(Request $request){
        return view('wishlist');
    }

    public function about(Request $request){
        return view('about');
    }

    public function contact(Request $request){
        return view('contact');
    }

    public function checkout(Request $request){
        return view('checkout');
    }

    public function myAccount(Request $request){
        return view('my-account');
    }

    public function productDetails(Request $request){
        $slug = $request->slug;
        $data = Product::with('category')->where('is_active', '1')->where('slug', $slug)->first();
        $relatedProducts = Product::with('category')->where('is_active', '1')->get();
        return view('details', compact('data' , 'relatedProducts'));
    }

    public function productList(Request $request){
        return view('product-list');
    }

    public function FaQ(Request $request){
      return view('faq');
    }

    public function confirmOrder(Request  $request){

        return view('order-confirmation');
    }

    public function addCart(Request $request){

     dd("D");

    }

}
