@if ($theme->font_style)
    <link href="https://fonts.googleapis.com/css2?family={{ urlencode($theme->font_style) }}&display=swap" rel="stylesheet">
@endif
<style>
    
    *{
        font-family: "{{ $theme->font_style }}", serif;
    }

    :root {
        --primary-color: {{ $theme->primary_color }};
        --secondary-color: {{ $theme->secondary_color }};
        --background-color: {{ $theme->background_color }};
        --button-color: {{ $theme->button_color }};
        --text-color: {{ $theme->text_color }};
    }

    .main-navbar{
    border-bottom: 1px solid var(--primary-color);
    background-color: var(--background-color);
    color: var(--text-color);
    }

    .main-navbar .top-navbar{
        padding-top: 10px;
        padding-bottom: 10px;
    }
    .main-navbar .top-navbar .brand-name{
    color: var(--text-color);
    }
    .main-navbar .top-navbar .nav-link{
        font-size: 16px;
    }
    .main-navbar .navbar{
    padding: 0px;
    }

    @media only screen and (max-width: 600px) {
    .main-navbar .top-navbar .nav-link{
        font-size: 12px;
        padding: 8px 10px;
    }
    }

    .nav-link-hover {
    position: relative;
    transition: all 0.3s ease-in-out;
    }

    .nav-link-hover:hover {
        background-color: var(--primary-color);
        border-radius: 5px;
    }

    .nav-link-hover::after {
    content: "";
    position: absolute;
    width: 100%;
    height: 3px;
    background-color: var(--text-color);
    bottom: 0;
    left: 0;
    transform: scaleX(0);
    transform-origin: bottom right;
    transition: transform 0.25s ease-out;
    }

    .nav-link-hover:hover::after {
        transform: scaleX(1);
        transform-origin: bottom left;
    }

    .nav-link.active {
        background-color: var(--primary-color);
        color: var(--text-color) !important;
        border-radius: 5px;
    }

    .cart-wishlist-badge {
    position: relative;
    display: inline-block;
    font-size: 16px;
    }

    .cart-wishlist-badge .badge {
    position: absolute;
    top: -2px; /* Adjust to position the badge correctly */
    right: -2px; /* Adjust to position the badge correctly */
    background-color: var(--primary-color); /* Matches your theme's color */
    color: var(--text-color);
    padding: 3px 5px;
    font-size: 12px;
    font-weight: bold;
    border-radius: 50%;
    box-shadow: 0 2px 5px rgba(0, 0, 0, 0.2);
    }
    @media only screen and (max-width: 600px) {
        .cart-wishlist-badge .badge {
            font-size: 10px; /* Make badge smaller on smaller screens */
            padding: 3px 6px;
        }
    }

    .product-card {
    border: 1px solid var(--primary-color);
    margin-bottom: 24px;
    border-radius: 8px;
    overflow: hidden;
    position: relative;
    transition: box-shadow 0.3s ease, transform 0.3s ease;
    }
    .product-card:hover {
    transform: translateY(-8px);
    box-shadow: 0 8px 20px rgba(0, 0, 0, 0.15);
    }

    .product-card a {
        text-decoration: none;
        color: var(--text-color);
    }

    .product-card .stock {
    position: absolute;
    top: 8px;
    left: 8px;
    color: var(--text-color);
    border-radius: 4px;
    padding: 4px 12px;
    font-size: 12px;
    font-weight: bold;
    transition: transform 0.3s ease, box-shadow 0.3s ease;
    z-index: 1; /* Ensure it stays on top */
    }

    .product-card:hover .stock {
        transform: scale(1.1);
        box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2); /* Adds a subtle shadow on hover */
    }


    .product-card .product-card-img {
    /* max-height: 260px;
    min-height: 260px; */
    height: 260px;
    overflow: hidden;
    }
    .product-card .product-card-img img {
        width: 100%;
        /* height: 300px; */
        /* min-height: ; */
        transition: transform 0.3s ease;
    }

    .product-card:hover .product-card-img img {
    transform: scale(1.02); /* Slight zoom on hover */
    }

    .product-card .product-card-body {
        padding: 10px 10px;
        transition: background-color 0.3s ease;
        background-color: var(--background-color);
        height: 100%;

    }
    .product-card:hover .product-card-body {
        background-color: var(--primary-color);
    }


    .product-card .product-card-body .product-brand {
        font-size: 14px;
        font-weight: 400;
        margin-bottom: 4px;
        color: var(--text-color);
        white-space: nowrap;
        text-overflow: ellipsis;
        overflow: hidden;
        transition: color 0.3s ease;
    }
    .product-card:hover .product-card-body .product-brand {
        color:var(--text-color); /* Highlights brand name on hover */
    }

    .product-card .product-card-body .product-name {
    font-size: 20px;
    font-weight: 600;
    color: var(--text-color);
    white-space: nowrap;
    text-overflow: ellipsis;
    overflow: hidden;
    transition: color 0.3s ease;
    }

    .product-card .product-card-body .selling-price {
        font-size: 22px;
        color: var(--text-color);
        font-weight: 600;
        margin-right: 8px;
        transition: color 0.3s ease;
    }
    .product-card:hover .product-card-body .selling-price {
        color: var(--text-color); /* Blue color on hover for selling price */
    }

    .product-card .product-card-body .original-price {
        font-size: 18px;
        color: var(--text-color);
        font-weight: 400;
        text-decoration: line-through;
    }
    .product-card .product-card-body .review-text{
        /* font-size: 14px; */
        color: var(--text-color);
    }

    .product-card .product-card-body .btn1 {
        border: 1px solid var(--button-color);
        margin-right: 3px;
        border-radius: 4px;
        font-size: 12px;
        margin-top: 10px;
        padding: 8px 16px;
        background-color: var(--button-color);
        color: var(--text-color);
        cursor: pointer;
        transition: background-color 0.3s ease, transform 0.3s ease;
    }

    .product-card .product-card-body .btn1:hover {
        background-color: var(--primary-color);
        transform: scale(1.05);
    }

    .btn-slider {
    background-color: var(--button-color);
    color: #fff;
    padding: 10px 15px;
    font-size: 16px;
    border-radius: 8px;
    text-transform: uppercase;
    letter-spacing: 1px;
    border: none;
    transition: background-color 0.3s ease;
    }
    .btn-slider:hover, .btn-warning:hover {
        background-color: var(--button-color);
    }

    .underline {
        width: 100px;
        height: 4px;
        background-color: var(--primary-color);
        margin: 10px 0;
    }


    /* Carousel Styling */
    .carousel-item {
        max-height: 700px;
        object-fit: cover;
    }
    .custom-carousel-content{
        width: 50%;
        transform: translate(0%, -10%);
        background: rgba(0, 0, 0, 0.01);
        padding: 20px;

    }
    .custom-carousel-content{
        margin-bottom:10%;
        border-radius: 13px;
        text-align: center;
    }
    .custom-carousel-content h1{
        font-size: 40px;
        font-weight: 700;
        color: var(--secondary-color);
        margin-bottom: 30px;
    }
    .custom-carousel-content h1 span{
        color: var(--secondary-color);
    }
    .custom-carousel-content p{
        font-size: 18px;
        font-weight: 400;
        color: var(--text-color);
        margin-bottom: 30px;
    }
    .custom-carousel-content .btn-slider{
        border: 1px solid var(--primary-color);
        border-radius: 0px;
        padding: 8px 26px;
        transition: all 0.1s ease;
        color: var(--text-color);
        background-color:var(--primary-color);
        font-size: 18px;
        font-weight: 600;
        letter-spacing: 0.5px;
    }

    .custom-carousel-content .btn-slider:hover {
        background-color:var(--primary-color); /* Slightly lighter yellow */
        color:var(--text-color); /* White text on hover */
        box-shadow: 0 6px 12px rgba(0, 0, 0, 0.4); /* Stronger shadow on hover */
        transform: scale(1.05); /* Subtle zoom effect */
    }
    /* Responsive Design */
    @media (max-width: 768px) {
        .carousel-item .custom-carousel-content {
            width: 80%; /* Adjust width for smaller screens */
            top: 10%; /* Adjust vertical position */
            left: 5%; /* Adjust horizontal position */
            padding: 15px;
        }

        .custom-carousel-content h1 {
            font-size: 32px; /* Smaller heading size */
        }

        .custom-carousel-content p {
            font-size: 16px; /* Smaller paragraph size */
        }

        .custom-carousel-content .btn-slider {
            font-size: 14px; /* Smaller button text */
            padding: 10px 20px; /* Adjust button padding */
        }


    }


    /* category */
    .category-card {
        position: relative;
        background-color: var(--background-color);
        overflow: hidden;
        transition: transform 0.2s ease;
    }

    .category-card:hover {
        transform: scale(1.05);
    }

    .category-card-img {
        position: relative;
        height: 410px;
        overflow: hidden;
        transition: opacity 0.2s ease;
    }

    .category-card-img img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        transition: filter 0.2s ease;
    }

    .category-card:hover .category-card-img img {
        filter: brightness(50%);
    }

    .category-card:hover .category-overlay {
        opacity: 1;
        visibility: visible;
    }

    .category-overlay {
        color: var(--text-color);
        padding: 10px;
        font-size: 18px;
        width: 100%;
        opacity: 0;
        visibility: hidden;
        transition: opacity 0.2s ease, visibility 0s 0.2s;
    }


    #exzoom .exzoom_img_ul img {
        width: 100%;
        height: auto;
    }

    .exzoom_img_box {
        width: 100%;
        height: auto;
    }

    .product-view {
    background-color: var(--text-color);
    border-radius: 10px;
    box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
    padding: 20px;
    margin: 20px 0;
    }

    /* Product Image */
    .product-view .exzoom {
    max-width: 100%;
    overflow: hidden;
    border-radius: 10px;
    box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
    margin-bottom: 20px;
    }

    .product-view .exzoom_img_box img {
    width: 100%;
    height: auto;
    border-radius: 10px;
    transition: transform 0.3s ease;
    }

    .product-view .exzoom_img_box img:hover {
    transform: scale(1.05);
    }

    /* Product Name */
    .product-view .product-name {
    font-size: 28px;
    font-weight: bold;
    color: var(--secondary-color); /* Darker for better readability */
    margin-bottom: 15px;
    }

    /* Product Price */
    .product-view .selling-price {
    font-size: 24px;
    font-weight: 600;
    color: var(--primary-color);
    margin-right: 15px;
    }

    .product-view .original-price {
    font-size: 20px;
    color: #888;
    text-decoration: line-through;
    }

    /* Color Selection */
    .product-view .colorSelectionLabel {
    display: inline-block;
    padding: 8px 12px;
    margin-right: 8px;
    font-size: 16px;
    color: var(--text-color);
    background-color: var(--primary-color); /* Blue color for modern look */
    border-radius: 5px;
    cursor: pointer;
    transition: background-color 0.3s ease;
    }

    .product-view .colorSelectionLabel:hover {
    background-color:var(--secondary-color);
    }

    /* Stock Status */
    .product-view .label-stock {
    font-size: 14px;
    font-weight: 600;
    text-transform: uppercase;
    padding: 5px 10px;
    border-radius: 5px;
    margin-top: 10px;
    color:var(--text-color);
    }

    .product-view .btn {
    background-color: var(--button-color);
    border: none;
    color: var(--text-color);
    padding: 12px 20px;
    font-size: 16px;
    border-radius: 5px;
    cursor: pointer;
    transition: background-color 0.3s ease;
    display: inline-block;
    margin-top: 20px;
    }
    .product-view .btn:hover {
    background-color:var(--secondary-color);
    color: var(--text-color);
    }

    .product-view .mt-4 h5 {
    font-size: 20px;
    font-weight: bold;
    color: #333; /* Dark color for better visibility */
    }

    .product-view .mt-4 p {
    font-size: 16px;
    color: #555; /* Darker shade for text */
    line-height: 1.5;
    }
    .product-view .quantity-selector {
        display: flex;
        align-items: center;
        justify-content: start;
        gap: 10px; /* Spacing between elements */
    }
    .product-view .quantity-selector .quantity-btn {
    width: 40px;
    height: 40px;
    display: flex;
    align-items: center;
    justify-content: center;
    background-color: var(--button-color); /* Attractive orange color */
    color: var(--text-color);
    font-size: 20px;
    font-weight: bold;
    border: none;
    border-radius: 5px;
    cursor: pointer;
    transition: background-color 0.3s ease, transform 0.2s ease;
    }

    .product-view .quantity-selector .quantity-btn:hover {
    background-color: var(--secondary-color); /* Darker orange on hover */
    transform: scale(1.1); /* Slight scale effect */
    }

    .product-view .quantity-selector .input-quantity {
    width: 60px;
    height: 40px;
    text-align: center;
    font-size: 16px;
    font-weight: bold;
    border: 2px solid var(--primary-color);
    border-radius: 5px;
    background-color: var(--primary-color); /* Subtle background for input */
    color: var(--text-color); /* Text color */
    outline: none;
    transition: border-color 0.3s ease;
    }

    .product-view .quantity-selector .input-quantity:focus {
    border-color: var(--primary-color); /* Highlight on focus */
    }

    .product-view .quantity-selector .quantity-btn:active {
        background-color: var(--secondary-color); /* Darker orange on click */
        transform: scale(1.05);
    }


    .shopping-cart .cart-header {
    padding: 15px;
    background-color: #f1f1f1;
    border-bottom: 2px solid var(--primary-color);
    }
    .shopping-cart .cart-header h4 {
        font-size: 20px;
        margin-bottom: 0;
        color: var(--secondary-color);
        font-weight: bold;
    }
