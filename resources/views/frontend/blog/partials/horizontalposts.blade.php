<!-- resources/views/frontend/blog/partials/posts.blade.php -->

<!-- Horizontal Posts with Images -->
<div class="horizontal-posts d-flex flex-wrap mb-4">
    @foreach ($postsWithImages as $post)
        <div class="card mb-4 shadow-sm" style="width: 45%; margin-right: 15px;">
            <a href="{{ url('blog/show/'.$post->slug) }}">
                <img src="{{ asset($post->image) }}" alt="{{ $post->title }}" class="card-img-top" style="height: 250px; object-fit: cover;">
            </a>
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
</div>


