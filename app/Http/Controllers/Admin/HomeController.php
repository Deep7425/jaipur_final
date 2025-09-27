<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Brand;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class HomeController extends Controller
{
    public function index(Request $request){
        return view('admin.index');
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

    public function orders(Request $request){
        return view('admin.orders');
    }

    public function orderDetails(Request $request, $id){
        return view('admin.order-details', compact('id'));
    }

    public function orderTracking(Request $request){
        return view('admin.order-tracking');
    }

    public function coupons(Request $request){
        return view('admin.coupons');
    }

    public function users(Request $request){
        return view('admin.users');
    }

    public function settings(Request $request){
        return view('admin.settings');
    }



}
