<!DOCTYPE html>
<html lang="en">
<title>Shopping Cart </title>
<style>
.cart-img {
    width: 60px;
    height: 60px;
    object-fit: cover;
    border-radius: 5px;
    margin-right: 10px;
}

.summary-card {
    background: #f8f9fa;
    border: 1px solid #ddd;
    border-radius: 8px;
}
</style>
<?php include('sidebars/customer.php'); ?>

    <div class="container mt-5 py-5">
        <h2 class="mb-4">Shopping Cart <i class="fas fa-shopping-cart text-primary"></i></h2>

        <div class="row">
            <div class="col-lg-8">
                <div class="table-responsive bg-white p-3 shadow-sm rounded">
                    <table class="table align-middle">
                        <thead class="table-light">
                            <tr>
                                <th>Product</th>
                                <th>Price</th>
                                <th style="width: 150px;">Quantity</th>
                                <th>Subtotal</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody id="cart-body">
                            <tr class="cart-item">
                                <td>
                                    <div class="d-flex align-items-center">
                                        <img src="https://via.placeholder.com/60" class="cart-img" alt="Product A">
                                        <span>Product A</span>
                                    </div>
                                </td>
                                <td class="price-cell" data-price="50000">TZS 50,000</td>
                                <td>
                                    <div class="input-group">
                                        <button class="btn btn-outline-secondary btn-sm minus-btn">-</button>
                                        <input type="number"
                                            class="form-control form-control-sm text-center quantity-input" value="2"
                                            min="1">
                                        <button class="btn btn-outline-secondary btn-sm plus-btn">+</button>
                                    </div>
                                </td>
                                <td class="row-subtotal">TZS 100,000</td>
                                <td><button class="btn btn-primary btn-sm"><i class="bi bi-pencil"></i>Edit Cart</button></td>
                                <td><button class="btn btn-danger btn-sm"><i class="bi bi-trash"></i>Remove</button></td>
                            </tr>

                            <tr class="cart-item">
                                <td>
                                    <div class="d-flex align-items-center">
                                        <img src="https://via.placeholder.com/60" class="cart-img" alt="Product B">
                                        <span>Product B</span>
                                    </div>
                                </td>
                                <td class="price-cell" data-price="50000">TZS 50,000</td>
                                <td>
                                    <div class="input-group">
                                        <button class="btn btn-outline-secondary btn-sm minus-btn">-</button>
                                        <input type="number"
                                            class="form-control form-control-sm text-center quantity-input" value="1"
                                            min="1">
                                        <button class="btn btn-outline-secondary btn-sm plus-btn">+</button>
                                    </div>
                                </td>
                                <td class="row-subtotal">TZS 50,000</td>
                                <td><button class="btn btn-primary btn-sm"><i class="bi bi-pencil"></i>Edit Cart</button></td>
                                <td><button class="btn btn-danger btn-sm"><i class="bi bi-trash"></i>Remove</button></td>
                            </tr>
                            <tr class="cart-item">
                                <td>
                                    <div class="d-flex align-items-center">
                                        <img src="https://via.placeholder.com/60" class="cart-img" alt="Product c">
                                        <span>Product c</span>
                                    </div>
                                </td>
                                <td class="price-cell" data-price="50000">TZS 50,000</td>
                                <td>
                                    <div class="input-group">
                                        <button class="btn btn-outline-secondary btn-sm minus-btn">-</button>
                                        <input type="number"
                                            class="form-control form-control-sm text-center quantity-input" value="1"
                                            min="1">
                                        <button class="btn btn-outline-secondary btn-sm plus-btn">+</button>
                                    </div>
                                </td>
                                <td class="row-subtotal">TZS 50,000</td>
                                <td><button class="btn btn-primary btn-sm"><i class="bi bi-pencil"></i>Edit Cart</button></td>
                                <td><button class="btn btn-danger btn-sm"><i class="bi bi-trash"></i>Remove</button></td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="col-lg-4">
                <div class="summary-card p-4 shadow-sm">
                    <h4 class="mb-3">Order Summary</h4>
                    <div class="d-flex justify-content-between mb-2">
                        <span>Subtotal:</span>
                        <span id="grand-subtotal" class="fw-bold">TZS 150,000</span>
                    </div>
                    <div class="d-flex justify-content-between mb-3">
                        <span>Shipping:</span>
                        <span id="shipping-cost" class="fw-bold" data-shipping="10000">TZS 10,000</span>
                    </div>
                    <hr>
                    <div class="d-flex justify-content-between mb-4">
                        <span class="h5">Total:</span>
                        <span id="grand-total" class="h5 text-primary">TZS 160,000</span>
                    </div>
                    <button class="btn btn-primary w-100 mb-2 py-2">Proceed to Checkout <i
                            class="fas fa-credit-card"></i></button>
                    <button class="btn btn-outline-secondary w-100 py-2">Continue Shopping <i
                            class="fas fa-home"></i></button>
                </div>
            </div>
        </div>
    </div>

    <script>
    document.addEventListener('DOMContentLoaded', function() {
        const cartBody = document.getElementById('cart-body');

        // Sikiliza mabadiliko kwenye Quantity
        cartBody.addEventListener('input', (e) => {
            if (e.target.classList.contains('quantity-input')) {
                updateCalculations();
            }
        });

        // Sikiliza mibonyezo ya vitufe vya Plus/Minus
        cartBody.addEventListener('click', (e) => {
            const input = e.target.closest('.input-group')?.querySelector('.quantity-input');
            if (!input) return;

            if (e.target.classList.contains('plus-btn')) {
                input.value = parseInt(input.value) + 1;
            } else if (e.target.classList.contains('minus-btn') && input.value > 1) {
                input.value = parseInt(input.value) - 1;
            }
            updateCalculations();
        });

        function updateCalculations() {
            let totalSubtotal = 0;
            const shipping = parseFloat(document.getElementById('shipping-cost').dataset.shipping);

            document.querySelectorAll('.cart-item').forEach(row => {
                const price = parseFloat(row.querySelector('.price-cell').dataset.price);
                const quantity = parseInt(row.querySelector('.quantity-input').value) || 0;

                // Hesabu subtotal ya row husika
                const rowSubtotal = price * quantity;
                row.querySelector('.row-subtotal').innerText = 'TZS ' + rowSubtotal.toLocaleString();

                totalSubtotal += rowSubtotal;
            });

            // Update Summary ya ukurasa
            document.getElementById('grand-subtotal').innerText = 'TZS ' + totalSubtotal.toLocaleString();
            document.getElementById('grand-total').innerText = 'TZS ' + (totalSubtotal + shipping)
                .toLocaleString();
        }
    });
    </script>

</body>

</html>