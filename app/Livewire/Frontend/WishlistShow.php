<?php
namespace App\Livewire\Frontend;

use Livewire\Component;
use App\Models\Wishlist;
use App\Models\Cart;
use App\Models\Product;

class WishlistShow extends Component
{
    public function removeWishlistItem($wishlistId)
    {
        Wishlist::where('user_id', auth()->user()->id)->where('id', $wishlistId)->delete();
        $this->dispatch('wishlistAddedUpdated');

        $this->dispatch('message', [
            'text' => 'Wishlist Item Removed Successfully',
            'type' => 'success',
            'status' => 200
        ]);
    }

    // Method to move a single wishlist item to the cart
    public function moveToCart($wishlistId)
    {
        if (auth()->check()) {
            $wishlistItem = Wishlist::where('user_id', auth()->user()->id)->where('id', $wishlistId)->first();

            if ($wishlistItem) {
                $product = $wishlistItem->product;

                // Check if the product exists and is in stock
                if ($product && $product->quantity > 0) {
                    // Check if the product is already in the cart
                    $productInCart = Cart::where('user_id', auth()->user()->id)
                        ->where('product_id', $product->id)
                        ->exists();

                    if ($productInCart) {
                        $this->dispatch('message', [
                            'text' => 'Product already in the cart.',
                            'type' => 'info',
                            'status' => 401
                        ]);
                    } else {
                        // Add to the cart
                        Cart::create([
                            'user_id' => auth()->user()->id,
                            'product_id' => $product->id,
                            'quantity' => 1,  // Default quantity for the item
                        ]);

                        // Remove from wishlist
                        $wishlistItem->delete();


                        $this->dispatch('wishlistAddedUpdated');
                        $this->dispatch("CartAddedUpdated");
                        $this->dispatch('message', [
                            'text' => 'Product moved to cart successfully.',
                            'type' => 'success',
                            'status' => 200
                        ]);
                    }
                } else {
                    $this->dispatch('message', [
                        'text' => 'Product is out of stock.',
                        'type' => 'error',
                        'status' => 401
                    ]);
                }
            } else {
                $this->dispatch('message', [
                    'text' => 'Wishlist item not found.',
                    'type' => 'error',
                    'status' => 404
                ]);
            }
        } else {
            $this->dispatch('message', [
                'text' => 'Please log in to move products to cart.',
                'type' => 'error',
                'status' => 401
            ]);
        }
    }

    // Method to move all wishlist items to the cart
    public function moveAllToCart()
    {
        if (auth()->check()) {
            // Fetch all wishlist items for the logged-in user
            $wishlistItems = Wishlist::where('user_id', auth()->user()->id)->get();

            // Check if there are any items in the wishlist
            if ($wishlistItems->count() > 0) {
                $productsMoved = false; // Flag to check if any products were moved to the cart

                foreach ($wishlistItems as $wishlistItem) {
                    // Get the product associated with the wishlist item
                    $product = $wishlistItem->product;

                    // Check if the product exists and is in stock
                    if ($product && $product->quantity > 0) {
                        // Check if the product is already in the cart
                        $productInCart = Cart::where('user_id', auth()->user()->id)
                            ->where('product_id', $product->id)
                            ->exists();

                        if (!$productInCart) {
                            // Add the product to the cart
                            Cart::create([
                                'user_id' => auth()->user()->id,
                                'product_id' => $product->id,
                                'quantity' => 1,  // Default quantity for the item
                            ]);

                            // Remove the item from the wishlist after moving it to the cart
                            $wishlistItem->delete();

                            // Set the flag to true since we successfully moved a product to the cart
                            $productsMoved = true;
                        }
                    } else {
                        // Handle case when product is out of stock
                        $this->dispatch('message', [
                            'text' => 'One or more products are out of stock.',
                            'type' => 'warning',
                            'status' => 401
                        ]);
                    }
                }

                // Dispatch success or info message depending on whether any product was moved
                if ($productsMoved) {
                    $this->dispatch('wishlistAddedUpdated');
                    $this->dispatch("CartAddedUpdated");
                    $this->dispatch('message', [
                        'text' => 'All products that could be moved have been successfully added to your cart.',
                        'type' => 'success',
                        'status' => 200
                    ]);
                } else {
                    // If no products were moved, show that all were already in the cart
                    $this->dispatch('message', [
                        'text' => 'All products were already in your cart.',
                        'type' => 'info',
                        'status' => 401
                    ]);
                }
            } else {
                // If the wishlist is empty
                $this->dispatch('message', [
                    'text' => 'Your wishlist is empty.',
                    'type' => 'info',
                    'status' => 404
                ]);
            }
        } else {
            // If the user is not logged in
            $this->dispatch('message', [
                'text' => 'Please log in to move products to cart.',
                'type' => 'error',
                'status' => 401
            ]);
        }
    }



    public function render()
    {
        $wishlist = Wishlist::where('user_id', auth()->user()->id)->get();
        return view('livewire.frontend.wishlist-show', ['wishlist' => $wishlist]);
    }
}
