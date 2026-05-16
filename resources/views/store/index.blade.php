@extends('layouts.app')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 w-full flex flex-col lg:flex-row gap-8">
    
    <!-- Products Section -->
    <div class="lg:w-2/3">
        <h2 class="text-2xl font-bold text-gray-900 mb-6">Our Collection</h2>
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-6" id="products-container">
            <!-- Product Cards will be rendered here by JS -->
        </div>
    </div>

    <!-- Premium Cart Section -->
    <div class="lg:w-1/3">
        <div class="bg-white rounded-2xl shadow-xl p-6 sticky top-6 border border-gray-100 flex flex-col h-[calc(100vh-8rem)] max-h-[800px]">
            <h2 class="text-xl font-bold text-gray-900 mb-4 flex items-center justify-between pb-4 border-b border-gray-100">
                <span class="flex items-center gap-2">
                    <svg class="w-6 h-6 text-indigo-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"></path></svg>
                    Your Cart
                </span>
                <span id="cart-count" class="bg-indigo-100 text-indigo-800 text-xs font-bold px-3 py-1 rounded-full">0 items</span>
            </h2>
            
            <div id="cart-items" class="flex-grow space-y-4 overflow-y-auto mb-4 pr-2 custom-scrollbar">
                <!-- Cart items will be rendered here -->
                <div id="empty-cart-msg" class="flex flex-col items-center justify-center h-full text-center text-gray-400">
                    <svg class="w-16 h-16 mb-4 text-gray-200" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
                    <p>Your cart is empty.</p>
                    <p class="text-sm mt-1">Start adding some kicks!</p>
                </div>
            </div>

            <div class="border-t border-gray-100 pt-4 mt-auto">
                <div class="flex justify-between items-center text-gray-500 text-sm mb-2">
                    <span>Subtotal</span>
                    <span id="cart-subtotal">Rp 0</span>
                </div>
                <div class="flex justify-between items-center text-gray-500 text-sm mb-4">
                    <span>Tax (10%)</span>
                    <span id="cart-tax">Rp 0</span>
                </div>
                <div class="flex justify-between items-center font-bold text-xl mb-6">
                    <span class="text-gray-900">Total:</span>
                    <span id="cart-total" class="text-indigo-600">Rp 0</span>
                </div>
                
                <button id="checkout-btn" class="w-full bg-gray-900 hover:bg-indigo-600 text-white font-bold py-4 px-4 rounded-xl transition duration-300 disabled:opacity-50 disabled:cursor-not-allowed shadow-lg flex justify-center items-center gap-2" disabled>
                    Proceed to Checkout
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"></path></svg>
                </button>
            </div>
        </div>
    </div>
</div>

