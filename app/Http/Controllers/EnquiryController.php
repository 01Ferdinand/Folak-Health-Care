<?php

namespace App\Http\Controllers;

use App\Models\Enquiry;
use App\Http\Requests\EnquiryRequest;
use App\Mail\EnquiryReceived;
use Illuminate\Support\Facades\Mail;

class EnquiryController extends Controller
{
    /**
     * Display the contact form.
     */
    public function create()
    {
        return view('pages.contact');
    }

    /**
     * Store a newly created enquiry (Web form).
     */
    public function store(EnquiryRequest $request)
    {
        $enquiry = Enquiry::create($request->validated());

        // Send email notification to admin
        try {
            Mail::to(config('mail.admin_email', 'admin@folakhealthcare.org'))
                ->send(new EnquiryReceived($enquiry));
        } catch (\Exception $e) {
            \Log::error('Failed to send enquiry email: ' . $e->getMessage());
        }

        return redirect()->back()->with('success', 'Thank you for your enquiry! We will contact you within 1-2 business days.');
    }

    /**
     * Store a newly created enquiry (API).
     */
    public function apiStore(EnquiryRequest $request)
    {
        $enquiry = Enquiry::create($request->validated());

        // Send email notification
        try {
            Mail::to(config('mail.admin_email', 'admin@folakhealthcare.org'))
                ->send(new EnquiryReceived($enquiry));
        } catch (\Exception $e) {
            \Log::error('Failed to send enquiry email: ' . $e->getMessage());
        }

        return response()->json([
            'success' => true,
            'message' => 'Enquiry submitted successfully',
            'data' => $enquiry
        ], 201);
    }
}
