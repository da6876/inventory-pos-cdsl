{{-- resources/views/shop-ajax.blade.php --}}
@extends('layouts.app')

@section('title', 'Shop')

@section('content')
<div class="mb-6">
    <h2 class="text-2xl font-bold text-gray-800">Shop Products</h2>
    <p class="text-gray-600 text-sm">Select products and proceed to checkout.</p>
</div>

{{-- Product Grid --}}
<div id="product-grid" class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6 mb-10">
    <div class="col-span-full text-center text-gray-500" id="loading-msg">Loading products...</div>
</div>

{{-- Slide-in Cart Panel --}}
<div id="cart-panel"
    class="fixed top-0 right-0 w-full sm:w-96 h-full bg-white shadow-lg transform translate-x-full transition-transform duration-300 ease-in-out z-50 flex flex-col">

    {{-- Cart Header --}}
    <div class="flex justify-between items-center p-4 border-b">
        <h3 class="text-lg font-semibold text-gray-800">Your Cart</h3>
        <button id="close-cart" class="text-gray-500 hover:text-red-600 text-xl">&times;</button>
    </div>

    {{-- Cart Items --}}
    <div id="cart-items" class="flex-1 overflow-y-auto p-4 space-y-4 text-sm">
        {{-- JS fills this --}}
    </div>

    {{-- Cart Total & Checkout --}}
    <div class="border-t p-4">
        <div class="flex justify-between items-center mb-4">
            <span class="font-semibold text-gray-700">Total:</span>
            <span id="cart-total" class="text-lg font-bold text-green-600">$0.00</span>
        </div>

        <form id="checkout-form" class="space-y-3 text-sm">
            <input type="text" name="name" placeholder="Full Name" class="border p-2 rounded w-full" required>
            <input type="email" name="email" placeholder="Email Address" class="border p-2 rounded w-full" required>
            <input type="text" name="phone" placeholder="Phone Number" class="border p-2 rounded w-full" required>
            <input type="text" name="address" placeholder="Shipping Address" class="border p-2 rounded w-full" required>

            <button type="submit"
                class="bg-green-600 text-white py-2 px-4 rounded w-full hover:bg-green-700">
                Confirm Order
            </button>
        </form>
    </div>
</div>

{{-- View Cart Floating Button --}}
<div class="fixed bottom-4 right-4 z-40">
    <button id="open-cart"
        class="bg-blue-600 text-white px-4 py-2 rounded shadow hover:bg-blue-700 text-sm">
        🛒 View Cart (<span id="cart-count">0</span>)
    </button>
</div>
@endsection

@push('scripts')
<script>
    const cart = [];
    const cartCount = document.getElementById('cart-count');
    const cartPanel = document.getElementById('cart-panel');
    const cartItemsContainer = document.getElementById('cart-items');
    const cartTotal = document.getElementById('cart-total');

    // Load Products via AJAX
    fetch('/select/products-inventory')
        .then(res => res.json())
        .then(products => {
            document.getElementById('loading-msg').remove();
            const grid = document.getElementById('product-grid');

            products.forEach(product => {
                const card = document.createElement('div');
                card.className = "bg-white rounded-md shadow-md p-4 text-sm";

                card.innerHTML = `
                    <h3 class="font-semibold text-gray-800">${product.product_name}</h3>
                    <p class="text-green-600 font-bold mt-2">$${parseFloat(product.product_price).toFixed(2)}</p>
                    <button data-id="${product.product_id}" data-name="${product.product_name}" data-price="${product.product_price}"
                        class="add-to-cart mt-4 bg-blue-600 hover:bg-blue-700 text-white py-1 px-3 rounded text-xs">
                        Add to Cart
                    </button>
                `;
                grid.appendChild(card);
            });

            bindCartButtons();
        });

    function bindCartButtons() {
        document.querySelectorAll('.add-to-cart').forEach(btn => {
            btn.addEventListener('click', () => {
                const id = btn.dataset.id;
                const name = btn.dataset.name;
                const price = parseFloat(btn.dataset.price);

                const existing = cart.find(item => item.id === id);
                if (existing) {
                    existing.qty += 1;
                } else {
                    cart.push({ id, name, price, qty: 1 });
                }

                updateCart();
            });
        });
    }

    function updateCart() {
        cartCount.innerText = cart.reduce((sum, item) => sum + item.qty, 0);
        renderCartItems();
        renderCartTotal();
    }

    function renderCartItems() {
        cartItemsContainer.innerHTML = '';
        if (cart.length === 0) {
            cartItemsContainer.innerHTML = '<p class="text-gray-500">Cart is empty.</p>';
            return;
        }

        cart.forEach((item, index) => {
            const div = document.createElement('div');
            div.className = "flex justify-between items-center border-b pb-2";
            div.innerHTML = `
                <div>
                    <p class="font-medium text-gray-800">${item.name}</p>
                    <p class="text-gray-600 text-xs">Qty: ${item.qty} | $${(item.qty * item.price).toFixed(2)}</p>
                </div>
                <button data-index="${index}" class="remove-item text-red-500 text-xs hover:underline">Remove</button>
            `;
            cartItemsContainer.appendChild(div);
        });

        document.querySelectorAll('.remove-item').forEach(btn => {
            btn.addEventListener('click', () => {
                const i = btn.dataset.index;
                cart.splice(i, 1);
                updateCart();
            });
        });
    }

    function renderCartTotal() {
        const total = cart.reduce((sum, item) => sum + (item.qty * item.price), 0);
        cartTotal.innerText = `$${total.toFixed(2)}`;
    }

    // Slide in/out cart panel
    document.getElementById('open-cart').addEventListener('click', () => {
        cartPanel.classList.remove('translate-x-full');
    });

    document.getElementById('close-cart').addEventListener('click', () => {
        cartPanel.classList.add('translate-x-full');
    });

    // Checkout form submit
    document.getElementById('checkout-form').addEventListener('submit', function (e) {
        e.preventDefault();

        if (cart.length === 0) {
            alert("Your cart is empty!");
            return;
        }

        const formData = new FormData(this);
        const customerInfo = Object.fromEntries(formData.entries());

        fetch('/checkout', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            },
            body: JSON.stringify({
                customer: customerInfo,
                items: cart
            })
        }).then(res => res.json())
          .then(data => {
              alert("Order placed successfully!");
              cart.length = 0;
              updateCart();
              cartPanel.classList.add('translate-x-full');
              this.reset();
          }).catch(err => {
              alert("Error placing order.");
          });
    });
    window.addEventListener('DOMContentLoaded', () => {
        if (sidebar.classList.contains('sidebar-hidden')) {
            mainContent.classList.remove('ml-52');
        } else {
            mainContent.classList.add('ml-52');
        }
    });
</script>
@endpush
