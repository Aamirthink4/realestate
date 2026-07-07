<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\SocialSetting;
use App\Models\Contact;
use App\Models\ContactUs;
use Illuminate\Support\Facades\Mail;
use App\Mail\ContactMail;
use App\Models\ProductService;

class ContactUsController extends Controller
{
     public function index()
    {
        $data = [
            'socialSetting' => SocialSetting::first(),
            'contactInfo' => Contact::first(),
            'prodService'=>ProductService::where('status', 1)->get(),
        ];
        
        return view('web.contact',$data); 
    }

      public function submit(Request $request)
    {
        // Validate Form Data
        $request->validate([
            'name'    => 'required|string|max:100',
            'email'   => 'required|email',
            'phone'   => 'required',
           
        ]);

        // Save Message to Database
        ContactUs::create([
            'name'    => $request->name,
            'email'   => $request->email,
            'phone'   => $request->phone,
            'message' => $request->message,
        ]);

        // Company Email Address (your Gmail)
        $companyEmail = "aamir.think4@gmail.com";

        //  Send Email to Company with user details
         Mail::to($companyEmail)->send(
            new ContactMail(
                $request->name,
                $request->email,
                $request->phone,
                $request->message
            )
        );
      return redirect()->back()->with('success', 'Thank you! Your message has been submitted.');

    }
}
