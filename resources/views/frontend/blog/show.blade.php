    <!-- resources/views/frontend/blog/show.blade.php -->

    @extends('layouts.app')

    @section('title', $post->title)

    @section('content')


<body class="wp-singular post-template-default single single-post postid-10769 single-format-standard wp-theme-cozycorner theme-cozycorner woocommerce-no-js layout-fullwidth header-v2 product-style-v2 widget-hover-style-v2 pagination-style-v2 product-label-v2 ts_desktop elementor-default elementor-kit-11157 elementor-page elementor-page-10769">

        {{-- <div class="breadcrumb-title-wrapper breadcrumb-v1">
            <div class="container">
                <div class="breadcrumb-title">
                    <div class="ts-breadcrumbs breadcrumbs">
                        <div class="breadcrumbs-container">
                            <a href="/home">Home</a>
                            <span class="brn_arrow">/</span> <span class="current">
                               {{ $post->title }}
        </span></div>
        </div>

        </div>
        </div>
        </div>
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

                    <div class="row">
                        @foreach ($allPosts->where('id', '!=', $post->id) as $relatedPost)
                        <div class="col-md-4 col-sm-6 mb-4">
                            <div class="card h-100 shadow-sm">
                                @if ($relatedPost->image)
                                <a href="{{ url('blog/show/'.$relatedPost->slug) }}">
                                    <img src="{{ asset($relatedPost->image) }}" alt="{{ $relatedPost->title }}" class="card-img-top img-fluid">
                                </a>
                                @else
                                <a href="{{ url('blog/show/'.$relatedPost->slug) }}">
                                    <img src="{{ asset('images/default-blog.jpg') }}" alt="{{ $relatedPost->title }}" class="card-img-top img-fluid">
                                </a>
                                @endif

                                <div class="card-body d-flex flex-column">
                                    <div class="mb-2 text-muted small text-center">
                                        {{ $relatedPost->created_at ? $relatedPost->created_at->format('F Y') : '' }}
                                        &nbsp;&nbsp; {{ $relatedPost->author->name ?? 'Admin' }}
                                    </div>

                                    <h5 class="card-title text-center" style="font-weight:600;">
                                        <a href="{{ url('blog/show/'.$relatedPost->slug) }}" class="text-decoration-none text-dark">
                                            {{ Str::limit($relatedPost->title, 70) }}
                                        </a>
                                    </h5>

                                    <p class="card-text text-center mt-2 mb-3">
                                        {{ Str::limit(strip_tags($relatedPost->medium_description ?? $relatedPost->content), 100) }}
                                    </p>

                                    <div class="mt-auto text-center">
                                        <a href="{{ url('blog/show/'.$relatedPost->slug) }}" class="btn" style="background-color: {{ $theme->primary_color ?? '#000' }}; color: {{ $theme->text_color ?? '#fff' }};">
                                            Read More
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>

            </div>
        </div> --}}

        <div id="page" class="hfeed site">
            <!-- Page Slider -->

            <div id="main" class="wrapper ">
                <div class="breadcrumb-title-wrapper breadcrumb-v1 no-title">
                    <div class="container">
                        <div class="breadcrumb-title">
                            <div class="ts-breadcrumbs breadcrumbs">
                                <div class="breadcrumbs-container">
                                    <a href="https://demo.theme-sky.com/cozycorner-serif/">Home</a>
                                    <span class="brn_arrow">&#047;</span> <span class="current">
                                        {{ $post->title }}</span></div>
                            </div>
                        </div>
                    </div>
                </div>
                <div id="content" class="page-container container-post show_breadcrumb_v1 thumbnail-right no-sidebar">
                    <!-- Left Sidebar -->
                    <!-- end left sidebar -->
                    <!-- main-content -->
                    <div id="main-content">
                        <article class="single single-post ">
                            <div class="post-content-wrapper">
                                <div class="entry-format">
                                    <!-- Blog Thumbnail -->
                                    <figure class="thumbnail">
                                        <!-- side image -->
                                         <img loading="lazy" width="1780" height="2176"
                                         src="{{ asset('assets/images/static-blog.jpg') }}"
                                         class="thumbnail-blog wp-post-image" alt=""
                                         decoding="async"
                                         sizes="(max-width: 1780px) 100vw, 1780px" />
                                        </figure>
                                </div>
                                <div class="entry-header">
                                    <!-- Blog Meta -->
                                    <div class="entry-meta-top"> <span class="date-time">  {{ \Carbon\Carbon::parse($post->created_at)->format('F Y') }}</span> <span class="vcard author">
                                         <a href=""
                                         title="{{ $post->user->name ?? '' }}"
                                          rel="author">{{ $post->user->name ?? '' }}
                                        </a> </span> </div>
                                    <header>
                                        <h3 class="entry-title">{{ $post->title }}</h3>
                                    </header>
                                </div>
                                <div class="post-content">
                                    <div class="entry-content">
                                        <!-- Blog Content -->
                                        <div class="content-wrapper">
                                            <div data-elementor-type="wp-post" data-elementor-id="10769" class="elementor elementor-10769">
                                                <div class="elementor-element elementor-element-9be5fac e-flex e-con-boxed e-con e-parent" data-id="9be5fac" data-element_type="container">
                                                    <div class="e-con-inner">
                                                        <div class="elementor-element elementor-element-ad26320 elementor-widget elementor-widget-heading" data-id="ad26320" data-element_type="widget" data-widget_type="heading.default">
                                                            <div class="elementor-widget-container">
                                                                <h3 class="elementor-heading-title elementor-size-default">
                                                                    {{htmlspecialchars($post->medium_description) }}
                                                                </h3>
                                                            </div>
                                                        </div>
                                                        <div class="elementor-element elementor-element-eda65bb elementor-widget elementor-widget-text-editor" data-id="eda65bb" data-element_type="widget" data-widget_type="text-editor.default">
                                                            <div class="elementor-widget-container">
                                                                <p>

                                                                </p>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="elementor-element elementor-element-12ca853 e-con-full e-flex e-con e-child" data-id="12ca853" data-element_type="container">
                                                    <div class="elementor-element elementor-element-8dcd29f elementor-widget__width-initial elementor-widget elementor-widget-heading" data-id="8dcd29f" data-element_type="widget" data-widget_type="heading.default">
                                                        <div class="elementor-widget-container">
                                                            <div class="elementor-heading-title elementor-size-default">
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="elementor-element elementor-element-4fb813a e-con-full e-flex e-con e-child" data-id="4fb813a" data-element_type="container">
                                                        <div class="elementor-element elementor-element-159dada elementor-widget elementor-widget-image" data-id="159dada" data-element_type="widget" data-widget_type="image.default">
                                                            <div class="elementor-widget-container">
                                                                {{-- <img loading="lazy" decoding="async" width="1275" height="632"
                                                                src="http://cozycorner-be87.kxcdn.com/cozycorner-serif/wp-content/uploads/2025/03/blog-detail-1-serif.jpg"
                                                                class="attachment-full size-full wp-image-11089" alt=""
                                                                srcset="http://cozycorner-be87.kxcdn.com/cozycorner-serif/wp-content/uploads/2025/03/blog-detail-1-serif.jpg 1275w, http://cozycorner-be87.kxcdn.com/cozycorner-serif/wp-content/uploads/2025/03/blog-detail-1-serif-300x149.jpg 300w, http://cozycorner-be87.kxcdn.com/cozycorner-serif/wp-content/uploads/2025/03/blog-detail-1-serif-1024x508.jpg 1024w, http://cozycorner-be87.kxcdn.com/cozycorner-serif/wp-content/uploads/2025/03/blog-detail-1-serif-768x381.jpg 768w, http://cozycorner-be87.kxcdn.com/cozycorner-serif/wp-content/uploads/2025/03/blog-detail-1-serif-900x446.jpg 900w, http://cozycorner-be87.kxcdn.com/cozycorner-serif/wp-content/uploads/2025/03/blog-detail-1-serif-403x200.jpg 403w"
                                                                sizes="(max-width: 1275px) 100vw, 1275px"
                                                                 /> --}}
                                                                 @if ($post->image)
                                                                 <img loading="lazy" decoding="async" width="1275" height="632"
                                                                    src="{{ asset($post->image) }}" alt="{{ $post->title }}"
                                                                    class="attachment-full size-full wp-image-11089"
                                                                    sizes="(max-width: 1275px) 100vw, 1275px"
                                                                 />
                                                                 @endif
                                                            </div>
                                                        </div>
                                                        <div class="elementor-element elementor-element-24db26f e-con-full e-flex e-con e-child" data-id="24db26f" data-element_type="container">
                                                            <div class="elementor-element elementor-element-32b30a0 elementor-widget elementor-widget-heading" data-id="32b30a0" data-element_type="widget" data-widget_type="heading.default">
                                                                <div class="elementor-widget-container">
                                                                    <h4 class="elementor-heading-title elementor-size-default">

                                                                    </h4>
                                                                </div>
                                                            </div>
                                                            <div class="elementor-element elementor-element-0fcfda3 elementor-widget elementor-widget-text-editor" data-id="0fcfda3" data-element_type="widget" data-widget_type="text-editor.default">
                                                                <div class="elementor-widget-container">
                                                                    <p> {!! $post->content !!}
                                                                    </p>

                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>



                                                <div class="elementor-element elementor-element-4857691 e-flex e-con-boxed e-con e-parent" data-id="4857691" data-element_type="container">
                                                    <div class="e-con-inner">
                                                        <div class="elementor-element elementor-element-565ef03 elementor-widget-divider--view-line elementor-widget elementor-widget-divider" data-id="565ef03" data-element_type="widget" data-widget_type="divider.default">
                                                            <div class="elementor-widget-container">
                                                                <div class="elementor-divider"> <span class="elementor-divider-separator"> </span> </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                                <!-- why choose  -->
                                                {{-- <div class="elementor-element elementor-element-d83f028 e-flex e-con-boxed e-con e-parent" data-id="d83f028" data-element_type="container">
                                                    <div class="e-con-inner">
                                                        <div class="elementor-element elementor-element-95ed9f0 elementor-widget elementor-widget-heading" data-id="95ed9f0" data-element_type="widget" data-widget_type="heading.default">
                                                            <div class="elementor-widget-container">
                                                                <h3 class="elementor-heading-title elementor-size-default">
                                                                    WHY CHOOSE COZYCORNER? A COMMITMENT TO QUALITY &amp;
                                                                    COMFORT</h3>
                                                            </div>
                                                        </div>
                                                        <div class="elementor-element elementor-element-7743727 elementor-widget elementor-widget-text-editor" data-id="7743727" data-element_type="widget" data-widget_type="text-editor.default">
                                                            <div class="elementor-widget-container">
                                                                <p>At CozyCorner, our goal is to provide you with
                                                                    high-quality furniture that lasts for years to come. We
                                                                    believe that furniture should be functional, stylish,
                                                                    and above all—comfortable. But don’t just take our word
                                                                    for it—here’s what makes CozyCorner a brand you can
                                                                    trust:</p>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div> --}}
                                                <div class="elementor-element elementor-element-dcdee6d e-flex e-con-boxed e-con e-parent" data-id="dcdee6d" data-element_type="container">
                                                    <div class="e-con-inner">
                                                        <div class="elementor-element elementor-element-c011337 e-con-full e-flex e-con e-child" data-id="c011337" data-element_type="container">
                                                            <div class="elementor-element elementor-element-2b82f2b elementor-view-default elementor-invisible elementor-widget elementor-widget-icon" data-id="2b82f2b" data-element_type="widget" data-settings="{&quot;_animation&quot;:&quot;rotateIn&quot;,&quot;_animation_delay&quot;:100}" data-widget_type="icon.default">
                                                                <div class="elementor-widget-container">
                                                                    <div class="elementor-icon-wrapper">
                                                                        <div class="elementor-icon">
                                                                             <i aria-hidden="true" class="icomoon-icon icon-furniture-hammer"></i>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                            <div class="elementor-element elementor-element-bdd07ea elementor-widget elementor-widget-heading" data-id="bdd07ea" data-element_type="widget" data-widget_type="heading.default">
                                                                <div class="elementor-widget-container">
                                                                    <h6 class="elementor-heading-title elementor-size-default">
                                                                        ARTISANAL CRAFTSMANSHIP GUARANTEED</h6>
                                                                </div>
                                                            </div>
                                                            <div class="elementor-element elementor-element-4a7f9a6 elementor-widget elementor-widget-text-editor" data-id="4a7f9a6" data-element_type="widget" data-widget_type="text-editor.default">
                                                                <div class="elementor-widget-container">
                                                                    <p>Every piece is meticulously handcrafted by skilled
                                                                        artisans.</p>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="elementor-element elementor-element-41d777c e-con-full e-flex e-con e-child" data-id="41d777c" data-element_type="container">
                                                            <div class="elementor-element elementor-element-90abb47 elementor-view-default elementor-invisible elementor-widget elementor-widget-icon" data-id="90abb47" data-element_type="widget" data-settings="{&quot;_animation&quot;:&quot;rotateIn&quot;,&quot;_animation_delay&quot;:200}" data-widget_type="icon.default">
                                                                <div class="elementor-widget-container">
                                                                    <div class="elementor-icon-wrapper">
                                                                        <div class="elementor-icon"> <i aria-hidden="true" class="icomoon-icon icon-furniture-hand-holding-seedling"></i>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                            <div class="elementor-element elementor-element-aef672a elementor-widget elementor-widget-heading" data-id="aef672a" data-element_type="widget" data-widget_type="heading.default">
                                                                <div class="elementor-widget-container">
                                                                    <h6 class="elementor-heading-title elementor-size-default">
                                                                        SUSTAINABILITY AT HEART</h6>
                                                                </div>
                                                            </div>
                                                            <div class="elementor-element elementor-element-71909f1 elementor-widget elementor-widget-text-editor" data-id="71909f1" data-element_type="widget" data-widget_type="text-editor.default">
                                                                <div class="elementor-widget-container">
                                                                    <p>We prioritize eco-friendly materials and practices in
                                                                        our creations.</p>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="elementor-element elementor-element-7eed31e e-con-full e-flex e-con e-child" data-id="7eed31e" data-element_type="container">
                                                            <div class="elementor-element elementor-element-2207972 elementor-view-default elementor-invisible elementor-widget elementor-widget-icon" data-id="2207972" data-element_type="widget" data-settings="{&quot;_animation&quot;:&quot;rotateIn&quot;,&quot;_animation_delay&quot;:300}" data-widget_type="icon.default">
                                                                <div class="elementor-widget-container">
                                                                    <div class="elementor-icon-wrapper">
                                                                        <div class="elementor-icon"> <i aria-hidden="true" class="icomoon-icon icon-furniture-heart-hand-gesture"></i>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                            <div class="elementor-element elementor-element-4a57982 elementor-widget elementor-widget-heading" data-id="4a57982" data-element_type="widget" data-widget_type="heading.default">
                                                                <div class="elementor-widget-container">
                                                                    <h6 class="elementor-heading-title elementor-size-default">
                                                                        CUSTOMIZATION FOR PERSONAL TOUCH</h6>
                                                                </div>
                                                            </div>
                                                            <div class="elementor-element elementor-element-01664ec elementor-widget elementor-widget-text-editor" data-id="01664ec" data-element_type="widget" data-widget_type="text-editor.default">
                                                                <div class="elementor-widget-container">
                                                                    <p>Tailor your furniture to fit your space and style
                                                                        perfectly.</p>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="elementor-element elementor-element-aacb9a9 e-flex e-con-boxed e-con e-parent" data-id="aacb9a9" data-element_type="container">
                                                    <div class="e-con-inner">
                                                        <div class="elementor-element elementor-element-d40d68c e-con-full e-flex e-con e-child" data-id="d40d68c" data-element_type="container">
                                                            <div class="elementor-element elementor-element-b56c471 elementor-view-default elementor-invisible elementor-widget elementor-widget-icon" data-id="b56c471" data-element_type="widget" data-settings="{&quot;_animation&quot;:&quot;rotateIn&quot;,&quot;_animation_delay&quot;:400}" data-widget_type="icon.default">
                                                                <div class="elementor-widget-container">
                                                                    <div class="elementor-icon-wrapper">
                                                                        <div class="elementor-icon"> <i aria-hidden="true" class="icomoon-icon icon-furniture-couch"></i>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                            <div class="elementor-element elementor-element-c2ef70e elementor-widget elementor-widget-heading" data-id="c2ef70e" data-element_type="widget" data-widget_type="heading.default">
                                                                <div class="elementor-widget-container">
                                                                    <h6 class="elementor-heading-title elementor-size-default">
                                                                        DURABILITY AND QUALITY FOCUS</h6>
                                                                </div>
                                                            </div>
                                                            <div class="elementor-element elementor-element-d65457c elementor-widget elementor-widget-text-editor" data-id="d65457c" data-element_type="widget" data-widget_type="text-editor.default">
                                                                <div class="elementor-widget-container">
                                                                    <p>Built to last, using only the highest quality
                                                                        materials.</p>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="elementor-element elementor-element-6010f15 e-con-full e-flex e-con e-child" data-id="6010f15" data-element_type="container">
                                                            <div class="elementor-element elementor-element-e60db15 elementor-view-default elementor-invisible elementor-widget elementor-widget-icon" data-id="e60db15" data-element_type="widget" data-settings="{&quot;_animation&quot;:&quot;rotateIn&quot;,&quot;_animation_delay&quot;:500}" data-widget_type="icon.default">
                                                                <div class="elementor-widget-container">
                                                                    <div class="elementor-icon-wrapper">
                                                                        <div class="elementor-icon"> <i aria-hidden="true" class="icomoon-icon icon-furniture-question-message-converted"></i>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                            <div class="elementor-element elementor-element-ea35811 elementor-widget elementor-widget-heading" data-id="ea35811" data-element_type="widget" data-widget_type="heading.default">
                                                                <div class="elementor-widget-container">
                                                                    <h6 class="elementor-heading-title elementor-size-default">
                                                                        CUSTOMIZATION FOR PERSONAL TOUCH</h6>
                                                                </div>
                                                            </div>
                                                            <div class="elementor-element elementor-element-129a609 elementor-widget elementor-widget-text-editor" data-id="129a609" data-element_type="widget" data-widget_type="text-editor.default">
                                                                <div class="elementor-widget-container">
                                                                    <p>Dedicated support to ensure a seamless shopping
                                                                        experience.</p>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="elementor-element elementor-element-1cd8e5d e-con-full e-flex e-con e-child" data-id="1cd8e5d" data-element_type="container"> </div>
                                                    </div>
                                                </div>
                                                {{-- <div class="elementor-element elementor-element-d7821bd e-flex e-con-boxed e-con e-parent" data-id="d7821bd" data-element_type="container">
                                                    <div class="e-con-inner">
                                                        <div class="elementor-element elementor-element-f328154 elementor-widget-divider--view-line elementor-widget elementor-widget-divider" data-id="f328154" data-element_type="widget" data-widget_type="divider.default">
                                                            <div class="elementor-widget-container">
                                                                <div class="elementor-divider"> <span class="elementor-divider-separator"> </span> </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div> --}}
                                                {{-- <div class="elementor-element elementor-element-bd4ebfa e-flex e-con-boxed e-con e-parent" data-id="bd4ebfa" data-element_type="container">
                                                    <div class="e-con-inner">
                                                        <div class="elementor-element elementor-element-15b07e6 elementor-widget elementor-widget-heading" data-id="15b07e6" data-element_type="widget" data-widget_type="heading.default">
                                                            <div class="elementor-widget-container">
                                                                <h3 class="elementor-heading-title elementor-size-default">
                                                                    FURNISHING YOUR HOME IS MORE THAN JUST FILLING A SPACE
                                                                    WITH FURNITURE—IT’S ABOUT CREATING A PLACE WHERE YOU CAN
                                                                    LIVE YOUR BEST LIFE. WHETHER YOU'RE COZYING UP IN THE
                                                                    LIVING ROOM, WINDING DOWN IN THE BEDROOM, OR ENJOYING
                                                                    THE FRESH AIR OUTDOORS, COZYCORNER IS HERE TO HELP YOU
                                                                    CREATE A HOME THAT REFLECTS YOUR PERSONAL STYLE AND
                                                                    PROVIDES UNMATCHED COMFORT.</h3>
                                                            </div>
                                                        </div>
                                                        <div class="elementor-element elementor-element-7b757ba elementor-widget elementor-widget-text-editor" data-id="7b757ba" data-element_type="widget" data-widget_type="text-editor.default">
                                                            <div class="elementor-widget-container">
                                                                <p>Ready to transform your home into a cozy haven? Explore
                                                                    our collection at CozyCorner today and discover
                                                                    furniture that combines comfort, style, and
                                                                    affordability.</p>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="elementor-element elementor-element-be0a7c1 e-flex e-con-boxed e-con e-parent" data-id="be0a7c1" data-element_type="container">
                                                    <div class="e-con-inner">
                                                        <div class="elementor-element elementor-element-bc43f59 elementor-widget elementor-widget-text-editor" data-id="bc43f59" data-element_type="widget" data-widget_type="text-editor.default">
                                                            <div class="elementor-widget-container">
                                                                <p>Thank you for reading, and we hope to be a part of your
                                                                    home furnishing journey. Let CozyCorner help you create
                                                                    the space you’ve always dreamed of!</p>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div> --}}
                                            </div>
                                        </div>
                                    </div>
                                    <div class="single-post-meta">
                                        <!-- Blog Sharing -->
                                        <div class="social-sharing">
                                            <div class="ts-social-sharing"> <span>Share</span>
                                                <ul>
                                                    <li class="facebook">
                                                        <a href=" " target="_blank"><i class="icon-brand-facebook"></i></a> </li>
                                                    <li class="pinterest">
                                                        <a href=" " target="_blank"><i class="icon-brand-pinterest"></i></a> </li>
                                                    <li class="twitter">
                                                        <a href=" " target="_blank"><i class="icon-brand-x"></i></a> </li>
                                                    <li class="linkedin">
                                                        <a href=" " target="_blank"><i class="icon-brand-linkedin"></i></a> </li>
                                                    <li class="viber">
                                                        <a href=" " target="_blank"><i class="icon-brand-whatsapp"></i></a> </li>
                                                </ul>
                                            </div>
                                        </div>
                                    </div> <!-- Blog Author -->
                                </div>
                            </div>
                            <div class="single-related-wrapper">
                                <!-- Related Posts-->
                                <div class="ts-blogs ts-shortcode related-posts columns-3 layout-grid size-full ts-slider loading">
                                    <header class="theme-title">
                                        <h3 class="heading-title">Related blog post</h3>
                                    </header>
                                    <div class="content-wrapper">
                                        <div class="blogs items">
                                           @foreach ($allPosts as $relatedPost)
                                           @if ($relatedPost->id != $post->id)
                                           <!-- Exclude current post -->
                                           <article class="item has-post-thumbnail">
                                               <div class="article-content">
                                                   <div class="thumbnail-content">
                                                       <a class="thumbnail" href="{{ url('blog/show/'.$relatedPost->slug) }}">
                                                           <figure>
                                                               <img width="1780" height="2176" src="{{ asset($relatedPost->image) }}" class="attachment-full size-full wp-post-image" alt="{{ $relatedPost->title }}" decoding="async" sizes="(max-width: 1780px) 100vw, 1780px" />
                                                           </figure>
                                                       </a>
                                                   </div>

                                                   <div class="entry-content">
                                                       <div class="entry-meta-top">
                                                           <span class="date-time">
                                                               {{ \Carbon\Carbon::parse($relatedPost->created_at)->format('F Y') }}
                                                           </span>
                                                           <span class="vcard author">
                                                               <a href="#" title="Author" rel="author">
                                                                   {{ $relatedPost->author_name ?? 'Admin' }}
                                                               </a>
                                                           </span>
                                                       </div>

                                                       <header>
                                                           <h4 class="heading-title entry-title">
                                                               <a class="post-title" href="{{ url('blog/show/'.$relatedPost->slug) }}">
                                                                   {{ $relatedPost->title }}
                                                               </a>
                                                           </h4>
                                                       </header>

                                                       <div class="entry-summary">
                                                           <div class="short-content">
                                                               {{ Str::limit(strip_tags($relatedPost->medium_description), 150) }}
                                                           </div>
                                                       </div>

                                                       <div class="readmore">
                                                           <a class="button button-readmore" href="{{ url('blog/show/'.$relatedPost->slug) }}">
                                                               <span>Read more</span>
                                                               <i class="icon-next"></i>
                                                           </a>
                                                       </div>
                                                   </div>
                                               </div>
                                           </article>
                                           @endif
                                           @endforeach
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <!-- Comment & review Form -->
                            {{-- <div id="comments" class="comments-area">
                                <header class="heading-wrapper comments-title">
                                    <h2 class="heading-title"> Comments (3) </h2>
                                </header>
                                <ol class="commentlist">
                                    <li class="comment byuser comment-author-admin bypostauthor even thread-even depth-1" id="li-comment-404">
                                        <div id="comment-404" class="comment-wrapper">
                                            <div class="comment-meta"> <span class="author"> <a href="" rel="external nofollow" class="url">Ralph Edwards</a> </span> <span class="date-time">May 2025</span> </div>
                                            <div class="comment-detail">
                                                <div class="comment-text">
                                                    <p><strong>Very nice product</strong><br /> Everything is perfect. I
                                                        would recommend!</p>
                                                </div>
                                                <div class="comment-actions"> <a rel="nofollow" class="comment-reply-link" href="https://demo.theme-sky.com/cozycorner-serif/maximizing-small-spaces-innovative-furniture-solutions/?replytocom=404#comment-wrapper" data-commentid="404" data-postid="10769" data-belowelement="comment-404" data-respondelement="comment-wrapper" data-replyto="Reply to Ralph Edwards" aria-label="Reply to Ralph Edwards">Reply</a> </div>
                                            </div>
                                        </div>
                                    </li><!-- #comment-## -->
                                    <li class="comment byuser comment-author-admin bypostauthor odd alt thread-odd thread-alt depth-1" id="li-comment-403">
                                        <div id="comment-403" class="comment-wrapper">
                                            <div class="comment-meta"> <span class="author"> <a href="" rel="external nofollow" class="url">Ralph Edwards</a> </span> <span class="date-time">May 2025</span> </div>
                                            <div class="comment-detail">
                                                <div class="comment-text">
                                                    <p><strong>The shirt fits great, very good quality of the material.
                                                            Training in it is pure pleasure.</strong><br /> There was a
                                                        small mistake in the order. In return, I got the correct order and I
                                                        could keep the wrong one for myself. I ordered on Friday evening and
                                                        on Monday at 12:30 the package was with me. I have never encountered
                                                        such a fast order processing.</p>
                                                </div>
                                                <div class="comment-actions"> <a rel="nofollow" class="comment-reply-link" href="https://demo.theme-sky.com/cozycorner-serif/maximizing-small-spaces-innovative-furniture-solutions/?replytocom=403#comment-wrapper" data-commentid="403" data-postid="10769" data-belowelement="comment-403" data-respondelement="comment-wrapper" data-replyto="Reply to Ralph Edwards" aria-label="Reply to Ralph Edwards">Reply</a> </div>
                                            </div>
                                        </div>
                                    </li><!-- #comment-## -->
                                    <li class="comment byuser comment-author-admin bypostauthor even thread-even depth-1" id="li-comment-402">
                                        <div id="comment-402" class="comment-wrapper">
                                            <div class="comment-meta"> <span class="author"> <a href="" rel="external nofollow" class="url">Ralph Edwards</a> </span> <span class="date-time">May 2025</span> </div>
                                            <div class="comment-detail">
                                                <div class="comment-text">
                                                    <p><strong>Very nice product</strong><br /> I ordered on Friday evening
                                                        and on Monday at 12:30 the package was with me. I have never
                                                        encountered such a fast order processing.</p>
                                                </div>
                                                <div class="comment-actions"> <a rel="nofollow" class="comment-reply-link" href="https://demo.theme-sky.com/cozycorner-serif/maximizing-small-spaces-innovative-furniture-solutions/?replytocom=402#comment-wrapper" data-commentid="402" data-postid="10769" data-belowelement="comment-402" data-respondelement="comment-wrapper" data-replyto="Reply to Ralph Edwards" aria-label="Reply to Ralph Edwards">Reply</a> </div>
                                            </div>
                                        </div>
                                    </li><!-- #comment-## -->
                                </ol>
                                <section id="comment-wrapper">
                                    <header class="heading-wrapper">
                                        <h2 id="reply-title" class="heading-title">Add a review <small><a rel="nofollow" id="cancel-comment-reply-link" href="/cozycorner-serif/maximizing-small-spaces-innovative-furniture-solutions/#respond" style="display:none;">Cancel reply</a></small></h2>
                                        <p>Your email address will not be published. Required fields are marked *</p>
                                    </header>
                                    <form action="http://demo.theme-sky.com/cozycorner-serif/wp-comments-post.php" method="post" id="commentform">
                                        <div class="info-wrapper">
                                            <p><label>Name <span class="required">*</span></label><input placeholder="Your name" id="author" class="input-text" name="author" type="text" value="" size="30" aria-required='true' /></p>
                                            <p><label>Email <span class="required">*</span></label><input placeholder="Your email" id="email" class="input-text" name="email" type="text" value="" size="30" aria-required='true' /></p>
                                        </div>
                                        <div class="message-wrapper">
                                            <p><label>Comment <span class="required">*</span></label><textarea placeholder="Write a comment" id="comment" name="comment" cols="45" rows="8" aria-required="true"></textarea></p>
                                        </div>
                                        <p class="form-submit"> <button class="button button-2" type="submit" id="submit">Submit</button> <input type='hidden' name='comment_post_ID' value='10769' id='comment_post_ID' /> <input type='hidden' name='comment_parent' id='comment_parent' value='0' /> </p>
                                    </form>
                                </section>
                            </div> --}}
                        </article>
                    </div><!-- end main-content -->
                    <!-- Right Sidebar -->
                    <!-- end right sidebar -->
                </div>
            </div><!-- #main .wrapper -->

        </div><!-- #page -->

    </body>

    @endsection
