<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-2xl text-brown-700 leading-tight">
            Manage Order #{{ $order->id }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-6xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow-lg sm:rounded-lg p-6 space-y-8 border border-amber-100">

                <!-- Customer Info -->
                <div>
                    <h3 class="text-lg font-bold mb-4 border-b pb-2 text-brown-700">Customer Information</h3>
                    <div class="grid grid-cols-2 gap-4 text-gray-700">
                        <p><span class="font-semibold text-amber-700">Name:</span> {{ $order->shipping_name }}</p>
                        <p><span class="font-semibold text-amber-700">Phone:</span> {{ $order->shipping_phone }}</p>
                        <p><span class="font-semibold text-amber-700">Address:</span> {{ $order->shipping_address }}</p>
                        <p><span class="font-semibold text-amber-700">City:</span> {{ $order->shipping_city }}</p>
                    </div>
                </div>

                <!-- Order Status -->
                <div>
                    <h3 class="text-lg font-bold mb-2 border-b pb-2 text-brown-700">Order Status</h3>
                    <span class="inline-block px-4 py-1 rounded-full text-sm font-semibold shadow-sm
                        @if($order->status === 'pending') bg-yellow-200 text-yellow-900
                        @elseif($order->status === 'completed') bg-green-200 text-green-900
                        @elseif($order->status === 'cancelled') bg-red-200 text-red-900
                        @else bg-gray-200 text-gray-700 @endif">
                        {{ ucfirst($order->status) }}
                    </span>
                </div>

                <!-- Products Table -->
                <div>
                    <h3 class="text-lg font-bold mb-4 border-b pb-2 text-brown-700">Products</h3>
                    <table class="w-full border-collapse rounded-lg overflow-hidden shadow-md">
                        <thead class="bg-gradient-to-r from-yellow-700 via-amber-600 to-yellow-800 text-white">
                            <tr>
                                <th class="px-4 py-2 text-left">Product</th>
                                <th class="px-4 py-2 text-center">Quantity</th>
                                <th class="px-4 py-2 text-right">Price</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            @foreach ($order->products as $product)
                                <tr class="hover:bg-amber-50 transition">
                                    <td class="px-4 py-2 text-gray-800">{{ $product->name }}</td>
                                    <td class="px-4 py-2 text-center text-gray-700">{{ $product->pivot->quantity }}</td>
                                    <td class="px-4 py-2 text-right text-amber-700 font-semibold">
                                        ₱{{ number_format($product->pivot->price, 2) }}
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <!-- Total -->
                <div class="text-right">
                    <h3 class="text-xl font-bold text-brown-700">
                        Total Price: ₱{{ number_format($order->total_price, 2) }}
                    </h3>
                </div>

                <!-- Back button -->
                <div class="mt-6">
                    <a href="{{ route('admin.orders.index') }}" 
                       class="inline-block bg-amber-600 text-white px-5 py-2 rounded hover:bg-amber-700 transition">
                        ← Back to Orders
                    </a>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
