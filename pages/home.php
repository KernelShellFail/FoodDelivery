<?php
// pages/home.php
?>
<div class="text-center py-16">
    <h1 class="text-4xl font-bold text-gray-900 mb-4">Delicious Food, Delivered to You</h1>
    <p class="text-lg text-gray-600 mb-8">Order from your favorite restaurants and get it delivered fast.</p>

    <?php if (!isset($_SESSION['user_id'])): ?>
        <div class="space-x-4">
            <a href="<?php echo url('auth/register'); ?>"
                class="px-6 py-3 bg-orange-500 text-white rounded-lg font-semibold hover:bg-orange-600 transition">Get
                Started</a>
            <a href="<?php echo url('auth/login'); ?>"
                class="px-6 py-3 border border-orange-500 text-orange-500 rounded-lg font-semibold hover:bg-orange-50 transition">Login</a>
        </div>
    <?php else: ?>
        <a href="<?php echo url('customer/restaurants'); ?>"
            class="px-6 py-3 bg-orange-500 text-white rounded-lg font-semibold hover:bg-orange-600 transition">Browse
            Restaurants</a>
    <?php endif; ?>
</div>

<div class="mt-12 grid grid-cols-1 md:grid-cols-3 gap-8">
    <div class="bg-white p-6 rounded-lg shadow text-center">
        <div class="text-orange-500 text-4xl mb-4">🍔</div>
        <h3 class="text-xl font-bold mb-2">Wide Variety</h3>
        <p class="text-gray-600">Choose from thousands of restaurants and cuisines.</p>
    </div>
    <div class="bg-white p-6 rounded-lg shadow text-center">
        <div class="text-orange-500 text-4xl mb-4">🚀</div>
        <h3 class="text-xl font-bold mb-2">Fast Delivery</h3>
        <p class="text-gray-600">Our delivery partners ensure your food arrives hot and fresh.</p>
    </div>
    <div class="bg-white p-6 rounded-lg shadow text-center">
        <div class="text-orange-500 text-4xl mb-4">💳</div>
        <h3 class="text-xl font-bold mb-2">Easy Payment</h3>
        <p class="text-gray-600">Secure payment options for a hassle-free experience.</p>
    </div>
</div>