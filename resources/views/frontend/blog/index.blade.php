@extends('layouts.app')

@section('title', 'Blog Posts')

@section('content')

<body
    class="wp-singular page-template page-template-page-templates page-template-blog-template page-template-page-templatesblog-template-php page page-id-20 wp-theme-cozycorner theme-cozycorner woocommerce-no-js layout-fullwidth header-v2 product-style-v2 widget-hover-style-v2 pagination-style-v2 product-label-v2 ts_desktop elementor-default elementor-kit-11157">

    <div id="main" class="wrapper ">
        <div class="breadcrumb-title-wrapper breadcrumb-v1">
            <div class="container">
                <div class="breadcrumb-title">
                    <div class="ts-breadcrumbs breadcrumbs">
                        <div class="breadcrumbs-container"><a href="https://demo.theme-sky.com/cozycorner-serif/">Home</a>
                            <span class="brn_arrow">/</span> <span class="current">Stories about how we work</span></div>
                    </div>
                    <h1 class="heading-title page-title entry-title ">Stories about how we work</h1>
                </div>
            </div>
        </div>
        <div class="page-template blog-template page-container container-post columns-3 show_breadcrumb_v1 no-sidebar">
            <!-- Page slider -->

            <!-- Left Sidebar -->


            <div id="main-content">
                <div id="primary" class="site-content">


                    {{-- <div class="blog-categories-filter">
                        <ul class="filter-bar">
                            <li class="current"><a href="/blogs">All blog
                                    posts</a></li>
                            <li><a href="https://demo.theme-sky.com/cozycorner-serif/category/about-company/">About
                                    company</a></li>
                            <li><a href="https://demo.theme-sky.com/cozycorner-serif/category/brands/">Brands</a></li>
                            <li><a href="https://demo.theme-sky.com/cozycorner-serif/category/interior-trends/">Interior
                                    trends</a></li>
                            <li><a href="https://demo.theme-sky.com/cozycorner-serif/category/news/">News</a></li>
                        </ul>
                    </div> --}}
                    <div class="list-posts layout-grid size-full">
                        @foreach ($postsWithImages as $post)
                            <article
                                class="post-item hentry post-{{ $post->id }} post type-post status-publish format-standard has-post-thumbnail hentry category-{{ $post->category->slug ?? '' }}">
                                <div class="entry-format">
                                    <a class="thumbnail" href="{{ url('blog/show/'.$post->slug) }}">
                                        <figure>
                                            <img loading="lazy" width="1780" height="2176" src="{{ asset($post->image) }}"
                                                class="thumbnail-blog wp-post-image" alt="{{ $post->title }}">
                                        </figure>
                                    </a>
                                </div>

                                <div class="entry-content">
                                    <div class="entry-meta-top">
                                        <span class="date-time">{{ $post->created_at->format('F Y') }}</span>
                                        <span class="vcard author">
                                            <a href="#" title="Posts by {{ $post->author ?? 'Admin' }}" rel="author">
                                                {{ $post->author ?? 'Admin' }}
                                            </a>
                                        </span>
                                    </div>

                                    <!-- Blog Title -->
                                    <header>
                                        <h3 class="heading-title entry-title">
                                            <a class="post-title" href="{{ url('blog/show/'.$post->slug) }}">
                                                {{ $post->title }}
                                            </a>
                                        </h3>
                                    </header>

                                    <!-- Blog Excerpt -->
                                    <div class="entry-summary">
                                        <div class="short-content">
                                            {{ Str::limit(strip_tags($post->content), 120, '...') }}
                                        </div>
                                    </div>

                                    <!-- Blog Read More Button -->
                                    <div class="readmore">
                                        <a class="button button-readmore" href="{{ url('blog/show/'.$post->slug) }}">
                                            <span>Read more</span>
                                            <i class="icon-next"></i>
                                        </a>
                                    </div>
                                </div>
                            </article>
                        @endforeach
                    </div>
                    {{-- <nav class="ts-pagination"><span aria-label="Page 1" aria-current="page"
                            class="page-numbers current">1</span>
                        <a aria-label="Page 2" class="page-numbers"
                            href="https://demo.theme-sky.com/cozycorner-serif/blog/page/2/">2</a>
                        <a aria-label="Page 3" class="page-numbers"
                            href="https://demo.theme-sky.com/cozycorner-serif/blog/page/3/">3</a>
                        <a class="next page-numbers" href="https://demo.theme-sky.com/cozycorner-serif/blog/page/2/">Next
                            page</a>
                    </nav> --}}

                </div>
            </div>


            <!-- Right Sidebar -->

        </div><!-- #container -->

    </div>
</body>
@endsection
