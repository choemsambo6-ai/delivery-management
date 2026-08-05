@extends('core::layouts.pos_app')
@section('title')
    {{ trans_choice('core::general.add', 1) }} {{ trans_choice('loan::general.loan', 1) }}
@endsection

@section('content')
<div class="row">
    <div class="col-lg-8">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h5>Products</h5>
            <input type="text" id="search" class="form-control w-50" placeholder="Search items...">
        </div>

        <div class="mb-3">
            <button class="btn btn-outline-primary category-btn" data-cat="">All</button>
            @foreach ($categories as $cat)
                <button class="btn btn-outline-primary category-btn" data-cat="{{ $cat->id }}">{{ $cat->name }}</button>
            @endforeach
        </div>

        <div class="row" id="product-list">
            @foreach ($products as $product)
                <div class="col-md-4 mb-4 product-item" data-cat="{{ $product->category_id }}">
                    <div class="card product-card" data-id="{{ $product->id }}">
                        <img src="{{ $product->image ? asset('storage/' . $product->image) : 'https://via.placeholder.com/150' }}"
                             class="card-img-top" alt="{{ $product->name }}">
                        <div class="card-body text-center">
                            <h6>{{ $product->name }}</h6>
                            <p class="text-success">${{ number_format($product->price, 2) }}</p>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>

    <div class="col-lg-4">
        <div class="card p-3">
            <h5>Checkout</h5>

            <div id="cart-list" class="list-group mb-3">
                @foreach ($cart as $item)
                    <div class="list-group-item d-flex justify-content-between align-items-center" data-id="{{ $item->id }}">
                        <div>
                            <small>{{ $item->name }}</small><br>
                            <strong>${{ number_format($item->price * $item->qty, 2) }}</strong>
                        </div>
                        <div class="d-flex align-items-center">
                            <button class="btn btn-sm btn-outline-secondary cart-decrease">-</button>
                            <span class="mx-2 qty">{{ $item->qty }}</span>
                            <button class="btn btn-sm btn-outline-secondary cart-increase">+</button>
                        </div>
                    </div>
                @endforeach
            </div>

            <div class="mb-3">
                <label for="discount">Discount (%)</label>
                <input id="discount" name="discount" type="number" class="form-control" value="0" min="0" max="100">
            </div>

            <p>Subtotal: <strong id="subtotal">{{ number_format(collect($cart)->sum(fn($it) => $it->price * $it->qty), 2) }}</strong></p>
            <p>Tax (1.5%): <strong id="tax">{{ number_format(collect($cart)->sum(fn($it) => $it->price * $it->qty) * 0.015, 2) }}</strong></p>
            <h5>Total: <strong id="total">{{ number_format(collect($cart)->sum(fn($it) => $it->price * $it->qty) - (collect($cart)->sum(fn($it) => $it->price * $it->qty) * (0/100)) + (collect($cart)->sum(fn($it) => $it->price * $it->qty) * 0.015), 2) }}</strong></h5>

            <div class="d-grid gap-2">
                <button id="pay-btn" class="btn btn-success">Pay</button>
                <button id="hold-btn" class="btn btn-outline-secondary">Hold Order</button>
                <button id="cancel-btn" class="btn btn-danger">Cancel Order</button>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    // Helpers
    function ajaxPost(url, data) {
        return fetch(url, {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                'Content-Type': 'application/json'
            },
            body: JSON.stringify(data)
        }).then(res => res.json());
    }

    function refreshCart(cart) {
        // rebuild #cart-list, recalc subtotal, tax, total
        const cartList = document.getElementById('cart-list');
        cartList.innerHTML = '';
        let subtotal = 0;

        Object.values(cart).forEach(item => {
            const line = document.createElement('div');
            line.className = 'list-group-item d-flex justify-content-between align-items-center';
            line.dataset.id = item.id;

            line.innerHTML = `
                <div>
                    <small>${item.name}</small><br>
                    <strong>$${(item.price * item.qty).toFixed(2)}</strong>
                </div>
                <div class="d-flex align-items-center">
                    <button class="btn btn-sm btn-outline-secondary cart-decrease">-</button>
                    <span class="mx-2 qty">${item.qty}</span>
                    <button class="btn btn-sm btn-outline-secondary cart-increase">+</button>
                </div>
            `;

            cartList.appendChild(line);

            subtotal += item.price * item.qty;
        });

        document.getElementById('subtotal').innerText = subtotal.toFixed(2);
        const tax = subtotal * 0.015;
        document.getElementById('tax').innerText = tax.toFixed(2);

        const discountPct = parseFloat(document.getElementById('discount').value) || 0;
        const discountAmt = subtotal * (discountPct / 100);

        const total = subtotal - discountAmt + tax;
        document.getElementById('total').innerText = total.toFixed(2);

        attachCartButtons(); // re-attach events
    }

    function attachCartButtons() {
        document.querySelectorAll('.cart-increase').forEach(btn => {
            btn.onclick = () => {
                const id = btn.closest('[data-id]').dataset.id;
                ajaxPost('{{ route("pos.cart.update") }}', { product_id: id, change: 1 })
                    .then(json => refreshCart(json.cart));
            };
        });
        document.querySelectorAll('.cart-decrease').forEach(btn => {
            btn.onclick = () => {
                const id = btn.closest('[data-id]').dataset.id;
                ajaxPost('{{ route("pos.cart.update") }}', { product_id: id, change: -1 })
                    .then(json => refreshCart(json.cart));
            };
        });
    }

    // When clicking on product card to add
    document.querySelectorAll('.product-card').forEach(card => {
        card.onclick = () => {
            const id = card.dataset.id;
            ajaxPost('{{ route("pos.cart.add") }}', { product_id: id })
                .then(json => {
                    refreshCart(json.cart);
                });
        };
    });

    // Pay, Hold, Cancel buttons
    document.getElementById('pay-btn').onclick = () => {
        const discount = parseFloat(document.getElementById('discount').value) || 0;
        // Use form POST:
        const form = document.createElement('form');
        form.method = 'POST';
        form.action = '{{ route("pos.order.pay") }}';
        form.innerHTML = `
            <input type="hidden" name="_token" value="{{ csrf_token() }}">
            <input type="hidden" name="discount" value="${discount}">
        `;
        document.body.appendChild(form);
        form.submit();
    };

    document.getElementById('hold-btn').onclick = () => {
        const form = document.createElement('form');
        form.method = 'POST';
        form.action = '{{ route("pos.order.hold") }}';
        form.innerHTML = `<input type="hidden" name="_token" value="{{ csrf_token() }}">`;
        document.body.appendChild(form);
        form.submit();
    };

    document.getElementById('cancel-btn').onclick = () => {
        ajaxPost('{{ route("pos.cart.clear") }}', {})
            .then(json => refreshCart(json.cart));
    };

    // Discount change handler
    document.getElementById('discount').oninput = () => {
        // Trigger recalculation
        const dummyCart = @json($cart);
        refreshCart(dummyCart);
    };
});
</script>
@endpush
