<div>
    <div class="py-3 py-md-5">
        <div class="container">
            @if (session()->has('message'))
                <div class="alert alert-success">
                    {{ session('message') }}
                </div>
            @endif
            <div class="row">
                <div class="col-md-5 mt-4" >
                    <div class="bg-white border" wire:ignore>
                        @if($product->productImages)
                        <div class="exzoom" id="exzoom" >
                            <div class="exzoom_img_box">
                              <ul class='exzoom_img_ul'>
                                @foreach ($product->productImages as $itemImage)
                                <li><img src="{{ asset($itemImage->image) }}"/></li>
                                @endforeach
                              </ul>
                            </div>
                            <div class="exzoom_nav"></div>
                            <p class="exzoom_btn">
                                <a href="javascript:void(0);" class="exzoom_prev_btn"> < </a>
                                <a href="javascript:void(0);" class="exzoom_next_btn"> > </a>
                            </p>
                          </div>
                        @else
                            <p>No Image Available</p>
                        @endif
                    </div>
                </div>
                <div class="col-md-7">
                    <div class="product-view">
                        <h4 class="product-name">{{ $product->name }}</h4>
                        <div class="d-flex align-items-center">
                            @php
                                $averageProductRating = $reviews->count() > 0 ? round($reviews->avg('rating'), 1) : 0;
                                $fullStars = floor($averageProductRating);
                                $halfStar = ($averageProductRating - $fullStars) >= 0.5 ? true : false;
                            @endphp

                            <span class="me-2 rating-stars">
                                @for($i = 1; $i <= 5; $i++)
                                    @if ($i <= $fullStars)
                                        <i class="fa fa-star text-warning star-large"></i> <!-- Full star -->
                                    @elseif($halfStar && $i == $fullStars + 1)
                                        <i class="fa fa-star-half-alt text-warning star-large"></i> <!-- Half star -->
                                    @else
                                        <i class="fa fa-star text-muted star-large"></i> <!-- Empty star -->
                                    @endif
                                @endfor
                            </span>
                            <span class="text-muted fs-5">({{ $reviews->count() }} Reviews)</span>
                        </div>

                        <hr>
                        <p class="product-path">Home / Collection / {{ $product->Category->name }} / {{ $product->subcategory->name }} / {{ $product->name }}</p>
                        <div class="d-flex">
                            <span class="selling-price">₹{{ $product->selling_price }}</span>
                            <span class="original-price">₹{{ $product->original_price }}</span>
                        </div>
                        <div class="mt-2">
                            @if ($product->productColors->count() > 0)
                                @foreach ($product->productColors as $colorItem)
                                    <label class="colorSelectionLabel" style="background-color:{{ $colorItem->color->code }}"
                                        wire:click="colorSelected({{ $colorItem->id }})">
                                        {{ $colorItem->color->name }}
                                    </label>
                                @endforeach
                                <div class="mt-2">
                                    @if ($this->productColorSelectedQuantity == 'Out of Stock')
                                        <label class="label-stock bg-danger">Out of Stock</label>
                                    @elseif($this->productColorSelectedQuantity > 0)
                                        <label class="label-stock bg-success">In Stock</label>
                                    @endif
                                </div>
                            @else
                                @if ($product->quantity > 0)
                                    <label class="label-stock bg-success">In Stock</label>
                                @else
                                    <label class="label-stock bg-danger">Out of Stock</label>
                                @endif
                            @endif
                        </div>

                        <div class="mt-3">
                            @auth
                            <div class="quantity-selector">
                                <span class="quantity-btn" wire:click="decreamentQuantity">
                                    <i class="fa fa-minus"></i>
                                </span>
                                <input type="text" wire:model="quantityCount" value="{{ $this->quantityCount }}" class="input-quantity" />
                                <span class="quantity-btn" wire:click="increamentQuantity">
                                    <i class="fa fa-plus"></i>
                                </span>
                            </div>
                            @endauth
                        </div>

                        <div class="mt-3">
                            <button type="button" wire:click="addToCart({{ $product->id }})" class="btn">
                                <i class="fa fa-shopping-cart"></i> Add to Cart
                            </button>
                            <button type="button" wire:click="addToWishList({{ $product->id }})" class="btn">
                                <i class="fa fa-heart"></i> Add to Wishlist
                            </button>
                        </div>

                        <div class="mt-4">
                            <h5>Small Description</h5>
                            <p>{!! $product->small_description !!}</p>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Description Section --}}
            <div class="row mt-4">
                <div class="col-md-12">
                    <div class="card shadow-sm border-0">
                        <div class="card-header text-white" style="background-color:{{$theme->background_color}}; color:{{$theme->text_color}};">
                            <h4 class="mb-0">Product Description</h4>
                        </div>
                        <div class="card-body p-4">
                            <p class="fs-5 text-secondary" id="shortDescription">
                                {!! Str::limit(strip_tags($product->description), 500) !!}
                            </p>
                            <p class="fs-5 text-secondary d-none" id="fullDescription">
                                {!! $product->description !!}
                            </p>
                            @if(strlen(strip_tags($product->description)) > 500)
                                <button class="btn mt-2" id="readMoreBtn" onclick="toggleDescription()" style="background-color:{{$theme->button_color}}; color:{{$theme->text_color}};">Read More</button>
                            @endif
                        </div>
                    </div>
                </div>
            </div>

            @if($recommendedProducts->count() > 0)
            <div class="row mt-5" wire:ignore>
                <div class="col-md-12">
                    <h4>Combo Deals</h4>
                    <div class="underline mb-4"></div>
                </div>

                <div class="col-md-12">
                    <div class="owl-carousel owl-theme combo-carousel">
                        @foreach($recommendedProducts as $productItem)
                            <div class="item">
                                <div class="combo-deal-card p-4 border rounded shadow-sm">
                                    <div class="row align-items-center">
                                        <!-- Current Product -->
                                        <div class="col-md-5">
                                            <div class="product-card text-center">
                                                <div class="product-card-img position-relative">
                                                    <label class="stock bg-danger position-absolute top-0 start-0 m-2">Current</label>
                                                    @if ($productItem->product->productImages->count() > 0)
                                                        <a href="{{ url('/collection/'.$productItem->product->category->slug.'/'.$productItem->product->subcategory->slug.'/'.$productItem->product->slug) }}">
                                                            <img src="{{ asset($productItem->product->productImages[0]->image) }}" alt="{{ $productItem->product->name }}" class="img-fluid">
                                                        </a>
                                                    @endif
                                                </div>
                                                <div class="product-card-body mt-3">
                                                    <p class="product-brand">{{ $productItem->product->brand }}</p>
                                                    <h5 class="product-name" >
                                                        <a href="{{ url('/collection/'.$productItem->product->category->slug.'/'.$productItem->product->subcategory->slug.'/'.$productItem->product->slug) }}" class="text-decoration-none">
                                                            {{ $productItem->product->name }}
                                                        </a>
                                                    </h5>
                                                    <div class="rating mb-2">
                                                        @php
                                                            $approvedReviews = $productItem->product->reviews->where('approved', true);
                                                            $averageRating = $approvedReviews->count() > 0 ? round($approvedReviews->avg('rating'), 1) : 0;
                                                            $fullStars = floor($averageRating);
                                                            $halfStar = ($averageRating - $fullStars) >= 0.5;
                                                        @endphp
                                                        <span class="fs-6 text-warning">
                                                            @for($i = 1; $i <= 5; $i++)
                                                                @if ($i <= $fullStars)
                                                                    <i class="fa fa-star"></i>
                                                                @elseif($halfStar && $i == $fullStars + 1)
                                                                    <i class="fa fa-star-half-alt"></i>
                                                                @else
                                                                    <i class="fa fa-star text-muted"></i>
                                                                @endif
                                                            @endfor
                                                        </span>
                                                        <span class="ms-2 review-text">({{ $approvedReviews->count() }} Reviews)</span>
                                                    </div>
                                                    <div class="price">
                                                        <span class="selling-price fw-bold">₹{{ $productItem->product->selling_price }}</span>
                                                        <span class="original-price ms-2">₹{{ $productItem->product->original_price }}</span>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>

                                        <!-- Plus Symbol -->
                                        <div class="col-md-2 text-center">
                                            <span class="fs-4 fw-bold">+</span>
                                        </div>

                                        <!-- Recommended Product -->
                                        <div class="col-md-5">
                                            <div class="product-card text-center">
                                                <div class="product-card-img position-relative">
                                                    <label class="stock bg-danger position-absolute top-0 start-0 m-2">Recommended</label>
                                                    @if ($productItem->recommendedProduct->productImages->count() > 0)
                                                        <a href="{{ url('/collection/'.$productItem->recommendedProduct->category->slug.'/'.$productItem->recommendedProduct->subcategory->slug.'/'.$productItem->recommendedProduct->slug) }}">
                                                            <img src="{{ asset($productItem->recommendedProduct->productImages[0]->image) }}" alt="{{ $productItem->recommendedProduct->name }}" class="img-fluid">
                                                        </a>
                                                    @endif
                                                </div>
                                                <div class="product-card-body mt-3">
                                                    <p class="product-brand">{{ $productItem->recommendedProduct->brand }}</p>
                                                    <h5 class="product-name">
                                                        <a href="{{ url('/collection/'.$productItem->recommendedProduct->category->slug.'/'.$productItem->recommendedProduct->subcategory->slug.'/'.$productItem->recommendedProduct->slug) }}" >
                                                            {{ $productItem->recommendedProduct->name }}
                                                        </a>
                                                    </h5>
                                                    <div class="rating mb-2">
                                                        @php
                                                            $approvedReviews = $productItem->recommendedProduct->reviews->where('approved', true);
                                                            $averageRating = $approvedReviews->count() > 0 ? round($approvedReviews->avg('rating'), 1) : 0;
                                                            $fullStars = floor($averageRating);
                                                            $halfStar = ($averageRating - $fullStars) >= 0.5;
                                                        @endphp
                                                        <span class="fs-6 text-warning">
                                                            @for($i = 1; $i <= 5; $i++)
                                                                @if ($i <= $fullStars)
                                                                    <i class="fa fa-star"></i>
                                                                @elseif($halfStar && $i == $fullStars + 1)
                                                                    <i class="fa fa-star-half-alt"></i>
                                                                @else
                                                                    <i class="fa fa-star text-muted"></i>
                                                                @endif
                                                            @endfor
                                                        </span>
                                                        <span class="ms-2 review-text">({{ $approvedReviews->count() }} Reviews)</span>
                                                    </div>
                                                    <div class="price">
                                                        <span class="selling-price fw-bold">₹{{ $productItem->recommendedProduct->selling_price }}</span>
                                                        <span class="original-price ms-2">₹{{ $productItem->recommendedProduct->original_price }}</span>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Total Price and Add to Cart Button -->
                                    <div class="row mt-4">
                                        <div class="col-md-12 text-center">
                                            <div class="total-price mb-3">
                                                <span class="fw-bold">Total Selling Price: ₹{{ $productItem->product->selling_price + $productItem->recommendedProduct->selling_price }}</span>
                                                <span class="text-muted text-decoration-line-through ms-3">Total Original Price: ₹{{ $productItem->product->original_price + $productItem->recommendedProduct->original_price }}</span>
                                            </div>
                                            <form wire:submit.prevent="addComboToCart({{ $productItem->product->id }}, {{ $productItem->recommendedProduct->id }})" method="POST">
                                                @csrf
                                                <button type="submit" class="btn btn-primary w-50">Add Combo to Cart</button>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
            @else
                {{-- <div class="row mt-5">
                    <div class="col-md-12">
                        <div class="p-2 text-center">
                            <h4>No Combo Deals Available</h4>
                        </div>
                    </div>
                </div> --}}
            @endif


            {{-- Review Section --}}
            <div class="row mt-4" wire:ignore>
                <div class="col-md-12">
                    <div class="card shadow-sm border-0">
                        <div class="card-header d-flex justify-content-between align-items-center" style="background-color:{{$theme->background_color}}; color:{{$theme->text_color}};">
                            <h4 class="mb-0">Customer Reviews</h4>
                            <span class="fs-5">⭐ {{ number_format($averageProductRating, 1) }} / 5</span>
                        </div>
                        <div class="card-body bg-light p-4">
                            @if ($reviews->count() > 0)
                                @foreach ($reviews->take($reviewLimit) as $review)
                                    <div class="mb-4 p-3 bg-white rounded shadow-sm">
                                        <strong class="fs-5 text-dark">{{ $review->user->name }}</strong>
                                        <span class="text-muted"> - {{ $review->created_at->format('d M, Y') }}</span>
                                        <br>
                                        <span class="fs-4 text-warning">
                                            @for($i = 1; $i <= 5; $i++)
                                                <i class="fa fa-star{{ $i <= $review->rating ? '' : '-o' }}"></i>
                                            @endfor
                                        </span>
                                        <p class="mt-2 text-secondary">{{ $review->review }}</p>
                                    </div>
                                @endforeach

                                @if($reviews->count() > $reviewLimit)
                                    <div class="text-center mt-3">
                                        <button class="btn btn-primary" wire:click="loadMoreReviews">Show More Reviews</button>
                                    </div>
                                @endif
                            @else
                                <p class="text-center fs-5 text-muted">No reviews yet. Be the first to review this product after purchasing It!</p>
                            @endif
                        </div>
                    </div>
                </div>
            </div>



            {{-- Related Products Section --}}
            <div class="row" wire:ignore>
                @if($categoryRelatedProducts && count($categoryRelatedProducts) > 0)
                <div class="col-md-12 mt-5">
                    <h4>{{$product->category->name}} Related Products</h4>
                    <div class="underline mb-4"></div>
                </div>
                    <div class="col-md-12">
                        <div class="owl-carousel owl-theme four-carousel">
                            @foreach($categoryRelatedProducts as $productItem)
                                <div class="item">
                                    <div class="product-card">
                                        <div class="product-card-img">
                                            <label class="stock bg-danger">Trending</label>
                                            @if($productItem->productImages->count() > 0)
                                                <a href="{{ url('/collection/'.$productItem->category->slug.'/'.$productItem->subcategory->slug.'/'.$productItem->slug) }}">
                                                    <img src="{{ asset($productItem->productImages[0]->image) }}" alt="{{ $productItem->name }}">
                                                </a>
                                            @endif
                                        </div>
                                        <div class="product-card-body">
                                            <p class="product-brand">{{ $productItem->brand }}</p>
                                            <h5 class="product-name">
                                                <a href="{{ url('/collection/'.$productItem->category->slug.'/'.$productItem->subcategory->slug.'/'.$productItem->slug) }}">
                                                    {{ $productItem->name }}
                                                </a>
                                            </h5>
                                            <div>
                                                <span class="selling-price">₹{{ $productItem->selling_price }}</span>
                                                <span class="original-price">₹{{ $productItem->original_price }}</span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @else
                    {{-- <div class="col-md-12">
                        <div class="p-2">
                            <h4>No Products Available</h4>
                        </div>
                    </div> --}}
                @endif

                {{-- Repeat for Subcategory Related Products --}}

                @if($subcategoryRelatedProducts && count($subcategoryRelatedProducts) > 0)
                <div class="col-md-12 ">
                    <h4>{{$product->subcategory->name}} Related Products</h4>
                    <div class="underline mb-4"></div>
                </div>
                    <div class="col-md-12">
                        <div class="owl-carousel owl-theme four-carousel">
                            @foreach($subcategoryRelatedProducts as $productItem)
                                <div class="item">
                                    <div class="product-card">
                                        <div class="product-card-img">
                                            <label class="stock bg-danger">Trending</label>
                                            @if($productItem->productImages->count() > 0)
                                                <a href="{{ url('/collection/'.$productItem->category->slug.'/'.$productItem->subcategory->slug.'/'.$productItem->slug) }}">
                                                    <img src="{{ asset($productItem->productImages[0]->image) }}" alt="{{ $productItem->name }}">
                                                </a>
                                            @endif
                                        </div>
                                        <div class="product-card-body">
                                            <p class="product-brand">{{ $productItem->brand }}</p>
                                            <h5 class="product-name">
                                                <a href="{{ url('/collection/'.$productItem->category->slug.'/'.$productItem->subcategory->slug.'/'.$productItem->slug) }}">
                                                    {{ $productItem->name }}
                                                </a>
                                            </h5>
                                            <div>
                                                <span class="selling-price">₹{{ $productItem->selling_price }}</span>
                                                <span class="original-price">₹{{ $productItem->original_price }}</span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @else
                    {{-- <div class="col-md-12">
                        <div class="p-2">
                            <h4>No Products Available</h4>
                        </div>
                    </div> --}}
                @endif

                {{-- Repeat for Brand Related Products --}}
                @if($brandRelatedProducts && count($brandRelatedProducts) > 0)
                <div class="col-md-12 mt-5">
                    <h4>{{$product->brand}} Related Products</h4>
                    <div class="underline mb-4"></div>
                </div>
                    <div class="col-md-12 mt-5">
                        <div class="owl-carousel owl-theme four-carousel">
                            @foreach($brandRelatedProducts as $productItem)
                                <div class="item">
                                    <div class="product-card">
                                        <div class="product-card-img">
                                            <label class="stock bg-danger">Trending</label>
                                            @if($productItem->productImages->count() > 0)
                                                <a href="{{ url('/collection/'.$productItem->category->slug.'/'.$productItem->subcategory->slug.'/'.$productItem->slug) }}">
                                                    <img src="{{ asset($productItem->productImages[0]->image) }}" alt="{{ $productItem->name }}">
                                                </a>
                                            @endif
                                        </div>
                                        <div class="product-card-body">
                                            <p class="product-brand">{{ $productItem->brand }}</p>
                                            <h5 class="product-name">
                                                <a href="{{ url('/collection/'.$productItem->category->slug.'/'.$productItem->subcategory->slug.'/'.$productItem->slug) }}">
                                                    {{ $productItem->name }}
                                                </a>
                                            </h5>
                                            <div>
                                                <span class="selling-price">₹{{ $productItem->selling_price }}</span>
                                                <span class="original-price">₹{{ $productItem->original_price }}</span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @else
                    {{-- <div class="col-md-12">
                        <div class="p-2">
                            <h4>No Products Available</h4>
                        </div>
                    </div> --}}
                @endif
            </div>




        </div>
    </div>

