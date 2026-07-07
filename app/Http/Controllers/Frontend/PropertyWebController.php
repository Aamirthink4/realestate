<?php

namespace App\Http\Controllers\frontend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class PropertyWebController extends Controller
{
    public function propertyDetails()
    {
        return view('frontend.pages.property-detail');
    }
}
