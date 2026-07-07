@extends('layouts.app')

@section('title', 'Home | Nectar Pure')

@section('content')


   
    <!--====== PAGE BANNER PART START ======-->
    
    <section id="page-banner" class="pt-200 pb-150 bg_covers" style="background-image: url({{asset('assets/images/breadcrum.webp') }})">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <div class="page-banner-content">
                        <h1>blog details</h1>
                    </div>
                </div>
            </div>
        </div>
    </section>
    
    <!--====== PAGE BANNER PART ENDS ======-->
   
    <!--====== BLOG DEATILS PART START ======-->
    
    <section id="blog-details-part" class="blog-details-part">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <div class="blog-details">
                        <div class="blog-details-image pb-20" >
                            <img style="" src="{{ asset('storage/' . $blog->image) }}" alt="{{ $blog->title }}" class="img-fluid">
                        </div>
                        <div class="blog-details-content">
                            <div class="row">
                               
                                <div class="col-lg-12">
                                    <h4>{{ $blog->title }}</h4>
                                </div>
                                <div class="col-lg-12">
                                    <p>
                                        {!! $blog->description !!}
                                    </p>
                                </div>
 
                            </div>
                            <!-- <div class="blockquote">
                                <p>“There are many variations of passages of Lorem Ipsum available, but the majority have suffered alteration in some form, by injected humour, or randomised words which don't look even slightly believable. If you are going to use a passage of Lorem Ipsum.....” </p>
                            </div> -->
                            <!-- <p>There are many variations of passages of Lorem Ipsum available, but the majority have suffered. <br> alteration in some form, by injected humour, or randomised words which don't look even slightly believable. If you are going to use. <br> a passage of Lorem Ipsum, you need to be sure there isn't anything embarrassing hidden in the middle of text. <br> There are many variations of passages of Lorem Ipsum available, but the majority have suffered alteration in some form, by injected.</p> -->
                        </div>
                        <!-- <div class="share pt-15">
                            <ul>
                                <li class="head">Share :</li>
                                <li><a href="#"><i class="fa fa-facebook-f"></i></a></li>
                                <li><a href="#"><i class="fa fa-google-plus"></i></a></li>
                                <li><a href="#"><i class="fa fa-twitter"></i></a></li>
                                <li><a href="#"><i class="fa fa-skype"></i></a></li>
                                <li><a href="#"><i class="fa fa-rss"></i></a></li>
                            </ul>
                        </div> -->

                        <div class="follow-us-bx share">
               
                <!-- Social Box -->
                <ul class="social-box">
                     <li class="head">Share :</li>
                @if($socialSetting)
                @if($socialSetting->facebook_status == 1)
                  <li><a href="{{ $socialSetting->facebook }}" target="_blank"><i class="fa-brands fa-facebook-f"></i></a></li>
                @endif
                 @if($socialSetting->instagram_status == 1)
                  <li><a href="{{ $socialSetting->instagram }}" target="_blank"><i class="fa-brands fa-instagram"></i></a></li>
                 @endif
                 @if($socialSetting->twitter_status == 1)
                  <li><a href="{{ $socialSetting->twitter }}" target="_blank"><i class="fa-brands fa-x-twitter"></i></a></li>
                  @endif
                 @if($socialSetting->youtube_status == 1)
                  <li> <a href="{{ $socialSetting->youtube }}" target="_blank"><i class="fa-brands fa-youtube"></i></a></li>
                 @endif
                 @else
                     <p>No about us data found.</p>
                 @endif
                </ul>

                <!-- End Social Box -->
              </div>
                        <div class="row">
                            <div class="col-lg-9">
                                <div class="comment pt-75">
                                    <h6>Comments ({{ $comments->count() }})</h6>

                                    @if($comments->count() > 0)
                                        <ul>
                                            @foreach($comments as $comment)
                                                <li>
                                                    <div class="singel-comment mt-30">

                                                        <div class="cont ml-40">
                                                            <h6>{{ $comment->name }}</h6>
                                                            <p>{{ $comment->comment }}</p>

                                                            <ul>
                                                                <li>
                                                                    <i class="fa fa-clock-o"></i>
                                                                    {{ $comment->created_at->diffForHumans() }}
                                                                </li>
                                                            </ul>
                                                        </div>
                                                    </div>

                                                    {{-- Replies --}}
                                                    @php
                                                        $replies = \App\Models\CustomerComment::where('parent_id', $comment->id)
                                                            ->where('status', 1)
                                                            ->get();
                                                    @endphp

                                                    @if($replies->count())
                                                        <ul class="replay pl-100">
                                                            @foreach($replies as $reply)
                                                                <li>
                                                                    <div class="singel-comment mt-30">
                                                                        <div class="thum">
                                                                            <img src="{{ asset('images/blog/default-user.png') }}" alt="Reply">
                                                                        </div>

                                                                        <div class="cont ml-40">
                                                                            <h6>{{ $reply->name }}</h6>
                                                                            <p>{{ $reply->comment }}</p>
                                                                            <ul>
                                                                                <li>
                                                                                    <i class="fa fa-clock-o"></i>
                                                                                    {{ $reply->created_at->diffForHumans() }}
                                                                                </li>
                                                                            </ul>
                                                                        </div>
                                                                    </div>
                                                                </li>
                                                            @endforeach
                                                        </ul>
                                                    @endif
                                                </li>
                                            @endforeach
                                        </ul>
                                    @else
                                        <p>No comments yet. Be the first to comment!</p>
                                    @endif
                                </div>

                            </div>
                            <div class="col-lg-9">
                                <div class="comment-form ">
                                    <h6>Leave Reply</h6>
                                    @if(session('success'))
                                        <div id="success-message" class="alert alert-success">
                                            {{ session('success') }}
                                        </div>
                                    @endif
                                    <div id="commentMessage"></div>                   
                                    <form id="commentForm">
                                        @csrf
                                        <input type="hidden" name="blog_id" value="{{ $blog->id }}">
                                        <div class="row">
                                            <div class="col-md-6">
                                                <div class="singel-form">
                                                    <label>Nick name :</label>
                                                    <input type="text" name="name" required>
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="singel-form">
                                                    <label>Email Address :</label>
                                                    <input type="email" name="email">
                                                </div>
                                            </div>
                                            <div class="col-md-12">
                                                <div class="singel-form">
                                                    <label>Write a message :</label>
                                                    <textarea name="comment" required></textarea>
                                                </div>
                                            </div>
                                            <div class="col-md-12">
                                                <div class="singel-form">
                                                    <button type="submit">Submit</button>
                                                </div>
                                            </div>
                                        </div>
                                    </form>
                                   
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    
    <!--====== BLOG DEATILS PART ENDS ======-->  
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
  <script>
    setTimeout(() => {
        const msg = document.getElementById('success-message');
        if (msg) msg.style.display = 'none';
    }, 3000);
</script>

<script>
$('#commentForm').submit(function(e){
    e.preventDefault();

    $.ajax({
        url: "{{ route('blog.comment.store') }}",
        type: "POST",
        data: $(this).serialize(),
        success: function(response){
            $('#commentMessage').html(
                '<p style="color:green;">Comment submitted successfully!</p>'
            );
            $('#commentForm')[0].reset();
        },
        error: function(){
            $('#commentMessage').html(
                '<p style="color:red;">Something went wrong!</p>'
            );
        }
    });
});
</script>

@endsection