</div>


@push('scripts')
<script>
    $(function(){
        $("#exzoom").exzoom({
            "navWidth": 60,
            "navHeight": 60,
            "navItemNum": 5,
            "navItemMargin": 7,
            "navBorder": 1,
            "autoPlay": false,
            "autoPlayTimeout": 2000
        });
    });

    function toggleDescription() {
        document.getElementById("shortDescription").classList.toggle("d-none");
        document.getElementById("fullDescription").classList.toggle("d-none");
        let button = document.getElementById("readMoreBtn");
        button.innerText = button.innerText === "Read More" ? "Read Less" : "Read More";
    }

    $(document).ready(function(){
        $('.four-carousel').owlCarousel({
            loop: true,
            margin: 10,
            dots: true,
            nav: false,
            autoplay: true,
            autoplayTimeout: 3000,
            autoplayHoverPause: true,
            responsive: {
                0: { items: 1 },
                600: { items: 3 },
                1000: { items: 4 }
            }
        });
        $(".combo-carousel").owlCarousel({
            items: 1,               // Number of items to display
            // loop: true,             // Loop the items
            margin: 10,             // Space between items
            autoplay: true,         // Auto scroll
            autoplayTimeout: 5000,  // Time between auto scrolls
            nav: true,              // Show next/prev arrows
            dots: true,             // Show dots for navigation
            responsive: {
            0: {
                items: 1            // Show 1 item on mobile
            },
            768: {
                items: 1        // Show 2 items on tablet
            },
            1024: {
                items: 2            // Show 3 items on desktop
            }
            }
        });
    });
</script>
@endpush

