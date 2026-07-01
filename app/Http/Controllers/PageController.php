<?php

namespace App\Http\Controllers;

use App\Models\Package;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

class PageController extends Controller
{
    public function home()
    {
        $packages = Package::where('is_active', true)->orderBy('sort_order')->take(3)->get();
        return view('public.home', compact('packages'));
    }

    public function about()
    {
        return view('public.about');
    }

    public function plans()
    {
        $packages = Package::where('is_active', true)->orderBy('sort_order')->get();
        return view('public.plans', compact('packages'));
    }

    public function contact()
    {
        return view('public.contact');
    }

    public function contactSend(Request $request)
    {
        $request->validate([
            'name'    => 'required|string|max:100',
            'email'   => 'required|email',
            'subject' => 'nullable|string|max:150',
            'message' => 'required|string|max:2000',
        ]);

        $adminEmail = setting('admin_email');
        if ($adminEmail) {
            try {
                Mail::raw(
                    "Name: {$request->name}\nEmail: {$request->email}\nSubject: {$request->subject}\n\nMessage:\n{$request->message}",
                    fn($m) => $m->to($adminEmail)->subject("Contact: " . ($request->subject ?: 'New Message'))
                );
            } catch (\Exception $e) {
                // Mail not configured — silently continue
            }
        }

        return back()->with('success', 'Your message has been sent. We\'ll get back to you shortly!');
    }
}
