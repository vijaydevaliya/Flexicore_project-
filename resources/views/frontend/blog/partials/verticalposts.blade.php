@foreach ($postsWithoutImages as $post)
<div class="card mb-4 shadow-sm">
    <div class="card-body">
        <h5 class="card-title">
            <a href="{{ url('blog/show/'.$post->slug) }}" class="text-decoration-none text-dark">
                {{ $post->title }}
            </a>
        </h5>
        <p class="card-text">{{ Str::limit(htmlspecialchars($post->medium_description), 100) }}</p>
        <p class="text-muted"><strong>Category: </strong>{{ $post->category->name }}</p>
        <a href="{{ url('blog/show/'.$post->slug) }}" class="btn" style="background-color: {{$theme->primary_color}}; color:{{$theme->text_color}};">Read More</a>
    </div>
</div>
@endforeach
