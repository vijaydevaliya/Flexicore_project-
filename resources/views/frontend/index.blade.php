@extends('layouts.app')

@section('title', 'Home Page')

@section('content')

@if (session('status'))
<div class="alert alert-success" role="alert">
    {{ session('status') }}
</div>
@endif
@if (session('error'))
<div class="alert alert-danger" role="alert">
    {{ session('error') }}
</div>
@endif

<body
	class="wp-singular page-template-default page page-id-10764 wp-theme-cozycorner theme-cozycorner woocommerce-no-js layout-fullwidth header-v2 product-style-v2 widget-hover-style-v2 pagination-style-v2 product-label-v2 ts_desktop header-transparent header-text-light elementor-default elementor-kit-11157 elementor-page elementor-page-10764">
       <div id="main" class="wrapper "><!-- Page slider -->
			<div class="page-container no-sidebar"> <!-- Left Sidebar --> <!-- Main Content -->
				<div id="main-content">
					<div id="primary" class="site-content">
						<article id="post-10764" class="post-10764 page type-page status-publish hentry">
							<div data-elementor-type="wp-page" data-elementor-id="10764"
								class="elementor elementor-10764">
                                <!-- slider-->
								<div class="elementor-element elementor-element-07c27bd e-con-full e-flex e-con e-parent"
                                    data-id="07c27bd" data-element_type="container">

                                    <div class="elementor-element elementor-element-955759b elementor-widget elementor-widget-slider_revolution"
                                        data-id="955759b" data-element_type="widget"
                                        data-widget_type="slider_revolution.default">

                                        <div class="elementor-widget-container">
                                            <div class="wp-block-themepunch-revslider">
                                                <p class="rs-p-wp-fix"></p>

                                                <sr7-module data-alias="home-04-serif" data-id="82" id="SR7_82_1"
                                                    class="rs-ov-hidden" data-version="6.7.35">

                                                  	<sr7-adjuster style="height: 640px; touch-action: manipulation;"></sr7-adjuster>

                                                    <sr7-content>

                                                        <!-- Slide 1 -->
                                                        <sr7-slide id="SR7_82_1-110" data-key="110">

                                                            <sr7-bg id="SR7_82_1-110-8" class="sr7-layer">
                                                                <noscript>
                                                                    <img decoding="async"
                                                                        src="{{ asset('assets/images/s1.jpg') }}"
                                                                        alt="" title="slide1-demo4">
                                                                </noscript>
                                                            </sr7-bg>

                                                            <sr7-txt id="SR7_82_1-110-1" class="sr7-layer">
                                                                PERFECT DESIGN <br />FOR YOUR HOME
                                                            </sr7-txt>

                                                            <sr7-txt id="SR7_82_1-110-4" class="sr7-layer">
                                                                Where Quality<br /> Meets Style
                                                            </sr7-txt>

                                                            <a id="SR7_82_1-110-7"
                                                                class="sr7-layer"
                                                                href="/about-us"
                                                                rel="noopener">
                                                                DISCOVER MORE
                                                            </a>

                                                        </sr7-slide>

                                                        <sr7-slide id="SR7_82_1-116" data-key="116">
                                                            <sr7-bg id="SR7_82_1-116-8" class="sr7-layer">
                                                                <noscript>
                                                                    <img decoding="async"
                                                                        src="{{ asset('assets/images/s2.jpg') }}"
                                                                        alt="" title="slide2-demo4">
                                                                </noscript>
                                                            </sr7-bg>

                                                            <sr7-txt id="SR7_82_1-116-1" class="sr7-layer">
                                                                BRING<br /> COMFORT HOME
                                                            </sr7-txt>

                                                            <sr7-txt id="SR7_82_1-116-4" class="sr7-layer">
                                                                Furniture for<br /> the Modern Home.
                                                            </sr7-txt>

                                                            <a id="SR7_82_1-116-7" class="sr7-layer"
                                                                href="/about-us"
                                                                {{-- target="_blank" --}}
                                                                rel="noopener">
                                                                DISCOVER MORE
                                                            </a>
                                                        </sr7-slide>

                                                        <sr7-slide id="SR7_82_1-117" data-key="117">
                                                            <sr7-bg id="SR7_82_1-117-8" class="sr7-layer">
                                                                <noscript>
                                                                    <img decoding="async"
                                                                        src="{{ asset('assets/images/s3.jpg') }}"
                                                                        alt="" title="slide3-demo4">
                                                                </noscript>
                                                            </sr7-bg>

                                                            <sr7-txt id="SR7_82_1-117-1" class="sr7-layer">
                                                                TRANSFORM<br /> YOUR SPACE
                                                            </sr7-txt>

                                                            <sr7-txt id="SR7_82_1-117-4" class="sr7-layer">
                                                                Furnishing Dreams
                                                            </sr7-txt>

                                                            <a id="SR7_82_1-117-7" class="sr7-layer"
                                                                href="/about-us"
                                                                {{-- target="_blank" --}}
                                                                 rel="noopener">
                                                                DISCOVER MORE
                                                            </a>
                                                        </sr7-slide>

                                                    </sr7-content>

                                                    <image_lists style="display:none">
                                                        <img loading="lazy"
                                                            data-src="{{ asset('assets/images/s1.jpg') }}"
                                                            data-libid="10861" data-lib="medialibrary"
                                                            title="slide1-demo4" width="0" height="0"
                                                            data-dbsrc="Ly9kZW1vLnRoZW1lLXNreS5jb20vY296eWNvcm5lci1zZXJpZi93cC1jb250ZW50L3VwbG9hZHMvMjAyNS8wMy9zbGlkZTEtZGVtbzQuanBn" />


                                                        <img loading="lazy"
                                                            data-src="{{ asset('assets/images/s2.jpg') }}"
                                                            data-libid="10740" data-lib="medialibrary"
                                                            title="slide2-demo4" width="0" height="0"
                                                            data-dbsrc="Ly9kZW1vLnRoZW1lLXNreS5jb20vY296eWNvcm5lci1zZXJpZi93cC1jb250ZW50L3VwbG9hZHMvMjAyNS8wMy9zbGlkZTItZGVtbzQuanBn" />

                                                        <img loading="lazy"
                                                            data-src="{{ asset('assets/images/s3.jpg') }}"
                                                            data-libid="10741" data-lib="medialibrary"
                                                            title="slide3-demo4" width="0" height="0"
                                                            data-dbsrc="Ly9kZW1vLnRoZW1lLXNreS5jb20vY296eWNvcm5lci93cC1jb250ZW50L3VwbG9hZHMvMjAyNS8wMy9zbGlkZTMtZGVtbzQuanBn" />

                                                    </image_lists>
                                                </sr7-module>


                                                <script>
                                                    SR7.PMH ??= {};
                                                    SR7.PMH["SR7_82_1"] = {
                                                        cn: 100,
                                                        state: true,
                                                        fn: function () {
                                                            if (_tpt !== undefined && _tpt.prepareModuleHeight !== undefined) {
                                                                _tpt.prepareModuleHeight({
                                                                    id: "SR7_82_1",
                                                                    el: [1200, 1200, 768, 700, 600],
                                                                    type: 'standard',
                                                                    shdw: '0',
                                                                    gh: [1200, 1200, 768, 700, 600],
                                                                    gw: [1620, 1620, 1200, 778, 420],
                                                                    vpt: ['-100px', '-100px', '-100px', '-100px', '-100px'],
                                                                    size: { fullWidth: true, fullHeight: true },
                                                                    fho: '',
                                                                    mh: '0px',
                                                                    onh: 0,
                                                                    onw: 0,
                                                                    bg: {
                                                                        color: '{"type":"solid","orig":"#1c1914","string":"rgba(28, 25, 20, 1)"}'
                                                                    },
                                                                    plType: '7',
                                                                    plColor: '#FFFFFF'
                                                                });
                                                                SR7.PMH["SR7_82_1"].state = true;
                                                            } else if (SR7.PMH["SR7_82_1"].cn-- > 0)
                                                                setTimeout(SR7.PMH["SR7_82_1"].fn, 19);
                                                        }
                                                    };
                                                    SR7.PMH["SR7_82_1"].fn();
                                                </script>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <!-- Categories-->
                                {{-- <div class="elementor-element elementor-element-98913d2 e-flex e-con-boxed e-con e-parent e-lazyloaded" data-id="98913d2" data-element_type="container">
                                    <div class="e-con-inner">
                                        <div class="elementor-element elementor-element-849b663 e-con-full e-flex e-con e-child" data-id="849b663" data-element_type="container">
                                            <div class="elementor-element elementor-element-6c5cf3d elementor-widget elementor-widget-heading" data-id="6c5cf3d" data-element_type="widget" data-widget_type="heading.default">
                                                <div class="elementor-widget-container">
                                                    <h3 class="elementor-heading-title elementor-size-default">DISCOVER
                                                        OUR BEST!</h3>
                                                </div>
                                            </div>
                                            <div class="elementor-element elementor-element-7a39f8e elementor-widget elementor-widget-ts-product-categories" data-id="7a39f8e" data-element_type="widget" data-widget_type="ts-product-categories.default">
                                                <div class="elementor-widget-container">
                                                    <div class="ts-product-category-wrapper ts-product ts-shortcode woocommerce style-icon direction-vertical columns-7" style="--ts-product-columns: 7">

                                                        <div class="content-wrapper ">
                                                            <div class="products">
                                                                <section class="product-category product first">

                                                                    <div class="product-category-wrapper">

                                                                        <a href="https://demo.theme-sky.com/cozycorner-serif/product-category/sofas/">
                                                                            <img loading="lazy" decoding="async" width="96" height="96" src="http://cozycorner-be87.kxcdn.com/cozycorner-serif/wp-content/uploads/2025/01/icon-sofa.png" class="attachment-full size-full" alt="Sofas" srcset="http://cozycorner-be87.kxcdn.com/cozycorner-serif/wp-content/uploads/2025/01/icon-sofa.png 96w, http://cozycorner-be87.kxcdn.com/cozycorner-serif/wp-content/uploads/2025/01/icon-sofa-46x46.png 46w, http://cozycorner-be87.kxcdn.com/cozycorner-serif/wp-content/uploads/2025/01/icon-sofa-40x40.png 40w" sizes="(max-width: 96px) 100vw, 96px">
                                                                        </a>

                                                                        <h4 class="heading-title category-name">
                                                                            <a href="https://demo.theme-sky.com/cozycorner-serif/product-category/sofas/">
                                                                                Sofas </a>

                                                                        </h4>

                                                                    </div>

                                                                </section>
                                                                <section class="product-category product">

                                                                    <div class="product-category-wrapper">

                                                                        <a href="https://demo.theme-sky.com/cozycorner-serif/product-category/wardrobes/">
                                                                            <img loading="lazy" decoding="async" width="96" height="96" src="http://cozycorner-be87.kxcdn.com/cozycorner-serif/wp-content/uploads/2025/01/icon-wardrobe.png" class="attachment-full size-full" alt="Wardrobes" srcset="http://cozycorner-be87.kxcdn.com/cozycorner-serif/wp-content/uploads/2025/01/icon-wardrobe.png 96w, http://cozycorner-be87.kxcdn.com/cozycorner-serif/wp-content/uploads/2025/01/icon-wardrobe-46x46.png 46w, http://cozycorner-be87.kxcdn.com/cozycorner-serif/wp-content/uploads/2025/01/icon-wardrobe-40x40.png 40w" sizes="(max-width: 96px) 100vw, 96px">
                                                                        </a>

                                                                        <h4 class="heading-title category-name">
                                                                            <a href="https://demo.theme-sky.com/cozycorner-serif/product-category/wardrobes/">
                                                                                Wardrobes </a>

                                                                        </h4>

                                                                    </div>

                                                                </section>
                                                                <section class="product-category product">

                                                                    <div class="product-category-wrapper">

                                                                        <a href="https://demo.theme-sky.com/cozycorner-serif/product-category/chairs/">
                                                                            <img loading="lazy" decoding="async" width="96" height="96" src="http://cozycorner-be87.kxcdn.com/cozycorner-serif/wp-content/uploads/2025/01/icon-armchair.png" class="attachment-full size-full" alt="Chairs" srcset="http://cozycorner-be87.kxcdn.com/cozycorner-serif/wp-content/uploads/2025/01/icon-armchair.png 96w, http://cozycorner-be87.kxcdn.com/cozycorner-serif/wp-content/uploads/2025/01/icon-armchair-46x46.png 46w, http://cozycorner-be87.kxcdn.com/cozycorner-serif/wp-content/uploads/2025/01/icon-armchair-40x40.png 40w" sizes="(max-width: 96px) 100vw, 96px">
                                                                        </a>

                                                                        <h4 class="heading-title category-name">
                                                                            <a href="https://demo.theme-sky.com/cozycorner-serif/product-category/chairs/">
                                                                                Chairs </a>

                                                                        </h4>

                                                                    </div>

                                                                </section>
                                                                <section class="product-category product">

                                                                    <div class="product-category-wrapper">

                                                                        <a href="https://demo.theme-sky.com/cozycorner-serif/product-category/desks/">
                                                                            <img loading="lazy" decoding="async" width="96" height="96" src="http://cozycorner-be87.kxcdn.com/cozycorner-serif/wp-content/uploads/2025/01/icon-desk.png" class="attachment-full size-full" alt="Desks" srcset="http://cozycorner-be87.kxcdn.com/cozycorner-serif/wp-content/uploads/2025/01/icon-desk.png 96w, http://cozycorner-be87.kxcdn.com/cozycorner-serif/wp-content/uploads/2025/01/icon-desk-46x46.png 46w, http://cozycorner-be87.kxcdn.com/cozycorner-serif/wp-content/uploads/2025/01/icon-desk-40x40.png 40w" sizes="(max-width: 96px) 100vw, 96px">
                                                                        </a>

                                                                        <h4 class="heading-title category-name">
                                                                            <a href="https://demo.theme-sky.com/cozycorner-serif/product-category/desks/">
                                                                                Desks </a>

                                                                        </h4>

                                                                    </div>

                                                                </section>
                                                                <section class="product-category product">

                                                                    <div class="product-category-wrapper">

                                                                        <a href="https://demo.theme-sky.com/cozycorner-serif/product-category/tables/">
                                                                            <img loading="lazy" decoding="async" width="96" height="96" src="http://cozycorner-be87.kxcdn.com/cozycorner-serif/wp-content/uploads/2025/01/icon-table.png" class="attachment-full size-full" alt="Tables" srcset="http://cozycorner-be87.kxcdn.com/cozycorner-serif/wp-content/uploads/2025/01/icon-table.png 96w, http://cozycorner-be87.kxcdn.com/cozycorner-serif/wp-content/uploads/2025/01/icon-table-46x46.png 46w, http://cozycorner-be87.kxcdn.com/cozycorner-serif/wp-content/uploads/2025/01/icon-table-40x40.png 40w" sizes="(max-width: 96px) 100vw, 96px">
                                                                        </a>

                                                                        <h4 class="heading-title category-name">
                                                                            <a href="https://demo.theme-sky.com/cozycorner-serif/product-category/tables/">
                                                                                Tables </a>

                                                                        </h4>

                                                                    </div>

                                                                </section>
                                                                <section class="product-category product">

                                                                    <div class="product-category-wrapper">

                                                                        <a href="https://demo.theme-sky.com/cozycorner-serif/product-category/lighting/">
                                                                            <img loading="lazy" decoding="async" width="96" height="96" src="http://cozycorner-be87.kxcdn.com/cozycorner-serif/wp-content/uploads/2025/01/icon-lighting.png" class="attachment-full size-full" alt="Lighting" srcset="http://cozycorner-be87.kxcdn.com/cozycorner-serif/wp-content/uploads/2025/01/icon-lighting.png 96w, http://cozycorner-be87.kxcdn.com/cozycorner-serif/wp-content/uploads/2025/01/icon-lighting-46x46.png 46w, http://cozycorner-be87.kxcdn.com/cozycorner-serif/wp-content/uploads/2025/01/icon-lighting-40x40.png 40w" sizes="(max-width: 96px) 100vw, 96px">
                                                                        </a>

                                                                        <h4 class="heading-title category-name">
                                                                            <a href="https://demo.theme-sky.com/cozycorner-serif/product-category/lighting/">
                                                                                Lighting </a>

                                                                        </h4>

                                                                    </div>

                                                                </section>
                                                                <section class="product-category product last">

                                                                    <div class="product-category-wrapper">

                                                                        <a href="https://demo.theme-sky.com/cozycorner-serif/product-category/cabinets/">
                                                                            <img loading="lazy" decoding="async" width="96" height="96" src="http://cozycorner-be87.kxcdn.com/cozycorner-serif/wp-content/uploads/2025/01/icon-cabinet.png" class="attachment-full size-full" alt="Cabinets" srcset="http://cozycorner-be87.kxcdn.com/cozycorner-serif/wp-content/uploads/2025/01/icon-cabinet.png 96w, http://cozycorner-be87.kxcdn.com/cozycorner-serif/wp-content/uploads/2025/01/icon-cabinet-46x46.png 46w, http://cozycorner-be87.kxcdn.com/cozycorner-serif/wp-content/uploads/2025/01/icon-cabinet-40x40.png 40w" sizes="(max-width: 96px) 100vw, 96px">
                                                                        </a>

                                                                        <h4 class="heading-title category-name">
                                                                            <a href="https://demo.theme-sky.com/cozycorner-serif/product-category/cabinets/">
                                                                                Cabinets </a>

                                                                        </h4>

                                                                    </div>

                                                                </section>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div> --}}
                                <div class="elementor-element elementor-element-98913d2 e-flex e-con-boxed e-con e-parent" data-id="98913d2" data-element_type="container">
                                    <div class="e-con-inner">
                                        <div class="elementor-element elementor-element-849b663 e-con-full e-flex e-con e-child" data-id="849b663" data-element_type="container">
                                            <div class="elementor-element elementor-element-6c5cf3d elementor-widget elementor-widget-heading" data-id="6c5cf3d" data-element_type="widget" data-widget_type="heading.default">
                                                <div class="elementor-widget-container">
                                                    <h3 class="elementor-heading-title elementor-size-default">DISCOVER OUR BEST!</h3>
                                                </div>
                                            </div>
                                            <div class="elementor-element elementor-element-7a39f8e elementor-widget elementor-widget-ts-product-categories" data-id="7a39f8e" data-element_type="widget" data-widget_type="ts-product-categories.default">
                                                <div class="elementor-widget-container">
                                                    <div class="ts-product-category-wrapper ts-product ts-shortcode woocommerce style-icon direction-vertical columns-6" style="--ts-product-columns: 6">
                                                        <div class="content-wrapper">
                                                            {{-- <div class="products">
                                                                @foreach($categories as $category)
                                                                <section class="product-category product{{ $loop->first ? ' first' : ($loop->last ? ' last' : '') }}">
                                                                    <div class="product-category-wrapper">

                                                                        <a href="{{ url('collection/' . $category->slug) }}">
                                                                        <img
                                                                            width="100%" height="auto"
                                                                            style="border-radius: 50%;                                                                                                                                                                                                                                  "
                                                                            src="{{ asset($category->image ?? 'uploads/default-category.png') }}"
                                                                            class="attachment-woocommerce_thumbnail size-woocommerce_thumbnail"
                                                                            alt="{{ $category->name }}" decoding="async"
                                                                            sizes="(max-width: 120px) 100vw, 120px"
                                                                            >
                                                                        </a>
                                                                        <h4 class="heading-title category-name">
                                                                            <a href="{{ url('collection/' . $category->slug) }}">
                                                                                {{ $category->name }}
                                                                            </a>
                                                                        </h4>
                                                                    </div>

                                                                </section>
                                                                @endforeach
                                                            </div> --}}
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            {{-- <div class="row justify-content-center mt-4">

                                                @foreach($categories as $category)
                                                <div class="col-lg-2 col-md-4 col-sm-6 col-6 mb-4">

                                                    <div style="text-align:center;">

                                                        <a href="{{ url('collection/' . $category->slug) }}">
                                                            <img src="{{ asset($category->image ?? 'uploads/default-category.png') }}" alt="{{ $category->name }}" class="attachment-woocommerce_thumbnail size-woocommerce_thumbnail"
                                                            style="
                                                                width:140px;
                                                                height:140px;
                                                                border-radius:50%;
                                                                object-fit:cover;
                                                                display:block;
                                                                margin:0 auto;
                                                            ">

                                                        </a>
                                                        <p style="
                                                            margin-top:10px;
                                                            font-size:16px;
                                                            font-weight:500;
                                                            font-family:Cormorant Garamond;
                                                            text-transform: uppercase;
                                                        ">
                                                            <a href="{{ url('collection/' . $category->slug) }}" style="color: inherit; text-decoration:none;">
                                                                {{ $category->name }}
                                                            </a>
                                                        </p>

                                                    </div>

                                                </div>
                                                @endforeach

                                            </div> --}}

                                            <div class="cat-grid-container mt-4">

