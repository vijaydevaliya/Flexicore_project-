<?php

namespace App\Livewire\Frontend\Product;

use Livewire\Component;
use Illuminate\Support\Facades\Auth;
use App\Models\Wishlist;
use App\Models\Cart ;
use App\Models\Review;
use App\Models\Product;
use App\Models\ProductRecommendation;

class View extends Component
{

    public $category,$subcategory,$product,$productColorSelectedQuantity,$quantityCount=1,$productColorId;
    public $reviews,$reviewLimit = 10;

    public function addComboToCart(int $mainProductId, int $recommendedProductId)
    {
        if (Auth::check()) {
            // Fetch the main and recommended product details
            $mainProduct = Product::find($mainProductId);
            $recommendedProduct = Product::find($recommendedProductId);

            if (!$mainProduct || !$recommendedProduct) {
                $this->dispatch('message', [
                    'text' => 'One or both products do not exist.',
                    'type' => 'error',
                    'status' => 401
                ]);
                return;
            }

            // Check if both products exist in stock
            if ($mainProduct->quantity < 1) {
                $this->dispatch('message', [
                    'text' => 'Main product is out of stock.',
                    'type' => 'error',
                    'status' => 401
                ]);
                return;
            }

            if ($recommendedProduct->quantity < 1) {
                $this->dispatch('message', [
                    'text' => 'Recommended product is out of stock.',
                    'type' => 'error',
                    'status' => 401
                ]);
                return;
            }

            // Check if the main product already exists in the cart
            $mainProductInCart = Cart::where('user_id', auth()->user()->id)
                ->where('product_id', $mainProductId)
                ->exists();

            // Check if the recommended product already exists in the cart
            $recommendedProductInCart = Cart::where('user_id', auth()->user()->id)
                ->where('product_id', $recommendedProductId)
                ->exists();

            if ($mainProductInCart && $recommendedProductInCart) {
                // Both products are already in the cart
                $this->dispatch('message', [
                    'text' => 'Both products are already in the cart.',
                    'type' => 'info',
                    'status' => 401
                ]);
                return;
            }

            // If one of the products is not in the cart, add them
            if (!$mainProductInCart) {
                // Add the main product to the cart
                Cart::create([
                    'user_id' => auth()->user()->id,
                    'product_id' => $mainProductId,
                    'quantity' => 1, // Default quantity for the combo
                ]);
            }

            if (!$recommendedProductInCart) {
                // Add the recommended product to the cart
                Cart::create([
                    'user_id' => auth()->user()->id,
                    'product_id' => $recommendedProductId,
                    'quantity' => 1, // Default quantity for the combo
                ]);
            }

            $this->dispatch('CartAddedUpdated');
            $this->dispatch('message', [
                'text' => 'Combo deal added to cart successfully.',
                'type' => 'success',
                'status' => 200
            ]);
        } else {
            $this->dispatch('message', [
                'text' => 'Please log in to add combo deal to cart.',
                'type' => 'error',
                'status' => 401
            ]);
        }
    }
    

    public function addToCart(int $productId)
    {
        if(Auth::check())
        {
            if($this->product->where('id',$productId)->where('status','0')->exists())
            {

                if($this->product->productColors()->count() > 1)
                {
                    // dd("product color");
                         if($this->productColorSelectedQuantity != NULL)
                        {
                            if(Cart::where('user_id',auth()->user()->id)->where('product_id',$productId)->where('product_color_id',$this->productColorId)->exists())
                            {
                                $this->dispatch('message',[
                                    'text' => 'Product Already Added in Cart',
                                    'type' => 'error',
                                    'status' => 401
                                ]);
                            }
                            else{
                                $productColor = $this->product->productColors()->where('id',$this->productColorId)->first();
                                if($productColor->quantity > 0)
                                {
                                    if($productColor->quantity >= $this->quantityCount)
                                    {
                                        //insert to add to cart with product colors
                                        Cart::create([
                                            'user_id' => auth()->user()->id,
                                            'product_id' => $productId,
                                            'product_color_id' =>$this->productColorId,
                                            'quantity' => $this->quantityCount
                                        ]);
                                        $this->dispatch("CartAddedUpdated");
                                        $this->dispatch('message',[
                                            'text' => 'Product Added to Cart Successfully',
                                            'type' => 'success',
                                            'status' => 200
                                        ]);
                                    }
                                    else
                                    {
                                        $this->dispatch('message',[
                                            'text' => 'Only '.$productColor->quantity.' Qunatity Available',
                                            'type' => 'error',
                                            'status' => 401
                                        ]);
                                    }
                                }
                                else{
                                    $this->dispatch('message',[
                                        'text' => 'Out of Stock',
                                        'type' => 'warning',
                                        'status' => 401
                                    ]);
                                }
                            }

                        }
                        else{
                            $this->dispatch('message',[
                                'text' => 'Select Your Product Color',
                                'type' => 'warning',
                                'status' => 401
                            ]);
                        }
                }
                else{

                    if(Cart::where('user_id',auth()->user()->id)->where('product_id',$productId)->exists())
                    {
                        $this->dispatch('message',[
                            'text' => 'Product Already Added in Cart',
                            'type' => 'error',
                            'status' => 401
                        ]);
                    }
                    else{
                        if($this->product->quantity > 0)
                        {


                            if($this->product->quantity >= $this->quantityCount)
                            {
                                //insert to add to cart without product colors
                                Cart::create([
                                    'user_id' => auth()->user()->id,
                                    'product_id' => $productId,
                                    'quantity' => $this->quantityCount
                                ]);
                                $this->dispatch("CartAddedUpdated");
                                $this->dispatch('message',[
                                    'text' => 'Product Added to Cart Successfully',
                                    'type' => 'success',
                                    'status' => 200
                                ]);
                            }
                            else
                            {
                                $this->dispatch('message',[
                                    'text' => 'Only '.$this->product->quantity.' Qunatity Available',
                                    'type' => 'error',
                                    'status' => 401
                                ]);
                            }

                        }
                        else
                        {
                            $this->dispatch('message',[
                                'text' => 'Out of Stock',
                                'type' => 'error',
                                'status' => 401
                            ]);
                        }
                    }

                }



            }
            else
            {
                $this->dispatch('message',[
                    'text' => 'Product does not exists or may be hidden',
                    'type' => 'error',
                    'status' => 401
                ]);
            }
        }
        else{
            $this->dispatch('message',[
                'text' => 'Please Log in To Add to Cart',
                'type' => 'error',
                'status' => 401
            ]);
        }
    }

