<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Admin Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                <h3 class="text-lg font-bold mb-4">Quick Stats</h3>
                <ul>
                    <li>Total Orders: {{ $totalOrders }}</li>
                    <li>Total Products: {{ $totalProducts }}</li>
                    <li>Total Customers: {{ $totalCustomers }}</li>
                    <li>Total Revenue: ${{ $totalRevenue }}</li>
                </ul>
            </div>
        </div>
    </div>
</x-app-layout>
