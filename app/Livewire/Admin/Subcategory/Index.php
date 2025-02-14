<?php

namespace App\Livewire\Admin\Subcategory;

use Livewire\Component;
use App\Models\Subcategory;
use App\Models\Category;
use Illuminate\Support\Facades\File;

class Index extends Component
{
    public $subcategory_id;
    public $showDeleteModal = false;

    public function deleteSubcategory($subcategory_id)
    {
        $this->subcategory_id = $subcategory_id;
        $this->showDeleteModal = true; // Open the modal
    }

    public function destroySubcategory()
    {
        $subcategory = Subcategory::find($this->subcategory_id);

        if ($subcategory) {
            $path = 'uploads/subcategory/' . $subcategory->image;
            if (File::exists($path)) {
                File::delete($path);
            }
            $subcategory->delete();
            session()->flash('message', 'Subcategory Deleted');
        }

        $this->dispatch('close-modal'); // Close modal via frontend event
        $this->showDeleteModal = false; // Reset modal visibility
    }



    public function render()
    {
        $subcategories = Subcategory::orderBy('id', 'DESC')->get();
        return view('livewire.admin.subcategory.index', ['subcategories' => $subcategories]);
    }
}
