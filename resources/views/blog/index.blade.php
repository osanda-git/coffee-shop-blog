@extends('layouts.app')

@section('title', 'Journal | '.config('app.name'))
@section('stage', 'light')

@section('content')
<section class="page-head" data-stage="light">
    <div class="wrap">
        <h1 class="page-title">The journal</h1>
        <nav class="filters" aria-label="Filter by category">
            <a href="{{ route('blog.index') }}" @if($category === '') aria-current="true" @endif>All</a>
            @foreach ($categories as $c)
                <a href="{{ route('blog.index', ['category' => $c]) }}" @if($category === $c) aria-current="true" @endif>{{ $c }}</a>
            @endforeach
        </nav>
    </div>
</section>

<section class="block block--tight" data-stage="light">
    <div class="wrap">
        <div class="rows">
            @forelse ($posts as $post)
                @include('partials.row', ['post' => $post])
            @empty
                <p class="empty">Nothing in this category yet. Try another one, or view all posts.</p>
            @endforelse
        </div>

        @if ($posts->hasPages())
            <div class="pager">
                @if ($posts->previousPageUrl())<a href="{{ $posts->previousPageUrl() }}">Newer posts</a>@else<span></span>@endif
                @if ($posts->nextPageUrl())<a href="{{ $posts->nextPageUrl() }}">Older posts</a>@endif
            </div>
        @endif
    </div>
</section>
@endsection
