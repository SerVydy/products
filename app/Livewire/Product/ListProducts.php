<?php

namespace App\Livewire\Product;

use App\Models\Product;
use Illuminate\Support\Facades\Log;
use Livewire\Attributes\On;
use Livewire\Component;
use Livewire\WithPagination;

class ListProducts extends Component
{
    use WithPagination;

    public string $search = '';
    public $orderByFields = ['id','name','price','category'];
    public $orderByFormat = 'desc';
    public $orderBy = 'id';

    public function searchUpdate()
    {
        $this->resetPage();
    }

    public function orderByField($field)
    {
        Log::info($field);
        $this->orderBy = $field;
        $this->orderByFormat = $this->orderByFormat === 'desc' ? 'asc' : 'desc';
        $this->resetPage();
    }

    #[On('add-product')]
    public function render()
    {
        $products = Product::query()
            ->orderBy($this->orderBy,$this->orderByFormat)
            ->where('name','like','%'.$this->search.'%')
            ->paginate(10);
        return view('livewire.product.list-products', compact('products'));
    }
}
