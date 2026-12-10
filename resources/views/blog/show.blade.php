@extends('layouts.app')

@section('title', $post->title.' | '.config('app.name'))
@section('description', $post->excerpt)
@section('stage', $post->roast)

@section('content')
<article class="article" data-stage="{{ $post->roast }}">
    <header class="wrap article__head">
        <a class="back" href="{{ route('blog.index') }}">Back to the journal</a>
        <p class="meta">{{ $post->category }}, {{ $post->published_at->format('F j, Y') }}, {{ $post->reading_time }} min read</p>
        <h1 class="article__title">{{ $post->title }}</h1>
        <p class="article__lead">{{ $post->excerpt }}</p>
    </header>

    <div class="wrap article__body">
        @foreach ($post->paragraphs() as $p)
            <p class="reveal">{{ $p }}</p>
        @endforeach
        <p class="byline">Written by {{ $post->author }}</p>
    </div>
</article>

@if ($related->isNotEmpty())
<section class="block block--tight" data-stage="{{ $post->roast }}">
    <div class="wrap">
        <h2 class="section-title">Keep reading</h2>
        <div class="rows">
            @foreach ($related as $r)
                @include('partials.row', ['post' => $r])
            @endforeach
        </div>
    </div>
</section>
@endif
@endsection
