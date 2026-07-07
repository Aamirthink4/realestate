<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class ActivityWebController extends Controller
{
    public function index(Request $request)
    {
        $activeTab = $request->get('activeTab', 'SEARCHED');

        return view('web.my-activity', compact('activeTab'));
    }
}