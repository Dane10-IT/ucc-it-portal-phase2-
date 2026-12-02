@extends('layouts.app')

@section('content')

<div class="container">

    <h1 class="mb-4">Department Social Media</h1>

    <!-- ONE LINK WITH ALL THREE -->
    <div class="card p-3 mb-4 text-center" style="background:#f8f9fa;">
        <h4>All UCC Social Media, click to view and follow US</h4>
    </div>

    <!-- Facebook -->
    <div class="card p-3 mb-4">
        <h3>Facebook</h3>
        <a href="https://www.facebook.com/UCCJamaica" target="_blank" class="btn btn-primary mb-3">Open @UCCJamaica on Facebook</a>
        <iframe
            src="https://www.facebook.com/plugins/page.php?href=https%3A%2F%2Fwww.facebook.com%2FUCCJamaica&tabs=timeline&width=500&height=500"
            width="100%"
            height="500"
            style="border:none;overflow:hidden"
            scrolling="no"
            frameborder="0"
            allowfullscreen="true">
        </iframe>
    </div>

    <!-- X (Twitter) -->
    <div class="card p-3 mb-4">
        <h3>X (Twitter)</h3>
        <a href="https://twitter.com/UCCJamaica" target="_blank" class="btn btn-dark mb-3">Open @UCCJamaica on X</a>
        <a class="twitter-timeline"
           data-height="500"
           href="https://twitter.com/UCCJamaica">
            UCC Jamaica Tweets
        </a>
        <script async
                src="https://platform.twitter.com/widgets.js"
                charset="utf-8">
        </script>
    </div>

    <!-- Instagram -->
    <div class="card p-3 mb-4">
        <h3>Instagram</h3>
        <a href="https://www.instagram.com/uccjamaica/" target="_blank" class="btn btn-danger mb-3">Open @uccjamaica on Instagram</a>
        <p class="small text-muted">
<!-- Instagram does not provide an official profile feed embed, so use the button above 
            to view the full profile-->  </p>
    </div>

</div>

@endsection