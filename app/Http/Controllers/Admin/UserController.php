<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Contact;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use App\Mail\StatusUpdated;
use App\Mail\ActiveStatusUpdated;
use Yajra\DataTables\DataTables;
use Carbon\Carbon;

class UserController extends Controller
{
    public function user()
    {
        $users = User::where('role', 1)
            ->whereNotNull('name')
            ->where('name', '!=', '')
            ->orderBy('id', 'desc')
            ->get();
        return view('admin.user.user', compact('users'));
    }

    public function userStatusUpdate(Request $request)
    {
        $user = User::find($request->id);
        $user->status = $request->status ?? 1;
        $user->save();
        return redirect()->back()
            ->with('success', 'Status updated successfully');
    }

    public function userView(Request $request)
    {
        $user = User::find($request->id);
        return view('admin.user.userView', compact('user'));
    }

    public function inactive(Request $request)
    {
        try {
            $user = User::findOrFail($request->user_id);
            $user->status = 0;
            $user->save();
            // Send email notification
            $reason = $request->reason;
            Mail::to($user->email)->send(new StatusUpdated($user, $reason));
            return redirect()->back()->with('success', 'Status updated successfully');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', $e->getMessage());
        }
    }

    public function vendor()
    {
        $users = User::where('role', 2)
            ->whereNotNull('name')
            ->where('name', '!=', '')
            ->orderBy('id', 'desc')
            ->get();
        return view('admin.user.vendor', compact('users'));
    }

    public function vendorStatusUpdate(Request $request)
    {
        $user = User::find($request->id);
        $user->status = $request->status ?? 1;
        $user->save();
        return redirect()->back()
            ->with('success', 'Status updated successfully');
    }

    public function vendorView(Request $request)
    {
        $user = User::find($request->id);
        return view('admin.user.vendorView', compact('user'));
    }

    public function contact()
    {
        $contacts = Contact::orderBy('id', 'desc')->get();
        return view('admin.contact.index', compact('contacts'));
    }

    // public function replyContact(Request $request)
    // {
    //     $request->validate([
    //         'email' => 'required|email',
    //         'message' => 'required',
    //         'price' => 'required|numeric',
    //         'type' => 'required|in:quotation,invoice',
    //     ]);
    //     // dd($request->all());
    //     // Format the current date
    //     $formattedDate = Carbon::now()->format('l, d F Y'); // Example: Sunday, 10 March 2026

    //     Mail::send('emails.contact-reply', [
    //         'messageText' => $request->message,
    //         'price' => $request->price,
    //         'name' => $request->name,
    //         'phone' => $request->phone,
    //         'type' => $request->type,
    //         'date' => $formattedDate,
    //     ], function ($mail) use ($request) {

    //         $subject = ucfirst($request->type); // Quotation / Invoice

    //         $mail->to($request->email)
    //             ->subject($subject . ' from Admin');
    //     });

    //     return back()->with('success', 'Reply sent successfully');
    // }

    public function createInvoice($id)
    {
        $contact = Contact::findOrFail($id);
        return view('admin.contact.invoice', compact('contact'));
    }

