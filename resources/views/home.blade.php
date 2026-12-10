@extends('layouts.app')

@section('stage', 'green')

@section('content')
<section class="hero" data-stage="green">
    <div class="wrap hero__inner">
        <div class="hero__copy">
            <h1>
                <span class="line" style="--i:0"><span>Slow mornings,</span></span>
                <span class="line" style="--i:1"><span>carefully</span></span>
                <span class="line" style="--i:2"><span>roasted.</span></span>
            </h1>
            <p class="hero__sub">Notes from our roastery and bar on how we buy, roast, and brew what ends up in your cup.</p>
            <a class="btn" href="{{ route('blog.index') }}">Read the journal</a>
        </div>
        <p class="hero__hint">Keep scrolling. The bean roasts as you go.</p>
    </div>
</section>

@if ($featured)
<section class="block" data-stage="light">
    <div class="wrap feature reveal">
        <div>
            <p class="meta">{{ $featured->category }}, {{ $featured->published_at->format('M j, Y') }}, {{ $featured->reading_time }} min read</p>
            <h2 class="feature__title"><a href="{{ route('blog.show', $featured) }}">{{ $featured->title }}</a></h2>
            <p class="feature__excerpt">{{ $featured->excerpt }}</p>
            <a class="btn" href="{{ route('blog.show', $featured) }}">Read the story</a>
        </div>
        <x-cover :roast="$featured->roast" />
    </div>
</section>
@endif

<section class="block" data-stage="medium">
    <div class="wrap">
        <h2 class="section-title">More from the journal</h2>
        <div class="rows">
            @forelse ($latest as $post)
                @include('partials.row', ['post' => $post])
            @empty
                <p class="empty">No posts yet. Run <code>php artisan migrate --seed</code> to add a few.</p>
            @endforelse
        </div>
        <p class="more"><a href="{{ route('blog.index') }}">See every post</a></p>
    </div>
</section>

<section class="block block--visit" id="visit" data-stage="dark">
    <div class="wrap visit">
        <div class="reveal">
            <h2 class="visit__title">Come in for a cup.</h2>
            <p>Pull up a stool at the bar, or take a bag of beans home. Ask us what is on the drum today.</p>
        </div>
        {{-- Replace these with your real opening hours --}}
        <dl class="hours reveal">
            <div><dt>Monday to Friday</dt><dd>7am to 6pm</dd></div>
            <div><dt>Saturday and Sunday</dt><dd>8am to 5pm</dd></div>
        </dl>
    </div>
</section>
@endsection
