<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class ContactFormController extends Controller
{
    public function submit(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email',
            'message' => 'required|string|max:500',
            'g-recaptcha-response' => 'required',
        ]);

        // Validate reCAPTCHA
        $response = Http::asForm()->post('https://www.google.com/recaptcha/api/siteverify', [
            'secret' => config('services.recaptcha.secret'),
            'response' => $request->input('g-recaptcha-response'),
        ]);

        if (!data_get($response->json(), 'success')) {
            return back()->withErrors(['captcha' => 'reCAPTCHA verification failed. Please try again.']);
        }

        // Handle form submission logic (e.g., send an email, save to database, etc.)
        // ...

        return redirect()->back()->with('success', 'Thank you for contacting us. We will respond shortly!');
    }
}
