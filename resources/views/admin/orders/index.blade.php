<!-- resources/views/admin/orders/index.blade.php -->
<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Orders') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow-sm sm:rounded-lg p-6">
                <table class="table-auto w-full border-collapse border border-gray-300">
                    <thead class="bg-gray-100">
                        <tr>
                            <th class="border border-gray-300 px-4 py-2 text-center">ID</th>
                            <th class="border border-gray-300 px-4 py-2 text-left">User</th>
                            <th class="border border-gray-300 px-4 py-2 text-center">Status</th>
                            <th class="border border-gray-300 px-4 py-2 text-right">Total Price</th>
                            <th class="border border-gray-300 px-4 py-2 text-center">Created At</th>
                            <th class="border border-gray-300 px-4 py-2 text-center">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($orders as $order)
                            <tr>
                                <td class="border border-gray-300 px-4 py-2 text-center">{{ $order->id }}</td>
                                <td class="border border-gray-300 px-4 py-2 text-left">{{ $order->user->name }}</td>
                                <td class="border border-gray-300 px-4 py-2 text-center">{{ ucfirst($order->status) }}</td>
                                <td class="border border-gray-300 px-4 py-2 text-right">₱{{ number_format($order->total_price, 2) }}</td>
                                <td class="border border-gray-300 px-4 py-2 text-center">{{ $order->created_at->format('Y-m-d') }}</td>
                                <td class="border border-gray-300 px-4 py-2 text-center">
                                    <a href="{{ route('admin.orders.show', $order) }}" class="text-blue-600 hover:underline">View</a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>

                <div class="mt-4">
                    {{ $orders->links() }}
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
