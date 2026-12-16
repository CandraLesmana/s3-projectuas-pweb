<x-layout>
    <div class="grid gap-8 lg:grid-cols-3">
        <section class="lg:col-span-2">
            <h1 class="mb-4 text-2xl font-bold">Daftar Produk</h1>
            <p id="products-status" class="text-slate-500">Memuat produk dari API...</p>
            <div id="products" class="grid gap-4 sm:grid-cols-2"></div>
        </section>

        <aside class="h-fit rounded-lg bg-white p-5 shadow">
            <h2 class="mb-4 text-xl font-bold">Keranjang Transaksi</h2>
            <ul id="cart" class="divide-y"></ul>
            <p id="cart-empty" class="text-slate-500">Keranjang masih kosong.</p>
            <div class="mt-4 flex justify-between border-t pt-4 text-lg font-bold">
                <span>Total</span>
                <span id="cart-total">Rp 0</span>
            </div>
            <form id="checkout-form" class="mt-4 space-y-3">
                <label for="customer_name" class="block text-sm font-medium">Nama Pembeli</label>
                <input id="customer_name" name="customer_name" required maxlength="100"
                       value="{{ auth()->user()?->name }}"
                       class="w-full rounded border border-slate-300 px-3 py-2">
                <button class="w-full rounded bg-indigo-700 py-2 font-semibold text-white hover:bg-indigo-800">
                    Checkout &amp; Cetak Bukti
                </button>
                <p id="checkout-error" class="text-sm text-red-600" role="alert"></p>
            </form>
        </aside>
    </div>

    <script>
        const rupiah = (value) => new Intl.NumberFormat('id-ID', { style: 'currency', currency: 'IDR', maximumFractionDigits: 0 }).format(value);

        async function api(method, url, body) {
            const response = await fetch(url, {
                method,
                headers: { 'Accept': 'application/json', 'Content-Type': 'application/json' },
                body: body ? JSON.stringify(body) : undefined,
            });
            const data = response.status === 204 ? null : await response.json();
            if (!response.ok) {
                throw new Error(data?.message ?? 'Terjadi kesalahan.');
            }
            return data;
        }

        function escapeHtml(text) {
            const div = document.createElement('div');
            div.textContent = text ?? '';
            return div.innerHTML;
        }

        async function loadProducts() {
            const status = document.getElementById('products-status');
            try {
                const products = await api('GET', '/api/products');
                status.textContent = products.length ? '' : 'Belum ada produk.';
                document.getElementById('products').innerHTML = products.map((product) => `
                    <div class="flex flex-col rounded-lg bg-white p-5 shadow">
                        <h3 class="text-lg font-semibold">${escapeHtml(product.name)}</h3>
                        <p class="mt-1 flex-1 text-sm text-slate-500">${escapeHtml(product.description)}</p>
                        <div class="mt-4 flex items-center justify-between">
                            <span class="font-bold text-indigo-700">${rupiah(product.price)}</span>
                            <button onclick="addToCart(${product.id})" class="rounded bg-indigo-700 px-3 py-1.5 text-sm font-semibold text-white hover:bg-indigo-800">
                                + Keranjang
                            </button>
                        </div>
                    </div>`).join('');
            } catch (error) {
                status.textContent = 'Gagal memuat produk: ' + error.message;
            }
        }

        async function loadCart() {
            const cart = await api('GET', '/api/cart');
            document.getElementById('cart-empty').hidden = cart.items.length > 0;
            document.getElementById('cart-total').textContent = rupiah(cart.total);
            document.getElementById('cart').innerHTML = cart.items.map((item) => `
                <li class="py-3">
                    <div class="flex justify-between font-medium">
                        <span>${escapeHtml(item.product.name)}</span>
                        <span>${rupiah(item.product.price * item.quantity)}</span>
                    </div>
                    <div class="mt-2 flex items-center gap-2 text-sm">
                        <button onclick="updateQuantity(${item.id}, ${item.quantity - 1})" class="h-7 w-7 rounded bg-slate-200" aria-label="Kurangi">-</button>
                        <span class="w-6 text-center">${item.quantity}</span>
                        <button onclick="updateQuantity(${item.id}, ${item.quantity + 1})" class="h-7 w-7 rounded bg-slate-200" aria-label="Tambah">+</button>
                        <button onclick="removeItem(${item.id})" class="ml-auto text-red-600 hover:underline">Hapus</button>
                    </div>
                </li>`).join('');
        }

        async function addToCart(productId) {
            await api('POST', '/api/cart', { product_id: productId });
            await loadCart();
        }

        async function updateQuantity(id, quantity) {
            if (quantity < 1) {
                return removeItem(id);
            }
            await api('PUT', `/api/cart/${id}`, { quantity });
            await loadCart();
        }

        async function removeItem(id) {
            await api('DELETE', `/api/cart/${id}`);
            await loadCart();
        }

        document.getElementById('checkout-form').addEventListener('submit', async (event) => {
            event.preventDefault();
            const errorBox = document.getElementById('checkout-error');
            errorBox.textContent = '';
            try {
                const result = await api('POST', '/api/checkout', { customer_name: event.target.customer_name.value });
                window.location.href = result.print_url;
            } catch (error) {
                errorBox.textContent = error.message;
            }
        });

        loadProducts();
        loadCart();
    </script>
</x-layout>
