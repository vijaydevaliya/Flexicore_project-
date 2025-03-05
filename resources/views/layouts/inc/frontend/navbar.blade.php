<div class="main-navbar shadow-sm sticky-top">
    <marquee direction="left" style="color: {{$theme->primary_color}}; background-color: {{$theme->text_color}}; padding: 5px; font-weight: bold;">
        This eCommerce website is created only for educational purposes and was developed by Mayur Chavda.
      </marquee>
    <div class="top-navbar text-light py-2">
        <div class="container-fluid">
            <div class="row align-items-center">
                <div class="col-md-2 my-auto">
                    <a href="{{url('/')}}">
                    <h5 class="brand-name">
                        <img src="{{asset($appSetting->logo)}}" alt="" srcset="" style="width:100%;max-width: 150px; height: auto;">
                    </h5>
                    </a>
                </div>

                <div class="col-md-5 my-auto">
                    <form action="{{ url('search') }}" method="GET" role="search">
                        <div class="input-group position-relative">
                            <input type="search" value="{{ request()->input('search') }}" name="search" id="search-input" class="form-control rounded-pill" placeholder="Search products..." onkeyup="showSuggestions(this.value)" style="padding-right: 50px;">
                            <button class="btn rounded-pill" type="submit" id="search-button" style="position: absolute; right: 10px; top: 50%; transform: translateY(-50%) translateX(25%); background-color:{{$theme->primary_color}}; color:{{$theme->text_color}};">
                                <i class="fa fa-search"></i>
                            </button>
                        </div>
                    </form>
                    <ul id="suggestions-list" class="list-group position-absolute" style="z-index: 1000; width: 100%; max-width: 400px; margin-top: 5px; padding: 0; background-color: #ffffff; border: 1px solid #ddd; box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1); display: none;">
                    </ul>

                </div>

                <div class="col-md-5 my-auto">
                    <ul class="nav justify-content-end">
                        <li class="nav-item">
                            <a class="nav-link text-color cart-wishlist-badge" href="{{url('/cart')}}" style="color:{{$theme->text_color}};">
                                <i class="fa fa-shopping-cart"></i>
                                <span class="badge">@livewire('frontend.cart.cart-count')</span>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link cart-wishlist-badge" href="{{url('/wishlist')}}" style="color:{{$theme->text_color}};">
                                <i class="fa fa-heart"></i>
                                <span class="badge">@livewire('frontend.wishlist-count')</span>
                            </a>
                        </li>

                        @guest
                        {{-- @if (Route::has('login'))
                            <li class="nav-item">
                                <a class="nav-link text-white" href="{{ route('login') }}">{{ __('Login') }}</a>
                            </li>
                        @endif --}}
                        <li class="nav-item">
                            <a class="nav-link btn" href="{{ url('/login') }}" style="background-color:{{$theme->primary_color}}; color:{{$theme->text_color}}; margin-left:10px;">Login</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link btn" href="{{ url('/register') }}" style="background-color:{{$theme->primary_color}}; color:{{$theme->text_color}}; margin-left:5px;">Register</a>
                        </li>

                        {{-- @if (Route::has('register'))
                            <li class="nav-item">
                                <a class="nav-link text-white" href="{{ route('register') }}">{{ __('Register') }}</a>
                            </li>
                        @endif --}}
                        @else
                        <li class="nav-item dropdown" style="background-color: {{$theme->primary_color}}; border-radius: 15px; margin-left:10px;">
                            <a class="nav-link text-white dropdown-toggle" href="#" id="navbarDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                                <i class="fa fa-user"></i>   {{ Auth::user()->name }}
                            </a>
                            <ul class="dropdown-menu" aria-labelledby="navbarDropdown">
                                <li><a class="dropdown-item" href="{{url('/profile')}}"><i class="fa fa-user"></i> Profile</a></li>
                                <li><a class="dropdown-item" href="{{url('/orders')}}"><i class="fa fa-list"></i> My Orders</a></li>
                                <li><a class="dropdown-item" href="{{url('/wishlist')}}"><i class="fa fa-heart"></i> My Wishlist</a></li>
                                <li><a class="dropdown-item" href="{{url('/cart')}}"><i class="fa fa-shopping-cart"></i> My Cart</a></li>
                                <li>
                                    <a class="dropdown-item" href="{{ url('/logout') }}">
                                        <i class="fa fa-sign-out"></i>Logout
                                    </a>

                                </li>
                            </ul>
                        </li>
                        @endguest
                    </ul>
                </div>
            </div>
        </div>
    </div>

    <!-- Main Navbar -->
    <nav class="navbar navbar-expand-lg">
        <div class="container-fluid">
            {{-- <a class="navbar-brand d-block d-sm-block d-md-none d-lg-none" href="#">
                {{$appSetting->website_name ?? 'MegaMart'}}
            </a> --}}
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarSupportedContent">
                <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                    <li class="nav-item">
                        <a style="color:{{$theme->text_color}};" class="nav-link  px-3 py-2 nav-link-hover {{ Request::is('/') ? 'active' : '' }}" href="{{url('/')}}">Home</a>
                    </li>
                    <li class="nav-item">
                        <a style="color:{{$theme->text_color}};" class="nav-link  px-3 py-2 nav-link-hover {{ Request::is('collection') ? 'active' : '' }}" href="{{url('/collection')}}">All Categories</a>
                    </li>
                    <li class="nav-item">
                        <a style="color:{{$theme->text_color}};" class="nav-link  px-3 py-2 nav-link-hover {{ Request::is('new-arrivals') ? 'active' : '' }}" href="{{url('/new-arrivals')}}">New Arrivals</a>
                    </li>
                    <li class="nav-item">
                        <a style="color:{{$theme->text_color}};" class="nav-link  px-3 py-2 nav-link-hover {{ Request::is('featured-products') ? 'active' : '' }}" href="{{url('/featured-products')}}">Featured Products</a>
                    </li>
                        @php
                            $categories = \App\Models\Category::all();
                        @endphp

                    @foreach($categories as $category)
                        <li class="nav-item">
                            <a style="color:{{$theme->text_color}};" class="nav-link px-3 py-2 nav-link-hover {{ Request::is('collection/' . $category->slug) ? 'active' : '' }}" href="{{ url('/collection/' . $category->slug) }}">
                                {{ $category->name }}
                            </a>
                        </li>
                    @endforeach
                    <li class="nav-item">
                        <a style="color:{{$theme->text_color}};"  class="nav-link px-3 py-2 nav-link-hover {{ Request::is('blogs') ? 'active' : '' }}" href="{{url('blogs')}}">Blogs</a>
                    </li>
                    <li class="nav-item">
                        <a style="color:{{$theme->text_color}};"  class="nav-link px-3 py-2 nav-link-hover {{ Request::is('about-us') ? 'active' : '' }}" href="{{url('about-us')}}">About Us</a>
                    </li>
                    <li class="nav-item">
                        <a style="color:{{$theme->text_color}};" class="nav-link px-3 py-2 nav-link-hover {{ Request::is('contact-us') ? 'active' : '' }}" href="{{url('contact-us')}}">Contact Us</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    @php
    // Fetch active coupons from the database where the coupon is still valid
    $coupons = \App\Models\Coupon::where('is_active', true)
        ->where('valid_until', '>', \Carbon\Carbon::now())
        ->get();
    @endphp
    @if($coupons->isNotEmpty())
    <div class="mt-2">
        <marquee direction="left" style="color: {{$theme->text_color}}; background-color: {{$theme->primary_color}}; padding: 5px; font-weight: bold;">
            @foreach($coupons as $coupon)
                <span>
                    <strong>{{ $coupon->code }}</strong> |
                    <span>{{ $coupon->discount_percentage }}% Off</span> |
                    <span>Upto ₹{{ $coupon->upto_price }}</span> |
                    <span>Valid Until: {{ $coupon->valid_until->format('d M Y') }}</span>
                    &nbsp;&nbsp;|&nbsp;&nbsp;
                </span>
            @endforeach
        </marquee>
    </div>
    @endif

