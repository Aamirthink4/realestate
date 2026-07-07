<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\CustomerComment;
use App\Models\Blog;


class BlogWebController extends Controller
{
    public function index()
    {

        $data['blogs'] = Blog::all();

        return view('web.blog',$data);
    }

    public function show($slug)
    {
        $blog = Blog::where('slug', $slug)->firstOrFail();

        $comments = CustomerComment::where('blog_id', $blog->id)
            ->whereNull('parent_id')   // only parent comments
            ->where('status', 1)       // only approved comments
            ->latest()
            ->get();

        return view('web.blog-details', compact('blog', 'comments'));
    }
}