@extends('layouts.app')

@section('content')


<body
class="archive tax-product_cat term-lighting term-1395 wp-theme-cozycorner theme-cozycorner woocommerce woocommerce-page woocommerce-js layout-fullwidth header-v2 product-style-v2 widget-hover-style-v2 pagination-style-v2 product-label-v2 ajax-pagination ts_desktop elementor-default elementor-kit-11157 e--ua-blink e--ua-chrome e--ua-webkit"
>

    <div id="main" class="wrapper ">
        <div class="breadcrumb-title-wrapper breadcrumb-v1">
            <div class="container">
                <div class="breadcrumb-title">
                    <div class="ts-breadcrumbs breadcrumbs">
                        <div class="breadcrumbs-container">
                            <a href="/home">Home</a>
                            <span class="brn_arrow">/</span>{{ $category->slug }}
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="page-container columns-5 has-description-list mobile-sticky-filters show_breadcrumb_v1 no-sidebar">

            <div id="main-content" class="style-filter-top">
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

                                    {{-- <div class="product-group-button">
                                        <div class="button-in wishlist">
                                            <a href="#" class="ts-add-to-wishlist" data-id="{{ $product->id }}">
                                                <span class="ts-tooltip button-tooltip">Wishlist</span>
                                            </a>
                                        </div>

                                        <div class="button-in quickshop">
                                            <a href="#popup-{{ $product->id }}" class="quickshop" data-product_id="{{ $product->id }}">
                                                <span class="ts-tooltip button-tooltip">Quick view</span>
                                            </a>
                                        </div>

                                        <div class="button-in compare">
                                            <a href="#" class="ts-add-to-compare" data-id="{{ $product->id }}">
                                                <span class="ts-tooltip button-tooltip">Compare</span>
                                            </a>
                                        </div>

                                        <div class="loop-add-to-cart">
                                            <a href="?add-to-cart={{ $product->id }}" class="button add_to_cart_button" data-product_id="{{ $product->id }}">
                                                <span class="ts-tooltip button-tooltip">Add to cart</span>
                                            </a>
                                        </div>
                                    </div> --}}
                                </div>

                                {{-- PRODUCT DETAILS --}}
                                <div class="meta-wrapper">
                                    <div class="product-brands">
                                        <span class="brand-links">
                                            <a href="#" rel="tag">{{ $category->slug }}</a>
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
    </div>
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

