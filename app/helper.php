<?php

use App\Models\Category;
use App\Models\Brand;
use Illuminate\Support\Facades\Auth;


if (!function_exists('getCategory')) {
    function getCategory()
    {
        $cat = Category::where('is_active' , 1)->get();

        if($cat->count() > 0){
           return $cat;
        }else{
            return '';
        }

    }

}

if (!function_exists('getBrand')) {
    function getBrand()
    {
        $brand = Brand::where('is_active' , 1)->get();

        if($brand->count() > 0){
           return $brand;
        }else{
            return '';
        }

    }

}

/**
 * Get cart count from session
 */
if (!function_exists('getCartCount')) {
    function getCartCount()
    {
        $cart = session('cart', []);
        $count = 0;
        foreach ($cart as $item) {
            $count += $item['quantity'];
        }
        return $count;
    }
}

/**
 * Get cart total from session
 */
if (!function_exists('getCartTotal')) {
    function getCartTotal()
    {
        $cart = session('cart', []);
        $total = 0;
        foreach ($cart as $item) {
            $total += $item['price'] * $item['quantity'];
        }
        return $total;
    }
}

/**
 * Check if product is in cart
 */
if (!function_exists('isInCart')) {
    function isInCart($productId)
    {
        $cart = session('cart', []);
        return isset($cart[$productId]);
    }
}

/**
 * Get wishlist count from session
 */
if (!function_exists('getWishlistCount')) {
    function getWishlistCount()
    {
        $wishlist = session('wishlist', []);
        return count($wishlist);
    }
}

/**
 * Check if product is in wishlist
 */
if (!function_exists('isInWishlist')) {
    function isInWishlist($productId)
    {
        $wishlist = session('wishlist', []);
        return isset($wishlist[$productId]);
    }
}

/**
 * Get wishlist items from session
 */
if (!function_exists('getWishlistItems')) {
    function getWishlistItems()
    {
        return session('wishlist', []);
    }
}

/**
 * Get customer authentication helper functions
 */
if (!function_exists('getCustomer')) {
    function getCustomer()
    {
        return Auth::guard('customer')->user();
    }
}

/**
 * Check if customer is authenticated
 */
if (!function_exists('isCustomerAuth')) {
    function isCustomerAuth()
    {
        return Auth::guard('customer')->check();
    }
}

/**
 * Get customer name or default
 */
if (!function_exists('getCustomerName')) {
    function getCustomerName($default = 'Guest')
    {
        $customer = getCustomer();
        return $customer ? $customer->name : $default;
    }
}
