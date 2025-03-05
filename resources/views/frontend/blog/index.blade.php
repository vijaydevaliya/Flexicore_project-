    @extends('layouts.app')

    @section('title', 'Blog Posts')

    @section('content')

    <div class="container py-5">
        <div class="row">
            <!-- Sidebar -->
            <div class="col-md-4">
                <div class="card mb-4" id="category-filter">
                    <div class="card-header">
                        <h5 class="card-title mb-0">Filter by Category</h5>
                    </div>
                    <div class="card-body">

                        <!-- Category Tags -->
                        <div class="d-flex flex-wrap gap-2" id="category-tags">
                            <button class="btn btn-sm category-filter" data-category-id="all" style="border-color: {{$theme->primary_color}};">
                                Show All
                            </button>
                            @foreach ($categories as $category)
                            <button class="btn btn-sm category-filter" data-category-id="{{ $category->id }}" style="border-color: {{$theme->primary_color}};">
                                {{ $category->name }}
                            </button>
                            @endforeach
                        </div>
                    </div>
                </div>

                <!-- Vertical Posts without Images -->
                <div class="vertical-posts">
                    @include('frontend.blog.partials.verticalposts', ['postsWithoutImages' => $postsWithoutImages])

                </div>
            </div>
            <!-- Main Content -->
            <div class="col-md-8">
                <h1 class="display-4 mb-4">Blog Posts</h1>

                <!-- Blog Posts Container -->
                <div id="blog-posts">
                    @include('frontend.blog.partials.horizontalposts', ['postsWithImages' => $postsWithImages, 'postsWithoutImages' => $postsWithoutImages])
                </div>
            </div>


        </div>
    </div>

    <script>
        $(document).ready(function () {
    // Category Filter Click Event
    $('.category-filter').click(function () {
        // Remove active class from all buttons
        $('.category-filter').removeClass('active');
        // Add active class to the clicked button
        $(this).addClass('active');

        // Get the category ID
        const categoryId = $(this).data('category-id');

        // Send AJAX request
        $.ajax({
            url: "{{ url('/blog/filter') }}",
            type: "GET",
            data: { category_id: categoryId },
            success: function (response) {
                // Update the blog posts container with filtered posts (Horizontal and Vertical)
                $('#blog-posts').html(response.horizontalposts);
                $('.vertical-posts').html(response.verticalposts);
            },
            error: function (xhr) {
                console.log(xhr.responseText);
            }
        });
    });
});

    </script>
    <style>
.category-filter.active {
    background-color: {{$theme->primary_color}}; /* Primary color for active state */
    color: white;
    border: none;
}

.category-filter {
    border: 2px solid {{$theme->primary_color}}; /* Primary color outline for default state */
    color: {{$theme->primary_color}}; /* Primary color text for default state */
}

.category-filter:hover {
    background-color: {{$theme->primary_color}}; /* Primary color on hover */
    color: white;
    border: none; /* Removes border when hovered */
}

        /* Horizontal layout for posts with images */
        .horizontal-posts .card {
            display: inline-block;
            width: 45%;
            margin-right: 15px;
            margin-bottom: 15px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        }

        .horizontal-posts .card-img-top {
            max-height: 250px;
            object-fit: cover;
        }

        /* Vertical layout for posts without images */
        .vertical-posts .card {
            margin-bottom: 15px;
        }

        /* Adjust the gap between posts */
        .horizontal-posts .card-body {
            padding: 15px;
        }
    </style>
    @endsection
