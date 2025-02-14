<div>

    <div class="py-3 py-md-5">
        <div class="container">
            <h4>My  Cart</h4>
            <hr>
            <div class="row">
                <div class="col-md-12">
                    <div class="shopping-cart">

                        <div class="cart-header d-none d-sm-none d-mb-block d-lg-block">
                            <div class="row">
                                <div class="col-md-6">
                                    <h4>Products</h4>
                                </div>
                                <div class="col-md-1">
                                    <h4>Price</h4>
                                </div>
                                <div class="col-md-2">
                                    <h4>Quantity</h4>
                                </div>
                                <div class="col-md-1">
                                    <h4>Total</h4>
                                </div>
                                <div class="col-md-2">

                                    <h4>Remove</h4>
                                </div>
                            </div>
                        </div>

                        @forelse ($cart as $cartItem)
                            @if ($cartItem->product)

                            <div class="cart-item">
                                <div class="row">
                                    <div class="col-md-6 my-auto">
                                        <a href="{{url('/collection/'.$cartItem->product->category->slug.'/'.$cartItem->product->subcategory->slug.'/'.$cartItem->product->slug)}}">
                                            <label class="product-name">
                                                @if ($cartItem->product->productImages)
                                                    <img src="{{asset($cartItem->product->productImages[0]->image)}}" style="width: 50px; height: 50px" alt="">
                                                @else
                                                    <span>No Product Images</span>
                                                @endif
                                                {{$cartItem->product->name}}

                                                @if ($cartItem->productColor)
                                                        @if ($cartItem->productColor)
                                                            <span>- Color: {{$cartItem->productColor->color->name}}</span>
                                                        @endif
                                                @endif
                                            </label>
                                        </a>
                                    </div>
                                    <div class="col-md-1 my-auto">
                                        <label class="price">
                                            ₹{{$cartItem->product->selling_price}}
                                        </label>

                                    </div>
                                    <div class="col-md-2 col-7 my-auto">

                                        <div class="quantity">
                                            <div class="input-group">
                                                <button type="button" wire:loading.attr="disabled" wire:click="decrementQuantity({{$cartItem->id}})" class="btn btn1"><i class="fa fa-minus"></i></button>
                                                <input type="number" min="0" disabled  value="{{$cartItem->quantity}}" class="input-quantity" />
                                                <button type="button" wire:loading.attr="disabled" wire:click="incrementQuantity({{$cartItem->id}})" class="btn btn1"><i class="fa fa-plus"></i></button>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-1 my-auto">
                                        <label class="price">
                                            ₹{{$cartItem->total_price}}
                                        </label>
                                        @php
                                            $totalPrice += $cartItem->total_price;
                                        @endphp
                                    </div>
                                    <div class="col-md-2 col-5 my-auto">
                                        <div class="remove">
                                            <button type="button" wire:loading.attr="disabled" wire:click="removeCartItem({{$cartItem->id}})" class="btn btn-sm" style="background-color: {{$theme->button_color}}; color: {{$theme->text_color}}">
                                                <span wire:loading.remove  wire:target="removeCartItem({{$cartItem->id}})">
                                                    <i class="fa fa-trash"></i> Remove
                                                </span>
                                                <span wire:loading  wire:target="removeCartItem({{$cartItem->id}})">
                                                    <i class="fa fa-trash"></i> Removing...
                                                </span>

                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            @endif

                        @empty
                        <div>
                            No Cart Items Available
                        </div>
                        @endforelse


                    </div>
                </div>
            </div>

            <div class="row">
                <div class="col-md-8 my-md-auto mt-3">
                    <h4>
                        Get the beast deals & Offers <a href="{{url('/collection')}}" style="text-decoration:none; color:{{$theme->primary_color}} ">shop now</a>
                    </h4>
                </div>
                <div class="col-md-4 mt-3">
                    <div class="shadow-sm bg-white p-3 " style="color:{{$theme->secondary_color}};">
                        <h5>
                            Total :
                            <span class="float-end" >₹{{$totalPrice}}</span>
                        </h5>
                        <hr>
                        <a href="{{url('/checkout')}}" class="btn w-100" style="color:{{$theme->text_color}}; background-color:{{$theme->button_color}}; ">Checkout</a>
                    </div>
                </div>
            </div>

        </div>
    </div>
</div>