    public function increamentQuantity()
    {
        if($this->quantityCount < 10){
             $this->quantityCount++;
        }
        else{
            $this->dispatch('message',[
                'text' => 'Maximum You Can Buy 10 Quantity',
                'type' => 'warning',
                'status' => 401
            ]);

        }
    }

    public function decreamentQuantity()
    {
        if($this->quantityCount > 1){
            $this->quantityCount--;
       }
       else{
        $this->dispatch('message',[
            'text' => 'Minimu You Can Buy 1 Quantity',
            'type' => 'warning',
            'status' => 401
        ]);
       }
    }


    public function addToWishList($productId)
    {
        if(Auth::check())
        {
            if(Wishlist::where('user_id',auth()->user()->id)->where('product_id',$productId)->exists())
            {
                // session()->flash('message','Product Already added to Wishlist');
                $this->dispatch('message',[
                    'text' => 'Product Already added to Wishlist',
                    'type' => 'info',
                    'status' => 401
                ]);
                return false;
            }
            else{
                Wishlist::create([
                    'user_id' => auth()->user()->id,
                    'product_id' => $productId
                ]);
                $this->dispatch('wishlistAddedUpdated');
                // session()->flash('message','Product successfully added to Wishlist');
                $this->dispatch('message',[
                    'text' => 'Product successfully added to Wishlist',
                    'type' => 'success',
                    'status' => 200
                ]);
            }

        }
        else{
            // session()->flash('message','please login to continue..');
            $this->dispatch('message',[
                'text' => 'please login To Add to Wishlist..',
                'type' => 'error',
                'status' => 401
            ]);
            return false;
        }
    }


    public function colorSelected($productColorId)
    {
        // dd($productColorId);
        $this->productColorId = $productColorId;
       $productColor = $this->product->productColors()->where('id',$productColorId)->first();
        $this->productColorSelectedQuantity = $productColor->quantity;


        if($this->productColorSelectedQuantity == 0)
        {
            $this->productColorSelectedQuantity = 'Out of Stock';
        }
    }

    public function mount($category,$product){
        $this->category = $category;
        $this->product = $product;
        $this->reviews = Review::where('product_id', $product->id)->where('approved',true)->latest()->get();


    }


    public function loadMoreReviews()
    {
        $this->reviewLimit += 10;
    }

    public function render()
    {

        $categoryRelatedProducts = Product::where('category_id', $this->product->category_id)
        ->where('id', '!=', $this->product->id)->where('status','0')
        ->get();

        // Fetch related products by subcategory
        $subcategoryRelatedProducts = Product::where('subcategory_id', $this->product->subcategory_id)
                ->where('id', '!=', $this->product->id)->where('status','0')
                ->get();

        // Fetch related products by brand
        $brandRelatedProducts = Product::where('brand', $this->product->brand)
        ->where('id', '!=', $this->product->id)->where('status','0')
        ->get();

        $recommendedProducts = ProductRecommendation::where('product_id', $this->product->id)
        ->with('recommendedProduct')
        ->get();

        return view('livewire.frontend.product.view',[
            'category' => $this->category,
            'product' => $this->product,
            'subcategory' => $this->subcategory,
            'reviews' =>$this->reviews,
            'brandRelatedProducts' => $brandRelatedProducts,
            'subcategoryRelatedProducts' => $subcategoryRelatedProducts,
            'categoryRelatedProducts' => $categoryRelatedProducts,
            'recommendedProducts' => $recommendedProducts,


        ]);
    }
}
