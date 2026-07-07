<?php

namespace App\Http\Controllers\frontend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use App\Models\OwnerOtp;
use App\Models\PropertyLead;
use App\Models\Property;
use App\Mail\PropertyLeadMail;
use App\Mail\LeadConfirmationMail;

class OwnerOtpController extends Controller
{
    /* ===============================
       SEND OTP
    =============================== */
    public function send(Request $request)
    {
        $request->validate([
            'phone' => 'required|digits:10',
            'email' => 'required|email'
        ]);

        // delete old OTPs for same phone
        OwnerOtp::where('phone', $request->phone)
            ->where('purpose', 'property_view')
            ->delete();

        $otp = rand(100000, 999999);

        OwnerOtp::create([
            'phone' => $request->phone,
            'email' => $request->email,
            'otp' => $otp,
            'purpose' => 'property_view',
            'expires_at' => now()->addMinutes(5)
        ]);

        Mail::raw("Your OTP is: $otp", function ($message) use ($request) {
            $message->to($request->email)
                ->subject('OTP Verification');
        });

        return response()->json([
            'status' => true,
            'message' => 'OTP sent successfully'
        ]);
    }

    /* ===============================
       VERIFY OTP
    =============================== */
    public function verify(Request $request)
    {
        $request->validate([
            'phone' => 'required|digits:10',
            'email' => 'required|email',
            'otp' => 'required|digits:6',
            'property_id' => 'required'
        ]);

        $record = OwnerOtp::where('phone', $request->phone)
            ->where('email', $request->email)
            ->where('otp', $request->otp)
            ->where('purpose', 'property_view')
            ->first();

        if (!$record) {
            return response()->json([
                'status' => false,
                'message' => 'Invalid OTP'
            ]);
        }

        if (now()->greaterThan($record->expires_at)) {
            return response()->json([
                'status' => false,
                'message' => 'OTP expired'
            ]);
        }

        $record->update([
            'is_verified' => true
        ]);

        // SAVE LEAD
        $lead = PropertyLead::create([
            'property_id' => $request->property_id,
            'name' => $request->name,
            'phone' => $request->phone,
            'email' => $request->email,
            'otp_verified' => true
        ]);

        $property = Property::with('user')->find($request->property_id);

        if ($property && $property->user) {
            Mail::to($property->user->email)
                ->send(new PropertyLeadMail($property, $lead));
        }

        Mail::to($lead->email)
            ->send(new LeadConfirmationMail(
                $property,
                $lead,
                $property->user->phone,
                'https://delicious4u.com/'
            ));


        return response()->json([
            'status' => true,
            'message' => 'OTP verified and Lead successfully Added'
        ]);
    }
}