    public function sendInvoice(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'type' => 'required|in:quotation,invoice',
            'items' => 'required|array',
            'items.*.description' => 'required|string',
            'items.*.qty' => 'required|numeric|min:1',
            'items.*.price' => 'required|numeric|min:0',
            'total' => 'required|numeric',
            'notes' => 'nullable|string'
        ]);
        $contact = Contact::findOrFail($request->id);
        $data = [
            'name' => $contact->name ?? 'Customer',
            'phone' => $contact->phone ?? '',
            'email' => $request->email,
            'invoice_no' => rand(10000, 99999),
            'type' => $request->type,
            'items' => $request->items,
            'subtotal' => collect($request->items)->sum(function ($i) {
                return $i['qty'] * $i['price'];
            }),
            'tax' => 0,
            'total' => $request->total,
            'notes' => $request->notes ?? '',
            'date' => Carbon::now()->format('l, d F Y'),
        ];

        Mail::send('emails.contact-reply', $data, function ($mail) use ($request) {
            $mail->to($request->email)
                ->cc('info@arya.org.uk')
                ->subject(ucfirst($request->type) . ' from Arya');
        });

        return redirect()->route('admin.admin.contact')
            ->with('success', ucfirst($request->type) . ' sent successfully');
    }


    public function replyContact(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'type' => 'required|in:quotation,invoice',
            'items' => 'required|array',
            'items.*.description' => 'required|string',
            'items.*.qty' => 'required|numeric|min:1',
            'items.*.price' => 'required|numeric|min:0',
            'total' => 'required|numeric',
        ]);

        $date = Carbon::now()->format('l, d F Y');

        Mail::send('emails.contact-reply', [
            'name' => $request->name,
            'phone' => $request->phone,
            'type' => $request->type,
            'items' => $request->items,
            'total' => $request->total,
            'notes' => $request->notes,
            'date' => $date,
        ], function ($mail) use ($request) {

            $mail->to($request->email)
                ->subject(ucfirst($request->type) . ' from Admin');
        });

        return back()->with('success', 'Reply sent successfully');
    }

    public function contactDelete(Request $request)
    {
        $product = Contact::find($request->id);
        if ($product) {
            $product->delete();
            return redirect()->back()
                ->with('success', 'Contact deleted successfully');
        } else {
            return redirect()->back()
                ->with('error', 'Contact not found');
        }
    }

    /**
     * Preview invoice without sending email (no DB mutation)
     */
    public function previewInvoice(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'type' => 'required|in:quotation,invoice',
            'items' => 'required|array',
            'items.*.description' => 'required|string',
            'items.*.qty' => 'required|numeric|min:1',
            'items.*.price' => 'required|numeric|min:0',
            'total' => 'required|numeric',
            'notes' => 'nullable|string'
        ]);

        $contact = Contact::findOrFail($request->id);

        $data = [
            'name' => $contact->name ?? 'Customer',
            'phone' => $contact->phone ?? '',
            'email' => $request->email,
            'invoice_no' => $request->invoice_no ?? rand(10000, 99999),
            'type' => $request->type,
            'items' => $request->items,
            'subtotal' => collect($request->items)->sum(function ($i) {
                return $i['qty'] * $i['price'];
            }),
            'tax' => 0,
            'total' => $request->total,
            'notes' => $request->notes ?? '',
            'date' => Carbon::now()->format('l, d F Y'),
        ];

        return view('admin.contact.invoice-preview', $data);
    }

    /**
     * Download invoice as PDF (uses browser print-to-PDF)
     * Returns preview HTML with auto-print trigger for PDF download
     */
    public function downloadInvoice(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'type' => 'required|in:quotation,invoice',
            'items' => 'required|array',
            'items.*.description' => 'required|string',
            'items.*.qty' => 'required|numeric|min:1',
            'items.*.price' => 'required|numeric|min:0',
            'total' => 'required|numeric',
            'notes' => 'nullable|string'
        ]);

        $contact = Contact::findOrFail($request->id);

        $data = [
            'name' => $contact->name ?? 'Customer',
            'phone' => $contact->phone ?? '',
            'email' => $request->email,
            'invoice_no' => $request->invoice_no ?? rand(10000, 99999),
            'type' => $request->type,
            'items' => $request->items,
            'subtotal' => collect($request->items)->sum(function ($i) {
                return $i['qty'] * $i['price'];
            }),
            'tax' => 0,
            'total' => $request->total,
            'notes' => $request->notes ?? '',
            'date' => Carbon::now()->format('l, d F Y'),
            'autoPrint' => true, // Flag to trigger print dialog
        ];

        return view('admin.contact.invoice-preview', $data);
    }

}
