<?php


if (!isRestaurantOwner()) {
    redirect('auth/login');
}

$user_id = $_SESSION['user_id'];
// Get Rest ID
$stmt = $pdo->prepare("SELECT id FROM restaurants WHERE owner_id = ?");
$stmt->execute([$user_id]);
$restaurant = $stmt->fetch();

if (!$restaurant) {
    redirect('restaurant/dashboard');
}

// Handle Status Update
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['update_status'])) {
    $order_id = $_POST['order_id'];
    $status = $_POST['status'];

    $stmt = $pdo->prepare("UPDATE orders SET status = ? WHERE id = ? AND restaurant_id = ?");
    $stmt->execute([$status, $order_id, $restaurant['id']]);
}

// Fetch Orders
$stmt = $pdo->prepare("
    SELECT o.*, u.name as customer_name, u.address as customer_address 
    FROM orders o 
    JOIN users u ON o.customer_id = u.id 
    WHERE o.restaurant_id = ? 
    ORDER BY o.created_at DESC
");
$stmt->execute([$restaurant['id']]);
$orders = $stmt->fetchAll();
?>

<div class="container mx-auto mt-8">
    <h1 class="text-3xl font-bold mb-6 text-gray-800">Incoming Orders</h1>

    <div class="grid grid-cols-1 md:grid-cols-4 gap-6">
        <!-- Sidebar -->
        <div class="bg-white p-4 rounded-lg shadow h-fit">
            <nav class="flex flex-col space-y-2">
                <a href="<?php echo url('restaurant/dashboard'); ?>"
                    class="p-2 hover:bg-gray-100 text-gray-700 rounded transition">Profile</a>
                <a href="<?php echo url('restaurant/menu'); ?>"
                    class="p-2 hover:bg-gray-100 text-gray-700 rounded transition">Manage Menu</a>
                <a href="<?php echo url('restaurant/orders'); ?>"
                    class="p-2 bg-orange-100 text-orange-700 rounded font-medium">Orders</a>
            </nav>
        </div>

        <!-- Orders List -->
        <div class="md:col-span-3 space-y-4">
            <?php if (empty($orders)): ?>
                <div class="bg-white p-6 rounded-lg shadow text-center text-gray-500">
                    No orders yet.
                </div>
            <?php else: ?>
                <?php foreach ($orders as $order): ?>
                    <div
                        class="bg-white p-6 rounded-lg shadow border-l-4 <?php echo ($order['status'] == 'pending') ? 'border-yellow-400' : 'border-green-400'; ?>">
                        <div class="flex justify-between items-start mb-4">
                            <div>
                                <h3 class="font-bold text-lg">Order #
                                    <?php echo $order['id']; ?>
                                </h3>
                                <p class="text-sm text-gray-600">Customer:
                                    <?php echo htmlspecialchars($order['customer_name']); ?>
                                </p>
                                <p class="text-sm text-gray-600">Address:
                                    <?php echo htmlspecialchars($order['delivery_address']); ?>
                                </p>
                                <p class="text-sm text-gray-500 mt-1">
                                    <?php echo $order['created_at']; ?>
                                </p>
                            </div>
                            <div class="text-right">
                                <span class="inline-block px-3 py-1 rounded-full text-sm font-semibold 
                                <?php
                                if ($order['status'] == 'pending')
                                    echo 'bg-yellow-100 text-yellow-800';
                                elseif ($order['status'] == 'confirmed')
                                    echo 'bg-blue-100 text-blue-800';
                                elseif ($order['status'] == 'cancelled')
                                    echo 'bg-red-100 text-red-800';
                                else
                                    echo 'bg-green-100 text-green-800';
                                ?>
                            ">
                                    <?php echo ucfirst($order['status']); ?>
                                </span>
                                <p class="font-bold text-lg mt-2">$
                                    <?php echo $order['total_amount']; ?>
                                </p>
                            </div>
                        </div>

                        <!-- Order Items -->
                        <div class="mb-4 bg-gray-50 p-3 rounded">
                            <h4 class="font-semibold text-sm mb-2">Items:</h4>
                            <ul class="text-sm text-gray-700">
                                <?php
                                $stmt_items = $pdo->prepare("SELECT oi.*, m.name FROM order_items oi JOIN menu_items m ON oi.menu_item_id = m.id WHERE oi.order_id = ?");
                                $stmt_items->execute([$order['id']]);
                                $items = $stmt_items->fetchAll();
                                foreach ($items as $item):
                                    ?>
                                    <li class="flex justify-between">
                                        <span>
                                            <?php echo $item['quantity']; ?>x
                                            <?php echo $item['name']; ?>
                                        </span>
                                        <span>$
                                            <?php echo $item['price']; ?>
                                        </span>
                                    </li>
                                <?php endforeach; ?>
                            </ul>
                        </div>

                        <!-- Actions -->
                        <form method="POST" action="<?php echo url('restaurant/orders'); ?>" class="flex gap-2">
                            <input type="hidden" name="update_status" value="1">
                            <input type="hidden" name="order_id" value="<?php echo $order['id']; ?>">

                            <?php if ($order['status'] == 'pending'): ?>
                                <button type="submit" name="status" value="confirmed"
                                    class="px-4 py-2 bg-blue-500 text-white rounded hover:bg-blue-600 text-sm">Confirm</button>
                                <button type="submit" name="status" value="cancelled"
                                    class="px-4 py-2 bg-red-500 text-white rounded hover:bg-red-600 text-sm">Reject</button>
                            <?php elseif ($order['status'] == 'confirmed'): ?>
                                <button type="submit" name="status" value="preparing"
                                    class="px-4 py-2 bg-orange-500 text-white rounded hover:bg-orange-600 text-sm">Start
                                    Preparing</button>
                            <?php elseif ($order['status'] == 'preparing'): ?>
                                <button type="submit" name="status" value="out_for_delivery"
                                    class="px-4 py-2 bg-purple-500 text-white rounded hover:bg-purple-600 text-sm">Ready for
                                    Delivery</button>
                            <?php endif; ?>
                        </form>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </div>
</div>