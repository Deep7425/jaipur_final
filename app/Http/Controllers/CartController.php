<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Auth;
use App\Models\Customer;
use App\Models\Cart;

class CartController extends Controller
{
    /**
     * Display the cart page
     */
    public function index()
    {
        $cart = Session::get('cart', []);
        $cartTotal = $this->calculateCartTotal($cart);


        return view('cart', compact('cart', 'cartTotal'));
    }

    public function updateShipping(Request $request)
{
    $cart = session('cart', []);
    $shipping = $request->shipping_cost;
    $total = $request->total_amount;

    session([
        'shipping_cost' => $shipping,
        'total_amount' => $total,
    ]);

    return response()->json(['success' => true]);
}





//     public function addToCart($id)
// {

//     $product = Product::findOrFail($id);

//     if (!$product->is_in_stock) {
//         return back()->with('error', 'Product is out of stock');
//     }

//     $cart = Session::get('cart', []);

//     // Check if product already in session cart
//     if (isset($cart[$id])) {
//         if ($product->quantity > $cart[$id]['quantity']) {
//             $cart[$id]['quantity']++;
//         } else {
//             return back()->with('error', 'Insufficient stock available');
//         }
//     } else {
//         $cart[$id] = [
//             'id' => $product->id,
//             'name' => $product->name,
//             'slug' => $product->slug,
//             'price' => $product->sale_price ?? $product->regular_price,
//             'image' => $product->thumbnail_image,
//             'quantity' => 1
//         ];
//     }

//     Session::put('cart', $cart);

//      $customerId = Auth::guard('customer')->id();

//     if ($customerId) {
//         $userId =  $customerId;
//         $cartItem = Cart::where('user_id', $userId)->where('product_id', $id)->first();

//         if ($cartItem) {
//             // Update quantity in DB
//             $cartItem->quantity = $cart[$id]['quantity'];
//             $cartItem->save();
//         } else {

//             // Insert new row
//             Cart::create([
//                 'user_id' => $userId,
//                 'product_id' => $product->id,
//                 'product_name' => $product->name,
//                 'product_slug' => $product->slug,
//                 'price' => $product->sale_price ?? $product->regular_price,
//                 'image' => $product->thumbnail_image,
//                 'sku' => $product->sku,
//                 'quantity' => 1
//             ]);
//         }
//     }

//     return back()->with('success', 'Product added to cart successfully!');
// }


public function addToCart(Request $request, $id)
{
    //   dd($id);
    $product = Product::findOrFail($id);


    // Validate size (if product has size selection)
    $request->validate([
        'size' => 'nullable|string|max:10'
    ]);

    $size = $request->input('size'); // from modal (optional)

    if (!$product->is_in_stock) {
        return back()->with('error', 'Product is out of stock');
    }

    $cart = Session::get('cart', []);

    // Use a unique key for product + size combo
    $cartKey = $id . ($size ? '-' . $size : '');

    // If already in cart (same size)
    if (isset($cart[$cartKey])) {
        if ($product->quantity > $cart[$cartKey]['quantity']) {
            $cart[$cartKey]['quantity']++;
        } else {
            return back()->with('error', 'Insufficient stock available');
        }
    } else {
        $cart[$cartKey] = [
            'id' => $product->id,
            'name' => $product->name,
            'slug' => $product->slug,
            'price' => $product->sale_price ?? $product->regular_price,
            'image' => $product->thumbnail_image,
            'quantity' => 1,
            'size' => $size, // ✅ new field
        ];
    }

    Session::put('cart', $cart);

    $customerId = Auth::guard('customer')->id();

    if ($customerId) {
        $userId = $customerId;

        // Find if same product & size exist for same user
        $cartItem = Cart::where('user_id', $userId)
            ->where('product_id', $id)
            ->where('size', $size) // ✅ added
            ->first();

        if ($cartItem) {
            // Update quantity in DB
            if ($product->quantity > $cartItem->quantity) {
                $cartItem->quantity++;
                $cartItem->save();
            } else {
                return back()->with('error', 'Insufficient stock available');
            }
        } else {

            Cart::create([
                'user_id' => $userId,
                'product_id' => $product->id,
                'product_name' => $product->name,
                'product_slug' => $product->slug,
                'price' => $product->sale_price ?? $product->regular_price,
                'image' => $product->thumbnail_image,
                'sku' => $product->sku,
                'quantity' => 1,
                'size' => $size, // ✅ store size in DB
            ]);
        }
    }

    return back()->with('success', 'Product added to cart successfully!');
}




