<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\ProductImage;
use Illuminate\Http\File;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;

class ProductController extends Controller
{
    public function product()
    {
        $products = Product::orderBy('id', 'desc')->get();
        return view('admin.product.index', compact('products'));
    }

    public function createProduct()
    {

        return view('admin.product.create');
    }


    public function postProduct(Request $request)
    {
        try {
            DB::beginTransaction();
            $validatedData = $request->validate([
                'name' => 'required',
                'price' => 'required',
                // 'image' => 'required|image',
            ], [
                'name.required' => 'Product name field is required.',
                'price.required' => 'price field is required.',
                // 'image.required' => 'Image field is required.',
            ]);
            $product = new Product;
            // $product->image = $request->image ?? '';
            $product->name = $request->name ?? '';
            $product->price = $request->price ?? 0;
            $product->description = $request->description ?? '';
            $product->quantity = $request->quantity ?? 0;
            $product->booking_type = $request->booking_type ?? 0;

            $destinationPath = 'uploads/product';

            if ($request->hasFile('image')) {
                $destination = public_path($destinationPath);
                if (!is_dir($destination)) {
                    mkdir($destination, 0777, true);
                }
                $image = $request->file('image');
                $filename = time() . '' . $image->getClientOriginalName();
                $image->move(public_path($destinationPath), $filename);

                // Set the image attribute
                $product->image = $destinationPath . '/' . $filename;
            }
            $product->save();

            DB::commit();
            return redirect('admin/product')
                ->with('success', 'Product added successfully');
        } catch (\Throwable $th) {
            Log::info($th->getMessage());
            DB::rollBack();
            return redirect()->back()->with('error', $th->getMessage());
            //throw $th;
        }
    }

    public function deleteProduct(Request $request)
    {
        $product = Product::find($request->id);
        if ($product) {
            $product->delete();
            return redirect()->back()
                ->with('success', 'Product deleted successfully');
        } else {
            return redirect()->back()
                ->with('error', 'Product not found');
        }
    }


    public function editProduct(Request $request)
    {
        $product = Product::find($request->id);
        return view('admin.product.edit', compact('product'));
    }

    public function updateProduct(Request $request)
    {
        $product = Product::find($request->id);
        $product->name = $request->name ?? '';
        $product->price = $request->price ?? 0;
        $product->description = $request->description ?? '';
        $product->quantity = $request->quantity ?? 0;
        $product->booking_type = $request->booking_type ?? 0;
        $destinationPath = 'uploads/product';
        $oldImage = $product->image;
        if ($request->hasFile('image')) {
            $destination = public_path($destinationPath);
            if (!is_dir($destination)) {
                mkdir($destination, 0777, true);
            }
            $image = $request->file('image');
            $filename = time() . '' . $image->getClientOriginalName();
            $image->move(public_path($destinationPath), $filename);

            // Set the image attribute
            $product->image = $destinationPath . '/' . $filename;

            if (file_exists($oldImage)) {
                unlink($oldImage);
            }
        }
        $product->save();

        return redirect('admin/product')
            ->with('success', 'Product updated successfully');
    }

    public function deleteProductImage(Request $request)
    {
        $productImage = ProductImage::find($request->image_id);
        $image_path = $productImage->image;  // Value is not URL but directory file path
        if (file_exists($image_path)) {
            unlink($image_path);
        }
        $productImage->delete();
        return redirect()->back()
            ->with('success', 'Image deleted successfully');
    }

    public function productView(Request $request)
    {
        $product = Product::with('productImage')->find($request->id);
        return view('admin.product.view', compact('product'));
    }

    public function productStatusUpdate(Request $request)
    {
        $product = Product::find($request->id);
        $product->status = $request->status ?? 1;
        $product->save();

        return redirect('admin/product')
            ->with('success', 'Status updated successfully');
    }

}
