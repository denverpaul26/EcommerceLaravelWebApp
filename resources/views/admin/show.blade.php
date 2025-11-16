<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Order Details') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow-sm sm:rounded-lg p-6">
                <p><strong>User:</strong> {{ $order->user->name }}</p>
                <p><strong>Status:</strong> {{ $order->status }}</p>
                <p><strong>Total Price:</strong> {{ $order->total_price }}</p>

                <h3 class="mt-4 font-bold">Products</h3>
                <ul>
                    @foreach ($order->products as $product)
                        <li>{{ $product->name }} (x{{ $product->pivot->quantity }})</li>
                    @endforeach
                </ul>

                <form method="POST" action="{{ route('admin.orders.updateStatus', $order) }}" class="mt-4">
                    @csrf
                    @method('PUT')
                    <select name="status" class="border rounded p-2">
                        <option value="pending">Pending</option>
                        <option value="processing">Processing</option>
                        <option value="completed">Completed</option>
                        <option value="shipped">Shipped</option>
                        <option value="cancelled">Cancelled</option>
                    </select>
                    <button type="submit" class="ml-2 bg-blue-600 text-white px-4 py-2 rounded">Update</button>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
