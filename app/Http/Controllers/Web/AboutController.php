<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\AboutUs;
use App\Models\SocialSetting;
use App\Models\Contact;

class AboutController extends Controller
{
    public function index()
    {
           $items = AboutUs::all();

            return view('web.about', [
                'first'  => $items->first(),
                'second' => $items->skip(1)->first(),
                'socialSetting' => SocialSetting::first(),
                'contactInfo' => Contact::first(),
            ]);
    }
}
