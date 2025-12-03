<div>

    <div class="container grid m-auto">
        <h2 class="text-2xl font-bold py-6">List products</h2>
        <div>
            <input type="text" wire:model.live="search" wire:keyup="searchUpdate" placeholder="Search..."
                class="border rounded-sm p-2 mb-2">
        </div>
        @if (count($products) > 0)
            <table class="w-full ">
                <thead>
                    <tr class="text-left bg-gray-800 text-white grid grid-cols-[1fr_6fr_3fr_3fr]">
                        @foreach ($orderByFields as $item)
                            <th class="py-2 px-1 cursor-pointer {{ $orderByFormat == 'desc' ? 'text-green-400' : 'text-red-400' }}" wire:click="orderByField('{{ $item }}')">{{ $item }}</th>
                        @endforeach
                    </tr>
                </thead>
                <tbody>
                    @foreach ($products as $product)
                        <tr class="even:bg-gray-200 hover:bg-gray-600 hover:text-gray-50 grid grid-cols-[1fr_6fr_3fr_3fr]">
                            <td class="p-2">{{ $product->id }}</td>
                            <td>{{ $product->name }}</td>
                            <td>{{ $product->price }}</td>
                            <td>{{ $product->category->name }}</td>
                        </tr>
                    @endforeach
                </tbody>
            @else
                <h3 class="text-center text-xl fonr-bold text-gray-400">Not Found</h3>
        @endif

        </table>
        <div class="py-4">
            {{ $products->links() }}
        </div>
    </div>
</div>
