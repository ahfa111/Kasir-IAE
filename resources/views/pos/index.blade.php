<x-app-layout>
    
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Menu') }}
        </h2>
    </x-slot>

    
    <div x-data="pos()" x-init="init()" class="min-h-screen bg-[#f0fdf4] py-8">
        <div class="max-w-[1400px] mx-auto px-6 flex gap-6">
            
            
            <div class="flex-1 flex flex-col space-y-6">
                
                <div class="bg-white rounded-full shadow-sm px-6 py-3 border border-green-100 flex items-center">
                    <svg class="w-5 h-5 text-green-400 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                    <input x-model="search" type="text" placeholder="Cari menu makanan/minuman..." class="border-none focus:ring-0 w-full text-gray-700 bg-transparent placeholder-gray-400 text-sm">
                </div>

                
                <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6">
                    <template x-for="product in filteredProducts()" :key="product.id">
                        <div class="bg-white rounded-2xl shadow-sm border border-green-50 overflow-hidden cursor-pointer hover:shadow-md transition-all duration-300 transform hover:-translate-y-1" 
                             @click="addToCart(product)">
                            
                            
                            <div class="h-40 w-full bg-green-50 relative">
                                <template x-if="product.image">
                                    <img :src="'/storage/' + product.image" class="w-full h-full object-cover">
                                </template>
                                <template x-if="!product.image">
                                    <div class="w-full h-full flex flex-col items-center justify-center text-green-300 bg-green-100/50">
                                        <svg class="w-10 h-10 mb-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                                        <span class="text-xs font-bold uppercase tracking-wider text-green-500">No Image</span>
                                    </div>
                                </template>
                            </div>

                            
                            <div class="p-4 flex flex-col">
                                <h4 class="font-bold text-gray-800 leading-tight mb-1" x-text="product.name"></h4>
                                <div class="flex justify-between items-center mt-auto">
                                    <p class="text-green-600 font-extrabold text-[15px]">Rp <span x-text="formatNumber(product.price)"></span></p>
                                    <span class="text-[10px] bg-green-100 text-green-600 px-2 py-1 rounded-md font-bold">Stok: <span x-text="product.stock"></span></span>
                                </div>
                            </div>
                        </div>
                    </template>
                </div>
                
                
                <template x-if="filteredProducts().length === 0">
                    <div class="flex flex-col items-center justify-center py-20 text-gray-400">
                        <svg class="w-16 h-16 mb-4 text-green-200" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.172 16.172a4 4 0 015.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                        <p class="text-lg font-medium">Menu tidak ditemukan</p>
                    </div>
                </template>
            </div>

            
            <div class="w-[350px] flex-shrink-0">
                <div class="bg-white rounded-[24px] shadow-sm border border-green-50 p-6 sticky top-8">
                    <h3 class="font-extrabold text-lg text-gray-800 mb-4 border-b border-gray-100 pb-4">Current Order</h3>
                    
                    
                    <div class="min-h-[250px] max-h-[400px] overflow-y-auto mb-4 pr-2 space-y-4">
                        <template x-if="cart.length === 0">
                            <div class="flex items-center justify-center h-[200px] text-gray-400 text-sm font-medium">Cart is empty</div>
                        </template>
                        
                        <template x-for="item in cart" :key="item.id">
                            <div class="flex justify-between items-center group">
                                <div class="flex-1">
                                    <p class="font-semibold text-gray-800 text-sm" x-text="item.name"></p>
                                    <p class="text-xs text-gray-500">Rp <span x-text="formatNumber(item.price)"></span> x <span x-text="item.qty"></span></p>
                                </div>
                                
                                <div class="flex items-center space-x-3">
                                    <div class="flex items-center bg-green-50 rounded-lg">
                                        <button @click="updateQty(item, -1)" class="w-7 h-7 flex items-center justify-center text-green-600 hover:text-green-800 font-bold">-</button>
                                        <span class="w-6 text-center text-sm font-bold text-gray-700" x-text="item.qty"></span>
                                        <button @click="updateQty(item, 1)" class="w-7 h-7 flex items-center justify-center text-green-600 hover:text-green-800 font-bold">+</button>
                                    </div>
                                    <p class="font-bold text-green-600 text-sm w-20 text-right">Rp <span x-text="formatNumber(item.price * item.qty)"></span></p>
                                </div>
                            </div>
                        </template>
                    </div>

                    
                    <div class="border-t border-gray-100 pt-5">
                        <div class="flex justify-between items-center mb-6">
                            <span class="font-bold text-gray-800 text-lg">Total</span>
                            <span class="font-extrabold text-xl text-gray-900">Rp <span x-text="formatNumber(cartTotal())"></span></span>
                        </div>
                        
                        <div class="grid grid-cols-2 gap-3">
                            <button @click="openCashModal()" :disabled="cart.length === 0" 
                                    class="bg-[#10b981] hover:bg-[#059669] disabled:bg-green-200 disabled:cursor-not-allowed text-white font-bold py-3.5 rounded-xl text-sm transition">
                                Cash
                            </button>
                            <button @click="checkout('qris')" :disabled="cart.length === 0"
                                    class="bg-[#6366f1] hover:bg-[#4f46e5] disabled:bg-indigo-200 disabled:cursor-not-allowed text-white font-bold py-3.5 rounded-xl text-sm transition">
                                QRIS
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        
    <div x-show="showCashModal" style="display: none;" class="fixed inset-0 z-50 overflow-y-auto" aria-labelledby="modal-title" role="dialog" aria-modal="true">
        <div class="flex items-end justify-center min-h-screen pt-4 px-4 pb-20 text-center sm:block sm:p-0">
            
            <div x-show="showCashModal" class="fixed inset-0 bg-gray-500 bg-opacity-75 transition-opacity" @click="showCashModal = false"></div>

            <span class="hidden sm:inline-block sm:align-middle sm:h-screen" aria-hidden="true">&#8203;</span>

            
            <div x-show="showCashModal" class="inline-block align-bottom bg-white rounded-2xl text-left overflow-hidden shadow-xl transform transition-all sm:my-8 sm:align-middle sm:max-w-lg sm:w-full">
                <div class="bg-white px-4 pt-5 pb-4 sm:p-6 sm:pb-4">
                    <div class="sm:flex sm:items-start">
                        <div class="mx-auto flex-shrink-0 flex items-center justify-center h-12 w-12 rounded-full bg-green-100 sm:mx-0 sm:h-10 sm:w-10">
                            <svg class="h-6 w-6 text-green-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                        </div>
                        <div class="mt-3 text-center sm:mt-0 sm:ml-4 sm:text-left w-full">
                            <h3 class="text-lg leading-6 font-bold text-gray-900" id="modal-title">Pembayaran Tunai</h3>
                            <div class="mt-4 space-y-4">
                                <div class="flex justify-between items-center bg-gray-50 p-3 rounded-lg">
                                    <span class="text-gray-600 font-medium">Total Belanja</span>
                                    <span class="text-xl font-bold text-gray-900">Rp <span x-text="formatNumber(cartTotal())"></span></span>
                                </div>
                                
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-1">Jumlah Uang Diterima</label>
                                    <div class="relative rounded-md shadow-sm">
                                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                            <span class="text-gray-500 sm:text-sm">Rp</span>
                                        </div>
                                        <input type="number" x-model="cashAmount" class="focus:ring-green-500 focus:border-green-500 block w-full pl-10 sm:text-lg border-gray-300 rounded-md py-3" placeholder="0">
                                    </div>
                                </div>

                                <div class="flex justify-between items-center p-3 rounded-lg" :class="cashChange >= 0 ? 'bg-green-50' : 'bg-red-50'">
                                    <span class="font-medium" :class="cashChange >= 0 ? 'text-green-800' : 'text-red-800'">Kembalian</span>
                                    <span class="text-xl font-bold" :class="cashChange >= 0 ? 'text-green-700' : 'text-red-700'">Rp <span x-text="formatNumber(cashChange >= 0 ? cashChange : 0)"></span></span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="bg-gray-50 px-4 py-3 sm:px-6 sm:flex sm:flex-row-reverse">
                    <button type="button" @click="processCashCheckout()" :disabled="cashChange < 0" class="w-full inline-flex justify-center rounded-xl border border-transparent shadow-sm px-4 py-3 bg-green-600 text-base font-bold text-white hover:bg-green-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-green-500 sm:ml-3 sm:w-auto sm:text-sm disabled:opacity-50 disabled:cursor-not-allowed">
                        Proses & Cetak Struk
                    </button>
                    <button type="button" @click="showCashModal = false" class="mt-3 w-full inline-flex justify-center rounded-xl border border-gray-300 shadow-sm px-4 py-3 bg-white text-base font-medium text-gray-700 hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-green-500 sm:mt-0 sm:ml-3 sm:w-auto sm:text-sm">
                        Batal
                    </button>
                </div>
            </div>
        </div>
    </div>

    </div>

    
    @if(config('midtrans.is_production'))
        <script src="https://app.midtrans.com/snap/snap.js" data-client-key="{{ config('midtrans.client_key') }}"></script>
    @else
        <script src="https://app.sandbox.midtrans.com/snap/snap.js" data-client-key="{{ config('midtrans.client_key') }}"></script>
    @endif

    <script>
        function pos() {
            return {
                products: [],
                cart: [],
                search: '',
                showCashModal: false,
                cashAmount: 0,
                
                init() {
                    this.fetchProducts();
                },
                
                fetchProducts() {
                    fetch('/api/products')
                        .then(res => res.json())
                        .then(data => {
                            this.products = data;
                        });
                },
                
                filteredProducts() {
                    if (this.search === '') {
                        return this.products;
                    }
                    return this.products.filter(p => p.name.toLowerCase().includes(this.search.toLowerCase()));
                },
                
                addToCart(product) {
                    if (product.stock <= 0) {
                        alert('Stok habis!');
                        return;
                    }
                    const item = this.cart.find(i => i.id === product.id);
                    if (item) {
                        if (item.qty < product.stock) {
                            item.qty++;
                        } else {
                            alert('Stok tidak mencukupi!');
                        }
                    } else {
                        this.cart.push({ ...product, qty: 1 });
                    }
                },
                
                updateQty(item, change) {
                    const product = this.products.find(p => p.id === item.id);
                    item.qty += change;
                    if (item.qty <= 0) {
                        this.cart = this.cart.filter(i => i.id !== item.id);
                    } else if (item.qty > product.stock) {
                        alert('Stok tidak mencukupi!');
                        item.qty--;
                    }
                },
                
                cartTotal() {
                    return this.cart.reduce((total, item) => total + (item.price * item.qty), 0);
                },
                
                formatNumber(num) {
                    return Number(num).toLocaleString('id-ID');
                },
                
                resetCart() {
                    this.cart = [];
                    this.search = '';
                    this.fetchProducts();
                },
                
                get cashChange() {
                    return Number(this.cashAmount) - this.cartTotal();
                },

                openCashModal() {
                    if (this.cart.length === 0) return;
                    this.cashAmount = this.cartTotal();
                    this.showCashModal = true;
                },

                processCashCheckout() {
                    if (this.cashChange < 0) {
                        alert('Uang tunai kurang!');
                        return;
                    }
                    this.checkout('cash', this.cashAmount, this.cashChange);
                    this.showCashModal = false;
                },
                
                checkout(method, cashReceived = null, changeAmount = null) {
                    if (this.cart.length === 0) return;
                    
                    fetch('/api/transactions', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': '{{ csrf_token() }}'
                        },
                        body: JSON.stringify({
                            items: this.cart,
                            payment_method: method,
                            total_price: this.cartTotal(),
                            cash_received: cashReceived,
                            change_amount: changeAmount
                        })
                    })
                    .then(res => res.json())
                    .then(data => {
                        if (data.success) {
                            if (method !== 'cash' && data.snap_token) {
                                snap.pay(data.snap_token, {
                                    onSuccess: (result) => {
                                        this.printReceipt('/transactions/' + data.transaction.id + '/receipt');
                                        this.resetCart();
                                    },
                                    onPending: (result) => {
                                        alert('Waiting for payment...');
                                        this.resetCart();
                                    },
                                    onError: (result) => {
                                        alert('Payment failed!');
                                    },
                                    onClose: () => {
                                        alert('Payment popup closed.');
                                    }
                                });
                            } else {
                                alert('Transaction Successful!');
                                this.printReceipt('/transactions/' + data.transaction.id + '/receipt');
                                this.resetCart();
                            }
                        } else {
                            alert(data.message || 'Error occurred');
                        }
                    });
                },

                printReceipt(url) {
                    // Create an invisible iframe
                    let printFrame = document.createElement('iframe');
                    printFrame.style.position = 'absolute';
                    printFrame.style.width = '0px';
                    printFrame.style.height = '0px';
                    printFrame.style.border = 'none';
                    printFrame.src = url;
                    document.body.appendChild(printFrame);
                    
                    // Optional: remove the iframe after printing
                    setTimeout(() => {
                        document.body.removeChild(printFrame);
                    }, 10000);
                },

                resetCart() {
                    this.cart = [];
                    this.search = '';
                    this.fetchProducts(); // Refresh stock
                }
            }
        }
    </script>
</x-app-layout>
