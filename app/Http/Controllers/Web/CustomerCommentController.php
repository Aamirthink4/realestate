<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\CustomerComment;
use Illuminate\Http\Request;

class CustomerCommentController extends Controller
{
    public function store(Request $request)
    {
      
        $request->validate([
            'blog_id' => 'required',
            'name'    => 'required|string|max:255',
            'email'   => 'nullable|email',
            'comment' => 'required|string',
        ]);

        CustomerComment::create([
            'blog_id'   => $request->blog_id,
            'name'      => $request->name,
            'email'     => $request->email,
            'comment'   => $request->comment,
            'parent_id' => $request->parent_id ?? null,
            'status'    => 0, // pending approval
        ]);

        return response()->json([
                'success' => true,
                'message' => 'Comment submitted successfully'
            ]);
    }
    
}
