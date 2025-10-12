<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Category;
use App\Models\Newsletter;
use App\Models\Contact;
use App\Models\Coupon;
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


    // public function shop(Request $request){
    //     $pages = 9;
    //     $data = Product::where('thumbnail_status', 'show')->paginate($pages);
    //     return view('shop', compact('data'));
    // }


    public function shop(Request $request)
{
    $pages = 9;

    $query = Product::query()->where('thumbnail_status', 'show');

    // 🔹 Category Filter
    if ($request->filled('category_id')) {
        $query->where('category_id', $request->category_id);
    }

    // 🔹 Collection / Brand Filter
    if ($request->filled('brand_id')) {
        $query->where('brand_id', $request->brand_id);
    }

    // 🔹 Size Filter (sizes stored as JSON array in products table)
    if ($request->filled('size')) {
        $size = $request->size;
        $query->whereJsonContains('sizes', $size);
    }

    // 🔹 Price Filter
    if ($request->filled('min_price') && $request->filled('max_price')) {
        $query->whereBetween('sale_price', [$request->min_price, $request->max_price]);
    }

    // Final Paginated Result
    $data = $query->paginate($pages)->appends($request->query());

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
        $cart = session('cart', []);
        $cartTotal = 0;
        foreach ($cart as $item) {
            $cartTotal += $item['price'] * $item['quantity'];
        }
        return view('checkout', compact('cart', 'cartTotal'));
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
    public function termCondition(Request $request){
             return view('terms-conditions');
    }
      public function privacyPolicy(Request $request){
          return view('privacy-policy');

    }
public function shippingDelivery(Request $request){
    return view('shipingDelivery');
}

public function cancellationRefund(Request $request){
    return view('cancellation-refund');
}

   public function newsletter(Request $request)
    {
        $request->validate([
            'email' => 'required|email|unique:newsletters,email'
        ]);

        Newsletter::create([
            'email' => $request->email
        ]);

        return back()->with('success', 'Thank you for subscribing to our newsletter!');
    }

     public function contactSubmit(Request $request)
    {
        $request->validate([
            'name'    => 'required|string|max:100',
            'phone'   => 'nullable|string|max:20',
            'email'   => 'required|email|max:100',
            'comment' => 'required|string|max:1000',
        ]);

        Contact::create([
            'name'    => $request->name,
            'phone'   => $request->phone,
            'email'   => $request->email,
            'message' => $request->comment,
        ]);

        return back()->with('success', 'Thank you for contacting us! We will get back to you soon.');
    }

    public function applyCoupon(Request $request)
{
    $couponCode = $request->coupon_code;
    $cartTotal = session()->get('price', 0);
    $cart = session('cart', []);

    $coupon = Coupon::where('code', $couponCode)
                ->where('is_active', 1)
                ->whereDate('expires_at', '>=', now())
                ->first();

    if (!$coupon) {
        return redirect()->back()->with('error', 'Invalid or expired coupon.');
    }

    // Check minimum amount
    if ($cartTotal < $coupon->min_amount) {
        return redirect()->back()->with('error', 'Minimum order amount to use this coupon is ₹' . $coupon->min_amount);
    }

    // Check max uses
    if ($coupon->used_count >= $coupon->max_uses) {
        return redirect()->back()->with('error', 'This coupon has reached its usage limit.');
    }

    // Calculate discount
    if ($coupon->type === 'percentage') {
        $discount = ($cartTotal * $coupon->value) / 100;
    } else {
        $discount = $coupon->value;
    }

    // Update used count
    $coupon->increment('used_count');

    // Store applied coupon details in session
    session([
        'applied_coupon' => [
            'code' => $coupon->code,
            'type' => $coupon->type,
            'value' => $coupon->value,
            'discount' => $discount,
        ]
    ]);

    return redirect()->back()->with('success', 'Coupon applied successfully! You saved ₹' . number_format($discount, 2));
}


}
