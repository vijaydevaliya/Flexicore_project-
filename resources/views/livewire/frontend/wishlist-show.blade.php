<div>
    <div class="py-3 py-md-5 bg-light">
        <div class="container">

            <div class="row">
                <div class="col-md-12">
                    <div class="shopping-cart">

                        <div class="cart-header d-none d-sm-none d-mb-block d-lg-block">
                            <div class="row">
                                <div class="col-md-6">
                                    <h4>Products</h4>
                                </div>
                                <div class="col-md-3">
                                    <h4>Price</h4>
                                </div>

                                <div class="col-md-3">
                                    <h4>Remove</h4>
                                </div>
                            </div>
                        </div>

                        @forelse ($wishlist as $wishlistItem)
                        @if ($wishlistItem->product)

                        <div class="cart-item">
                            <div class="row">
                                <div class="col-md-6 my-auto">
                                    <a href="{{ url('/collection/'.$wishlistItem->product->category->slug.'/'.$wishlistItem->product->slug) }}">
                                        <label class="product-name">
                                            <img src="{{$wishlistItem->product->productImages[0]->image}}" style="width: 50px; height: 50px" alt="">
                                           {{$wishlistItem->product->name}}
                                        </label>
                                    </a>

                                </div>
                                <div class="col-md-3 my-auto">
                                    <label class="price">₹{{$wishlistItem->product->selling_price}} </label>
                                </div>

                                <div class="col-md-3 col-12 my-auto">
                                    <div class="remove">
                                        <button type="button" wire:click="removeWishlistItem({{$wishlistItem->id}})" class="btn btn-danger btn-sm">
                                            <span wire:loading.remove wire:target="removeWishlistItem({{$wishlistItem->id}})">
                                                 <i class="fa fa-trash"></i> Remove
                                            </span>
                                            <span wire:loading wire:target="removeWishlistItem({{$wishlistItem->id}})">
                                                <i class="fa fa-trash"></i>Removing...
                                            </span>
                                        </button>
                                            <!-- Move to Cart Button for Each Item -->
                                        <button type="button" wire:click="moveToCart({{$wishlistItem->id}})" style="color:{{$theme->text_color}}; background-color:{{$theme->button_color}};" class="btn btn-sm">
                                            <span wire:loading.remove wire:target="moveToCart({{$wishlistItem->id}})">
                                                <i class="fa fa-cart-plus"></i> Move to Cart
                                            </span>
                                            <span wire:loading wire:target="moveToCart({{$wishlistItem->id}})">
                                                <i class="fa fa-cart-arrow-down"></i> Adding...
                                            </span>
                                        </button>
                                    </div>


                                </div>
                            </div>
                        </div>

                        @endif
                        @empty
                            <h4>No Product In Wishlist</h4>
                        @endforelse

                        <!-- Move All to Cart Button -->
                        @if($wishlist->count() > 0)
                        <div class="text-end mt-3">
                            <button type="button" wire:click="moveAllToCart" class="btn btn-sm" style="color:{{$theme->text_color}}; background-color:{{$theme->secondary_color}};">
                                <i class="fa fa-shopping-cart"></i> Move All to Cart
                            </button>
                        </div>
                        @endif

                    </div>
                </div>
            </div>

        </div>
    </div>
</div>
