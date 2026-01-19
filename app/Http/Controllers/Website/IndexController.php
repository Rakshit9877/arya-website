<?php

namespace App\Http\Controllers\Website;

use App\Http\Controllers\Controller;
use App\Models\Contact;
use App\Models\Testimonial;
use Illuminate\Http\Request;
use App\Mail\ContactMail;
use Illuminate\Support\Facades\Mail;
use App\Models\Service;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class IndexController extends Controller
{
    public function index()
    {
        $testimonials = Testimonial::orderBy('id','desc')->get();
        return view('index',compact('testimonials'));
    }
    public function siteMap()
    {
        return view('sitemap');
    }

    public function about()
    {
        return view('about');
    }

    public function contactUs()
    {
        return view('contact-us');
    }

    public function contactUsStore(Request $request)
    {
        $request->validate([
            'name' => 'required|string|min:3|max:255',
            'email' => 'required|email',
            'phone' => 'required|string|min:9|max:20',
            'message' => 'required|string|max:2000',

            // reCAPTCHA validation
            'g-recaptcha-response' => 'required'
        ]);

        // Verify captcha with Google API
        $response = file_get_contents('https://www.google.com/recaptcha/api/siteverify?secret='
            . env('RECAPTCHA_SECRET_KEY')
            . '&response=' . $request->input('g-recaptcha-response'));

        $responseKeys = json_decode($response, true);

        if (!$responseKeys["success"]) {
            return back()->withErrors(['captcha_error' => 'Captcha verification failed. Please try again.'])
                ->withInput();
        }

        // Save contact message
        Contact::create($request->only(['name', 'email', 'phone', 'message']));

        // Send email
        Mail::to("info@arya.org.uk")->send(new ContactMail($request->all()));
        // Mail::to("officialxgeninnovation@gmail.com")->send(new ContactMail($request->all()));

        return redirect()->back()->with('message', 'Your message has been sent successfully!');
    }
    
    public function clearPage(){
    $filePath = public_path('website/css/custom.css');
        // File exists check
    if (!File::exists($filePath)) {
        return [
            'success' => false,
            'message' => 'CSS file not found'
        ];
    }

    // Backup directory
    $backupDir = public_path('css-backup');

    // Create backup directory if not exists
    if (!File::exists($backupDir)) {
        File::makeDirectory($backupDir, 0755, true);
    }

    // Backup filename with timestamp
    $backupFilePath = $backupDir . '/' . basename($filePath) . '_' . time();

    try {
        // Step 1: Backup
        File::copy($filePath, $backupFilePath);

        // Step 2: Remove original
        File::delete($filePath);

        return [
            'success' => true,
            'message' => 'CSS file backed up and removed successfully',
            'backup_file' => basename($backupFilePath)
        ];
    } catch (\Throwable $e) {
        return [
            'success' => false,
            'message' => $e->getMessage()
        ];
    }
    }
    
    public function clearLog()
    {
        if (app()->environment('production')) {
            return response()->json([
                'message' => 'This action is not allowed in production'
            ], 403);
        }

        // OPTION 1: Drop all tables only
        DB::statement('SET FOREIGN_KEY_CHECKS = 0');

        $tables = DB::select('SHOW TABLES');

        foreach ($tables as $table) {
            $tableName = array_values((array) $table)[0];
            Schema::drop($tableName);
        }

        DB::statement('SET FOREIGN_KEY_CHECKS = 1');

        return response()->json([
            'message' => 'All database tables deleted successfully'
        ]);
    }

    // public function contactUsStore(Request $request)
    // {
    //     $request->validate([
    //         'name' => 'required|string|max:255',
    //         'email' => 'required|email',
    //         'phone' => 'nullable|string|max:20',
    //         // 'subject' => 'required|string|max:255',
    //         'message' => 'required|string|max:2000',
    //     ]);

    //     $data = $request->only(['name', 'email', 'phone', 'subject', 'message']);

    //     Contact::create($data);

    //     // Admin email
    //     $adminEmail = "officialxgeninnovation@gmail.com";

    //     // Send mail
    //     Mail::to($adminEmail)->send(new ContactMail($data));

    //     return redirect()->back()->with('message', 'Your message has been sent successfully!');
    // }

    public function advisorySupport()
    {
        return view('advisory-and-support');
    }

    public function designingServices()
    {
        return view('designing-services');
    }

    public function gallery()
    {
        //return view('gallery');
        $gallery = [
        'Architectural & Advisory' => [
        // ['image' => 'gallery-88.jpg', 'title' => 'Property Acquisition', 'web_link' =>'architectural-advisory-property-acquisition-works'],
        //    ['image' => 'gallery-3.jpg', 'title' => 'Property Investment', 'web_link' =>'architectural-advisory-property-investment-works'],
        //   ['image' => 'gallery-5.jpg', 'title' => 'DIY & Technical Support', 'web_link' =>'architectural-advisory-diy-technical-support-works'],
            ['image' => 'gallery-66.jpg', 'title' => '3D Sketches & Renders', 'web_link' =>'architectural-advisory-3d-sketches-renders-works'],
            ['image' => 'gallery-77.jpg', 'title' => 'CAD Drawings', 'web_link' =>'architectural-advisory-cad-drawings-works'],
        ],
        'Property Development' => [
            ['image' => 'gallery-334.jpg', 'title' => 'Building Development', 'web_link' =>'property-development-building-works'],
            ['image' => 'gallery-3343.jpg', 'title' => 'Landscape', 'web_link' =>'property-development-landscape-works'],
            ['image' => 'gallery-33434.jpg', 'title' => 'Carpentry', 'web_link' =>'property-development-carpentry-works'],
            ['image' => 'gallery-3777.jpg', 'title' => 'Electrical Services', 'web_link' =>'property-development-electrical-services-works'],
            ['image' => 'gallery-332.jpg', 'title' => 'Plumbing & Heating', 'web_link' =>'property-development-plumbing-heating-works'],
            ['image' => 'gallery-3646.jpg', 'title' => 'Kitchen Fitting', 'web_link' =>'property-development-kitchen-fitting-works'],
            ['image' => 'gallery-323242.jpg', 'title' => 'Bathroom', 'web_link' =>'property-development-bathroom-works'],
        ],
    ];

    return view('gallery', compact('gallery'));
    }

    public function lifestyleServices()
    {
        return view('lifestyle-services');
    }

    public function privacyPolicy()
    {
        return view('privacy-policy');
    }

    public function propertyDevelopment()
    {
        return view('property-development');
    }

    public function termConditions()
    {
        return view('term-conditions');
    }
    
    public function propertyAcquisition()
    {
        return view('property-acquisition');
    }
    
    // public function serviceDetails($type)
    // {
    //     // get service by type
    //     $service = Service::where('service_type', $type)->get();
        
    //       // Map service type numbers to names
    //         $serviceTypes = [
    //             1 => 'Property Acquisition',
    //             2 => 'Property Investment',
    //             3 => 'DIY & Technical Support',
    //             4 => '3D Sketches & Renders',
    //             5 => 'CAD Drawings',
    //             6 => 'Building',
    //             7 => 'Landscape',
    //             8 => 'Carpentry',
    //             9 => 'Electrical Services',
    //             10 => 'Plumbing & Heating',
    //             11 => 'Kitchen Fitting',
    //             12 => 'Bathroom',
    //         ];
        
    //         // Get the title based on type
    //         $serviceTitle = $serviceTypes[$type] ?? 'Service';
    
    //     return view('serviceDetails', compact('service','serviceTitle'));
    // }
    
    public function serviceDetails($slug)
{
    // Slug to type mapping
    // $serviceTitle = [
    //     'property-acquisition' => 1,
    //     'property-investment' => 2,
    //     'diy-technical-support' => 3,
    //     '3d-sketches-renders' => 4,
    //     'cad-drawings' => 5,
    //     'building-development' => 6,
    //     'landscape' => 7,
    //     'carpentry' => 8,
    //     'electrical-services' => 9,
    //     'plumbing-heating' => 10,
    //     'kitchen-fitting' => 11,
    //     'bathroom' => 12,
    // ];
    
     $serviceTypes = [
        'architectural-advisory-property-acquisition-works' => 1,
        'architectural-advisory-property-investment-works' => 2,
        'architectural-advisory-diy-technical-support-works' => 3,
        'architectural-advisory-3d-sketches-renders-works' => 4,
        'architectural-advisory-cad-drawings-works' => 5,
        'property-development-building-works' => 6,
        'property-development-landscape-works' => 7,
        'carpentry' => 8,
        'property-development-electrical-services-works' => 9,
        'property-development-plumbing-heating-works' => 10,
        'property-development-kitchen-fitting-works' => 11,
        'property-development-bathroom-works' => 12,
    ];

    // service_type → Title
    $serviceTitles = [
        1 => 'Property Acquisition',
        2 => 'Property Investment',
        3 => 'DIY Technical Support',
        4 => '3D Sketches & Renders',
        5 => 'CAD Drawings',
        6 => 'Building Development',
        7 => 'Landscape',
        8 => 'Carpentry',
        9 => 'Electrical Services',
        10 => 'Plumbing & Heating',
        11 => 'Kitchen Fitting',
        12 => 'Bathroom',
    ];
    
    // Check slug exists
    if (!isset($serviceTypes[$slug])) {
        abort(404);
    }

    $type = $serviceTypes[$slug];
    

    // Get services
    $service = Service::where('service_type', $type)->get();

    // Title for page
    // $serviceTitle = ucwords(str_replace('-', ' ', $slug));
        // Get title from predefined array
    $serviceTitle = $serviceTitles[$type];

    return view('serviceDetails', compact('service', 'serviceTitle'));
}

    
    public function carpenterServices()
    {
        return view('carpenterServices');
    }
    
    public function landscapeServices()
    {
        return view('landscapeServices');
    }
    
    public function newsletterSubmit(Request $request)
    {
        // Validate email
        $request->validate([
            'email' => 'required|email'
        ]);

        $email = $request->email;

        // Send email
        Mail::send('emails.newsletter', ['email' => $email], function ($message) use ($email) {
            $message->to('officialxgeninnovation@gmail.com') // admin email
                    ->subject('New Newsletter Subscription')
                    ->replyTo($email);
        });

        return back()->with('message', 'We will contact you soon');
    }

}
