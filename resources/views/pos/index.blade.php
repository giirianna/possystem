
@extends('layouts.app')

@section('title', 'POS Application')

@section('content')
<div class="container mx-auto">
    <div class="pos-app" style="display: flex; gap: 30px; padding-top:30px;">
        {{-- Form tambah produk --}}
        <div class="product-form" style="flex: 1; background: #2d2d2d; padding: 20px; border-radius: 10px; color: #eee;">
            <h3><strong>Add Product</strong></h3>
            <form id="addProductForm">
                <div style="margin-bottom: 15px;">
                    <label for="productName">Product Name:</label><br>
                    <input id="productName" name="product_name" type="text" required style="width: 100%; padding: 8px; border-radius: 5px; border:none;">
                </div>
                <div style="margin-bottom: 15px;">
                    <label for="productPrice">Price:</label><br>
                    <input id="productPrice" name="price" type="number" min="0" step="0.01" required style="width: 100%; padding: 8px; border-radius: 5px; border:none;">
                </div>
                <div>
                    <button type="submit" style="background: #e3342f; color: white; padding: 10px 15px; border:none; border-radius: 5px; cursor:pointer; width: 100%;">Add to Cart</button>
                </div>
            </form>
        </div>

        {{-- Daftar Transaksi --}}
        <div class="transaction-list" style="flex: 2; background: #1a1a1a; padding: 20px; border-radius: 10px; color: #ccc; max-height: 500px; overflow-y: auto;">
            <h3><strong>Transaction</strong></h3>
            <table style="width: 100%; border-collapse: collapse;">
                <thead>
                    <tr style="border-bottom: 1px solid #444;">
                        <th style="text-align: left; padding:8px;">Product</th>
                        <th style="text-align: right; padding:8px;">Price</th>
                        <th style="text-align: center; padding:8px;">Qty</th>
                        <th style="text-align: right; padding:8px;">Total</th>
                        <th style="text-align: center; padding:8px;">Action</th>
                    </tr>
                </thead>
                <tbody id="transactionItems">
                    <tr><td colspan="5" style="text-align:center; padding: 20px;">No products added</td></tr>
                </tbody>
            </table>
            <div style="margin-top: 20px; text-align: right; font-size: 1.2em;">
                <strong>Total: $<span id="totalAmount">0.00</span></strong>
            </div>
            <button id="checkoutBtn" style="margin-top: 15px; background-color: #38c172; color: white; padding: 10px 20px; border: none; border-radius: 6px; cursor: pointer;" disabled>Checkout</button>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const form = document.getElementById('addProductForm');
        const transactionItems = document.getElementById('transactionItems');
        const totalAmountEl = document.getElementById('totalAmount');
        const checkoutBtn = document.getElementById('checkoutBtn');
        let items = [];

        function renderItems() {
            transactionItems.innerHTML = '';
            if (items.length === 0) {
                transactionItems.innerHTML = '<tr><td colspan="5" style="text-align:center; padding: 20px;">No products added</td></tr>';
                checkoutBtn.disabled = true;
                totalAmountEl.textContent = '0.00';
                return;
            }

            let total = 0;
            items.forEach((item, index) => {
                const subtotal = item.price * item.qty;
                total += subtotal;
                const row = document.createElement('tr');
                row.innerHTML = `
                    <td style="padding: 8px;">${item.name}</td>
                    <td style="padding: 8px; text-align:right;">$${item.price.toFixed(2)}</td>
                    <td style="padding: 8px; text-align:center;">
                        <input type="number" min="1" value="${item.qty}" data-index="${index}" class="qtyInput" style="width: 60px; text-align:center; border-radius: 5px; border:none;">
                    </td>
                    <td style="padding: 8px; text-align:right;">$${subtotal.toFixed(2)}</td>
                    <td style="padding: 8px; text-align:center;">
                        <button data-index="${index}" class="removeBtn" style="background: #e3342f; border: none; color: white; padding: 5px 8px; border-radius: 5px; cursor: pointer;">Remove</button>
                    </td>
                `;
                transactionItems.appendChild(row);
            });
            totalAmountEl.textContent = total.toFixed(2);
            checkoutBtn.disabled = false;

            // Attach qty change event
            document.querySelectorAll('.qtyInput').forEach(input => {
                input.addEventListener('change', function() {
                    const idx = this.getAttribute('data-index');
                    const newQty = parseInt(this.value) || 1;
                    items[idx].qty = newQty > 0 ? newQty : 1;
                    renderItems();
                });
            });

            // Attach remove button event
            document.querySelectorAll('.removeBtn').forEach(btn => {
                btn.addEventListener('click', function() {
                    const idx = this.getAttribute('data-index');
                    items.splice(idx,1);
                    renderItems();
                });
            });
        }

        form.addEventListener('submit', function(e) {
            e.preventDefault();
            const name = this.product_name.value.trim();
            const price = parseFloat(this.price.value);
            if (name && price > 0) {
                // cek apakah produk sudah ada dalam list
                const existingIndex = items.findIndex(i => i.name.toLowerCase()===name.toLowerCase());
                if (existingIndex !== -1) {
                    items[existingIndex].qty += 1;
                } else {
                    items.push({name: name, price: price, qty: 1});
                }
                renderItems();
                form.reset();
            }
        });

        checkoutBtn.addEventListener('click', function() {
            alert('Checkout successful!\nTotal amount: $' + totalAmountEl.textContent);
            items = [];
            renderItems();
        });

        renderItems();
    });
</script>
@endpush
