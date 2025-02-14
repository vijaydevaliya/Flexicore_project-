<?php
namespace App\Livewire\Frontend;

use Livewire\Component;
use Illuminate\Support\Facades\Auth;
use App\Models\Wishlist;

class WishlistCount extends Component
{
    public $wishlistCount = 0;

    protected $listeners = ['wishlistAddedUpdated' => 'checkWishlistCount'];

    public function checkWishlistCount()
    {
        if (Auth::check()) {
           return Wishlist::where('user_id', Auth::user()->id)->count();
        } else {
            return 0;
        }
    }

    public function render()
    {

        $this->wishlistCount = $this->checkWishlistCount();

        return view('livewire.frontend.wishlist-count', [
            'wishlistCount' => $this->wishlistCount,
        ]);
    }
}