.shopping-cart .cart-item {
    background-color: var(--primary-color);
    box-shadow: 0 0.125rem 0.25rem rgb(0 0 0 / 8%);
    padding: 15px 20px;
    margin-top: 10px;
    border-radius: 1px;
    transition: all 0.3s ease-in-out;
}
.shopping-cart .cart-item:hover {
    transform: scale(1.02);
    box-shadow: 0 0.2rem 0.4rem rgb(0 0 0 / 12%);
}
.shopping-cart .cart-item .product-name {
    font-size: 18px;
    font-weight: 600;
    width: 100%;
    white-space: nowrap;
    text-overflow: ellipsis;
    overflow: hidden;
    cursor: pointer;
    color: var(--text-color);
}
.shopping-cart .cart-item .price {
    font-size: 18px;
    font-weight: 600;
    padding: 5px 2px;
    color: var(--text-color);
}
.shopping-cart .cart-item .price:hover {
    color: var(--button-color);
}
.shopping-cart .btn1 {
    border: 1px solid var(--secondary-color);
    margin-right: 3px;
    border-radius: 5px;
    font-size: 12px;
    padding: 8px 15px;
    background-color: var(--button-color);
    color: var(--text-color);
    transition: all 0.3s ease;
}
.shopping-cart .btn1:hover {
    background-color: var(--secondary-color);
    color: var(--text-color);
    transform: scale(1.1);
}
.shopping-cart .input-quantity {
    border: 1px solid var(--secondary-color);
    margin-right: 3px;
    font-size: 14px;
    width: 50%;
    outline: none;
    text-align: center;
    padding: 5px;
    color: var(--text-color);
    border-radius: 4px;
    transition: all 0.3s ease;
}
.footer-underline {
    border-bottom: 2px solid var(--primary-color);  /* White underline */
    width: 50%;                     /* Adjust width as needed */
    margin-bottom: 15px;            /* Space below the underline */
}

</style>
