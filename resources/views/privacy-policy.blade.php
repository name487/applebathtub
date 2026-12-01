<?php
$pageTitle = $page->meta_title;
$pageDescription = $page->meta_description;
?>
@include('includes.header')
<div class="banner">
    <div class="wrap">
        <h1>{{ $page->title }}</h1>
        <div class="crumbs"><a href="index.php">Home</a> / {{ $page->title }}</div>
    </div>
</div>
<div class="wrap shop">
    @include('includes.info-nav')

    <article class="prose">
        <p class="updated">Last updated: {{ $page->updated_at->format('j F Y') }}</p>
        {!! $page->body !!}
    </article>
</div>
@include('includes.footer')
</body>

</html>
