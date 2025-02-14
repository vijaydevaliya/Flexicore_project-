<?php
namespace App\Livewire\Admin\Category;

use Livewire\Component;
use App\Models\Category;
use Livewire\WithPagination;
use Illuminate\Support\Facades\File;

class Index extends Component
{
    use WithPagination;

    protected $paginationTheme = 'bootstrap';
    public $category_id;
    public $showDeleteModal = false; // Declare the property here

    public function deleteCategory($category_id)
    {
        $this->category_id = $category_id;
        $this->showDeleteModal = true; // Open the modal
    }

    public function destroyCategory()
    {
        $category = Category::find($this->category_id);

        if ($category) {
            $path = 'uploads/category/' . $category->image;
            if (File::exists($path)) {
                File::delete($path);
            }
            $category->delete();
            session()->flash('message', 'Category Deleted');
        }

        $this->dispatch('close-modal'); // Close modal via frontend event
        $this->showDeleteModal = false; // Reset modal visibility
    }

    public function render()
    {
        $categories = Category::orderBy('id', 'DESC')->get();
        return view('livewire.admin.category.index', ['categories' => $categories]);
    }
}
