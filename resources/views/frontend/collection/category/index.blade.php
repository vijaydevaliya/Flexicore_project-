@extends('layouts.app')

@section('title','All Products')

@section('content')

<body
    class="archive tax-product_cat term-lighting term-1395 wp-theme-cozycorner theme-cozycorner woocommerce woocommerce-page woocommerce-no-js layout-fullwidth header-v2 product-style-v2 widget-hover-style-v2 pagination-style-v2 product-label-v2 ajax-pagination ts_desktop elementor-default elementor-kit-11157">

    <div id="page" class="hfeed site">

        <div id="main" class="wrapper ">
            <div class="custom-breadcrumb-wrapper ts-custom-block-content loading">
                <div data-elementor-type="wp-post" data-elementor-id="11183" class="elementor elementor-11183">
                    <div class="elementor-element elementor-element-86f996b e-flex e-con-boxed e-con e-parent" data-id="86f996b" data-element_type="container">
                        <div class="e-con-inner">
                            <div class="elementor-element elementor-element-74d86c8 e-con-full e-flex e-con e-child" data-id="74d86c8" data-element_type="container">
                                <div class="elementor-element elementor-element-548ddf4 elementor-widget elementor-widget-ts-breadcrumb" data-id="548ddf4" data-element_type="widget" data-widget_type="ts-breadcrumb.default">
                                    <div class="elementor-widget-container">
                                        <div class="ts-breadcrumbs breadcrumbs">
                                            <div class="breadcrumbs-container">
                                                <a href="/home">Home</a>
                                                <span class="brn_arrow">&#47;</span>
                                                All Products
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="elementor-element elementor-element-35ab838 e-con-full e-flex e-con e-child" data-id="35ab838" data-element_type="container">
                                    <div class="elementor-element elementor-element-0a1b9e5 elementor-widget elementor-widget-ts-page-title" data-id="0a1b9e5" data-element_type="widget" data-widget_type="ts-page-title.default">
                                        <div class="elementor-widget-container">
                                            <h1 class="heading-title page-title entry-title">
                                                OUR BEST WORKS
                                            </h1>
                                        </div>
                                    </div>
                                    <div class="elementor-element elementor-element-4aa773d elementor-widget elementor-widget-heading" data-id="4aa773d" data-element_type="widget" data-widget_type="heading.default">
                                        <div class="elementor-widget-container">
                                            <h6 class="elementor-heading-title elementor-size-default">
                                                Choose the products </br>that suits you
                                            </h6>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="elementor-element elementor-element-ee47812 e-con-full e-flex e-con e-child" data-id="ee47812" data-element_type="container">
                                <div class="elementor-element elementor-element-563e6b9 elementor-widget elementor-widget-image" data-id="563e6b9" data-element_type="widget" data-widget_type="image.default">
                                    <div class="elementor-widget-container">
                                        <img loading="lazy" width="1780" height="850" src="{{ asset('assets/images/all-products.jpg') }}" class="attachment-full size-full wp-image-10951" alt="" sizes="(max-width: 1780px) 100vw, 1780px" />
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                </div>
            </div>

            <div class="page-container columns-5 has-description-list mobile-sticky-filters no-sidebar">
                <div id="main-content" class="style-filter-top show-filter-default">
                    <div id="primary" class="site-content">

                        <div class="woocommerce main-products" style="--ts-product-columns: 4;">

                            <div class="products">
                                @if ($products->count() > 0)
                                @foreach ($products as $product)
                                <section class="product type-product post-{{ $product->id }} status-publish first instock product_cat-{{ $product->category->slug ?? '' }} has-post-thumbnail shipping-taxable purchasable product-type-simple" data-product_id="{{ $product->id }}">
                                    <div class="product-wrapper">

                                        {{-- PRODUCT IMAGE --}}
                                        <div class="thumbnail-wrapper">
                                            <a href="#popup-{{ $product->id }}">
                                                <figure class="no-back-image">
                                                    <img loading="lazy" src="{{ asset($product->productImages->first()->image ?? 'no-image.png') }}" class="attachment-shop_catalog wp-post-image ts-lazy-load loaded" alt="{{ $product->name }}" width="600" height="600">
                                                </figure>
                                            </a>

                                            <div class="product-label"></div>


                                        </div>

                                        {{-- PRODUCT DETAILS --}}
                                        <div class="meta-wrapper">
                                            <div class="product-brands">
                                                <span class="brand-links">
                                                    <a href="#" rel="tag">{{ $product->category->slug ?? 'Uncategorized' }}</a>
                                                </span>
                                            </div>
                                            <h3 class="heading-title product-name">
                                                <a href="#popup-{{ $product->id }}">
                                                    {{ $product->name }}
                                                </a>
                                            </h3>
                                        </div>
                                    </div>
                                </section>

                                {{-- POPUP MODAL --}}
                                <div id="popup-{{ $product->id }}" class="popup-overlay">
                                    <div class="popup-content">
                                        <a href="" class="close-btn">&times;</a>
                                        <img src="{{ asset($product->productImages->first()->image ?? 'no-image.png') }}" alt="{{ $product->name }}">
                                    </div>
                                </div>
                                @endforeach
                                @else
                            </div>
                            <div class="no-products text-center py-5">
                                <h3>No Products Available for {{ $category->name ?? 'this category' }}</h3>
                            </div>
                            <style>
                                .no-products {
                                    text-align: center;
                                    padding: 50px 0;
                                }

                                .no-products h3 {
                                    display: inline-block;
                                    font-family: "Poppins", serif;
                                    font-size: 24px;
                                    font-weight: 600;
                                    color: #333;
                                    transition: color 0.3s ease;
                                    text-transform: capitalize;
                                    cursor: default;
                                }

                                .no-products h3:hover {
                                    color: #169C5C;
                                }

                            </style>
                            @endif

                        </div>
                    </div>
                </div>
            </div>
        </div><!-- #main .wrapper -->

    </div><!-- #page -->

    {{-- POPUP STYLING --}}
    <style>
        .popup-overlay {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.85);
            display: none;
            justify-content: center;
            align-items: center;
            z-index: 9999;
        }

        .popup-overlay:target {
            display: flex;
        }

        .popup-content {

            padding: 30px;
            border-radius: 10px;
            max-width: 500px;
            width: 90%;
            text-align: center;
            position: relative;
            animation: zoomIn 0.3s ease;
        }

        .popup-content img {
            width: 100%;
            border-radius: 10px;
            margin-bottom: 15px;
        }

        .popup-buttons {
            margin-top: 15px;
        }

        .popup-buttons .button {
            display: inline-block;
            background: #222;
            color: #fff;
            padding: 10px 25px;
            border-radius: 5px;
            text-decoration: none;
            transition: 0.3s;
        }

        .popup-buttons .button:hover {
            background: #ff6f61;
        }

        .close-btn {
            position: absolute;
            top: -40px;
            right: -80%;
            text-decoration: none;
            font-size: 32px;
            color: #fff;
            font-weight: bold;
        }

        .close-btn:hover {
            color: #ff6f61;
        }

        @keyframes zoomIn {
            from {
                transform: scale(0.8);
                opacity: 0;
            }

            to {
                transform: scale(1);
                opacity: 1;
            }
        }

    </style>

</body>
@endsection