</div>

<script>
    $(document).ready(function () {
    $('#search-input').on('input', function () {
        let query = $(this).val();

        if (query.length > 2) {
            $.ajax({
                url: "{{ url('search/suggestions') }}",
                type: "GET",
                data: { query: query },
                success: function (data) {
                    $('#suggestions-list').empty().show();

                    // Loop through and show products
                    if (data.products.length) {
                        data.products.forEach(function (product) {
                            $('#suggestions-list').append('<li class="list-group-item suggestion-item" data-query="'+ product.name +'">' + product.name + '</li>');
                        });
                    }

                    // Loop through and show categories
                    if (data.categories.length) {
                        data.categories.forEach(function (category) {
                            $('#suggestions-list').append('<li class="list-group-item suggestion-item" data-query="'+ category.name +'">' + category.name + '</li>');
                        });
                    }

                    // Loop through and show brands
                    if (data.brands.length) {
                        data.brands.forEach(function (brand) {
                            $('#suggestions-list').append('<li class="list-group-item suggestion-item" data-query="'+ brand.name +'">' + brand.name + '</li>');
                        });
                    }

                    // Loop through and show subcategories
                    if (data.subcategories.length) {
                        data.subcategories.forEach(function (subcategory) {
                            $('#suggestions-list').append('<li class="list-group-item suggestion-item" data-query="'+ subcategory.name +'">' + subcategory.name + '</li>');
                        });
                    }
                }
            });
        } else {
            $('#suggestions-list').empty().hide();
        }
    });

    // Hide the suggestions when the user clicks outside
    $(document).on('click', function(e) {
        if (!$(e.target).closest('#suggestions-list').length && !$(e.target).closest('#search-input').length) {
            $('#suggestions-list').empty().hide();
        }
    });

    // Redirect to search results page when a suggestion is clicked
    $(document).on('click', '.suggestion-item', function() {
        let query = $(this).data('query');
        window.location.href = "{{ url('search') }}?search=" + encodeURIComponent(query);
    });
});

</script>
<!-- Custom CSS for Hover and Active Effects -->
