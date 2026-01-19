<?php

namespace App\Http\Controllers\Website;

use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator;

class VendorProductController extends Controller
{
    // List all vendor products
    public function index()
    {
        $products = Product::where('user_id', Auth::id())->get();
        return view('vendor.products.index', compact('products'));
    }

    // Show create form
    public function create()
    {
        return view('vendor.products.create');
    }

    // Store new product
    public function store(Request $request)
    {
        // Step 1: Validate first
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'price' => 'required|numeric|min:0',
            'image' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ], [
            'name.required' => 'Product name field is required.',
            'price.required' => 'Product price field is required.',
            'price.numeric' => 'Price must be a valid number.',
            'image.image' => 'Uploaded file must be an image.',
        ]);

        if ($validator->fails()) {
            // 🚨 Stop execution here if validation fails
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        // Step 2: Only start transaction if validation passes
        DB::beginTransaction();

        try {
            $product = new Product();
            $product->user_id = Auth::id();
            $product->name = $request->name;
            $product->description = $request->description ?? '';
            $product->price = $request->price;
            $product->booking_type = $request->booking_type ?? 0;

            if ($request->hasFile('image')) {
                $destinationPath = 'uploads/products';
                $image = $request->file('image');
                $filename = time() . '_' . $image->getClientOriginalName();
                $image->move(public_path($destinationPath), $filename);
                $product->image = $destinationPath . '/' . $filename;
            }

            $product->save();

            DB::commit();
            return redirect()->route('vendor.products.index')
                ->with('message', 'Product added successfully!');

        } catch (\Throwable $th) {
            DB::rollBack();
            Log::error("Product Store Error: " . $th->getMessage());
            return redirect()->back()
                ->with('error', 'Something went wrong. Please try again.')
                ->withInput();
        }
    }

    // Show edit form
    public function edit($id)
    {
        $product = Product::where('user_id', Auth::id())->findOrFail($id);
        return view('vendor.products.edit', compact('product'));
    }

    // Update product
    public function update(Request $request, $id)
    {
        DB::beginTransaction();

        try {
            $product = Product::where('user_id', Auth::id())->findOrFail($id);

            $validator = Validator::make($request->all(), [
                'name' => 'required|string|max:255',
                'price' => 'required|numeric|min:0',
                'image' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
            ], [
                'name.required' => 'Product name field is required.',
                'price.required' => 'Product price field is required.',
                'price.numeric' => 'Price must be a valid number.',
                'image.image' => 'Uploaded file must be an image.',
            ]);

            if ($validator->fails()) {
                return redirect()->back()
                    ->withErrors($validator)
                    ->withInput();
            }

            $product->name = $request->name;
            $product->description = $request->description ?? '';
            $product->price = $request->price;
            $product->booking_type = $request->booking_type ?? 0;

            if ($request->hasFile('image')) {
                $destinationPath = 'uploads/products';
                $image = $request->file('image');
                $filename = time() . '_' . $image->getClientOriginalName();
                $image->move(public_path($destinationPath), $filename);
                $product->image = $destinationPath . '/' . $filename;
            }

            $product->save();

            DB::commit();
            return redirect()->route('vendor.products.index')
                ->with('message', 'Product updated successfully!');

        } catch (\Throwable $th) {
            DB::rollBack();
            Log::error("Product Update Error: " . $th->getMessage());
            return redirect()->back()
                ->with('error', 'Something went wrong. Please try again.')
                ->withInput();
        }
    }

    // Delete product
    public function destroy($id)
    {
        DB::beginTransaction();

        try {
            $product = Product::where('user_id', Auth::id())->findOrFail($id);
            $product->delete();

            DB::commit();
            return redirect()->route('vendor.products.index')
                ->with('message', 'Product deleted successfully!');

        } catch (\Throwable $th) {
            DB::rollBack();
            Log::error("Product Delete Error: " . $th->getMessage());
            return redirect()->back()
                ->with('error', 'Something went wrong. Please try again.');
        }
    }
}
