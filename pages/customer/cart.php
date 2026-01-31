<?php
if (!isCustomer()) {
    // If guest, show login prompt eventually, but let them view cart for now?
// No, force login to checkout.
}

// Handle remove/update
if (isset($_GET['remove'])) {
    $id = $_GET['remove'];
    unset($_SESSION['cart'][$id]);
}

if (isset($_GET['clear'])) {
    unset($_SESSION['cart']);
    unset($_SESSION['cart_restaurant_id']);
    redirect('customer/cart');
}

$cart = $_SESSION['cart'] ?? [];
$total = 0;
foreach ($cart as $item) {
    $total += $item['price'] * $item['quantity'];
}
?>

<div class="container mx-auto px-4 py-8 max-w-3xl">
    <h1 class="text-3xl font-bold mb-8 text-gray-800">Your Cart</h1>

    <?php if (empty($cart)): ?>
        <div class="bg-white p-8 rounded-lg shadow text-center">
            <p class="text-gray-500 mb-4">Your cart is empty.</p>
            <a href="<?php echo url('customer/restaurants'); ?>"
                class="inline-block bg-orange-500 text-white font-bold py-2 px-6 rounded-lg hover:bg-orange-600 transition">Browse
                Restaurants</a>
        </div>
    <?php else: ?>
        <div class="bg-white rounded-lg shadow overflow-hidden">
            <div class="p-6 space-y-4">
                <?php foreach ($cart as $id => $item): ?>
                    <div class="flex justify-between items-center border-b pb-4 last:border-0 last:pb-0">
                        <div class="flex-1">
                            <h3 class="font-semibold text-lg">
                                <?php echo htmlspecialchars($item['name']); ?>
                            </h3>
                            <p class="text-gray-600">$
                                <?php echo $item['price']; ?> x
                                <?php echo $item['quantity']; ?>
                            </p>
                        </div>
                        <div class="text-right">
                            <p class="font-bold text-lg">$
                                <?php echo number_format($item['price'] * $item['quantity'], 2); ?>
                            </p>
                            <a href="<?php echo url('customer/cart') . '&remove=' . $id; ?>"
                                class="text-red-500 text-sm hover:underline">Remove</a>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>

            <div class="bg-gray-50 p-6 border-t">
                <div class="flex justify-between items-center mb-6">
                    <span class="text-xl font-bold">Total</span>
                    <span class="text-2xl font-bold text-orange-600">$
                        <?php echo number_format($total, 2); ?>
                    </span>
                </div>

                <div class="flex justify-end space-x-4">
                    <a href="<?php echo url('customer/restaurants'); ?>"
                        class="text-gray-600 hover:text-gray-800 font-medium py-2">Continue
                        Shopping</a>
                    <?php if (isCustomer()): ?>
                        <a href="<?php echo url('customer/checkout'); ?>"
                            class="bg-orange-500 text-white font-bold py-3 px-8 rounded-lg hover:bg-orange-600 transition">Checkout</a>
                    <?php else: ?>
                        <a href="<?php echo url('auth/login'); ?>"
                            class="bg-orange-500 text-white font-bold py-3 px-8 rounded-lg hover:bg-orange-600 transition">Login
                            to Checkout</a>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    <?php endif; ?>
</div>