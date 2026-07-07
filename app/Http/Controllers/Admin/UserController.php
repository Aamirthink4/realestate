<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class UserController extends Controller
{
     public function index()
    {
        $authUser = Auth::user();
    if ($authUser->role =='super_admin') {

        $roles = DB::table('roles')
            ->orderBy('id', 'DESC')
            ->paginate(10);

        $users = User::with('distributor')->orderBy('id', 'DESC')->paginate(10);

        } elseif ($authUser->role =='distributor') {

            $roles = DB::table('roles')->where('name', 'distributor')->get();
            $users = User::with('distributor')->where('id', $authUser->id)->orderBy('id', 'DESC')->paginate(10);

        }else{
            abort(403);
        }
        return view('admin.userlist', compact('users','roles'));
    }

     public function update(Request $request, $id)
    {
         DB::beginTransaction();

    try {
        $request->validate([
            'name'        => 'required',
            'email'       => 'required|email|unique:users,email,' . $id,
            'role'        => 'required',
            'phone'       => 'nullable',
            'company_name' => 'nullable',
            'gst_number' => 'nullable',
            'pan_number' => 'nullable',
            'address' => 'nullable',
            'city' => 'nullable',
            'state' => 'nullable',
            'pincode' => 'nullable',
            'status'=> 'nullable'
        ]);

        $user = User::findOrFail($id);

        $user->update([
            'name'        => $request->name,
            'email'       => $request->email,
            'role'        => $request->role,
            'phone'       => $request->phone,
            'status'      => $request->status,
        ]);
          $distributor = $user->distributor()->firstOrCreate(
          ['user_id' => $user->id], // condition to check existing distributor
            );

            // 2. Update distributor fields every time
            $distributor->update([
                'company_name' => $request->company_name,
                'gst_number'   => $request->gst_number,
                'pan_number'   => $request->pan_number,
                'address'      => $request->address,
                'city'         => $request->city,
                'state'        => $request->state,
                'pincode'      => $request->pincode,
            ]);

        DB::commit();

        return redirect()->back()->with('success', 'User updated successfully!');

          } catch (\Exception $e) {
        DB::rollBack();
        return back()->with('error', $e->getMessage());
    }
    }
}