<style>
    /* Custom Scrollbar for Cart */
    .custom-scrollbar::-webkit-scrollbar { width: 6px; }
    .custom-scrollbar::-webkit-scrollbar-track { background: #f1f5f9; border-radius: 10px; }
    .custom-scrollbar::-webkit-scrollbar-thumb { background: #cbd5e1; border-radius: 10px; }
    .custom-scrollbar::-webkit-scrollbar-thumb:hover { background: #94a3b8; }
    /* Cart item transition */
    .cart-item-anim { animation: fadeIn 0.3s ease-in-out; }
    @keyframes fadeIn { from { opacity: 0; transform: translateY(10px); } to { opacity: 1; transform: translateY(0); } }
</style>

@push('scripts')
<script>
    // --- Mock Data ---
    const products = [
        { id: 1, name: "Air Max Pro", price: 1200000, image: "https://images.unsplash.com/photo-1542291026-7eec264c27ff?auto=format&fit=crop&q=80&w=400&h=300" },
        { id: 2, name: "Running Boost", price: 850000, image: "https://images.unsplash.com/photo-1608231387042-66d1773070a5?auto=format&fit=crop&q=80&w=400&h=300" },
        { id: 3, name: "Classic Canvas", price: 450000, image: "https://images.unsplash.com/photo-1525966222134-fcfa99b8ae77?auto=format&fit=crop&q=80&w=400&h=300" },
        { id: 4, name: "Urban Street", price: 950000, image: "https://images.unsplash.com/photo-1560769629-975ec94e6a86?auto=format&fit=crop&q=80&w=400&h=300" }
    ];

    const paymentMethods = [
        { id: 'qris', name: 'QRIS', icon: '📱' },
        { id: 'transfer_bca', name: 'Transfer BCA', icon: '🏦' },
        { id: 'transfer_mandiri', name: 'Transfer Mandiri', icon: '🏦' },
        { id: 'gopay', name: 'GoPay', icon: '👛' },
        { id: 'ovo', name: 'OVO', icon: '👛' }
    ];

    // --- State ---
    let cart = {}; 

    // --- DOM Elements ---
    const productsContainer = document.getElementById('products-container');
    const cartItemsContainer = document.getElementById('cart-items');
    const cartTotalEl = document.getElementById('cart-total');
    const cartSubtotalEl = document.getElementById('cart-subtotal');
    const cartTaxEl = document.getElementById('cart-tax');
    const cartCountEl = document.getElementById('cart-count');
    const emptyCartMsg = document.getElementById('empty-cart-msg');
    const checkoutBtn = document.getElementById('checkout-btn');

    // --- Helper Format Currency ---
    const formatRp = (number) => {
        return new Intl.NumberFormat('id-ID', { style: 'currency', currency: 'IDR', minimumFractionDigits: 0 }).format(number);
    };

    // --- Initialize Products ---
    function renderProducts() {
        products.forEach(product => {
            const card = document.createElement('div');
            card.className = "bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden hover:shadow-xl transition-all duration-300 transform hover:-translate-y-1 group";
            card.innerHTML = `
                <div class="relative overflow-hidden">
                    <img src="${product.image}" alt="${product.name}" class="w-full h-56 object-cover transition duration-500 group-hover:scale-110">
                    <div class="absolute inset-0 bg-black bg-opacity-20 opacity-0 group-hover:opacity-100 transition-opacity flex items-center justify-center">
                        <button onclick="addToCart(${product.id})" class="bg-white text-gray-900 font-bold py-2 px-6 rounded-full hover:bg-indigo-600 hover:text-white transition transform translate-y-4 group-hover:translate-y-0 duration-300">
                            Quick Add
                        </button>
                    </div>
                </div>
                <div class="p-5">
                    <h3 class="font-bold text-lg text-gray-900">${product.name}</h3>
                    <div class="flex justify-between items-center mt-3">
                        <p class="text-indigo-600 font-bold text-xl">${formatRp(product.price)}</p>
                        <button onclick="addToCart(${product.id})" class="bg-gray-100 hover:bg-gray-200 text-gray-800 w-10 h-10 rounded-full flex items-center justify-center transition">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
                        </button>
                    </div>
                </div>
            `;
            productsContainer.appendChild(card);
        });
    }

    // --- Cart Logic ---
    window.addToCart = function(productId) {
        const product = products.find(p => p.id === productId);
        
        if (cart[productId]) {
            cart[productId].qty += 1;
        } else {
            cart[productId] = { ...product, qty: 1 };
        }
        
        updateCartUI();
        
        Swal.fire({
            toast: true,
            position: 'bottom-end',
            icon: 'success',
            title: `${product.name} added!`,
            showConfirmButton: false,
            timer: 1500,
            background: '#4f46e5',
            color: '#fff',
            iconColor: '#fff'
        });
    };

    window.updateQty = function(productId, delta) {
        if(cart[productId]) {
            cart[productId].qty += delta;
            if(cart[productId].qty <= 0) {
                delete cart[productId];
            }
            updateCartUI();
        }
    };

    function updateCartUI() {
        const items = Object.values(cart);
        
        if (items.length === 0) {
            cartItemsContainer.innerHTML = '';
            cartItemsContainer.appendChild(emptyCartMsg);
            emptyCartMsg.style.display = 'flex';
            checkoutBtn.disabled = true;
            cartSubtotalEl.innerText = formatRp(0);
            cartTaxEl.innerText = formatRp(0);
            cartTotalEl.innerText = formatRp(0);
            cartCountEl.innerText = `0 items`;
            return;
        }

        emptyCartMsg.style.display = 'none';
        checkoutBtn.disabled = false;
        cartItemsContainer.innerHTML = '';

        let subtotal = 0;
        let count = 0;

        items.forEach(item => {
            const itemTotal = item.price * item.qty;
            subtotal += itemTotal;
            count += item.qty;

            const row = document.createElement('div');
            row.className = "flex items-center gap-3 py-3 border-b border-gray-50 cart-item-anim";
            row.innerHTML = `
                <img src="${item.image}" alt="${item.name}" class="w-16 h-16 object-cover rounded-lg shadow-sm">
                <div class="flex-1">
                    <h4 class="text-sm font-bold text-gray-800">${item.name}</h4>
                    <p class="text-xs text-indigo-600 font-semibold">${formatRp(item.price)}</p>
                    
                    <div class="flex items-center gap-2 mt-2">
                        <button onclick="updateQty(${item.id}, -1)" class="w-6 h-6 flex items-center justify-center bg-gray-100 hover:bg-red-100 hover:text-red-600 rounded text-gray-600 transition">-</button>
                        <span class="text-xs font-bold w-4 text-center">${item.qty}</span>
                        <button onclick="updateQty(${item.id}, 1)" class="w-6 h-6 flex items-center justify-center bg-gray-100 hover:bg-green-100 hover:text-green-600 rounded text-gray-600 transition">+</button>
                    </div>
                </div>
                <div class="text-right">
                    <span class="text-sm font-bold text-gray-900 block">${formatRp(itemTotal)}</span>
                    <button onclick="updateQty(${item.id}, -${item.qty})" class="text-xs text-gray-400 hover:text-red-500 mt-2 underline transition">Remove</button>
                </div>
            `;
            cartItemsContainer.appendChild(row);
        });

        const tax = subtotal * 0.10;
        const total = subtotal + tax;

        cartSubtotalEl.innerText = formatRp(subtotal);
        cartTaxEl.innerText = formatRp(tax);
        cartTotalEl.innerText = formatRp(total);
        cartCountEl.innerText = `${count} items`;
    }

    // --- Payment Gateway Flow ---
    checkoutBtn.addEventListener('click', async () => {
        // Generate options for sweetalert
        const inputOptions = {};
        paymentMethods.forEach(pm => {
            inputOptions[pm.id] = `${pm.icon} ${pm.name}`;
        });

        const { value: paymentMethod } = await Swal.fire({
            title: 'Select Payment Method',
            input: 'radio',
            inputOptions: inputOptions,
            inputValidator: (value) => {
                if (!value) {
                    return 'You need to choose something!'
                }
            },
            showCancelButton: true,
            confirmButtonText: 'Proceed to Pay',
            confirmButtonColor: '#4f46e5',
            cancelButtonColor: '#d1d5db',
        });

        if (paymentMethod) {
            const selectedMethod = paymentMethods.find(pm => pm.id === paymentMethod);
            
            Swal.fire({
                title: 'Processing Payment',
                html: `Connecting to <b>${selectedMethod.name}</b>...`,
                timer: 2500,
                timerProgressBar: true,
                allowOutsideClick: false,
                didOpen: () => {
                    Swal.showLoading();
                }
            }).then((result) => {
                if (result.dismiss === Swal.DismissReason.timer) {
                    Swal.fire({
                        icon: 'success',
                        title: 'Payment Successful!',
                        html: `Your order has been paid via <b>${selectedMethod.name}</b>.`,
                        confirmButtonColor: '#4f46e5'
                    }).then(() => {
                        cart = {};
                        updateCartUI();
                    });
                }
            });
        }
    });

    // Initialize
    renderProducts();
</script>
@endpush
@endsection