        /**
     * Update cart quantities
     */
public function updateCart(Request $request)
{
    $request->validate([
        'quantities' => 'required|array',
        'quantities.*' => 'integer|min:0|max:100'
    ]);

    $cart = Session::get('cart', []);

    foreach ($request->quantities as $id => $quantity) {
        $quantity = (int) $quantity;

        if ($quantity <= 0) {
            // Remove product if quantity is 0 or less
            unset($cart[$id]);

            // Also remove from database
            if (auth()->guard('web')->check()) {
                Cart::where('product_id', $id)
                    ->where('user_id', auth()->guard('web')->id())
                    ->delete();
            } else {
                Cart::where('product_id', $id)->delete();
            }

        } else {
            if (isset($cart[$id])) {
                $product = Product::find($id);

                if ($product && $product->quantity >= $quantity) {
                    // ✅ Update session cart
                    $cart[$id]['quantity'] = $quantity;

                    // ✅ Update DB cart
                    if (auth()->guard('customer')->check()) {
                        Cart::updateOrCreate(
                            [
                                'user_id' => Auth::guard('customer')->id(),
                                'product_id' => $id,
                            ],
                            [
                                'quantity' => $quantity,
                            ]
                        );
                    } else {
                        // Optional: handle guest users
                        Cart::updateOrCreate(
                            [
                                'product_id' => $id,
                            ],
                            [
                                'quantity' => $quantity,
                            ]
                        );
                    }

                } else {
                    return back()->with('error', 'Insufficient stock for ' . $cart[$id]['name']);
                }
            }
        }
    }

    Session::put('cart', $cart);

    return back()->with('success', 'Cart updated successfully!');
}


    /**
     * Remove product from cart
     */


public function removeFromCart($id)
{
    // ✅ Remove from session cart
    $cart = Session::get('cart', []);

    if (isset($cart[$id])) {
        unset($cart[$id]);
        Session::put('cart', $cart);
    }

    // dd($id);
    // ✅ Remove from database (using guard)
    if (Auth::guard('customer')->check()) {
        $customerId = Auth::guard('customer')->id();

        Cart::where('product_id', $id)
            ->where('user_id', $customerId)
            ->delete();
    } else {
        // For guest users (optional)
        Cart::where('id', $id)->delete();
    }

    return back()->with('success', 'Product removed from cart successfully!');
}


    /**
     * Calculate cart total
     */
    private function calculateCartTotal($cart)
    {
        $total = 0;
        foreach ($cart as $item) {
            $total += $item['price'] * $item['quantity'];
        }
        return $total;
    }

    /**
     * Get cart count
     */
    public function getCartCount()
    {
        $cart = Session::get('cart', []);
        $count = 0;
        foreach ($cart as $item) {
            $count += $item['quantity'];
        }
        return $count;
    }

    /**
     * Display the wishlist page
     */
    public function wishlist()
    {
        $wishlist = Session::get('wishlist', []);
        return view('wishlist', compact('wishlist'));
    }

    /**
     * Add product to wishlist
     */
    public function addToWishlist($id)
    {
        $product = Product::findOrFail($id);
        $wishlist = Session::get('wishlist', []);

        // If product already exists in wishlist, don't duplicate
        if (isset($wishlist[$id])) {
            return back()->with('info', 'Product is already in your wishlist');
        }

        // Add new product to wishlist
        $wishlist[$id] = [
            'id' => $product->id,
            'name' => $product->name,
            'slug' => $product->slug,
            'price' => $product->sale_price ?? $product->regular_price,
            'image' => $product->thumbnail_image
        ];

        Session::put('wishlist', $wishlist);

        return back()->with('success', 'Product added to wishlist successfully!');
    }

    /**
     * Remove product from wishlist
     */
    public function removeFromWishlist($id)
    {
        $wishlist = Session::get('wishlist', []);

        if (isset($wishlist[$id])) {
            unset($wishlist[$id]);
            Session::put('wishlist', $wishlist);
            return back()->with('success', 'Product removed from wishlist successfully!');
        }

        return back()->with('error', 'Product not found in wishlist');
    }

    /**
     * Move product from wishlist to cart
     */
    public function moveToCart($id)
    {
        $wishlist = Session::get('wishlist', []);

        if (!isset($wishlist[$id])) {
            return back()->with('error', 'Product not found in wishlist');
        }

        // Get the product to check stock
        $product = Product::findOrFail($id);

        // Check if product is in stock
        if (!$product->is_in_stock) {
            return back()->with('error', 'Product is out of stock');
        }

        $cart = Session::get('cart', []);

        // If product already exists in cart, increment quantity
        if (isset($cart[$id])) {
            // Check if we have enough stock for one more
            if ($product->quantity > $cart[$id]['quantity']) {
                $cart[$id]['quantity']++;
            } else {
                return back()->with('error', 'Insufficient stock available');
            }
        } else {
            // Add new product to cart from wishlist data
            $cart[$id] = [
                'id' => $wishlist[$id]['id'],
                'name' => $wishlist[$id]['name'],
                'slug' => $wishlist[$id]['slug'],
                'price' => $wishlist[$id]['price'],
                'image' => $wishlist[$id]['image'],
                'quantity' => 1
            ];
        }

        // Update cart and remove from wishlist
        Session::put('cart', $cart);
        unset($wishlist[$id]);
        Session::put('wishlist', $wishlist);

        return back()->with('success', 'Product moved to cart successfully!');
    }
}
