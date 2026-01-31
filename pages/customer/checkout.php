<?php


if (!isCustomer()) {
    redirect('auth/login');
}

$cart = $_SESSION['cart'] ?? [];
if (empty($cart)) {
    redirect('customer/restaurants');
}

$user_id = $_SESSION['user_id'];
$restaurant_id = $_SESSION['cart_restaurant_id'];

// Calculate total
$total = 0;
foreach ($cart as $item) {
    $total += $item['price'] * $item['quantity'];
}

// Get User Address
$stmt = $pdo->prepare("SELECT address FROM users WHERE id = ?");
$stmt->execute([$user_id]);
$user_address = $stmt->fetchColumn();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $address = sanitize($_POST['address']);

    if (empty($address)) {
        $error = "Delivery address is required.";
    } else {
        try {
            $pdo->beginTransaction();

            // Create Order
            $stmt = $pdo->prepare("INSERT INTO orders (customer_id, restaurant_id, total_amount, status, delivery_address) VALUES (?, ?, ?, 'pending', ?)");
            $stmt->execute([$user_id, $restaurant_id, $total, $address]);
            $order_id = $pdo->lastInsertId();

            // Create Order Items
            $stmt = $pdo->prepare("INSERT INTO order_items (order_id, menu_item_id, quantity, price) VALUES (?, ?, ?, ?)");
            foreach ($cart as $item) {
                $stmt->execute([$order_id, $item['id'], $item['quantity'], $item['price']]);
            }

            $pdo->commit();

            // Clear Cart
            unset($_SESSION['cart']);
            unset($_SESSION['cart_restaurant_id']);

            redirect(url('customer/orders') . '&success=1');
        } catch (Exception $e) {
            $pdo->rollBack();
            $error = "Failed to place order: " . $e->getMessage();
        }
    }
}
?>

<div class="container mx-auto px-4 py-8 max-w-2xl">
    <h1 class="text-3xl font-bold mb-8 text-gray-800">Checkout</h1>

    <?php if (isset($error)): ?>
        <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
            <?php echo $error; ?>
        </div>
    <?php endif; ?>

    <div class="bg-white rounded-lg shadow p-6">
        <h2 class="text-xl font-bold mb-4">Order Summary</h2>
        <div class="mb-6 space-y-2 border-b pb-4">
            <?php foreach ($cart as $item): ?>
                <div class="flex justify-between text-sm">
                    <span>
                        <?php echo $item['quantity']; ?>x
                        <?php echo htmlspecialchars($item['name']); ?>
                    </span>
                    <span>$
                        <?php echo number_format($item['price'] * $item['quantity'], 2); ?>
                    </span>
                </div>
            <?php endforeach; ?>
            <div class="flex justify-between font-bold text-lg pt-2">
                <span>Total</span>
                <span class="text-orange-600">$
                    <?php echo number_format($total, 2); ?>
                </span>
            </div>
        </div>

        <form method="POST" action="">
            <div class="mb-6">
                <label class="block text-gray-700 text-sm font-bold mb-2">Delivery Address</label>
                <textarea name="address"
                    class="w-full px-3 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-orange-500 h-24"
                    required><?php echo htmlspecialchars($user_address); ?></textarea>
            </div>

            <div class="mb-6 bg-blue-50 p-4 rounded text-sm text-blue-800">
                <h3 class="font-bold mb-1">Payment Method</h3>
                <p>Cash on Delivery (Only option available for demo)</p>
            </div>

            <button type="submit"
                class="w-full bg-green-500 text-white font-bold py-3 px-4 rounded-lg hover:bg-green-600 transition">Confirm
                Order</button>
        </form>
    </div>
</div>