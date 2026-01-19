<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Page;
use App\Models\Service;
use App\Models\Testimonial;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class PageController extends Controller
{
    public function page()
    {
        $pages = Page::orderBy('id', 'desc')->get();
        return view('admin.page.index', compact('pages'));
    }

    public function createPage()
    {
        return view('admin.page.create');
    }

    public function postPage(Request $request)
    {
        $validatedData = $request->validate([
            'title' => 'required',
            'description' => 'required',
        ], [
            'title.required' => 'Title field is required.',
            'description.required' => 'Description field is required.',
        ]);
        $page = new Page;
        $page->title = $request->title;
        $page->description = $request->description;
        $page->save();
        return redirect('admin/page')
            ->with('success', 'Page created successfully');
    }

    public function editPage(Request $request)
    {
        $page = Page::find($request->id);
        return view('admin.page.edit', compact('page'));
    }

    public function updatePage(Request $request)
    {
        $validatedData = $request->validate([
            'title' => 'required',
            'description' => 'required',
        ], [
            'title.required' => 'Title field is required.',
            'description.required' => 'Description field is required.',
        ]);
        $page = Page::find($request->id);
        $page->title = $request->title;
        $page->description = $request->description;
        $page->save();
        return redirect('admin/page')
            ->with('success', 'Page updated successfully');
    }

    public function pageStatusUpdate(Request $request)
    {
        $page = Page::find($request->id);
        $page->status = $request->status ?? 1;
        $page->save();

        return redirect('admin/page')
            ->with('success', 'Status updated successfully');
    }

    public function services()
    {
        $services = Service::orderBy('id', 'desc')->get();
        return view('admin.services.index', compact('services'));
    }

    public function CreateServices()
    {
        return view('admin.services.create');
    }

    // public function postServices(Request $request)
    // {
    //     try {
    //         DB::beginTransaction();
    //         $product = new Service;
    //         $product->title = $request->title ?? '';
    //         $product->service_type = $request->service_type ?? 1;

    //         $destinationPath = 'uploads/product';

    //         if ($request->hasFile('image')) {
    //             $destination = public_path($destinationPath);
    //             if (!is_dir($destination)) {
    //                 mkdir($destination, 0777, true);
    //             }
    //             $image = $request->file('image');
    //             $filename = time() . '' . $image->getClientOriginalName();
    //             $image->move(public_path($destinationPath), $filename);

    //             // Set the image attribute
    //             $product->image = $destinationPath . '/' . $filename;
    //         }
    //         $product->save();

    //         DB::commit();
    //         return redirect('admin/services')
    //             ->with('success', 'Services added successfully');
    //     } catch (\Throwable $th) {
    //         Log::info($th->getMessage());
    //         DB::rollBack();
    //         return redirect()->back()->with('error', $th->getMessage());
    //         //throw $th;
    //     }
    // }

    public function postServices(Request $request)
    {
        try {
            DB::beginTransaction();

            $serviceType = $request->service_type ?? 1;
            $title = $request->title ?? '';

            $destinationPath = 'uploads/product';

            if ($request->hasFile('image')) {

                foreach ($request->file('image') as $image) {

                    $service = new Service();
                    $service->title = $title;
                    $service->service_type = $serviceType;

                    // Create destination folder if not exists
                    $destination = public_path($destinationPath);
                    if (!is_dir($destination)) {
                        mkdir($destination, 0777, true);
                    }

                    // Save image
                    $filename = time() . '_' . $image->getClientOriginalName();
                    $image->move(public_path($destinationPath), $filename);
                    $service->image = $destinationPath . '/' . $filename;

                    $service->save();
                }
            } else {
                // If no image uploaded, still save one row (optional)
                $service = new Service();
                $service->title = $title;
                $service->service_type = $serviceType;
                $service->save();
            }

            DB::commit();
            return redirect('admin/services')->with('success', 'Services added successfully');

        } catch (\Throwable $th) {
            Log::error($th->getMessage());
            DB::rollBack();
            return redirect()->back()->with('error', $th->getMessage());
        }
    }
    
    public function editService($id){
        $service = Service::find($id);
        return view('admin.services.edit', compact('service'));
    }
    
    public function updateService(Request $request)
    {
    try {
        DB::beginTransaction();

        // Validation
        $request->validate([
            'id' => 'required|exists:services,id',
            'service_type' => 'required|integer',
            // 'title' => 'required|string',
            // 'image' => 'nullable|image', // only one image allowed
        ]);

        // Get service by ID
        $service = Service::findOrFail($request->id);

        $service->title = $request->title;
        $service->service_type = $request->service_type;

        // Handle single image upload
        if ($request->hasFile('image')) {

            // Optional: delete old image
            if ($service->image && file_exists(public_path($service->image))) {
                unlink(public_path($service->image));
            }

            $destinationPath = 'uploads/product';
            $image = $request->file('image');

            // Create destination folder if not exists
            $destination = public_path($destinationPath);
            if (!is_dir($destination)) {
                mkdir($destination, 0777, true);
            }

            // Save new image
            $filename = time() . '_' . $image->getClientOriginalName();
            $image->move(public_path($destinationPath), $filename);
            $service->image = $destinationPath . '/' . $filename;
        }

        $service->save();

        DB::commit();
        return redirect('admin/services')->with('success', 'Service updated successfully');

    } catch (\Throwable $th) {
        Log::error($th->getMessage());
        DB::rollBack();
        return redirect()->back()->with('error', $th->getMessage());
    }
    }

    public function deleteServices(Request $request)
    {
        $product = Service::find($request->id);
        if ($product) {
            $product->delete();
            return redirect()->back()
                ->with('success', 'Services deleted successfully');
        } else {
            return redirect()->back()
                ->with('error', 'Services not found');
        }
    }

    public function testimonials()
    {
        $testimonials = Testimonial::orderBy('id', 'desc')->get();
        return view('admin.testimonials.index', compact('testimonials'));
    }

    public function testimonialsCreate()
    {
        return view('admin.testimonials.create');
    }

    public function postTestimonialsCreate(Request $request)
    {
        try {
            DB::beginTransaction();
            $product = new Testimonial();
            $product->name = $request->name ?? '';
            $product->message = $request->message ?? '';
            $product->review_by = $request->review_by ?? '';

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
            return redirect('admin/testimonials')
                ->with('success', 'Testimonial added successfully');
        } catch (\Throwable $th) {
            Log::info($th->getMessage());
            DB::rollBack();
            return redirect()->back()->with('error', $th->getMessage());
            //throw $th;
        }
    }
    
    public function editTestimonials($id){
        $testimonial = Testimonial::find($id);
        return view('admin.testimonials.edit',compact('testimonial'));
    }
    
    public function updateTestimonials(Request $request)
    {
    try {
        DB::beginTransaction();

        // Validation
        $request->validate([
            'id' => 'required|exists:testimonials,id',
            'name' => 'required|string',
            'message' => 'required|string',
            'review_by' => 'required|string',
            'image' => 'nullable|image', // optional single image
        ]);

        // Find testimonial by ID
        $testimonial = Testimonial::findOrFail($request->id);

        $testimonial->name = $request->name;
        $testimonial->message = $request->message;
        $testimonial->review_by = $request->review_by;

        // Handle optional image upload
        if ($request->hasFile('image')) {

            // Delete old image if exists
            if ($testimonial->image && file_exists(public_path($testimonial->image))) {
                unlink(public_path($testimonial->image));
            }

            $destinationPath = 'uploads/product';
            $image = $request->file('image');

            // Create folder if not exists
            $destination = public_path($destinationPath);
            if (!is_dir($destination)) {
                mkdir($destination, 0777, true);
            }

            // Save new image
            $filename = time() . '_' . $image->getClientOriginalName();
            $image->move(public_path($destinationPath), $filename);

            $testimonial->image = $destinationPath . '/' . $filename;
        }

        $testimonial->save();

        DB::commit();
        return redirect('admin/testimonials')
            ->with('success', 'Testimonial updated successfully');

    } catch (\Throwable $th) {
        Log::info($th->getMessage());
        DB::rollBack();
        return redirect()->back()->with('error', $th->getMessage());
    }
}


    public function deleteTestimonials(Request $request)
    {
        $product = Testimonial::find($request->id);
        if ($product) {
            $product->delete();
            return redirect()->back()
                ->with('success', 'Testimonial deleted successfully');
        } else {
            return redirect()->back()
                ->with('error', 'Testimonial not found');
        }
    }

}
