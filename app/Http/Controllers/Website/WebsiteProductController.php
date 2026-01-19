<?php

namespace App\Http\Controllers\Website;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
class WebsiteProductController extends Controller
{
    public function product()
    {
        $products = Product::where('status', 1)->orderBy('id', 'desc')->get();
        return view('product.index', compact('products'));
    }
}
