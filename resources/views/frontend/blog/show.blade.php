    <!-- resources/views/frontend/blog/show.blade.php -->

    @extends('layouts.app')

    @section('title', $post->title)

    @section('content')

        <div class="container py-5">
            <div class="row">
                <!-- Main Content -->
                <div class="col-md-8">
                    <h1 class="display-4">{{ $post->title }}</h1>
                    <p class="text-muted"><strong>Category: </strong>{{ $post->category->name }}</p>
                    <p class="card-text">{{htmlspecialchars($post->medium_description) }}</p>
                    @if ($post->image)

                        <img src="{{ asset($post->image) }}" alt="{{ $post->title }}" class="img-fluid rounded mb-4">
                    @endif

                    <div class="post-content">
                        {!! $post->content !!}
                    </div>
                </div>

                <!-- Sidebar or Related Posts Section -->
                <div class="col-md-4">
                    <h4>Recent Posts</h4>

                    @foreach ($allPosts as $relatedPost)
                        @if ($relatedPost->id != $post->id) <!-- Exclude the current post -->
                            <div class="card mb-4 shadow-sm">
                                @if ($relatedPost->image)
                                <a href="{{ url('blog/show/'.$relatedPost->slug) }}">
                                    <img src="{{ asset($relatedPost->image) }}" alt="{{ $relatedPost->title }}" class="card-img-top">
                                </a>
                                @endif
                                <div class="card-body">
                                    <h5 class="card-title">
                                        <a href="{{ url('blog/show/'.$relatedPost->slug) }}" class="text-decoration-none text-dark">
                                            {{ $relatedPost->title }}
                                        </a>
                                    </h5>
                                    <p class="card-text">{{ Str::limit(htmlspecialchars($relatedPost->medium_description), 100) }}</p>
                                    <a href="{{ url('blog/show/'.$relatedPost->slug) }}" class="btn" style="background-color: {{$theme->primary_color}}; color:{{$theme->text_color}};">Read More</a>
                                </div>
                            </div>
                        @endif
                    @endforeach
                </div>
            </div>
        </div>

    @endsection
