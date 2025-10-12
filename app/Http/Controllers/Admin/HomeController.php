<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Brand;
use App\Models\Order;
use App\Models\Customer;
use App\Models\orderDetails;
use App\Models\shippingAddress;
use App\Models\Coupon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Auth;

class HomeController extends Controller
{
    public function index(Request $request){

        $orders = $orders = Order::with(['customer', 'orderDetails.product', 'shippingAddress'])
            ->orderBy('created_at', 'desc')
            ->get();

     $pendingOrdersCount = $orders->where('status', 'pending')->count();
     $cancelledOrdersCount = $orders->where('status', 'cancelled')->count();
       $pendingTotal = $orders->where('status', 'pending')->sum('total_amount');
       $cancelledTotal = $orders->where('status', 'cancelled')->sum('total_amount');
        return view('admin.index' , compact('orders' ,'pendingOrdersCount' ,'pendingTotal','cancelledTotal', 'cancelledOrdersCount'));
    }

    public function brands(Request $request){
        return view('admin.brands');
    }

    public function addBrand(Request $request){
        return view('admin.add-brand');
    }

    public function storeBrand(Request $request)
{
    $request->validate([
        'name'  => 'required|string|max:255',
        'slug'  => 'required|string|max:255|unique:brands,slug',
        'image' => 'required|image|mimes:jpg,jpeg,png,webp|max:2048',
    ]);

    // Handle image upload
    $imageName = null;
    if ($request->hasFile('image')) {
        $image = $request->file('image');
        $imageName = time() . '_' . Str::random(10) . '.' . $image->getClientOriginalExtension();

        // Ensure folder exists
        $path = public_path('assets/images/brands');

        if (!file_exists($path)) {
            mkdir($path, 0777, true);
        }

        // Move uploaded file
        $image->move($path, $imageName);
    }

    // Save brand in DB
    $brand = Brand::create([
        'name' => $request->name,
        'slug' => $request->slug,
        'logo' => $imageName, // matches your table column
    ]);

    return response()->json([
        'success' => true,
        'message' => 'Brand added successfully!',
        'data'    => $brand
    ]);
}

    public function categories(Request $request){
        $categories = Category::orderBy('sort_order')->orderBy('name')->get();
        return view('admin.categories', compact('categories'));
    }

    public function addCategory(Request $request){
        return view('admin.add-category');
    }

    public function storeCategory(Request $request){
        {
            $request->validate([
                'name'  => 'required|string|max:255',
                'slug'  => 'required|string|max:255|unique:categories,slug',
                'image' => 'required|image|mimes:jpeg,png,jpg,webp|max:2048',
            ]);

            // Upload Image
            $fileName = time() . '_' . $request->image->getClientOriginalName();
            $request->image->move(public_path('uploads/categories'), $fileName);

            // Save to DB
            $category = new Category();
            $category->name  = $request->name;
            $category->slug  = $request->slug;
            $category->image = $fileName;
            $category->save();

            return response()->json([
                'status'  => true,
                'message' => 'Category added successfully!',
            ]);
        }
    }

      public function Orders(Request $request)
    {
        $customerId = Auth::guard('customer')->id();

        $orders = Order::with(['customer', 'orderDetails.product', 'shippingAddress'])
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        return view('admin.orders', compact('orders'));
    }

    public function orderDetails(Request $request, $id)
 {
        try {
            // $customerId = Auth::guard('customer')->id();

            $order = Order::where('id', $id)
                ->with(['orderDetails.product', 'shippingAddress', 'customer'])
                ->firstOrFail();

            return view('admin.admin-orderDetails', compact('order'));

        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
            return redirect()->route('admin.orders')
                ->with('error', 'Order not found or you do not have permission to view this order.');
        }
    }

    public function orderTracking(Request $request){
        return view('admin.order-tracking');
    }

    public function coupons(Request $request){

        $data = Coupon::where('is_active' , 1)->get();

        return view('admin.coupons' ,compact('data'));
    }

    public function addCoupon(Request $request){

        return view('admin.add-coupon');
    }

      public function storeCoupon(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'code' => 'required|unique:coupons,code',
            'type' => 'required|in:fixed,percentage',
            'value' => 'required|numeric|min:0',
            'cart_value' => 'required|numeric|min:0',
            'expiry_date' => 'required|date|after_or_equal:today',
        ]);

        if ($validator->fails()) {
            return response()->json(['status' => 'error', 'errors' => $validator->errors()], 422);
        }

        $coupon = Coupon::create([
            'code' => $request->code,
            'name' => $request->code, // optional
            'type' => $request->type,
            'value' => $request->value,
            'min_amount' => $request->cart_value,
            'expires_at' => $request->expiry_date,
            'starts_at' => now(),
            'is_active' => 1,
            'max_uses' => $request->max_uses,
        ]);

        return response()->json([
            'status' => 'success',
            'message' => 'Coupon created successfully!',
            'data' => $coupon
        ]);
    }


public function users(Request $request)
{
    $data = Customer::withCount('orders') // 👈 Add this
                    ->where('is_verified', 1)
                    ->get();

    return view('admin.users', compact('data'));
}


    public function settings(Request $request){
        return view('admin.settings');
    }



}
