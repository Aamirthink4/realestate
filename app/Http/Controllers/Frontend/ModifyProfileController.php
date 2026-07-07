<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;


class ModifyProfileController extends Controller
{
    public function edit()
    {
        $user = auth('customer')->user();
        return view('frontend.profile.edit', compact('user'));
    }
    public function update(Request $request)
    {
        
        $request->validate([
            'user_type' => 'required|string',
            'name' => 'required|string|max:255',
            'email' => 'required|email',
            'phone' => 'required|digits:10',
        ]);

        $user = Auth::guard('customer')->user();

        // Safety check (optional but good)
        if (!$user) {
            return redirect()->route('customer.login');
        }

        $user->user_type = $request->user_type;
        $user->name = $request->name;
        $user->email = $request->email;
        $user->phone = $request->phone;

        $user->save();

        return redirect()->back()->with('success', 'Profile updated successfully!');
    }
    public function forgot()
    {
        return view('frontend.profile.forgot');
    }
}
