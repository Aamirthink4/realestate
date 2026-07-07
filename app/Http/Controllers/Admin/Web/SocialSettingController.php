<?php

namespace App\Http\Controllers\Admin\Web;

use App\Http\Controllers\Controller;
use App\Models\SocialSetting;
use Illuminate\Http\Request;

class SocialSettingController extends Controller
{
    public function edit()
    {
        $social = SocialSetting::firstOrCreate([]);
        return view('admin.web.social-settings.create-edit', compact('social'));
    }

    public function update(Request $request)
    {
        $social = SocialSetting::first();

        $data = $request->all();

        $data['facebook_status']  = $request->has('facebook_status');
        $data['instagram_status'] = $request->has('instagram_status');
        $data['twitter_status']   = $request->has('twitter_status');
        $data['youtube_status']   = $request->has('youtube_status');

        $social->update($data);

        return back()->with('success', 'Social settings updated successfully.');
    }
}
