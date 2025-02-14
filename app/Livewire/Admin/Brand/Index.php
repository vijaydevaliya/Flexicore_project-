<?php

namespace App\Livewire\Admin\Brand;

use App\Models\Brand;
use Livewire\Component;
use App\Models\Category;
use Illuminate\Support\Str;
use App\Models\Subcategory;
use Livewire\WithPagination;


class Index extends Component
{
    use WithPagination;
    protected $paginationTheme = 'bootstrap';

    public $name, $slug, $status , $brand_id ,$category_id,$subcategory_id, $subcategories;
    protected $rules = [
        'name' => 'required|string|max:255',
        'slug' => 'required|string|max:255',
        'category_id' => 'required|integer',
        'subcategory_id' => 'required|integer',
        'status' => 'nullable|boolean',
    ];


    public function resetInput()
    {
        $this->name = NULL;
        $this->slug = NULL;
        $this->status = NULL;
        $this->brand_id = NULL;
        $this->category_id = NULL;
        $this->subcategory_id = NULL;
    }

    public function storeBrand()
    {
        $validatedData = $this->validate();
        Brand::create([
            'name' => $this->name,
            'slug' => Str::slug($this->slug),
            'status' => $this->status ? '1' : '0',
            'category_id' => $this->category_id,
            'subcategory_id' => $this->subcategory_id

        ]);

        session()->flash('message', 'Brand added successfully');
        $this->resetInput();
        $this->dispatch('closeModal');
    }

    public function closeModal() // Changed method name to closeModal
    {
        $this->resetInput();
        $this->dispatch('closeModal'); // Added dispatch to close modal
    }

    public function openmodal()
    {
        $this->resetInput();
    }

    public function editBrand(int $brand_id)
    {
        $this->brand_id = $brand_id;
        $brand = Brand::findOrFail($brand_id);
        $this->name = $brand->name;
        $this->slug = $brand->slug;
        $this->status = $brand->status;
        $this->category_id = $brand->category_id;
        $this->subcategory_id = $brand->subcategory_id; // Fetch subcategory for edit


    }

    public function updateBrand()
    {

        $validatedData = $this->validate();
        Brand::findOrFail($this->brand_id)->update([
            'name' => $this->name,
            'slug' => Str::slug($this->slug),
            'status' => $this->status ? '1' : '0',
            'category_id' => $this->category_id,
            'subcategory_id' => $this->subcategory_id,

        ]);

        session()->flash('message', 'Brand Updated successfully');
        $this->resetInput();
        $this->dispatch('closeModal');
    }

    public function deleteBrand($brand_id)
    {
        $this->brand_id = $brand_id;

    }

    public function destroyBrand()
    {
        Brand::findOrFail($this->brand_id)->delete();
        session()->flash('message', 'Brand Deleted successfully');
        $this->resetInput();
        $this->dispatch('closeModal');

    }



    public function render()
    {
        $categories = Category::where('status','0')->get();
        $brands = Brand::orderBy('id','DESC')->get();
        return view('livewire.admin.brand.index', ['brands' => $brands, 'categories' => $categories])
            ->extends('layouts.admin')
            ->section('content');
    }
}
