<!DOCTYPE html>
<html lang="en">
<title>Wishlist</title>

<style>

.wishlist-row {
    gap: 15px;
    padding-bottom: 10px;
}

.wishlist-card {
    
    min-width: 220px;
    border-radius: 12px;
    transition: 0.3s ease;
}

.wishlist-card:hover {
    transform: scale(1.05);
}

.wishlist-row::-webkit-scrollbar {
    display: none;
}

@media (max-width: 576px) {
    .wishlist-card {
        min-width: 180px;
    }
}
.empty-state{
    display:flex;
    justify-content:center;
    align-items:center;
    flex-direction:column;
}

</style>


<?php include('sidebars/customer.php'); ?>

<div class="container mt-4 pt-5 me-2">

    <h4 class="mb-3 pt-5">My Wishlist</h4>
    <div class="empty-state me-5 mb-3 text-center">
        <img src="" alt="" class="" style="width:180px;">
        <h5>Your Wishing is Empty</h5>
        <p>You haven't added any items yet</p>
        <button class="btn btn-primary">Browse Products</button>
    </div>

    <div class="d-flex flex-nowrap overflow-auto wishlist-row">

        <!-- CARD 1 -->
        <div class="card wishlist-card p-4  shadow-sm">
            <img src="https://via.placeholder.com/150" class="img-fluid rounded">
            <h6 class="mt-2">Nike Shoes</h6>
            <p class="text-success">Tzs5500/=</p>

            <!-- BUTTONS -->
            <div class="d-flex gap-2">
                <button class="btn btn-sm  btn-success w-50">Add to Cart</button>
                <button class="btn btn-sm btn-danger w-50">Remove</button>
            </div>
        </div>

        <!-- CARD 2 -->
        <div class="card wishlist-card p-4 shadow-sm">
            <img src="https://via.placeholder.com/150" class="img-fluid rounded">
            <h6 class="mt-2">Headphones</h6>
            <p class="text-success">Tzs3000/=</p>

            <div class="d-flex gap-2">
                <button class="btn btn-sm btn-success w-50">Add to Cart</button>
                <button class="btn btn-sm btn-danger w-50">Remove</button>
            </div>
        </div>

        <!-- CARD 3 -->
        <div class="card wishlist-card p-4 shadow-sm">
            <img src="https://via.placeholder.com/150" class="img-fluid rounded">
            <h6 class="mt-2">Smart Watch</h6>
            <p class="text-success">Tzs7000/=</p>

            <div class="d-flex gap-2">
                <button class="btn btn-sm btn-success w-50">Add to Cart</button>
                <button class="btn btn-sm btn-danger w-50">Remove</button>
            </div>
        </div>
        <div class="card wishlist-card p-4 shadow-sm">
            <img src="https://via.placeholder.com/150" class="img-fluid rounded">
            <h6 class="mt-2">mobile phone</h6>
            <p class="text-success">Tzs6500/=</p>

            <div class="d-flex gap-2">
                <button class="btn btn-sm btn-success w-50">Add to Cart</button>
                <button class="btn btn-sm btn-danger w-50">Remove</button>
            </div>
        </div>
        <div class="card wishlist-card p-4 shadow-sm">
            <img src="https://via.placeholder.com/150" class="img-fluid rounded">
            <h6 class="mt-2">tishert</h6>
            <p class="text-success">Tzs4500/=</p>

            <div class="d-flex gap-2">
                <button class="btn btn-sm btn-success w-50">Add to Cart</button>
                <button class="btn btn-sm btn-danger w-50">Remove</button>
            </div>
        </div>
    </div>

</div>

</body>
</html>