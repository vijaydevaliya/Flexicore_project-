<?php

namespace App\Livewire\Frontend\Subcategory;

use Livewire\Component;
use App\Models\Product;
class Index extends Component
{
    public $products,$subcategory, $brandInputs = [] ,$priceInput;

    protected $queryString = [
        'brandInputs' => ['except' => '', 'as' => 'brand'],
        'priceInput' => ['except' => '', 'as' => 'price']

    ];

    public function mount($products,$subcategory)
    {
        $this->products = $products;
        $this->subcategory = $subcategory;
    }

    public function toggleBrand($brandName)
    {

        if (in_array($brandName, $this->brandInputs)) {

            $this->brandInputs = array_diff($this->brandInputs, [$brandName]);
        } else {

            $this->brandInputs[] = $brandName;
        }
    }

    public function togglePrice($priceOption)
    {
        $this->priceInput = $priceOption;
    }

    public function render()
    {

        $this->products = Product::where('subcategory_id',$this->subcategory->id)
            ->when($this->brandInputs, function ($q) {
                $q->whereIn('brand', $this->brandInputs);
            })
            ->when($this->priceInput, function ($q) {
                $q->when($this->priceInput == 'high-to-low', function ($q2) {
                        $q2->orderBy('selling_price','DESC');
                    })
                    ->when($this->priceInput == 'low-to-high', function ($q2) {
                        $q2->orderBy('selling_price','ASC');
                    });

            })
            ->where('status', '0')
            ->inRandomOrder()
            ->get();

        return view('livewire.frontend.subcategory.index');
    }
}
