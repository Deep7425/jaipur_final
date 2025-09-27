<?php

use App\Models\Category;
use App\Models\Brand;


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
