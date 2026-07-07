<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Banner;
use App\Models\ProductService;
use App\Models\AboutUs;
use App\Models\ClientReview;
use App\Models\WhyChooseUs;
use App\Models\Testimonial;
use App\Models\ServiceArea;
use App\Models\Blog;
use App\Models\SocialSetting;
use App\Models\Contact;

class HomeController extends Controller
{
     public function index()
    {
         $data = [  
            'productService' => ProductService::where('status', 1)->get(),
            'banners' => Banner::orderBy('order', 'asc')->where('status', 1)->get(),
            'aboutus' => AboutUs::where('status', 1)->first(),
            'socialSetting' => SocialSetting::first(),
            'contactInfo' => Contact::first(),
            'clientReviews' => ClientReview::where('status', 1)->latest()->get(),
            'whyChooseUs' => WhyChooseUs::where('status', 1)->get(),
            'testimonials' => Testimonial::where('status', 1)->latest() ->take(4)->get(),
            'blogs' => Blog::where('status', 1)->take(3)->get(),
            'serviceArea' => ServiceArea::where('status', 1)->first(),

        ];
        return view('web.index', $data); 
    }
}
