<div class="container m-auto">
    <div class="container m-auto w-full md:w-2/3 lg:w-1/3 grid gap-y-4">
        <h2 class="text-2xl font-bold py-6">Add Product</h2>
        <button wire:click="is_Active"
            class="border bg-gray-800 text-gray-50 py-2 px-4 rounded-sm border-gray-800 hover:text-gray-800 hover:bg-gray-50 cursor-pointer">Add
            Product</button>
        @if (session('ok'))
            <div class="py-2 bg-green-600 text-white text-center">
                {{ session('ok') }}
            </div>
        @endif
        @session('error')
            <div class="py-2 bg-red-600 text-white text-center">
                {{ session('error') }}
            </div>
        @endsession
        @if ($isActive)
            <form wire:submit="addProduct" class="grid gap-y-2">
                <input wire:model="name" type="text" placeholder="name" class="border rounded-sm p-2">
                <x-error error='name' />
                <input wire:model="price" type="text" placeholder="price" class="border rounded-sm p-2">
                <x-error error='price' />
                <textarea wire:model="description" class="border rounded-sm p-2"></textarea>
                <x-error error='description' />
                <select wire:model="category_id" class="border rounded-sm p-2">
                    <option disabled value="">Выбирите категорию</option>
                    @foreach ($categories as $category)
                        <option value="{{ $category->id }}">{{ $category->name }}</option>
                    @endforeach
                </select>
                <x-error error='category_id' />
                <button type="submit"
                    class="border bg-gray-800 text-gray-50 py-2 px-4 rounded-sm border-gray-800 hover:text-gray-800 hover:bg-gray-50 cursor-pointer">Save</button>
            </form>
        @endif

    </div>

</div>