@foreach($categories as $category)
<div class="cat-grid-item">

        <div style="text-align:center;">

            <a href="{{ url('collection/' . $category->slug) }}">
                <img
                style=" border-radius: 50%;"
                    src="{{ asset($category->image ?? 'uploads/default-category.png') }}"
                    alt="{{ $category->name }}"
                    class="cat-circle-img">
            </a>

            <p class="cat-title">
                <a href="{{ url('collection/' . $category->slug) }}" style="color: inherit; text-decoration:none;">
                    {{ $category->name }}
                </a>
            </p>

        </div>

    </div>
    @endforeach

</div>




                                        </div>
                                    </div>
                                </div>


                                <!-- divider-->
                                <div class="elementor-element elementor-element-bb2f763 e-flex e-con-boxed e-con e-parent e-lazyloaded" data-id="bb2f763" data-element_type="container">
                                    <div class="e-con-inner">
                                        <div class="elementor-element elementor-element-a30eae1 elementor-widget-divider--view-line elementor-widget elementor-widget-divider" data-id="a30eae1" data-element_type="widget" data-widget_type="divider.default">
                                            <div class="elementor-widget-container">
                                                <div class="elementor-divider">
                                                    {{-- <span class="elementor-divider-separator">
                                                    </span> --}}
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <!-- solid surface-->
								<div class="elementor-element elementor-element-7124c04 e-flex e-con-boxed e-con e-parent"
                                    data-id="7124c04" data-element_type="container" style="background-color: #0D0D0D;">
                                    <div class="e-con-inner">
                                        <div class="elementor-element elementor-element-c314ef0 e-con-full e-flex e-con e-child"
                                            data-id="c314ef0" data-element_type="container">

                                            <div class="elementor-element elementor-element-e96ad18 elementor-invisible elementor-widget elementor-widget-ts-banner"
                                                data-id="e96ad18" data-element_type="widget"
                                                data-settings="{&quot;_animation&quot;:&quot;slideInLeft&quot;}"
                                                data-widget_type="ts-banner.default">
                                                <div class="elementor-widget-container">
                                                    <div class="ts-banner eff-flash button-bottom">
                                                        <div class="banner-wrapper">

                                                            {{-- <a class="banner-link"
                                                                href="https://demo.theme-sky.com/cozycorner-serif/shop/?filter_color=beige"
                                                                target="_blank" rel="nofollow"></a> --}}

                                                            <div class="background-overlay"></div>

                                                            <div class="banner-bg">
                                                                <img loading="lazy" decoding="async"
                                                                    width="1080" height="1400"
                                                                    src="{{ asset('assets/images/solid-surface.jpg') }}"
                                                                    class="bg-image bg-image main-banner" alt=""
                                                                    sizes="(max-width: 1080px) 100vw, 1080px"
                                                                    />
                                                                </div>

                                                            <div class="box-content">
                                                                <div class="content-text">

                                                                    <h2>Fully Bendable 4</h2>

                                                                    <div class="ts-banner-button">
                                                                        <a class="button"
                                                                            href="/about-us"
                                                                            rel="nofollow">
                                                                            <span>More</span>
                                                                        </a>
                                                                    </div>
                                                                </div>
                                                            </div>

                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="elementor-element elementor-element-5fa8fbd e-con-full e-flex e-con e-child"
                                            data-id="5fa8fbd" data-element_type="container" style="padding:30px 0;">
                                            <div class="elementor-element elementor-element-12fffb2 elementor-widget__width-initial elementor-invisible elementor-widget elementor-widget-heading"
                                                data-id="12fffb2" data-element_type="widget"
                                                data-settings="{&quot;_animation&quot;:&quot;fadeInUp&quot;,&quot;_animation_delay&quot;:100}"
                                                data-widget_type="heading.default">
                                                <div class="elementor-widget-container">
                                                    <h2 class="elementor-heading-title elementor-size-default" style="color: white;">
                                                        SOLID SURFACE INNOVATORS!
                                                    </h2>
                                                </div>
                                            </div>
                                            <div class="elementor-element elementor-element-d173538 elementor-widget__width-initial elementor-invisible elementor-widget elementor-widget-heading"
                                                data-id="d173538" data-element_type="widget"
                                                data-settings="{&quot;_animation&quot;:&quot;fadeInUp&quot;,&quot;_animation_delay&quot;:200}"
                                                data-widget_type="heading.default">
                                                <div class="elementor-widget-container">
                                                    <h6 class="elementor-heading-title elementor-size-default" style="color: white;">
                                                         High-Performance Surface
                                                    </h6>
                                                </div>
                                            </div>
                                            <div class="elementor-element elementor-element-8d514fb elementor-invisible elementor-widget elementor-widget-button"
                                                data-id="8d514fb" data-element_type="widget"
                                                data-settings="{&quot;_animation&quot;:&quot;rotateIn&quot;,&quot;_animation_delay&quot;:300}"
                                                data-widget_type="button.default">
                                                <div class="elementor-widget-container">
                                                    <div class="elementor-button-wrapper">
                                                        <a class="elementor-button elementor-button-link elementor-size-sm"
                                                            href="collection/product">
                                                            <span class="elementor-button-content-wrapper">
                                                                <span class="elementor-button-text">Show all
                                                                    products</span>
                                                            </span>
                                                        </a>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="elementor-element elementor-element-f9af930 e-con-full e-flex e-con e-child"
                                            data-id="f9af930" data-element_type="container">
                                            <div class="elementor-element elementor-element-ec0f52c elementor-invisible elementor-widget elementor-widget-ts-banner"
                                                data-id="ec0f52c" data-element_type="widget"
                                                data-settings="{&quot;_animation&quot;:&quot;slideInRight&quot;}"
                                                data-widget_type="ts-banner.default">
                                                <div class="elementor-widget-container">
                                                    <div class="ts-banner eff-flash button-bottom">
                                                        <div class="banner-wrapper">

                                                            {{-- <a class="banner-link"
                                                                href="https://demo.theme-sky.com/cozycorner-serif/product-category/kitchen/"
                                                                target="_blank" rel="nofollow"></a> --}}

                                                            <div class="background-overlay"></div>

                                                            <div class="banner-bg">

                                                                <img loading="lazy" decoding="async"
                                                                    width="1080" height="1400"
                                                                    src="{{ asset('assets/images/solid-surface1.jpg') }}"
                                                                    class="bg-image bg-image main-banner" alt=""
                                                                    sizes="(max-width: 1080px) 100vw, 1080px"
                                                                    />
                                                            </div>

                                                            <div class="box-content">
                                                                <div class="content-text">

                                                                    <h2>
                                                                        Beautiful Doors
                                                                    </h2>

                                                                    <div class="ts-banner-button">
                                                                        <a class="button"
                                                                            href="/about-us"
                                                                            rel="nofollow">
                                                                            <span>More</span>
                                                                        </a>
                                                                    </div>
                                                                </div>
                                                            </div>

                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <!-- divider-->
								<div class="elementor-element elementor-element-08c07bc e-flex e-con-boxed e-con e-parent"
									data-id="08c07bc" data-element_type="container">
									<div class="e-con-inner">
										<div class="elementor-element elementor-element-a187749 elementor-widget-divider--view-line elementor-widget elementor-widget-divider"
											data-id="a187749" data-element_type="widget"
											data-widget_type="divider.default">
											<div class="elementor-widget-container">
												<div class="elementor-divider"> <span
														class="elementor-divider-separator"> </span> </div>
											</div>
										</div>
									</div>
								</div>
                                <!-- Categories-->
                                <!-- <div class="elementor-element elementor-element-575aefe e-flex e-con-boxed e-con e-parent e-lazyloaded" data-id="575aefe" data-element_type="container">
                                            <div class="e-con-inner">
                                                <div class="elementor-element elementor-element-494ec72 elementor-widget elementor-widget-heading" data-id="494ec72" data-element_type="widget" data-widget_type="heading.default">
                                                    <div class="elementor-widget-container">
                                                        <h3 class="elementor-heading-title elementor-size-default">
                                                            DISCOVER OUR BEST!
                                                        </h3>
                                                    </div>
                                                </div>
                                                <div class="elementor-element elementor-element-f30beaa elementor-widget elementor-widget-ts-products" data-id="f30beaa" data-element_type="widget" data-widget_type="ts-products.default">
                                                    <div class="elementor-widget-container">
                                                        <div class="ts-product-wrapper ts-shortcode ts-product woocommerce columns-5 recent ts-slider rows-1 generated-slider" style="--ts-product-columns: 5" data-nav="0" data-dots="0" data-autoplay="0" data-loop="1" data-columns="5" data-disable_responsive="0">
                                                            <div class="content-wrapper">

                                                                <div class="products swiper swiper-7248-1 swiper-initialized swiper-horizontal swiper-pointer-events">
                                                                    <div class="swiper-wrapper" id="swiper-wrapper-d511a24932ee518e" aria-live="polite" style="transition-duration: 0ms; transform: translate3d(-1134px, 0px, 0px);">
                                                                        @foreach($categories as $category)
                                                                            <section class="product type-product post-{{ $category->id }} status-publish instock swiper-slide" data-product_id="{{ $category->id }}" data-swiper-slide-index="{{ $loop->index }}" role="group" aria-label="{{ $loop->iteration }} / {{ $categories->count() }}" style="width: 188px;"> {{-- Adjusted width for 6 columns --}}
                                                                                <div class="product-wrapper">
                                                                                    <div class="thumbnail-wrapper">
                                                                                        <a href="{{ url('collection/'. $category->slug) }}">
                                                                                            <figure class="no-back-image">
                                                                                                <img width="600" height="600" src="{{ asset($category->image ?? 'uploads/default-category.png') }}" class="attachment-woocommerce_thumbnail size-woocommerce_thumbnail" alt="{{ $category->name }}" decoding="async" sizes="(max-width: 600px) 100vw, 600px">
                                                                                            </figure>
                                                                                        </a>
                                                                                    </div>

                                                                                    <div class="meta-wrapper">
                                                                                        <h3 class="heading-title product-name">
                                                                                            <a href="{{ url('collection/'. $category->slug) }}">
                                                                                                {{ $category->name }}
                                                                                            </a>
                                                                                        </h3>
                                                                                    </div>
                                                                                </div>
                                                                            </section>
                                                                        @endforeach
                                                                    </div>
                                                                    <span class="swiper-notification" aria-live="assertive" aria-atomic="true"></span>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>

                                            </div>
                                </div> -->
                                <!-- animation -->
                                <div class="elementor-element elementor-element-6dbb17d e-flex e-con-boxed e-con e-parent"
								data-id="6dbb17d" data-element_type="container"
									data-settings="{&quot;background_background&quot;:&quot;classic&quot;}">
									<div class="e-con-inner">
										<div class="elementor-element elementor-element-38068f4 e-con-full e-flex e-con e-child"
											data-id="38068f4" data-element_type="container"
											data-settings="{&quot;background_background&quot;:&quot;classic&quot;}">
											<div class="elementor-element elementor-element-f78d66e e-con-full e-flex e-con e-child"
												data-id="f78d66e" data-element_type="container">
												<div class="elementor-element elementor-element-a6d7b47 elementor-widget-mobile__width-initial elementor-invisible elementor-widget elementor-widget-heading"
													data-id="a6d7b47" data-element_type="widget"
													data-settings="{&quot;_animation&quot;:&quot;rotateIn&quot;}"
													data-widget_type="heading.default">
													<div class="elementor-widget-container">
														<h2 class="elementor-heading-title elementor-size-default">
                                                            {{-- SURFACE INNOVATION --}}
                                                            PREMIUM SURFACES FOR MODERN LIVING.
													</div>
												</div>
												<div class="elementor-element elementor-element-c61116b elementor-widget__width-initial elementor-invisible elementor-widget elementor-widget-heading"
													data-id="c61116b" data-element_type="widget"
													data-settings="{&quot;_animation&quot;:&quot;fadeIn&quot;}"
													data-widget_type="heading.default">
													<div class="elementor-widget-container">
														<h4 class="elementor-heading-title elementor-size-default">

                                                        </h4>
													</div>
												</div>
												<div class="elementor-element elementor-element-d57e5f1 elementor-invisible elementor-widget elementor-widget-button"
													data-id="d57e5f1" data-element_type="widget"
													data-settings="{&quot;_animation&quot;:&quot;fadeIn&quot;,&quot;_animation_delay&quot;:100}"
													data-widget_type="button.default">
													<div class="elementor-widget-container">
														<div class="elementor-button-wrapper"> <a
																class="elementor-button elementor-button-link elementor-size-sm"
																href="/about-us">
																<span class="elementor-button-content-wrapper"> <span
																		class="elementor-button-text">
                                                                        Learn More
                                                                    </span> </span> </a> </div>
													</div>
												</div>
											</div>
										</div>
									</div>
								</div>
                                <!-- latest products -->
                                <div class="elementor-element elementor-element-575aefe e-flex e-con-boxed e-con e-parent e-lazyloaded" data-id="575aefe" data-element_type="container" style="background-color: #0D0D0D;padding: 50px 0;">
                                            <div class="e-con-inner">
                                                <div class="elementor-element elementor-element-494ec72 elementor-widget elementor-widget-heading" data-id="494ec72" data-element_type="widget" data-widget_type="heading.default">
                                                    <div class="elementor-widget-container">
                                                        <h3 class="elementor-heading-title elementor-size-default" style="color: white;">LATEST PRODUCTS</h3>
                                                    </div>
                                                </div>
                                                <div class="elementor-element elementor-element-f30beaa elementor-widget elementor-widget-ts-products" data-id="f30beaa" data-element_type="widget" data-widget_type="ts-products.default">
                                                    <div class="elementor-widget-container">
                                                        <div class="ts-product-wrapper ts-shortcode ts-product woocommerce columns-5 recent ts-slider rows-1 generated-slider" style="--ts-product-columns: 5" data-nav="0" data-dots="0" data-autoplay="0" data-loop="1" data-columns="5" data-disable_responsive="0">
                                                            <div class="content-wrapper">

                                                                <div class="products swiper swiper-7248-1 swiper-initialized swiper-horizontal swiper-pointer-events">
                                                                    <div class="swiper-wrapper" id="swiper-wrapper-d511a24932ee518e" aria-live="polite" style="transition-duration: 0ms; transform: translate3d(-1134px, 0px, 0px);">
                                                                        @foreach($newArrivalProducts as $product)
                                                                        <section class="product type-product post-{{ $product->id }} status-publish instock product_cat-armchair product_cat-dining-room product_cat-handing product_cat-long product_cat-modern product_tag-tag-bedroom product_tag-tag-furniture product_tag-tag-living-room product_tag-tag-sofas has-post-thumbnail sale shipping-taxable purchasable product-type-simple swiper-slide" data-product_id="{{ $product->id }}" data-swiper-slide-index="{{ $loop->index }}" role="group" aria-label="{{ $loop->iteration }} / {{ $newArrivalProducts->count() }}" style="width: 226.8px;">

                                                                            <div class="product-wrapper">
                                                                                <div class="thumbnail-wrapper">
                                                                                     <figure class="no-back-image">
                                                                                        <img
                                                                                            {{-- width="600" height="600" --}}
                                                                                            style="border-radius: 50%;
                                                                                            width: 300px; height: auto;"
                                                                                            src="{{ asset($product->productImages->first()->image ?? 'uploads/default-product.png') }}"
                                                                                            {{-- class="attachment-woocommerce_thumbnail size-woocommerce_thumbnail" --}}
                                                                                            alt="{{ $product->name }}"
                                                                                            decoding="async"
                                                                                            sizes="(max-width: 600px) 100vw, 600px">
                                                                                     </figure>
                                                                                </div>
                                                                                <div class="meta-wrapper">
                                                                                <h3 class="heading-title product-name"
                                                                                style="color: white;">
                                                                                     {{ $product->name }}

                                                                                </h3>
                                                                            </div>
                                                                        </section>
                                                                        @endforeach
                                                                    </div>
                                                                    <span class="swiper-notification" aria-live="assertive" aria-atomic="true"></span>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="elementor-element elementor-element-c4c69f8 elementor-mobile-align-center elementor-align-center elementor-widget elementor-widget-button" data-id="c4c69f8" data-element_type="widget" data-widget_type="button.default">
                                                    <div class="elementor-widget-container">
                                                        <div class="elementor-button-wrapper">
                                                            <a class="elementor-button elementor-button-link elementor-size-sm" href="/collection/product">
                                                                <span class="elementor-button-content-wrapper">
                                                                    <span class="elementor-button-text" >Show all products</span>
                                                                </span>
                                                            </a>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                </div>
                                <!-- 3 images-->
								<div class="elementor-element elementor-element-b60bbd8 e-flex e-con-boxed e-con e-parent"
									data-id="b60bbd8" data-element_type="container">
									<div class="e-con-inner">
										<div class="elementor-element elementor-element-51d737c e-con-full e-flex e-con e-child"
											data-id="51d737c" data-element_type="container">
											<div class="elementor-element elementor-element-cea0b79 elementor-invisible elementor-widget elementor-widget-ts-banner"
												data-id="cea0b79" data-element_type="widget"
												data-settings="{&quot;_animation&quot;:&quot;fadeInUp&quot;}"
												data-widget_type="ts-banner.default">
												<div class="elementor-widget-container">
													<div class="ts-banner eff-flash button-bottom">
														<div class="banner-wrapper">
                                                            {{-- <a class="banner-link"
																href="/about-us"
																target="_blank" rel="nofollow">
                                                            </a> --}}
                                                                <div class="background-overlay"></div>
                                                                <div class="banner-bg">
                                                                    <img loading="lazy" decoding="async"
                                                                    width="1080" height="1400"
                                                                    src="{{ asset('assets/images/a.jpg') }}"
                                                                    class="bg-image bg-image main-banner" alt=""
                                                                    {{-- srcset="http://cozycorner-be87.kxcdn.com/cozycorner-serif/wp-content/uploads/2025/03/serif-banner-8.jpg 1080w, http://cozycorner-be87.kxcdn.com/cozycorner-serif/wp-content/uploads/2025/03/serif-banner-8-231x300.jpg 231w, http://cozycorner-be87.kxcdn.com/cozycorner-serif/wp-content/uploads/2025/03/serif-banner-8-790x1024.jpg 790w, http://cozycorner-be87.kxcdn.com/cozycorner-serif/wp-content/uploads/2025/03/serif-banner-8-768x996.jpg 768w, http://cozycorner-be87.kxcdn.com/cozycorner-serif/wp-content/uploads/2025/03/serif-banner-8-900x1167.jpg 900w, http://cozycorner-be87.kxcdn.com/cozycorner-serif/wp-content/uploads/2025/03/serif-banner-8-154x200.jpg 154w" --}}
                                                                    sizes="(max-width: 1080px) 100vw, 1080px" />
                                                                </div>
                                                                <div class="box-content">
                                                                    <div class="content-text">
                                                                        <h2>

                                                                        </h2>
                                                                        <div class="ts-banner-button"> <a class="button"
                                                                                href="/about-us"
                                                                                target="_blank" rel="nofollow">
                                                                                <span>More</span> </a> </div>
                                                                    </div>
                                                                </div>
														</div>
													</div>
												</div>
											</div>
										</div>
										<div class="elementor-element elementor-element-98137f2 e-con-full e-flex e-con e-child"
											data-id="98137f2" data-element_type="container">
											<div class="elementor-element elementor-element-7b820f6 elementor-invisible elementor-widget elementor-widget-ts-banner"
												data-id="7b820f6" data-element_type="widget"
												data-settings="{&quot;_animation&quot;:&quot;fadeInUp&quot;,&quot;_animation_delay&quot;:100}"
												data-widget_type="ts-banner.default">
												<div class="elementor-widget-container">
													<div class="ts-banner eff-flash button-bottom">
														<div class="banner-wrapper">
                                                             {{-- <a class="banner-link"
																href=""
																target="_blank" rel="nofollow">
                                                            </a> --}}
															<div class="background-overlay"></div>
															<div class="banner-bg">
                                                                <img loading="lazy" decoding="async"
																	width="1080" height="1400"
																	src="{{ asset('assets/images/b.jpg') }}"
																	class="bg-image bg-image main-banner" alt=""
																	{{-- srcset="http://cozycorner-be87.kxcdn.com/cozycorner-serif/wp-content/uploads/2025/03/serif-banner-9.jpg 1080w, http://cozycorner-be87.kxcdn.com/cozycorner-serif/wp-content/uploads/2025/03/serif-banner-9-231x300.jpg 231w, http://cozycorner-be87.kxcdn.com/cozycorner-serif/wp-content/uploads/2025/03/serif-banner-9-790x1024.jpg 790w, http://cozycorner-be87.kxcdn.com/cozycorner-serif/wp-content/uploads/2025/03/serif-banner-9-768x996.jpg 768w, http://cozycorner-be87.kxcdn.com/cozycorner-serif/wp-content/uploads/2025/03/serif-banner-9-900x1167.jpg 900w, http://cozycorner-be87.kxcdn.com/cozycorner-serif/wp-content/uploads/2025/03/serif-banner-9-154x200.jpg 154w" --}}
																	sizes="(max-width: 1080px) 100vw, 1080px" /> </div>
															<div class="box-content">
																<div class="content-text">
																	<h2>

                                                                    </h2>
																	<div class="ts-banner-button"> <a class="button"
																			href="/about-us"
																			target="_blank" rel="nofollow">
																			<span>More</span> </a> </div>
																</div>
															</div>
														</div>
													</div>
												</div>
											</div>
										</div>
										<div class="elementor-element elementor-element-acdc689 e-con-full e-flex e-con e-child"
											data-id="acdc689" data-element_type="container">
											<div class="elementor-element elementor-element-56ba40c elementor-invisible elementor-widget elementor-widget-ts-banner"
												data-id="56ba40c" data-element_type="widget"
												data-settings="{&quot;_animation&quot;:&quot;fadeInUp&quot;,&quot;_animation_delay&quot;:200}"
												data-widget_type="ts-banner.default">
												<div class="elementor-widget-container">
													<div class="ts-banner eff-flash button-bottom">
														<div class="banner-wrapper">
                                                            {{-- <a class="banner-link"
																href=""
																target="_blank" rel="nofollow">
                                                            </a> --}}
															<div class="background-overlay"></div>
															<div class="banner-bg"> <img loading="lazy" decoding="async"
																	width="1080" height="1400"
																	src="{{ asset('assets/images/c.jpg') }}"
																	class="bg-image bg-image main-banner" alt=""
																	{{-- srcset="http://cozycorner-be87.kxcdn.com/cozycorner-serif/wp-content/uploads/2025/03/serif-banner-10.jpg 1080w, http://cozycorner-be87.kxcdn.com/cozycorner-serif/wp-content/uploads/2025/03/serif-banner-10-231x300.jpg 231w, http://cozycorner-be87.kxcdn.com/cozycorner-serif/wp-content/uploads/2025/03/serif-banner-10-790x1024.jpg 790w, http://cozycorner-be87.kxcdn.com/cozycorner-serif/wp-content/uploads/2025/03/serif-banner-10-768x996.jpg 768w, http://cozycorner-be87.kxcdn.com/cozycorner-serif/wp-content/uploads/2025/03/serif-banner-10-900x1167.jpg 900w, http://cozycorner-be87.kxcdn.com/cozycorner-serif/wp-content/uploads/2025/03/serif-banner-10-154x200.jpg 154w" --}}
																	sizes="(max-width: 1080px) 100vw, 1080px" /> </div>
															<div class="box-content">
																<div class="content-text">
																	<h2>

                                                                    </h2>
																	<div class="ts-banner-button"> <a class="button"
																			href="/about-us"
																			target="_blank" rel="nofollow">
																			<span>More</span> </a> </div>
																</div>
															</div>
														</div>
													</div>
												</div>
											</div>
										</div>
									</div>
								</div>
                                <!-- Reviews-->
                                @php
                                use App\Models\Review;
                                $reviews = Review::with('user')
                                ->where('approved', true)
                                ->latest()
                                ->take(5)
                                ->get();

                                // $reviewCount = $reviews->count();

                                // Dynamically decide how many columns to show
                                // $columns = $reviewCount >= 3 ? 3 : $reviewCount; // If 2 reviews => 2 columns
                                @endphp
                                <div class="elementor-element elementor-element-b9620ca e-flex e-con-boxed e-con e-parent" data-id="b9620ca" data-element_type="container" style="background-color: #0D0D0D; padding: 50px 0;">
                                    <div class="e-con-inner">
                                        <div class="elementor-element elementor-element-335b4ac elementor-widget elementor-widget-heading" data-id="335b4ac" data-element_type="widget" data-widget_type="heading.default">
                                            <div class="elementor-widget-container">
                                                <h3 class="elementor-heading-title elementor-size-default" style="color:white;">OUR CUSTOMER REVIEWS</h3>
                                            </div>
                                        </div>
                                        <div class="elementor-element elementor-element-8598c21 elementor-widget__width-inherit elementor-widget elementor-widget-ts-testimonial" data-id="8598c21" data-element_type="widget" data-widget_type="ts-testimonial.default">
                                            <div class="elementor-widget-container">
                                                <div class="ts-testimonial-wrapper ts-shortcode columns-3 ts-slider" style="--ts-columns: 3" data-columns="3" data-nav="" data-dots="" data-autoplay="1" data-loop="0">
                                                <div class="items swiper">
                                                        <div class="swiper-wrapper" aria-live="off">

                                                            @forelse($reviews as $review)
                                                            <div class="item swiper-slide"
                                                            data-swiper-slide-index="{{ $loop->index }}"
                                                            role="group"
                                                            aria-label="{{ $loop->iteration }} / {{ $loop->count }}"
                                                            style="width: 377px;">
                                                                <blockquote>
                                                                    <div class="quote-wrapper">
                                                                        <div class="rating" title="Rated {{ $review->rating }} out of 5">
                                                                            <span style="width: {{ $review->rating * 20 }}%">
                                                                                Rated {{ $review->rating }} out of 5
                                                                            </span>
                                                                        </div>

                                                                        <div class="content" style="color:white;">
                                                                            {!!
                                                                            \Illuminate\Support\Str::limit(e($review->review),
                                                                            400) !!}
                                                                        </div>
                                                                    </div>

                                                                    <div class="author-meta">
                                                                        <span class="author">
                                                                            @if($review->user && $review->user->name)
                                                                            <a href="#" target="_blank">{{
                                                                                $review->user->name }}</a>
                                                                            @else
                                                                            Anonymous
                                                                            @endif
                                                                        </span>
                                                                        <span class="dash"> - </span>
                                                                    </div>
                                                                </blockquote>
                                                            </div>
                                                            @empty
                                                            <div class="item swiper-slide" role="group" aria-label="1 / 1" style="width: 377px;">
                                                                <blockquote>
                                                                    <div class="quote-wrapper">
                                                                        <div class="rating" title="Rated 5 out of 5">
                                                                            <span style="width: 100%">Rated 5 out of
                                                                                5</span>
                                                                        </div>
                                                                        <div class="content">
                                                                            We don't have reviews yet — be the first to
                                                                            leave one!
                                                                        </div>
                                                                    </div>
                                                                    <div class="author-meta">
                                                                        <span class="author">
                                                                            <a href="#" target="_blank">Admin</a>
                                                                        </span>
                                                                        <span class="dash"> - </span>
                                                                    </div>
                                                                </blockquote>
                                                            </div>
                                                            @endforelse

                                                        </div>
                                                        <span class="swiper-notification" aria-live="assertive" aria-atomic="true"></span>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <!-- divider-->
								<div class="elementor-element elementor-element-5710ce9 e-flex e-con-boxed e-con e-parent"
									data-id="5710ce9" data-element_type="container">
									<div class="e-con-inner">
										<div class="elementor-element elementor-element-623a987 e-con-full e-flex e-con e-child"
											data-id="623a987" data-element_type="container">
											<div class="elementor-element elementor-element-3d6fa17 elementor-widget-divider--view-line elementor-widget elementor-widget-divider"
												data-id="3d6fa17" data-element_type="widget"
												data-widget_type="divider.default">
												<div class="elementor-widget-container">
													<div class="elementor-divider">
                                                        <span class="elementor-divider-separator">
                                                        </span>
                                                    </div>
												</div>
											</div>
											<div class="elementor-element elementor-element-888cb5a elementor-widget__width-initial elementor-widget elementor-widget-heading"
												data-id="888cb5a" data-element_type="widget"
												data-widget_type="heading.default">
												<div class="elementor-widget-container">
													<h3 class="elementor-heading-title elementor-size-default">WHY OUR
														DESIGNS ARE SOMETHING MORE?</h3>
												</div>
											</div>
											<div class="elementor-element elementor-element-dc5f16d e-con-full e-flex e-con e-child"
												data-id="dc5f16d" data-element_type="container">
												<div class="elementor-element elementor-element-05c5d8a e-con-full e-flex e-con e-child"
													data-id="05c5d8a" data-element_type="container">
													<div class="elementor-element elementor-element-602bafd elementor-view-default elementor-invisible elementor-widget elementor-widget-icon"
														data-id="602bafd" data-element_type="widget"
														data-settings="{&quot;_animation&quot;:&quot;rotateIn&quot;,&quot;_animation_delay&quot;:100}"
														data-widget_type="icon.default">
														<div class="elementor-widget-container">
                                                            <div class="elementor-icon-wrapper">
                                                            <div class="elementor-icon">
                                                                <i aria-hidden="true"
                                                                    class="icomoon-icon icon-award"></i> </div>
                                                        </div>
														</div>
													</div>
													<div class="elementor-element elementor-element-2070c52 elementor-widget__width-initial elementor-widget elementor-widget-heading"
														data-id="2070c52" data-element_type="widget"
														data-widget_type="heading.default">
														<div class="elementor-widget-container">
															<h6 class="elementor-heading-title elementor-size-default">
                                                                QUALITY CERTIFICATE
                                                            </h6>
                                                            <img loading="lazy"
                                                        style="width: 100px;height:auto;"
                                                        src="{{ asset('assets/images/certificate.png') }}"
                                                        alt="image" />

														</div>
													</div>
													{{-- <div class="elementor-element elementor-element-4d4f381 elementor-widget__width-initial elementor-widget elementor-widget-text-editor"
														data-id="4d4f381" data-element_type="widget"
														data-widget_type="text-editor.default">
														<div class="elementor-widget-container">
															<p>Every piece is meticulously handcrafted by skilled
																artisans.</p>
														</div>
													</div> --}}

												</div>
												<div class="elementor-element elementor-element-bbe9164 e-con-full e-flex e-con e-child"
													data-id="bbe9164" data-element_type="container">
													<div class="elementor-element elementor-element-571f8af elementor-view-default elementor-invisible elementor-widget elementor-widget-icon"
														data-id="571f8af" data-element_type="widget"
														data-settings="{&quot;_animation&quot;:&quot;rotateIn&quot;,&quot;_animation_delay&quot;:200}"
														data-widget_type="icon.default">
														<div class="elementor-widget-container">
															<div class="elementor-icon-wrapper">
																<div class="elementor-icon"> <i aria-hidden="true"
																		class="icomoon-icon icon-furniture-hand-holding-seedling"></i>
																</div>
															</div>
														</div>
													</div>
													<div class="elementor-element elementor-element-17c575f elementor-widget__width-initial elementor-widget elementor-widget-heading"
														data-id="17c575f" data-element_type="widget"
														data-widget_type="heading.default">
														<div class="elementor-widget-container">
															<h6 class="elementor-heading-title elementor-size-default">
																SUSTAINABILITY AT HEART</h6>
														</div>
													</div>
													<div class="elementor-element elementor-element-ab7ef9d elementor-widget__width-initial elementor-widget elementor-widget-text-editor"
														data-id="ab7ef9d" data-element_type="widget"
														data-widget_type="text-editor.default">
														<div class="elementor-widget-container">
															<p>We prioritize eco-friendly materials and practices in our
																creations.</p>
														</div>
													</div>
												</div>
												<div class="elementor-element elementor-element-60145b7 e-con-full e-flex e-con e-child"
													data-id="60145b7" data-element_type="container">
													<div class="elementor-element elementor-element-9823e5a elementor-view-default elementor-invisible elementor-widget elementor-widget-icon"
														data-id="9823e5a" data-element_type="widget"
														data-settings="{&quot;_animation&quot;:&quot;rotateIn&quot;,&quot;_animation_delay&quot;:300}"
														data-widget_type="icon.default">
														<div class="elementor-widget-container">
															<div class="elementor-icon-wrapper">
																<div class="elementor-icon"> <i aria-hidden="true"
																		class="icomoon-icon icon-furniture-heart-hand-gesture"></i>
																</div>
															</div>
														</div>
													</div>
													<div class="elementor-element elementor-element-64a9713 elementor-widget__width-initial elementor-widget elementor-widget-heading"
														data-id="64a9713" data-element_type="widget"
														data-widget_type="heading.default">
														<div class="elementor-widget-container">
															<h6 class="elementor-heading-title elementor-size-default">
																CUSTOMIZATION FOR PERSONAL TOUCH</h6>
														</div>
													</div>
													<div class="elementor-element elementor-element-551cc75 elementor-widget__width-initial elementor-widget elementor-widget-text-editor"
														data-id="551cc75" data-element_type="widget"
														data-widget_type="text-editor.default">
														<div class="elementor-widget-container">
															<p>Tailor your furniture to fit your space and style
																perfectly.</p>
														</div>
													</div>
												</div>
												<div class="elementor-element elementor-element-24e9e86 e-con-full e-flex e-con e-child"
													data-id="24e9e86" data-element_type="container">
													<div class="elementor-element elementor-element-97da6a9 elementor-view-default elementor-invisible elementor-widget elementor-widget-icon"
														data-id="97da6a9" data-element_type="widget"
														data-settings="{&quot;_animation&quot;:&quot;rotateIn&quot;,&quot;_animation_delay&quot;:400}"
														data-widget_type="icon.default">
														<div class="elementor-widget-container">
															<div class="elementor-icon-wrapper">
																<div class="elementor-icon"> <i aria-hidden="true"
																		class="icomoon-icon icon-furniture-couch"></i>
																</div>
															</div>
														</div>
													</div>
													<div class="elementor-element elementor-element-f7a7828 elementor-widget__width-initial elementor-widget elementor-widget-heading"
														data-id="f7a7828" data-element_type="widget"
														data-widget_type="heading.default">
														<div class="elementor-widget-container">
															<h6 class="elementor-heading-title elementor-size-default">
																DURABILITY AND QUALITY FOCUS</h6>
														</div>
													</div>
													<div class="elementor-element elementor-element-44d62a4 elementor-widget__width-initial elementor-widget elementor-widget-text-editor"
														data-id="44d62a4" data-element_type="widget"
														data-widget_type="text-editor.default">
														<div class="elementor-widget-container">
															<p>Built to last, using only the highest quality materials.
															</p>
														</div>
													</div>
												</div>
												<div class="elementor-element elementor-element-325ec32 e-con-full e-flex e-con e-child"
													data-id="325ec32" data-element_type="container">
													<div class="elementor-element elementor-element-70a8693 elementor-view-default elementor-invisible elementor-widget elementor-widget-icon"
														data-id="70a8693" data-element_type="widget"
														data-settings="{&quot;_animation&quot;:&quot;rotateIn&quot;,&quot;_animation_delay&quot;:500}"
														data-widget_type="icon.default">
														<div class="elementor-widget-container">
															<div class="elementor-icon-wrapper">
																<div class="elementor-icon"> <i aria-hidden="true"
																		class="icomoon-icon icon-furniture-question-message-converted"></i>
																</div>
															</div>
														</div>
													</div>
													<div class="elementor-element elementor-element-dac2ef3 elementor-widget__width-initial elementor-widget elementor-widget-heading"
														data-id="dac2ef3" data-element_type="widget"
														data-widget_type="heading.default">
														<div class="elementor-widget-container">
															<h6 class="elementor-heading-title elementor-size-default">
																CUSTOMIZATION FOR PERSONAL TOUCH</h6>
														</div>
													</div>
													<div class="elementor-element elementor-element-550ff7f elementor-widget__width-initial elementor-widget elementor-widget-text-editor"
														data-id="550ff7f" data-element_type="widget"
														data-widget_type="text-editor.default">
														<div class="elementor-widget-container">
															<p>Dedicated support to ensure a seamless shopping
																experience.</p>
														</div>
													</div>
												</div>
											</div>
										</div>
									</div>
								</div>
                                <!-- blogs-->
								<div class="elementor-element elementor-element-cf977aa e-flex e-con-boxed e-con e-parent"
									data-id="cf977aa" data-element_type="container"
									data-settings="{&quot;background_background&quot;:&quot;classic&quot;}">
									<div class="e-con-inner">
										<div class="elementor-element elementor-element-8681b1f elementor-widget__width-initial elementor-widget elementor-widget-heading"
											data-id="8681b1f" data-element_type="widget"
											data-widget_type="heading.default">
											<div class="elementor-widget-container">
												<h3 class="elementor-heading-title elementor-size-default">STORIES ABOUT
													HOW WE WORK</h3>
											</div>
										</div>
                                        <!-- blogs -->
										@php
                                        use App\Models\Post;
                                        $postsWithImages = Post::with('category')->whereNotNull('image')->limit(12)->get();
                                        @endphp
                                        <div class="elementor-element elementor-element-dc20a2e elementor-invisible elementor-widget elementor-widget-ts-blogs" data-id="dc20a2e" data-element_type="widget" data-settings="{&quot;_animation&quot;:&quot;fadeIn&quot;}" data-widget_type="ts-blogs.default">
                                            <div class="elementor-widget-container">
                                                <div class="ts-blogs-wrapper ts-shortcode ts-blogs layout-grid columns-3 ts-slider loading" style="--ts-columns: 3" data-atts="{&quot;layout&quot;:&quot;grid&quot;,&quot;columns&quot;:3,&quot;categories&quot;:&quot;&quot;,&quot;limit&quot;:3,&quot;orderby&quot;:&quot;date&quot;,&quot;order&quot;:&quot;DESC&quot;,&quot;show_title&quot;:&quot;1&quot;,&quot;show_thumbnail&quot;:&quot;1&quot;,&quot;thumbnail_size&quot;:&quot;cozycorner_blog_thumb&quot;,&quot;show_author&quot;:&quot;1&quot;,&quot;show_categories&quot;:&quot;&quot;,&quot;show_date&quot;:&quot;1&quot;,&quot;show_comment&quot;:&quot;&quot;,&quot;show_excerpt&quot;:&quot;&quot;,&quot;show_readmore&quot;:&quot;1&quot;,&quot;readmore_icon&quot;:null,&quot;excerpt_words&quot;:20,&quot;is_slider&quot;:&quot;1&quot;,&quot;show_nav&quot;:&quot;&quot;,&quot;auto_play&quot;:&quot;0&quot;,&quot;is_masonry&quot;:0,&quot;show_load_more&quot;:0}" data-nav="" data-dots="0" data-autoplay="0" data-loop="1" data-columns="3">

                                                    <div class="content-wrapper">
                                                        <div class="blogs items">

                                                            @foreach ($postsWithImages as $post)
                                                            <article class="item has-post-thumbnail ">
                                                                <div class="article-content">

                                                                    {{-- Thumbnail --}}
                                                                    <div class="thumbnail-content">
                                                                        <a class="thumbnail" href="{{ url('blog/show/'.$post->slug) }}">
                                                                            <figure>
                                                                                <img loading="lazy" decoding="async" width="580" height="340" src="{{ $post->image }}" class="attachment-cozycorner_blog_thumb size-cozycorner_blog_thumb wp-post-image" alt="{{ $post->title }}" />
                                                                            </figure>
                                                                        </a>
                                                                    </div>

                                                                    <div class="entry-content">

                                                                        {{-- Meta --}}
                                                                        <div class="entry-meta-top">
                                                                            <span class="date-time">{{ $post->created_at->format('F Y') }}</span>

                                                                            <span class="vcard author">
                                                                                <a href="#" rel="author">{{ $post->author_name ?? 'Admin' }}</a>
                                                                            </span>
                                                                        </div>

                                                                        {{-- Title --}}
                                                                        <header>
                                                                            <h4 class="heading-title entry-title">
                                                                                <a class="post-title" href="{{ url('blog/show/'.$post->slug) }}">
                                                                                    {{ $post->title }}
                                                                                </a>
                                                                            </h4>
                                                                        </header>

                                                                        {{-- Read More --}}
                                                                        <div class="readmore">
                                                                            <a class="button button-readmore" href="{{ url('blog/show/'.$post->slug) }}">
                                                                                <span>Read more</span>
                                                                                <i class="icon-next"></i>
                                                                            </a>
                                                                        </div>

                                                                    </div>
                                                                </div>
                                                            </article>
                                                            @endforeach

                                                        </div>
                                                    </div>

                                                </div>
                                            </div>
                                        </div>

                                        <!--divider-->
										<div class="elementor-element elementor-element-9f689cf elementor-widget-divider--view-line elementor-widget elementor-widget-divider"
											data-id="9f689cf" data-element_type="widget"
											data-widget_type="divider.default">
											<div class="elementor-widget-container">
												<div class="elementor-divider"> <span
														class="elementor-divider-separator"> </span> </div>
											</div>
										</div>
                                        <!--follow on instagram -->
										<div class="elementor-element elementor-element-b8f2ee0 underline elementor-widget elementor-widget-heading"
											data-id="b8f2ee0" data-element_type="widget"
											data-widget_type="heading.default">
											<div class="elementor-widget-container">
												<h3 class="elementor-heading-title elementor-size-default">FOLLOW US ON
													INSTAGRAM
                                                    <a href="https://www.instagram.com/flexicore_/" target="_blank">@flexicore</a></h3>
											</div>
										</div>
                                        <!--instagram photos-->
										<div class="elementor-element elementor-element-422bd98 elementor-invisible elementor-widget elementor-widget-wp-widget-ts_instagram"
											data-id="422bd98" data-element_type="widget"
											data-settings="{&quot;_animation&quot;:&quot;fadeIn&quot;}"
											data-widget_type="wp-widget-ts_instagram.default">
											<div class="elementor-widget-container">
												<div class="ts-instagram-wrapper items columns-7 ts-slider loading"
													data-nav="0" data-autoplay="0" data-columns="7">
													<div class="item">
                                                         <a	href="https://www.instagram.com/flexicore_/"
															target="_blank">
                                                            <img decoding="async" class="ts-lazy-load"
																loading="lazy"
                                                                src="{{ asset('assets/images/instagram/9.jpg') }}"
                                                                data-src="{{ asset('assets/images/instagram/9.jpg') }}"
                                                                alt="Instagram Image"
                                                                title="Instagram Image"
                                                                />
                                                        </a>
													</div>
                                                    <div class="item">
                                                         <a	href="https://www.instagram.com/flexicore_/"
															target="_blank">
                                                            <img decoding="async" class="ts-lazy-load"
																loading="lazy"
                                                                src="{{ asset('assets/images/instagram/2.jpg') }}"
                                                                data-src="{{ asset('assets/images/instagram/2.jpg') }}"
                                                                alt="Instagram Image"
                                                                title="Instagram Image"
                                                                />
                                                        </a>
													</div>
                                                    <div class="item">
                                                         <a	href="https://www.instagram.com/flexicore_/"
															target="_blank">
                                                            <img decoding="async" class="ts-lazy-load"
																loading="lazy"
                                                                src="{{ asset('assets/images/instagram/3.jpg') }}"
                                                                data-src="{{ asset('assets/images/instagram/3.jpg') }}"
                                                                alt="Instagram Image"
                                                                title="Instagram Image"
                                                                />
                                                        </a>
													</div>
                                                    <div class="item">
                                                         <a	href="https://www.instagram.com/flexicore_/"
															target="_blank">
                                                            <img decoding="async" class="ts-lazy-load"
																loading="lazy"
                                                                src="{{ asset('assets/images/instagram/4.jpg') }}"
                                                                data-src="{{ asset('assets/images/instagram/4.jpg') }}"
                                                                alt="Instagram Image"
                                                                title="Instagram Image"
                                                                />
                                                        </a>
													</div>
                                                    <div class="item">
                                                         <a	href="https://www.instagram.com/flexicore_/"
															target="_blank">
                                                            <img decoding="async" class="ts-lazy-load"
																loading="lazy"
                                                                src="{{ asset('assets/images/instagram/5.jpg') }}"
                                                                data-src="{{ asset('assets/images/instagram/5.jpg') }}"
                                                                alt="Instagram Image"
                                                                title="Instagram Image"
                                                                />
                                                        </a>
													</div>
                                                    <div class="item">
                                                         <a	href="https://www.instagram.com/flexicore_/"
															target="_blank">
                                                            <img decoding="async" class="ts-lazy-load"
																loading="lazy"
                                                                src="{{ asset('assets/images/instagram/6.jpg') }}"
                                                                data-src="{{ asset('assets/images/instagram/6.jpg') }}"
                                                                alt="Instagram Image"
                                                                title="Instagram Image"
                                                                />
                                                        </a>
													</div>
                                                    <div class="item">
                                                         <a	href="https://www.instagram.com/flexicore_/"
															target="_blank">
                                                            <img decoding="async" class="ts-lazy-load"
																loading="lazy"
                                                                src="{{ asset('assets/images/instagram/7.jpg') }}"
                                                                data-src="{{ asset('assets/images/instagram/7.jpg') }}"
                                                                alt="Instagram Image"
                                                                title="Instagram Image"
                                                                />
                                                        </a>
													</div>
                                                    <div class="item">
                                                         <a	href="https://www.instagram.com/flexicore_/"
															target="_blank">
                                                            <img decoding="async" class="ts-lazy-load"
																loading="lazy"
                                                                src="{{ asset('assets/images/instagram/8.jpg') }}"
                                                                data-src="{{ asset('assets/images/instagram/8.jpg') }}"
                                                                alt="Instagram Image"
                                                                title="Instagram Image"
                                                                />
                                                        </a>
													</div>
                                                    <div class="item">
                                                         <a	href="https://www.instagram.com/flexicore_/"
															target="_blank">
                                                            <img decoding="async" class="ts-lazy-load"
																loading="lazy"
                                                                src="{{ asset('assets/images/instagram/1.jpg') }}"
                                                                data-src="{{ asset('assets/images/instagram/1.jpg') }}"
                                                                alt="Instagram Image"
                                                                title="Instagram Image"
                                                                />
                                                        </a>
													</div>
												</div>
											</div>
										</div>
									</div>
								</div>
							</div>
						</article>
					</div>
				</div> <!-- Right Sidebar -->
			</div>
		</div><!-- #main .wrapper -->

        {{-- slider - dont remove this script --}}
	    <script>
	        SR7.JSON['SR7_82_1'] = {
	            "settings": {
	                "migrated": "sr6"
	                , "uSize": [false, true, true, true, true]
	                , "title": "Home"
	                , "alias": "home"
	                , "type": "standard"
	                , "fonts": {
	                    "RevIcon": true
	                    , "'Cormorant+Garamond'": {
	                        "name": "'Cormorant Garamond'"
	                        , "normal": {
	                            "500": true
	                            , "600": true
	                        }
	                        , "subset": {
	                            "latin": true
	                        }
	                        , "italic": {
	                            "300": true
	                        }
	                    }
	                }
	                , "vPort": ["-100px", "-100px", "-100px", "-100px", "-100px"]
	                , "size": {
	                    "fullHeight": true
	                    , "contentFH": true
	                    , "width": [1620, 1620, 1200, 778, 420]
	                    , "height": [1200, 1200, 768, 700, 600]
	                    , "cachedHeight": [1200, 1200, 768, 700, 600]
	                    , "minHeight": ["0px", "0px", "0px", "0px", "0px"]
	                    , "maxWidth": 0
	                }
	                , "default": {
	                    "len": "9000ms"
	                }
	                , "codes": {
	                    "css": "@media only screen and (max-width: 1200px) {\n \t.ts_arrow {display: none !important;}\n}"
	                }
	                , "carousel": {
	                    "type": "h"
	                    , "align": "center"
	                    , "maxV": 3
	                    , "justify": false
	                    , "scale": false
	                    , "minS": 50
	                    , "vScale": false
	                    , "oScale": false
	                    , "space": 0
	                    , "rotation": false
	                    , "maxR": 0
	                    , "varR": false
	                    , "opacity": true
	                    , "maxO": 100
	                    , "varO": false
	                    , "spin": "off"
	                    , "spinA": 0
	                    , "snap": true
	                    , "infinity": false
	                    , "skewX": 0
	                    , "skewY": 0
	                    , "ease": "power3.inOut"
	                    , "dur": 800
	                    , "overshoot": false
	                    , "stretch": false
	                    , "showAllLayers": "false"
	                    , "jMWidth": false
	                    , "bR": 0
	                    , "pNV": "50px"
	                    , "pT": 0
	                    , "pB": 0
	                }
	                , "pLoader": {
	                    "type": "7"
	                }
	                , "shdw": "0"
	                , "bg": {
	                    "color": {
	                        "type": "solid"
	                        , "orig": "#1c1914"
	                        , "string": "rgba(28, 25, 20, 1)"
	                    }
	                }
	                , "mod": {
	                    "t": "mouse"
	                }
	                , "nav": {
	                    "m": {
	                        "cd": 1000
	                    }
	                    , "s": {
	                        "use": true
	                        , "desk": true
	                    }
	                    , "p": {
	                        "w": 50
	                        , "h": 100
	                    }
	                    , "arrows": {
	                        "set": true
	                        , "def": {
	                            "width": {
	                                "title": "Width"
	                                , "type": "custom"
	                                , "data": "50"
	                            }
	                            , "height": {
	                                "title": "Height"
	                                , "type": "custom"
	                                , "data": "50"
	                            }
	                            , "arrow-size": {
	                                "title": "Arrow-Size"
	                                , "type": "custom"
	                                , "data": "15"
	                            }
	                            , "left-icon": {
	                                "title": "Left-Icon"
	                                , "type": "icon"
	                                , "data": "\\e912"
	                            }
	                            , "right-icon": {
	                                "title": "Right-Icon"
	                                , "type": "icon"
	                                , "data": "\\e914"
	                            }
	                            , "arrow-color": {
	                                "type": "color"
	                                , "title": "Arrow Color"
	                                , "data": "#ffffff"
	                            }
	                            , "arrow-color-hover": {
	                                "type": "color"
	                                , "title": "Arrow Color Hover"
	                                , "data": "#169c5c"
	                            }
	                            , "border-radius": {
	                                "type": "custom"
	                                , "title": "Border Radius"
	                                , "data": "50px"
	                            }
	                            , "arrow-bg": {
	                                "type": "color"
	                                , "title": "Arrow Background"
	                                , "data": "transparent"
	                            }
	                            , "arrow-bg-hover": {
	                                "type": "color"
	                                , "title": "Arrow Background Hover"
	                                , "data": "transparent"
	                            }
	                            , "arrow-border-color": {
	                                "type": "color"
	                                , "title": "Arrow Border Color"
	                                , "data": "#ffffff"
	                            }
	                            , "arrow-border-color-hover": {
	                                "type": "color"
	                                , "title": "Arrow Border Color Hover"
	                                , "data": "#ffffff"
	                            }
	                        }
	                        , "cst": {
	                            "left-icon": "\\e912"
	                            , "left-icon-def": false
	                            , "right-icon": "\\e914"
	                            , "right-icon-def": false
	                            , "arrow-size": "15"
	                            , "arrow-size-def": false
	                            , "arrow-color": "#ffffff"
	                            , "arrow-color-def": false
	                            , "width": "50"
	                            , "width-def": false
	                            , "height": "50"
	                            , "height-def": false
	                            , "arrow-color-hover": "#c6a37b"
	                            , "arrow-color-hover-def": true
	                            , "border-radius": "0"
	                            , "border-radius-def": true
	                            , "arrow-bg": "transparent"
	                            , "arrow-bg-def": false
	                            , "arrow-bg-hover": "transparent"
	                            , "arrow-bg-hover-def": false
	                            , "arrow-border-color": "#ffffff"
	                            , "arrow-border-color-def": false
	                            , "arrow-border-color-hover": "#ffffff"
	                            , "arrow-border-color-hover-def": false
	                        }
	                        , "key": "ts_arrow"
	                        , "t": "7"
	                        , "m": "hslide"
	                        , "css": ".ts_arrow.sr7-arrows {\n\tcursor:pointer;\n\twidth:##width##px;\n\theight:##height##px;\n\tposition:absolute;\n\tdisplay:block;\n\tz-index:1000;\n \tborder: 1px solid ##arrow-border-color##;\n \ttransition:all 0.3s;\n \tborder-radius: ##border-radius##;\n \tbackground: ##arrow-bg##;\n}\n.ts_arrow.sr7-arrows:before {\n\tfont-family: 'icomoon';\n\tfont-size:##arrow-size##px;\n\tcolor:##arrow-color##;\n\tdisplay:block;\n\tline-height: ##height##px;\n\ttext-align: center;\n transition:all 0.3s;\n}\n.ts_arrow.sr7-arrows.sr7-leftarrow:before {\n\tcontent: '##left-icon##';\n}\n.ts_arrow.sr7-arrows.sr7-rightarrow:before {\n\tcontent: '##right-icon##';\n}\n.ts_arrow.sr7-arrows:hover {\n background: ##arrow-bg-hover##;\n\tborder-color: ##arrow-color-hover##;\n}\n.ts_arrow.sr7-arrows:hover:before {\n\tcolor:##arrow-color-hover##;\n}"
	                        , "html": ""
	                        , "ps": ""
	                        , "on": true
	                        , "s": 1000
	                        , "dIn": ["#a", 1000, "#a", "#a", "#a"]
	                        , "dOut": ["#a", 200, "#a", "#a", 1200]
	                        , "show": [true, true, true, false, false]
	                        , "l": {
	                            "a": "slider"
	                            , "anim": "fade"
	                            , "x": ["#a", "20px", "#a", "#a", "#a"]
	                            , "y": ["#a", "15px", "#a", "#a", "#a"]
	                            , "v": ["#a", "center", "#a", "#a", "#a"]
	                            , "h": ["#a", "left", "#a", "#a", "#a"]
	                        }
	                        , "r": {
	                            "a": "slider"
	                            , "anim": "fade"
	                            , "x": ["#a", "20px", "#a", "#a", "#a"]
	                            , "y": ["#a", "15px", "#a", "#a", "#a"]
	                            , "v": ["#a", "center", "#a", "#a", "#a"]
	                            , "h": ["#a", "right", "#a", "#a", "#a"]
	                        }
	                    }
	                    , "bullets": {
	                        "set": true
	                        , "def": {
	                            "bullet-size": {
	                                "title": "Size"
	                                , "type": "custom"
	                                , "data": "14"
	                            }
	                            , "bullet-bg-color": {
	                                "title": "Bullet-Background"
	                                , "type": "color"
	                                , "data": "transparent"
	                            }
	                            , "hover-bullet-bg-color": {
	                                "title": "Hover-BG"
	                                , "type": "color"
	                                , "data": "#ffffff"
	                            }
	                            , "bullet-border-color": {
	                                "type": "color"
	                                , "title": "Border-Color"
	                                , "data": "#ffffff"
	                            }
	                            , "bullet-border-color-hover": {
	                                "type": "color"
	                                , "title": "Border-Hover"
	                                , "data": "#ffffff"
	                            }
	                        }
	                        , "cst": {
	                            "bullet-size": "10"
	                            , "bullet-size-def": true
	                            , "bullet-bg-color": "transparent"
	                            , "bullet-bg-color-def": false
	                            , "hover-bullet-bg-color": "#ffffff"
	                            , "hover-bullet-bg-color-def": false
	                            , "bullet-border-color": "#ffffff"
	                            , "bullet-border-color-def": false
	                            , "bullet-border-color-hover": "#ffffff"
	                            , "bullet-border-color-hover-def": false
	                        }
	                        , "key": "merto_bullets"
	                        , "t": "8"
	                        , "css": ".merto_bullets.sr7-bullets:before,\n.merto_bullets.sr7-bullets:before {\n\tcontent:' ';\n\tposition:absolute;\n\twidth:100%;\n\theight:100%;\n\tbackground:transparent;\n\tpadding:10px;\n\tmargin-left:-10px;margin-top:-10px;\n\tbox-sizing:content-box;\n}\n.merto_bullets .sr7-bullet,\n.merto_bullets .sr7-bullet {\n\twidth:##bullet-size##px;\n\theight:##bullet-size##px;\n\tposition:absolute;\n\tbackground:##bullet-bg-color##;\n \tborder: 1px solid ##bullet-border-color##;\n\tborder-radius:50%;\n\tcursor: pointer;\n}\n.merto_bullets .sr7-bullet.sr7-touchhover,\n.merto_bullets .sr7-bullet.selected,\n.merto_bullets .sr7-bullet.sr7-touchhover,\n.merto_bullets .sr7-bullet.selected {\n\tbackground:##hover-bullet-bg-color##;\n \tborder-color: ##bullet-border-color-hover##;\n}"
	                        , "html": ""
	                        , "on": true
	                        , "d": ["#a", "horizontal", "#a", "#a", "#a"]
	                        , "ps": ""
	                        , "s": 1000
	                        , "dIn": ["#a", 1000, "#a", "#a", "#a"]
	                        , "dOut": ["#a", 200, "#a", "#a", 1200]
	                        , "show": [true, true, true, true, true]
	                        , "g": 10
	                        , "a": "slider"
	                        , "anim": "fade"
	                        , "x": ["#a", 0, "#a", "#a", "#a"]
	                        , "y": ["#a", "20px", "#a", "#a", "#a"]
	                        , "v": ["#a", "bottom", "#a", "#a", "#a"]
	                        , "h": ["#a", "center", "#a", "#a", "#a"]
	                    }
	                }
	                , "thumb": "https:\/\/demo.theme-sky.com\/cozycorner-serif\/wp-content\/uploads\/2025\/03\/slide1-demo4.jpg"
	                , "aU": []
	                , "imgs": [{
	                    "lib_id": 10861
	                    , "lib": "medialibrary"
	                    , "src": "https:\/\/demo.theme-sky.com\/cozycorner-serif\/wp-content\/uploads\/2025\/03\/slide1-demo4.jpg"
	                }, {
	                    "lib_id": 10740
	                    , "lib": "medialibrary"
	                    , "src": "https:\/\/demo.theme-sky.com\/cozycorner-serif\/wp-content\/uploads\/2025\/03\/slide2-demo4.jpg"
	                }, {
	                    "lib_id": 10741
	                    , "lib": "medialibrary"
	                    , "src": "https:\/\/demo.theme-sky.com\/cozycorner-serif\/wp-content\/uploads\/2025\/03\/slide3-demo4.jpg"
	                }]
	                , "hasYT": false
	                , "version": "6.7.33"
	                , "general": {
	                    "lazyLoad": "smart"
	                    , "slideshow": {
	                        "globalViewPort": "true"
	                        , "globalViewDist": "-200px"
	                    }
	                }
	            }
	            , "slides": {
	                "110": {
	                    "id": 110
	                    , "slide": {
	                        "addOns": []
	                        , "id": 110
	                        , "version": "6.7.28"
	                        , "actions": [{
	                            "a": "link"
	                            , "evt": "click"
	                            , "http": "keep"
	                            , "flw": "follow"
	                            , "ltype": "a"
	                            , "link": "/about-us"
	                            , "src": [7]
	                        }]
	                        , "title": "PERFECT DESIGN FOR YOUR HOME"
	                        , "parentId": null
	                        , "language": "default"
	                        , "order": 1
	                        , "thumb": {
	                            "src": "{{ asset('assets/images/s1.jpg') }}"
	                            , "srcId": ""
	                            , "admin": ""
	                            , "adminId": ""
	                            , "dimension": "slider"
	                            , "default": {
	                                "image": {
	                                    "src": "{{ asset('assets/images/s1.jpg') }}"
	                                    , "repeat": ""
	                                    , "size": "cover"
	                                    , "pos": {
	                                        "x": "50%"
	                                        , "y": "50%"
	                                    }
	                                }
	                            }
	                        }
	                        , "acc": {
	                            "label": "unset"
	                            , "hidden": "true"
	                            , "live": "auto"
	                            , "role": "presentation"
	                            , "roledep": "slide"
	                        }
	                        , "description": ""
	                        , "attr": {
	                            "class": ""
	                            , "data": ""
	                            , "id": ""
	                            , "a": ""
	                            , "aO": "ml"
	                            , "t": ""
	                            , "tO": ""
	                            , "deepLink": ""
	                            , "attr": ""
	                        }
	                        , "publish": {
	                            "from": ""
	                            , "to": ""
	                            , "state": "published"
	                            , "sch": true
	                        }
	                        , "slideshow": {
	                            "stop": false
	                            , "len": "default"
	                            , "hal": 0
	                            , "hom": false
	                            , "hfn": false
	                        }
	                        , "loop": {
	                            "u": false
	                            , "r": -1
	                            , "s": 0
	                            , "e": 99999
	                        }
	                    }
	                    , "layers": {
	                        "0": {
	                            "rTo": "slide"
	                            , "fluid": {
	                                "tx": true
	                                , "tr": true
	                            }
	                            , "id": 0
	                            , "alias": "Group-content"
	                            , "subtype": "group"
	                            , "runtime": {
	                                "locked": false
	                                , "hidden": false
	                            }
	                            , "size": {
	                                "w": ["1300px", "1300px", "650px", "600px", "#a"]
	                                , "h": ["460px", "460px", "310px", "250px", "210px"]
	                                , "minW": ["none", "none", "none", "none", "none"]
	                                , "minH": ["none", "none", "none", "none", "none"]
	                            }
	                            , "pos": {
	                                "x": ["#a", 0, 0, 0, 0]
	                                , "y": ["50px", "50px", "50px", "50px", 0]
	                                , "h": ["center", "center", "center", "center", "center"]
	                                , "v": ["middle", "middle", "middle", "middle", "middle"]
	                                , "pos": "absolute"
	                                , "float": ["none", "none", "none", "none", "none"]
	                                , "clear": ["none", "none", "none", "none", "none"]
	                            }
	                            , "zIndex": 7
	                            , "order": 7
	                            , "display": ["block", "block", "block", "block", "block"]
	                            , "vA": "top"
	                            , "bg": {
	                                "color": {
	                                    "orig": "transparent"
	                                    , "type": "solid"
	                                    , "string": "transparent"
	                                }
	                            }
	                            , "attr": {
	                                "aO": "ml"
	                                , "tO": "ml"
	                            }
	                            , "acc": {
	                                "role": ""
	                            }
	                            , "tl": {
	                                "in": {
	                                    "content": {
	                                        "pers": "600px"
	                                        , "orig": {
	                                            "x": "50%"
	                                            , "y": "50%"
	                                            , "z": "0"
	                                        }
	                                        , "all": [{
	                                            "t": 0
	                                            , "d": 0
	                                            , "f": 0
	                                            , "e": "power3.inOut"
	                                            , "pE": "d"
	                                            , "x": [0, 0, 0, 0, 0]
	                                            , "y": [0, 0, 0, 0, 0]
	                                            , "o": 1
	                                            , "xRe": 0
	                                            , "yRe": 0
	                                            , "off": 0
	                                        }, {
	                                            "t": 0
	                                            , "d": 300
	                                            , "f": 300
	                                            , "e": "power3.inOut"
	                                            , "pE": "d"
	                                            , "x": [0, 0, 0, 0, 0]
	                                            , "y": [0, 0, 0, 0, 0]
	                                            , "o": 1
	                                            , "xRe": 0
	                                            , "yRe": 0
	                                            , "off": 0
	                                        }]
	                                    }
	                                }
	                                , "out": {
	                                    "content": {
	                                        "pers": "600px"
	                                        , "orig": {
	                                            "x": "50%"
	                                            , "y": "50%"
	                                            , "z": "0"
	                                        }
	                                        , "all": [{
	                                            "t": 0
	                                            , "d": 1000
	                                            , "f": 1000
	                                            , "e": "power2.in"
	                                            , "pE": "n"
	                                            , "x": ["inherit", "inherit", "inherit", "inherit", "inherit"]
	                                            , "y": ["inherit", "inherit", "inherit", "inherit", "inherit"]
	                                            , "o": 0
	                                            , "xRe": 0
	                                            , "yRe": 0
	                                            , "off": 0
	                                        }]
	                                    }
	                                }
	                            }
	                            , "p": {
	                                "t": [0, 0, "#a", "#a", "#a"]
	                                , "b": [0, 0, "#a", "#a", "#a"]
	                                , "l": [0, 0, "#a", "#a", "#a"]
	                                , "r": [0, 0, "#a", "#a", "#a"]
	                            }
	                            , "m": {
	                                "t": [0, 0, "#a", "#a", "#a"]
	                                , "b": [0, 0, "#a", "#a", "#a"]
	                                , "l": [0, 0, "#a", "#a", "#a"]
	                                , "r": [0, 0, "#a", "#a", "#a"]
	                            }
	                            , "lh": ["#a", 25, "#a", "#a", "#a"]
	                            , "type": "container"
	                            , "content": {
	                                "text": ""
	                            }
	                            , "toggle": {
	                                "text": ""
	                            }
	                        }
	                        , "1": {
	                            "rTo": "group"
	                            , "fluid": {
	                                "tx": true
	                                , "tr": true
	                            }
	                            , "id": 1
	                            , "alias": "Heading"
	                            , "content": {
	                                "text": "EXPRESS\nYOUR STYLE"
	                            }
	                            , "runtime": {
	                                "locked": false
	                                , "hidden": false
	                            }
	                            , "size": {
	                                "w": ["#a", "auto", "auto", "auto", "auto"]
	                                , "h": ["#a", "auto", "auto", "auto", "auto"]
	                                , "minW": ["none", "none", "none", "none", "none"]
	                                , "minH": ["none", "none", "none", "none", "none"]
	                            }
	                            , "pos": {
	                                "x": ["#a", 0, 0, 0, 0]
	                                , "y": ["#a", 0, 0, 0, 0]
	                                , "h": ["center", "center", "center", "center", "center"]
	                                , "pos": "absolute"
	                                , "float": ["none", "none", "none", "none", "none"]
	                                , "clear": ["none", "none", "none", "none", "none"]
	                            }
	                            , "pid": 0
	                            , "zIndex": 8
	                            , "order": 6
	                            , "display": ["block", "block", "block", "block", "block"]
	                            , "vA": "top"
	                            , "bg": {
	                                "color": {
	                                    "orig": "transparent"
	                                    , "type": "solid"
	                                    , "string": "transparent"
	                                }
	                            }
	                            , "attr": {
	                                "aO": "ml"
	                                , "tO": "ml"
	                            }
	                            , "acc": {
	                                "role": ""
	                            }
	                            , "tl": {
	                                "in": {
	                                    "content": {
	                                        "pers": "600px"
	                                        , "orig": {
	                                            "x": "50%"
	                                            , "y": "50%"
	                                            , "z": "0"
	                                        }
	                                        , "all": [{
	                                            "t": 0
	                                            , "d": 0
	                                            , "f": 0
	                                            , "e": "power3.inOut"
	                                            , "pE": "d"
	                                            , "x": [0, 0, 0, 0, 0]
	                                            , "y": [0, 0, 0, 0, 0]
	                                            , "sX": 0.90000000000000002220446049250313080847263336181640625
	                                            , "sY": 0.90000000000000002220446049250313080847263336181640625
	                                            , "o": 0
	                                            , "xRe": 0
	                                            , "yRe": 0
	                                            , "off": 1
	                                        }, {
	                                            "t": 0
	                                            , "d": 1200
	                                            , "f": 1200
	                                            , "e": "power3.inOut"
	                                            , "pE": "d"
	                                            , "x": [0, 0, 0, 0, 0]
	                                            , "y": [0, 0, 0, 0, 0]
	                                            , "sX": 1
	                                            , "sY": 1
	                                            , "o": 1
	                                            , "xRe": 0
	                                            , "yRe": 0
	                                            , "off": 1
	                                        }]
	                                    }
	                                }
	                                , "out": {
	                                    "content": {
	                                        "pers": "600px"
	                                        , "orig": {
	                                            "x": "50%"
	                                            , "y": "50%"
	                                            , "z": "0"
	                                        }
	                                        , "all": [{
	                                            "t": 0
	                                            , "d": 1000
	                                            , "f": 1000
	                                            , "e": "power3.inOut"
	                                            , "pE": "n"
	                                            , "x": ["inherit", "inherit", "inherit", "inherit", "inherit"]
	                                            , "y": ["inherit", "inherit", "inherit", "inherit", "inherit"]
	                                            , "sX": 0.90000000000000002220446049250313080847263336181640625
	                                            , "sY": 0.90000000000000002220446049250313080847263336181640625
	                                            , "o": 0
	                                            , "xRe": 0
	                                            , "yRe": 0
	                                            , "off": 1
	                                        }]
	                                    }
	                                }
	                            }
	                            , "p": {
	                                "t": [0, 0, "#a", "#a", "#a"]
	                                , "b": [0, 0, "#a", "#a", "#a"]
	                                , "l": [0, 0, "#a", "#a", "#a"]
	                                , "r": [0, 0, "#a", "#a", "#a"]
	                            }
	                            , "m": {
	                                "t": [0, 0, "#a", "#a", "#a"]
	                                , "b": [0, 0, "#a", "#a", "#a"]
	                                , "l": [0, 0, "#a", "#a", "#a"]
	                                , "r": [0, 0, "#a", "#a", "#a"]
	                            }
	                            , "tA": ["center", "center", "center", "center", "center"]
	                            , "color": ["#ffffff", "#ffffff", "#ffffff", "#ffffff", "#ffffff"]
	                            , "font": {
	                                "family": "'Cormorant Garamond'"
	                                , "size": ["130px", "130px", "70px", "60px", "40px"]
	                                , "weight": ["500", "500", "500", "500", "500"]
	                                , "ls": ["0px", "0px", "0px", "0px", "0px"]
	                            }
	                            , "lh": ["104px", "104px", "70px", "50px", "40px"]
	                            , "type": "text"
	                            , "toggle": {
	                                "text": ""
	                            }
	                        }
	                        , "3": {
	                            "rTo": "slide"
	                            , "fluid": {
	                                "tx": true
	                                , "tr": true
	                                , "sp": true
	                            }
	                            , "id": 3
	                            , "alias": "Overlay"
	                            , "runtime": {
	                                "locked": false
	                                , "hidden": false
	                            }
	                            , "size": {
	                                "w": ["#a", "100%", "#a", "#a", "#a"]
	                                , "h": ["#a", "100%", "#a", "#a", "#a"]
	                                , "minW": ["none", "none", "none", "none", "none"]
	                                , "minH": ["none", "none", "none", "none", "none"]
	                                , "sProp": true
	                            }
	                            , "pos": {
	                                "x": ["#a", 0, 0, 0, 0]
	                                , "y": ["#a", 0, 0, 0, 0]
	                                , "h": ["center", "center", "center", "center", "center"]
	                                , "v": ["middle", "middle", "middle", "middle", "middle"]
	                                , "pos": "absolute"
	                                , "float": ["none", "none", "none", "none", "none"]
	                                , "clear": ["none", "none", "none", "none", "none"]
	                            }
	                            , "zIndex": 6
	                            , "order": 6
	                            , "display": ["block", "block", "block", "block", "block"]
	                            , "vA": "top"
	                            , "bg": {
	                                "color": {
	                                    "type": "solid"
	                                    , "orig": "rgba(0, 0, 0, 0.2)"
	                                    , "string": "rgba(0, 0, 0, 0.2)"
	                                }
	                            }
	                            , "attr": {
	                                "aO": "ml"
	                                , "tO": "ml"
	                            }
	                            , "acc": {
	                                "role": ""
	                            }
	                            , "tl": {
	                                "in": {
	                                    "content": {
	                                        "pers": "600px"
	                                        , "orig": {
	                                            "x": "50%"
	                                            , "y": "50%"
	                                            , "z": "0"
	                                        }
	                                        , "all": [{
	                                            "t": 0
	                                            , "d": 0
	                                            , "f": 0
	                                            , "e": "power3.inOut"
	                                            , "pE": "d"
	                                            , "x": [0, 0, 0, 0, 0]
	                                            , "y": [0, 0, 0, 0, 0]
	                                            , "o": 0
	                                            , "xRe": 0
	                                            , "yRe": 0
	                                            , "off": 0
	                                        }, {
	                                            "t": 0
	                                            , "d": 300
	                                            , "f": 300
	                                            , "e": "power3.inOut"
	                                            , "pE": "d"
	                                            , "x": [0, 0, 0, 0, 0]
	                                            , "y": [0, 0, 0, 0, 0]
	                                            , "o": 1
	                                            , "xRe": 0
	                                            , "yRe": 0
	                                            , "off": 0
	                                        }]
	                                    }
	                                }
	                                , "out": {
	                                    "content": {
	                                        "pers": "600px"
	                                        , "orig": {
	                                            "x": "50%"
	                                            , "y": "50%"
	                                            , "z": "0"
	                                        }
	                                        , "all": [{
	                                            "t": 0
	                                            , "d": 300
	                                            , "f": 300
	                                            , "e": "power3.inOut"
	                                            , "pE": "n"
	                                            , "x": ["inherit", "inherit", "inherit", "inherit", "inherit"]
	                                            , "y": ["inherit", "inherit", "inherit", "inherit", "inherit"]
	                                            , "o": 0
	                                            , "xRe": 0
	                                            , "yRe": 0
	                                            , "off": 0
	                                        }]
	                                    }
	                                }
	                            }
	                            , "p": {
	                                "t": [0, 0, "#a", "#a", "#a"]
	                                , "b": [0, 0, "#a", "#a", "#a"]
	                                , "l": [0, 0, "#a", "#a", "#a"]
	                                , "r": [0, 0, "#a", "#a", "#a"]
	                            }
	                            , "m": {
	                                "t": [0, 0, "#a", "#a", "#a"]
	                                , "b": [0, 0, "#a", "#a", "#a"]
	                                , "l": [0, 0, "#a", "#a", "#a"]
	                                , "r": [0, 0, "#a", "#a", "#a"]
	                            }
	                            , "type": "shape"
	                        }
	                        , "4": {
	                            "rTo": "group"
	                            , "fluid": {
	                                "tx": true
	                                , "tr": true
	                                , "sp": true
	                            }
	                            , "id": 4
	                            , "alias": "Description"
	                            , "content": {
	                                "text": "Where Quality\nMeets Style"
	                            }
	                            , "runtime": {
	                                "locked": false
	                                , "hidden": false
	                            }
	                            , "size": {
	                                "w": ["100%", "100%", "#a", "#a", "#a"]
	                                , "h": ["162px", "162px", "102px", "82px", "58px"]
	                                , "minW": ["none", "none", "none", "none", "none"]
	                                , "minH": ["none", "none", "none", "none", "none"]
	                            }
	                            , "pos": {
	                                "x": ["#a", 0, 0, 0, 0]
	                                , "y": ["80px", "80px", "48px", "30px", "15px"]
	                                , "h": ["center", "center", "center", "center", "center"]
	                                , "v": ["middle", "middle", "middle", "middle", "middle"]
	                                , "pos": "absolute"
	                                , "float": ["none", "none", "none", "none", "none"]
	                                , "clear": ["none", "none", "none", "none", "none"]
	                            }
	                            , "pid": 0
	                            , "zIndex": 7
	                            , "order": 7
	                            , "display": ["block", "block", "block", "block", "block"]
	                            , "vA": "top"
	                            , "bg": {
	                                "color": {
	                                    "orig": "transparent"
	                                    , "type": "solid"
	                                    , "string": "transparent"
	                                }
	                            }
	                            , "attr": {
	                                "aO": "ml"
	                                , "tO": "ml"
	                            }
	                            , "acc": {
	                                "role": ""
	                            }
	                            , "tl": {
	                                "in": {
	                                    "chars": {
	                                        "pers": "600px"
	                                        , "orig": {
	                                            "x": "50%"
	                                            , "y": "50%"
	                                            , "z": "0"
	                                        }
	                                        , "all": [{
	                                            "t": 300
	                                            , "d": 0
	                                            , "f": 0
	                                            , "e": "power3.inOut"
	                                            , "x": ["0%", "0%", "0%", "0%", "0%"]
	                                            , "y": [0, 0, 0, 0, 0]
	                                            , "o": "0"
	                                            , "rY": "0deg"
	                                            , "rZ": "0deg"
	                                            , "dir": "start"
	                                            , "delay": 5
	                                            , "xRe": 1
	                                            , "yRe": 1
	                                            , "off": 1
	                                        }, {
	                                            "t": 300
	                                            , "d": "1000"
	                                            , "f": "1000"
	                                            , "e": "power4.inOut"
	                                            , "x": [0, 0, 0, 0, 0]
	                                            , "y": [0, 0, 0, 0, 0]
	                                            , "o": 1
	                                            , "rY": 0
	                                            , "rZ": "0deg"
	                                            , "dir": "random"
	                                            , "delay": 5
	                                            , "xRe": 1
	                                            , "yRe": 1
	                                            , "off": 1
	                                        }]
	                                    }
	                                    , "content": {
	                                        "pers": "600px"
	                                        , "orig": {
	                                            "x": "50%"
	                                            , "y": "50%"
	                                            , "z": "0"
	                                        }
	                                        , "all": [{
	                                            "t": 300
	                                            , "d": 0
	                                            , "f": 0
	                                            , "e": "power4.inOut"
	                                            , "pE": "d"
	                                            , "x": [0, 0, 0, 0, 0]
	                                            , "y": [0, 0, 0, 0, 0]
	                                            , "o": 1
	                                            , "xRe": 0
	                                            , "yRe": 0
	                                            , "off": 1
	                                        }, {
	                                            "t": 300
	                                            , "d": 2100
	                                            , "f": 2100
	                                            , "e": "power4.inOut"
	                                            , "pE": "d"
	                                            , "x": [0, 0, 0, 0, 0]
	                                            , "y": [0, 0, 0, 0, 0]
	                                            , "o": 1
	                                            , "xRe": 0
	                                            , "yRe": 0
	                                            , "off": 1
	                                        }]
	                                    }
	                                    , "mask": {
	                                        "all": [{
	                                            "t": 300
	                                            , "d": 0
	                                            , "f": 0
	                                            , "e": "power4.inOut"
	                                            , "x": [0, 0, 0, 0, 0]
	                                            , "y": [0, 0, 0, 0, 0]
	                                            , "oflow": "hidden"
	                                            , "xRe": 0
	                                            , "yRe": 0
	                                            , "off": 1
	                                        }, {
	                                            "t": 300
	                                            , "d": 2100
	                                            , "f": 2100
	                                            , "e": "power4.inOut"
	                                            , "x": [0, 0, 0, 0, 0]
	                                            , "y": [0, 0, 0, 0, 0]
	                                            , "oflow": "hidden"
	                                            , "xRe": 0
	                                            , "yRe": 0
	                                            , "off": 1
	                                        }]
	                                    }
	                                }
	                                , "out": {
	                                    "chars": {
	                                        "pers": "600px"
	                                        , "orig": {
	                                            "x": "50%"
	                                            , "y": "50%"
	                                            , "z": "0"
	                                        }
	                                        , "all": [{
	                                            "t": 0
	                                            , "d": 1000
	                                            , "f": 1000
	                                            , "e": "power4.inOut"
	                                            , "x": ["inherit", "inherit", "inherit", "inherit", "inherit"]
	                                            , "y": ["inherit", "inherit", "inherit", "inherit", "inherit"]
	                                            , "o": 1
	                                            , "dir": "start"
	                                            , "delay": 5
	                                            , "xRe": 1
	                                            , "yRe": 1
	                                            , "off": 1
	                                        }]
	                                    }
	                                    , "content": {
	                                        "pers": "600px"
	                                        , "orig": {
	                                            "x": "50%"
	                                            , "y": "50%"
	                                            , "z": "0"
	                                        }
	                                        , "all": [{
	                                            "t": 0
	                                            , "d": 1000
	                                            , "f": 1000
	                                            , "e": "power4.inOut"
	                                            , "pE": "n"
	                                            , "x": ["inherit", "inherit", "inherit", "inherit", "inherit"]
	                                            , "y": ["inherit", "inherit", "inherit", "inherit", "inherit"]
	                                            , "o": 0
	                                            , "xRe": 0
	                                            , "yRe": 0
	                                            , "off": 1
	                                        }]
	                                    }
	                                    , "mask": {
	                                        "all": [{
	                                            "t": 0
	                                            , "d": 1000
	                                            , "f": 1000
	                                            , "e": "power4.inOut"
	                                            , "oflow": "visible"
	                                            , "xRe": 0
	                                            , "yRe": 0
	                                            , "off": 1
	                                        }]
	                                    }
	                                }
	                            }
	                            , "p": {
	                                "t": [0, 0, "#a", "#a", "#a"]
	                                , "b": [0, 0, "#a", "#a", "#a"]
	                                , "l": [0, 0, "#a", "#a", "#a"]
	                                , "r": [0, 0, "#a", "#a", "#a"]
	                            }
	                            , "m": {
	                                "t": [0, 0, "#a", "#a", "#a"]
	                                , "b": [0, 0, "#a", "#a", "#a"]
	                                , "l": [0, 0, "#a", "#a", "#a"]
	                                , "r": [0, 0, "#a", "#a", "#a"]
	                            }
	                            , "tA": ["center", "center", "center", "center", "center"]
	                            , "color": ["#ffffff", "#ffffff", "#ffffff", "#ffffff", "#ffffff"]
	                            , "font": {
	                                "family": "'Cormorant Garamond'"
	                                , "style": true
	                                , "size": ["80px", "80px", "50px", "40px", "30px"]
	                                , "weight": ["300", "300", "300", "300", "300"]
	                                , "ls": [0, 0, 0, 0, 0]
	                            }
	                            , "lh": ["72px", "72px", "46px", "36px", "26px"]
	                            , "type": "text"
	                            , "toggle": {
	                                "text": ""
	                            }
	                        }
	                        , "7": {
	                            "rTo": "group"
	                            , "listen": ["click"]
	                            , "fluid": {
	                                "sp": true
	                            }
	                            , "id": 7
	                            , "alias": "Button"
	                            , "subtype": "button"
	                            , "content": {
	                                "text": "DISCOVER MORE"
	                            }
	                            , "runtime": {
	                                "locked": false
	                                , "hidden": false
	                            }
	                            , "size": {
	                                "w": ["auto", "auto", "auto", "auto", "auto"]
	                                , "h": ["auto", "auto", "auto", "auto", "auto"]
	                                , "minW": ["none", "none", "none", "none", "none"]
	                                , "minH": ["0px", "0px", "none", "none", "none"]
	                            }
	                            , "pos": {
	                                "x": ["#a", 0, 0, 0, 0]
	                                , "y": ["#a", 0, 0, 0, 0]
	                                , "h": ["center", "center", "center", "center", "center"]
	                                , "v": ["bottom", "bottom", "bottom", "bottom", "bottom"]
	                                , "pos": "absolute"
	                                , "float": ["none", "none", "none", "none", "none"]
	                                , "clear": ["none", "none", "none", "none", "none"]
	                            }
	                            , "pid": 0
	                            , "zIndex": 6
	                            , "order": 8
	                            , "display": ["block", "block", "block", "block", "block"]
	                            , "vA": "top"
	                            , "bg": {
	                                "color": {
	                                    "type": "solid"
	                                    , "orig": "rgba(255,255,255,1)"
	                                    , "string": "rgba(255, 255, 255, 1)"
	                                }
	                            }
	                            , "attr": {
	                                "aO": "ml"
	                                , "tO": "ml"
	                                , "iClass": "sr7-btn"
	                            }
	                            , "acc": {
	                                "role": "button"
	                            }
	                            , "tl": {
	                                "in": {
	                                    "content": {
	                                        "pers": "600px"
	                                        , "orig": {
	                                            "x": "50%"
	                                            , "y": "50%"
	                                            , "z": "0"
	                                        }
	                                        , "all": [{
	                                            "t": 500
	                                            , "d": 0
	                                            , "f": 0
	                                            , "e": "power4.inOut"
	                                            , "pE": "d"
	                                            , "x": [0, 0, 0, 0, 0]
	                                            , "y": [0, 0, 0, 0, 0]
	                                            , "o": 0
	                                            , "xRe": 0
	                                            , "yRe": 0
	                                            , "off": 1
	                                        }, {
	                                            "t": 500
	                                            , "d": 1500
	                                            , "f": 1500
	                                            , "e": "power4.inOut"
	                                            , "pE": "d"
	                                            , "x": [0, 0, 0, 0, 0]
	                                            , "y": [0, 0, 0, 0, 0]
	                                            , "o": 1
	                                            , "xRe": 0
	                                            , "yRe": 0
	                                            , "off": 1
	                                        }]
	                                    }
	                                }
	                                , "out": {
	                                    "content": {
	                                        "pers": "600px"
	                                        , "orig": {
	                                            "x": "50%"
	                                            , "y": "50%"
	                                            , "z": "0"
	                                        }
	                                        , "all": [{
	                                            "t": 0
	                                            , "d": 1000
	                                            , "f": 1000
	                                            , "e": "power4.inOut"
	                                            , "pE": "n"
	                                            , "x": ["inherit", "inherit", "inherit", "inherit", "inherit"]
	                                            , "y": ["inherit", "inherit", "inherit", "inherit", "inherit"]
	                                            , "o": 0
	                                            , "xRe": 0
	                                            , "yRe": 0
	                                            , "off": 1
	                                        }]
	                                    }
	                                }
	                            }
	                            , "p": {
	                                "t": [13, 13, 12, 9, 9]
	                                , "b": [13, 13, 12, 9, 9]
	                                , "l": [50, 50, 30, 30, 25]
	                                , "r": [50, 50, 30, 30, 25]
	                            }
	                            , "m": {
	                                "t": [0, 0, "#a", "#a", "#a"]
	                                , "b": [0, 0, "#a", "#a", "#a"]
	                                , "l": [0, 0, "#a", "#a", "#a"]
	                                , "r": [0, 0, "#a", "#a", "#a"]
	                            }
	                            , "hov": {
	                                "u": true
	                                , "m": false
	                                , "deco": "none"
	                                , "zIndex": "auto"
	                                , "color": {
	                                    "c": "rgba(255,255,255,1)"
	                                    , "bg": {
	                                        "type": "solid"
	                                        , "orig": "rgba(0, 0, 0, 0)"
	                                        , "string": "rgba(0, 0, 0, 0)"
	                                    }
	                                    , "gAnim": "fading"
	                                }
	                                , "border": {
	                                    "c": "#ffffff"
	                                    , "s": "solid"
	                                    , "w": {
	                                        "t": ["1px", "1px", "1px", "1px", "1px"]
	                                        , "r": ["1px", "1px", "1px", "1px", "1px"]
	                                        , "b": ["1px", "1px", "1px", "1px", "1px"]
	                                        , "l": ["1px", "1px", "1px", "1px", "1px"]
	                                    }
	                                }
	                                , "radius": {
	                                    "t": "0px"
	                                    , "r": "0px"
	                                    , "b": "0px"
	                                    , "l": "0px"
	                                }
	                                , "frame": {
	                                    "o": 1
	                                    , "oX": "50%"
	                                    , "oY": "50%"
	                                    , "oZ": "50%"
	                                    , "x": "inherit"
	                                    , "y": "inherit"
	                                    , "z": "inherit"
	                                    , "rZ": "inherit"
	                                    , "rX": "inherit"
	                                    , "rY": "inherit"
	                                    , "sX": "inherit"
	                                    , "sY": "inherit"
	                                    , "skX": 0
	                                    , "skY": 0
	                                    , "d": 300
	                                    , "e": "power1.out"
	                                }
	                                , "filter": {
	                                    "g": 0
	                                    , "r": 100
	                                    , "b": 0
	                                }
	                                , "svg": {
	                                    "c": "#ffffff"
	                                    , "stroke": {
	                                        "c": "transparent"
	                                        , "d": 0
	                                        , "o": 0
	                                        , "w": 0
	                                    }
	                                }
	                            }
	                            , "border": {
	                                "s": ["solid", "solid", "solid", "solid", "solid"]
	                                , "c": "#ffffff"
	                                , "w": {
	                                    "t": ["1px", "1px", "1px", "1px", "1px"]
	                                    , "r": ["1px", "1px", "1px", "1px", "1px"]
	                                    , "b": ["1px", "1px", "1px", "1px", "1px"]
	                                    , "l": ["1px", "1px", "1px", "1px", "1px"]
	                                }
	                            }
	                            , "radius": {
	                                "t": "0px"
	                                , "r": "0px"
	                                , "b": "0px"
	                                , "l": "0px"
	                            }
	                            , "color": ["#000000", "#000000", "#000000", "#000000", "#000000"]
	                            , "font": {
	                                "family": "'Cormorant Garamond'"
	                                , "size": ["15", "15", "14px", "14px", "14px"]
	                                , "weight": ["600", "600", "600", "600", "600"]
	                                , "ls": [0, 0, 0, 0, 0]
	                            }
	                            , "lh": ["20px", "20px", "20px", "20px", "20px"]
	                            , "tag": "a"
	                            , "href": "/about-us"
	                            , "rel": "noopener"
	                            , "type": "text"
	                            , "toggle": {
	                                "text": ""
	                            }
	                        }
	                        , "8": {
	                            "rTo": "slide"
	                            , "id": 8
	                            , "alias": "Slide BG Layer"
	                            , "subtype": "slidebg"
	                            , "size": {
	                                "cMode": "cover"
	                            }
	                            , "pos": {
	                                "h": ["center", "center", "center", "center", "center"]
	                                , "v": ["center", "center", "center", "center", "center"]
	                                , "pos": "absolute"
	                            }
	                            , "zIndex": 0
	                            , "order": 0
	                            , "display": ["block", "block", "block", "block", "block"]
	                            , "bg": {
	                                "image": {
	                                    "ratio": 1.600000000000000088817841970012523233890533447265625
	                                    , "src": "{{ asset('assets/images/s1.jpg') }}"
	                                    , "lib": "medialibrary"
	                                    , "lib_id": 10861
	                                    , "lib_size": ""
	                                    , "fromStream": false
	                                    , "streamType": "gallery"
	                                    , "pos": {
	                                        "x": "50%"
	                                        , "y": "50%"
	                                    }
	                                    , "repeat": ""
	                                    , "size": "cover"
	                                    , "sizeVal": "100%"
	                                    , "seo": false
	                                }
	                            }
	                            , "tl": {
	                                "in": {
	                                    "bg": {
	                                        "ex": true
	                                        , "all": [
	                                            [], {
	                                                "d": 1000
	                                                , "sd": 666.666666666666742457891814410686492919921875
	                                                , "e": "power2.inOut"
	                                                , "dir": "default"
	                                                , "t": 0
	                                                , "rnd": false
	                                                , "temp": {
	                                                    "t": "*south*"
	                                                    , "p": "scaleupfrombottom"
	                                                    , "m": "basic"
	                                                    , "g": "zoomslideout"
	                                                }
	                                                , "addOns": []
	                                                , "o": "outin"
	                                                , "in": {
	                                                    "o": "0"
	                                                    , "sx": "0.85"
	                                                    , "sy": "0.85"
	                                                }
	                                                , "out": {
	                                                    "a": false
	                                                    , "y": "100%"
	                                                }
	                                                , "v": "7.0"
	                                                , "a": "BG Animation"
	                                            }
	                                        ]
	                                    }
	                                }
	                            }
	                            , "type": "shape"
	                        }
	                    }
	                }
	                , "116": {
	                    "id": 116
	                    , "slide": {
	                        "addOns": []
	                        , "id": 116
	                        , "version": "6.7.28"
	                        , "actions": [{
	                            "a": "link"
	                            , "evt": "click"
	                            , "http": "keep"
	                                // , "target": "_blank"
	                            , "flw": "follow"
	                            , "ltype": "a"
	                            , "link": "/about-us"
	                            , "src": [7]
	                        }]
	                        , "title": "PERFECT DESIGN FOR YOUR OFFICE"
	                        , "parentId": null
	                        , "language": "default"
	                        , "order": 2
	                        , "thumb": {
	                            "src": "{{ asset('assets/images/s2.jpg') }}"
	                            , "srcId": ""
	                            , "admin": ""
	                            , "adminId": ""
	                            , "dimension": "slider"
	                            , "default": {
	                                "image": {
	                                    "src": "{{ asset('assets/images/s2.jpg') }}"
	                                    , "repeat": ""
	                                    , "size": "cover"
	                                    , "pos": {
	                                        "x": "50%"
	                                        , "y": "50%"
	                                    }
	                                }
	                            }
	                        }
	                        , "acc": {
	                            "label": "unset"
	                            , "hidden": "true"
	                            , "live": "auto"
	                            , "role": "presentation"
	                            , "roledep": "slide"
	                        }
	                        , "description": ""
	                        , "attr": {
	                            "class": ""
	                            , "data": ""
	                            , "id": ""
	                            , "a": ""
	                            , "aO": "ml"
	                            , "t": ""
	                            , "tO": ""
	                            , "deepLink": ""
	                            , "attr": ""
	                        }
	                        , "publish": {
	                            "from": ""
	                            , "to": ""
	                            , "state": "published"
	                            , "sch": true
	                        }
	                        , "slideshow": {
	                            "stop": false
	                            , "len": "default"
	                            , "hal": 0
	                            , "hom": false
	                            , "hfn": false
	                        }
	                        , "loop": {
	                            "u": false
	                            , "r": -1
	                            , "s": 0
	                            , "e": 99999
	                        }
	                    }
	                    , "layers": []
	                }
	                , "117": {
	                    "id": 117
	                    , "slide": {
	                        "addOns": []
	                        , "id": 117
	                        , "version": "6.7.28"
	                        , "actions": [{
	                            "a": "link"
	                            , "evt": "click"
	                            , "http": "keep"
	                                // , "target": "_blank"
	                            , "flw": "follow"
	                            , "ltype": "a"
	                            , "link": "/about-us"
	                            , "src": [7]
	                        }]
	                        , "title": "PERFECT DESIGN FOR YOUR RESTAURANT"
	                        , "parentId": null
	                        , "language": "default"
	                        , "order": 3
	                        , "thumb": {
	                            "src": "{{ asset('assets/images/s3.jpg') }}"
	                            , "srcId": ""
	                            , "admin": ""
	                            , "adminId": ""
	                            , "dimension": "slider"
	                            , "default": {
	                                "image": {
	                                    "src": "{{ asset('assets/images/s3.jpg') }}"
	                                    , "repeat": ""
	                                    , "size": "cover"
	                                    , "pos": {
	                                        "x": "50%"
	                                        , "y": "50%"
	                                    }
	                                }
	                            }
	                        }
	                        , "acc": {
	                            "label": "unset"
	                            , "hidden": "true"
	                            , "live": "auto"
	                            , "role": "presentation"
	                            , "roledep": "slide"
	                        }
	                        , "description": ""
	                        , "attr": {
	                            "class": ""
	                            , "data": ""
	                            , "id": ""
	                            , "a": ""
	                            , "aO": "ml"
	                            , "t": ""
	                            , "tO": ""
	                            , "deepLink": ""
	                            , "attr": ""
	                        }
	                        , "publish": {
	                            "from": ""
	                            , "to": ""
	                            , "state": "published"
	                            , "sch": true
	                        }
	                        , "slideshow": {
	                            "stop": false
	                            , "len": "default"
	                            , "hal": 0
	                            , "hom": false
	                            , "hfn": false
	                        }
	                        , "loop": {
	                            "u": false
	                            , "r": -1
	                            , "s": 0
	                            , "e": 99999
	                        }
	                    }
	                    , "layers": []
	                }
	                , "113": {
	                    "id": "113"
	                    , "slide": {
	                        "addOns": []
	                        , "id": 113
	                        , "version": "6.7.28"
	                        , "title": "Global Layers"
	                        , "parentId": null
	                        , "language": "default"
	                        , "oflow": false
	                        , "global": true
	                        , "respVP": true
	                        , "pos": "front"
	                        , "fullHeight": true
	                    }
	                    , "layers": {
	                        "2": {
	                            "rTo": "slide"
	                            , "fluid": {
	                                "tx": true
	                                , "tr": true
	                                , "sp": true
	                            }
	                            , "id": 2
	                            , "alias": "Shape-2"
	                            , "runtime": {
	                                "locked": false
	                                , "hidden": false
	                            }
	                            , "size": {
	                                "w": ["100%", "100%", "#a", "#a", "#a"]
	                                , "h": ["120px", "120px", "120px", "120px", "100px"]
	                                , "minW": ["none", "none", "none", "none", "none"]
	                                , "minH": ["none", "none", "none", "none", "none"]
	                            }
	                            , "pos": {
	                                "x": ["#a", 0, 0, 0, 0]
	                                , "y": ["#a", 0, 0, 0, 0]
	                                , "pos": "absolute"
	                                , "float": ["none", "none", "none", "none", "none"]
	                                , "clear": ["none", "none", "none", "none", "none"]
	                            }
	                            , "display": ["block", "block", "block", "block", "block"]
	                            , "vA": "top"
	                            , "bg": {
	                                "color": {
	                                    "type": "linear"
	                                    , "angle": "180"
	                                    , "easing": "none"
	                                    , "strength": 100
	                                    , "orig": [{
	                                        "rgba": "rgba(0,0,0,0.6)"
	                                        , "p": 0
	                                        , "align": "bottom"
	                                    }, {
	                                        "rgba": "rgba(0,0,0,0)"
	                                        , "p": 100
	                                        , "align": "top"
	                                    }]
	                                    , "string": "linear-gradient(180deg,rgba(0,0,0,0.6) 0%,rgba(0,0,0,0) 100%)"
	                                }
	                            }
	                            , "attr": {
	                                "aO": "ml"
	                                , "tO": "ml"
	                            }
	                            , "acc": {
	                                "role": ""
	                            }
	                            , "tl": {
	                                "in": {
	                                    "content": {
	                                        "pers": "600px"
	                                        , "orig": {
	                                            "x": "50%"
	                                            , "y": "50%"
	                                            , "z": "0"
	                                        }
	                                        , "all": [{
	                                            "t": 0
	                                            , "d": 0
	                                            , "f": 0
	                                            , "e": "power3.inOut"
	                                            , "pE": "d"
	                                            , "x": [0, 0, 0, 0, 0]
	                                            , "y": [0, 0, 0, 0, 0]
	                                            , "o": 0
	                                            , "xRe": 0
	                                            , "yRe": 0
	                                            , "off": 0
	                                        }, {
	                                            "t": 0
	                                            , "d": 300
	                                            , "f": 300
	                                            , "e": "power3.inOut"
	                                            , "pE": "d"
	                                            , "x": [0, 0, 0, 0, 0]
	                                            , "y": [0, 0, 0, 0, 0]
	                                            , "o": 1
	                                            , "xRe": 0
	                                            , "yRe": 0
	                                            , "off": 0
	                                        }]
	                                    }
	                                }
	                                , "out": {
	                                    "content": {
	                                        "pers": "600px"
	                                        , "orig": {
	                                            "x": "50%"
	                                            , "y": "50%"
	                                            , "z": "0"
	                                        }
	                                        , "all": [{
	                                            "t": 0
	                                            , "d": 300
	                                            , "f": 300
	                                            , "e": "power3.inOut"
	                                            , "pE": "n"
	                                            , "x": ["inherit", "inherit", "inherit", "inherit", "inherit"]
	                                            , "y": ["inherit", "inherit", "inherit", "inherit", "inherit"]
	                                            , "o": 0
	                                            , "xRe": 0
	                                            , "yRe": 0
	                                            , "off": 0
	                                        }]
	                                    }
	                                }
	                            }
	                            , "sStart": 1
	                            , "sEnd": "last"
	                            , "p": {
	                                "t": [0, 0, "#a", "#a", "#a"]
	                                , "b": [0, 0, "#a", "#a", "#a"]
	                                , "l": [0, 0, "#a", "#a", "#a"]
	                                , "r": [0, 0, "#a", "#a", "#a"]
	                            }
	                            , "m": {
	                                "t": [0, 0, "#a", "#a", "#a"]
	                                , "b": [0, 0, "#a", "#a", "#a"]
	                                , "l": [0, 0, "#a", "#a", "#a"]
	                                , "r": [0, 0, "#a", "#a", "#a"]
	                            }
	                            , "type": "shape"
	                        }
	                    }
	                }
	            }
	            , "id": "82"
	            , "addOns": []
	        };
	        if (SR7.F.init) SR7.F.init();
	        // DOUBLE CALL NOT A PROBLEM, MANAGED IN INIT document.addEventListener('DOMContentLoaded', function() {if (SR7.F.init) SR7.F.init(); else SR7.shouldBeInited = true;}); window.addEventListener('load', function() {if (SR7.F.init) SR7.F.init(); else SR7.shouldBeInited = true; }); SR7.E.v6v7ids ??= {};
	        // SR7.E.v6v7ids = JSON.parse('{\"n\":{\"347\":110,\"348\":111,\"349\":112,\"350\":114,\"351\":115,\"352\":116,\"353\":117,\"354\":118},\"s\":{\"82\":113}}');

	    </script>


</body>

@endsection

{{-- products scroller --}}
<script>
    document.addEventListener("DOMContentLoaded", function() {
        const swiper = new Swiper(".swiper", {
            slidesPerView: 5
            , spaceBetween: 20
            , loop: true
            , autoplay: {
                delay: 3500
                , disableOnInteraction: false
            , }
            , navigation: {
                nextEl: ".swiper-button-next"
                , prevEl: ".swiper-button-prev"
            , }
            , pagination: {
                el: ".swiper-pagination"
                , clickable: true
            , }
            , breakpoints: {
                320: {
                    slidesPerView: 1
                }
                , 576: {
                    slidesPerView: 2
                }
                , 768: {
                    slidesPerView: 3
                }
                , 992: {
                    slidesPerView: 4
                }
                , 1200: {
                    slidesPerView: 5
                }
            , }
        , });
    });

</script>



