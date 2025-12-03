<?php

namespace App\Livewire\Product;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Support\Facades\Log;
use Livewire\Attributes\Validate;
use Livewire\Component;

class AddProduct extends Component
{
    #[Validate()]
    public string $name = 'gfdg';
    public int $category_id;
    public string $description = 'dfgdfg';
    public float $price = 2.23;
    public $isActive = false;

    public function is_Active()
    {
        $this->isActive = !$this->isActive;
    }

    public function rules()
    {
        return [
            'name' => 'required',
            'description' => 'required',
            'price' => ['required','decimal:2'],
            'category_id' => 'required|exists:categories,id',
        ];
    }

    public function addProduct()
    {
        $validated = $this->validate();
        $product = Product::create($validated);
        if($product){
            $this->reset();
            session()->flash('ok', 'Product added successfully');
            $this->dispatch('add-product');
        }else{
            session()->flash('error', 'Error adding product');
        }
    }

    public function render()
    {
        $categories = Category::all();
        return view('livewire.product.add-product', compact('categories'));
    }
}
