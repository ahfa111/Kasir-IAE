<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="grid grid-cols-3 gap-6 mb-6">
                
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                    <div class="text-gray-500 font-semibold mb-2">Total Revenue</div>
                    <div class="text-3xl font-bold text-green-600">Rp {{ number_format($totalRevenue, 0, ',', '.') }}</div>
                </div>
                
                
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                    <div class="text-gray-500 font-semibold mb-2">Total Transactions</div>
                    <div class="text-3xl font-bold text-blue-600">{{ $totalTransactions }}</div>
                </div>

                
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                    <div class="text-gray-500 font-semibold mb-2">Best Selling Product</div>
                    <div class="text-xl font-bold text-orange-600">{{ $topProduct ? $topProduct->name : 'N/A' }}</div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
