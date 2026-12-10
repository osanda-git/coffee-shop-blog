<a class="row reveal" href="{{ route('blog.show', $post) }}">
    <time datetime="{{ $post->published_at->toDateString() }}">{{ $post->published_at->format('M j, Y') }}</time>
    <h3>{{ $post->title }}</h3>
    <span class="row__meta">{{ $post->category }}, {{ $post->reading_time }} min read</span>
</a>
