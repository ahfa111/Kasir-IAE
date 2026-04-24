<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Transaction History') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            @if(session('success'))
                <div class="mb-4 bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative" role="alert">
                    <span class="block sm:inline">{{ session('success') }}</span>
                </div>
            @endif

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr>
                            <th class="border-b py-2 pr-4">Order ID</th>
                            <th class="border-b py-2 pr-4">Cashier</th>
                            <th class="border-b py-2 pr-4">Total</th>
                            <th class="border-b py-2 pr-4">Method</th>
                            <th class="border-b py-2 pr-4">Status</th>
                            <th class="border-b py-2">Date</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($transactions as $trx)
                        <tr class="hover:bg-gray-50 border-b">
                            <td class="border-b py-3 pr-4 font-mono">{{ $trx->order_id }}</td>
                            <td class="border-b py-3 pr-4">{{ $trx->user->name ?? 'System' }}</td>
                            <td class="border-b py-3 pr-4 font-semibold text-green-600">Rp {{ number_format($trx->total_price, 0, ',', '.') }}</td>
                            <td class="border-b py-3 pr-4 uppercase">{{ $trx->payment_method }}</td>
                            <td class="border-b py-3 pr-4">
                                <span class="px-2 py-1 text-xs font-bold rounded text-white 
                                    {{ $trx->status == 'success' ? 'bg-green-500' : ($trx->status == 'pending' ? 'bg-yellow-500' : 'bg-red-500') }}">
                                    {{ ucfirst($trx->status) }}
                                </span>
                            </td>
                            <td class="border-b py-3">{{ $trx->created_at->format('Y-m-d H:i') }}</td>
                            <td class="border-b py-3">
                                <div class="flex items-center space-x-2">
                                    
                                    <button onclick="printReceipt('{{ route('transactions.receipt', $trx->id) }}')" 
                                            class="inline-flex items-center px-3 py-1.5 bg-blue-50 hover:bg-blue-100 text-blue-600 border border-blue-200 rounded-md text-sm font-semibold transition-colors duration-200 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-1">
                                        <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z" />
                                        </svg>
                                        Cetak PDF
                                    </button>
                                    
                                    
                                    <form action="{{ route('transactions.destroy', $trx->id) }}" method="POST" class="inline" onsubmit="return confirm('Apakah Anda yakin ingin menghapus transaksi ini? Data yang dihapus tidak bisa dikembalikan.');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" 
                                                class="inline-flex items-center px-3 py-1.5 bg-red-50 hover:bg-red-100 text-red-600 border border-red-200 rounded-md text-sm font-semibold transition-colors duration-200 focus:outline-none focus:ring-2 focus:ring-red-500 focus:ring-offset-1">
                                            <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                            </svg>
                                            Hapus
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    
    <script>
        function printReceipt(url) {
            let printFrame = document.createElement('iframe');
            printFrame.style.position = 'absolute';
            printFrame.style.width = '0px';
            printFrame.style.height = '0px';
            printFrame.style.border = 'none';
            printFrame.src = url;
            document.body.appendChild(printFrame);
            
            setTimeout(() => {
                document.body.removeChild(printFrame);
            }, 10000);
        }
    </script>
</x-app-layout>
