@extends('user.master')

@section('content')

<div class="hero-v1">
  <div class="container">
    <div class="row align-items-center justify-content-center">
      <div class="col-lg-6 text-center mx-auto">
        <span class="d-block subheading">Latest Insights</span>
        <h1 class="heading mb-3">From Our Blog</h1>
        <p class="mb-5">Explore expert tips, industry news, and behind-the-scenes updates. Stay informed with our latest articles and thought pieces.</p>
      </div>
    </div>
  </div>
</div>

<!-- MAIN -->
<div class="site-section">
  <div class="container">
    <div class="row mb-5">
      <div class="col-lg-7 mx-auto text-center">
        <h2 class="mb-4 section-heading">Latest News & Insights</h2>
        <p class="text-white">Stay up to date with our recent blog posts, expert advice, and important updates from our team. Discover what's happening in our world.</p>
      </div>
    </div>

    <div class="row" >
      @foreach ($blogs as $blog)
        <div class="col-sm-6 col-md-6 col-lg-4 mb-5">
          <div class="post-entry" style="box-shadow:2px 2px 2px 2px white">
            <a href="#" class="thumb">
              <span class="date">{{ $blog->created_at->format('d M, Y') }}</span>
              <img src="{{ asset('storage/' . $blog->image) }}" alt="{{ $blog->title }}" class="img-fluid">
            </a>
            <div class="post-meta text-center">
              <a href="#">
                <span class="icon-user"></span>
                <span>{{ $blog->author }}</span>
              </a>
              <a href="#">
                <span class="icon-comment"></span>
                <span>0 Comments</span>
              </a>
            </div>
            <div class="text">
              <h3><a href="#">{{ $blog->title }}</a></h3>
            </div>
             <div class="text-cyan">
              <h3><a href="#">{{ $blog->content }}</a></h3>
            </div>
          </div>
        </div>
      @endforeach
    </div>

    <div class="row">
      <div class="col-lg-12 text-center">
        <div class="custom-pagination">
          {{ $blogs->links() }}
        </div>
      </div>
    </div>
  </div>
</div>

@endsection
