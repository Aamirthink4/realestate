<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\ProductComment;
use Illuminate\Http\Request;

class ProductCommentController extends Controller
{
    public function store(Request $request, $productId)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'comment' => 'required|string',
        ]);

        $comment = ProductComment::create([
            'product_id' => $productId,
            'name'       => $request->name,
            'comment'    => $request->comment,
        ]);

        // ✅ AJAX response
        return response()->json([
            'success' => true,
            'data' => [
                'name' => $comment->name,
                'comment' => $comment->comment,
                'time' => $comment->created_at->diffForHumans(),
            ]
        ]);
    }

}
