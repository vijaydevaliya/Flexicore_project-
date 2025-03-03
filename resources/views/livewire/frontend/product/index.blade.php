<div>
    <div class="row">

        <div class="col-md-3">
            <div class="filter-sidebar">
                @if ($category->brands)
                    <div class="card">
                        <div class="card-header">
                            <h4>Brands</h4>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                @foreach ($category->brands as $brandItem)
                                    <div class="col-5">
                                        <label class="d-flex flex-wrap">
                                            <input type="checkbox"
                                                wire:click="toggleBrand('{{ $brandItem->name }}')"
                                                {{ in_array($brandItem->name, $brandInputs) ? 'checked' : '' }} />
                                            {{$brandItem->name}}
                                        </label>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    </div>
                @endif
                <div class="card mt-3">
                    <div class="card-header">
                        <h4>Price</h4>
                    </div>
                    <div class="card-body">
                        <label class="d-block">
                            <input type="radio" name="priceSort" wire:click="togglePrice('high-to-low')"
                                {{ $priceInput == 'high-to-low' ? 'checked' : '' }} />
                            High to Low
                        </label>
                        <label class="d-block">
                            <input type="radio" name="priceSort" wire:click="togglePrice('low-to-high')"
                                {{ $priceInput == 'low-to-high' ? 'checked' : '' }} />
                            Low to High
                        </label>
                    </div>
                </div>
            </div>
        </div>




        <div class="col-md-9">
            <div class="row">
                @forelse($products as $productItem)
                    <div class="col-md-4">
                        <div class="product-card">
                            <div class="product-card-img">
                                @if($productItem->quantity > 0)
                                    <label class="stock bg-success">In Stock</label>
                                @else
                                    <label class="stock bg-danger">Out Of Stock</label>
                                @endif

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
                                        {{$productItem->name}}
                                    </a>
                                </h5>
                                <div class="d-flex align-items-center">
                                    <span class="fs-6 text-warning">
                                        @php
                                            $approvedReviews = $productItem->reviews->where('approved', true);
                                            $averageRating = $approvedReviews->count() > 0 ? round($approvedReviews->avg('rating'), 1) : 0;
                                            $fullStars = floor($averageRating);
                                            $halfStar = ($averageRating - $fullStars) >= 0.5;
                                        @endphp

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
                                    <span class="review-text ms-2">({{ $approvedReviews->count() }} Reviews)</span>
                                </div>
                                <div>
                                    <span class="selling-price">₹{{$productItem->selling_price}}</span>
                                    <span class="original-price">₹{{$productItem->original_price}}</span>
                                </div>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="col-md-12">
                        <div class="p-2">
                            <h4>No Products Available for {{ $category->name }}</h4>
                        </div>
                    </div>
                @endforelse
            </div>
        </div>
    </div>
</div>

@section('style')
<style>
.filter-sidebar {
    position: sticky;
    top: 30%;
    z-index: 1000;
}
</style>

@endsection

@push('scripts')
<script>
    // Animate the filter sidebar
    // gsap.from(".filter-sidebar", {
    //     x: -100,
    //     opacity: 0,
    //     duration: 0.8,
    //     ease: "power3.out",
    //     scrollTrigger: {
    //         trigger: ".filter-sidebar",
    //         start: "top 90%",
    //         toggleActions: "play none none reverse"
    //     }
    // });

    // Animate product name fade-in
    gsap.from(".product-name", {
        y: 50,
        opacity: 0,
        duration: 0.6,
        stagger: 0.2,
        ease: "power3.out",
        scrollTrigger: {
            trigger: ".product-name",
            start: "top 80%",
            toggleActions: "play none none reverse"
        }
    });

    // Animate 'Add to Cart' button
    gsap.from(".product-card-body button", {
        scale: 0.8,
        opacity: 0,
        duration: 0.5,
        stagger: 0.2,
        ease: "power3.out",
        scrollTrigger: {
            trigger: ".product-card-body button",
            start: "top 90%",
            toggleActions: "play none none reverse"
        }
    });

    // Animate product images
    gsap.from(".product-card-img img", {
        scale: 0.8,
        opacity: 0,
        duration: 0.7,
        ease: "power4.out",
        scrollTrigger: {
            trigger: ".product-card-img img",
            start: "top 80%",
            toggleActions: "play none none reverse"
        }
    });

    // Animate product card entries
    gsap.from(".product-card", {
        scale: 0.9,
        opacity: 0,
        duration: 0.5,
        stagger: 0.3,
        ease: "bounce.out",
        scrollTrigger: {
            trigger: ".product-card",
            start: "top 80%",
            toggleActions: "play none none reverse"
        }
    });

</script>
@endpush

