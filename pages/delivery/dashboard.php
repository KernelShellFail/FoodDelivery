<?php


if (!isDeliveryPartner()) {
    redirect('auth/login');
}

$user_id = $_SESSION['user_id'];
$success = '';
$error = '';

// Handle Status Updates
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $order_id = $_POST['order_id'];
    $action = $_POST['action'];

    if ($action == 'pickup') {
        // Assign to self and mark out_for_delivery
        $stmt = $pdo->prepare("UPDATE orders SET status = 'out_for_delivery', delivery_partner_id = ? WHERE id = ? AND status = 'preparing' AND delivery_partner_id IS NULL");
        $stmt->execute([$user_id, $order_id]);
        if ($stmt->rowCount()) {
            $success = "Order picked up!";
        } else {
            $error = "Could not pick up order. It might be already taken.";
        }
    } elseif ($action == 'deliver') {
        // Mark delivered
        $stmt = $pdo->prepare("UPDATE orders SET status = 'delivered' WHERE id = ? AND delivery_partner_id = ?");
        $stmt->execute([$order_id, $user_id]);
        $success = "Order delivered!";
    }
}

// Fetch Available Orders (Preparing + Unassigned)
$stmt = $pdo->query("
    SELECT o.*, r.name as restaurant_name, r.address as restaurant_address, u.name as customer_name, u.address as customer_address 
    FROM orders o
    JOIN restaurants r ON o.restaurant_id = r.id
    JOIN users u ON o.customer_id = u.id
    WHERE o.status = 'preparing' AND o.delivery_partner_id IS NULL
    ORDER BY o.created_at ASC
");
$available_orders = $stmt->fetchAll();

// Fetch Active Deliveries (Assigned to me, not delivered)
$stmt = $pdo->prepare("
    SELECT o.*, r.name as restaurant_name, r.address as restaurant_address, u.name as customer_name, u.address as customer_address 
    FROM orders o
    JOIN restaurants r ON o.restaurant_id = r.id
    JOIN users u ON o.customer_id = u.id
    WHERE o.delivery_partner_id = ? AND o.status = 'out_for_delivery'
");
$stmt->execute([$user_id]);
$active_deliveries = $stmt->fetchAll();

// Fetch History
$stmt = $pdo->prepare("SELECT COUNT(*) FROM orders WHERE delivery_partner_id = ? AND status = 'delivered'");
$stmt->execute([$user_id]);
$delivered_count = $stmt->fetchColumn();
?>

<div class="container mx-auto px-4 py-8">
    <div class="flex justify-between items-center mb-8">
        <h1 class="text-3xl font-bold text-gray-800">Delivery Dashboard</h1>
        <div class="bg-green-100 text-green-800 px-4 py-2 rounded-lg font-bold">
            Total Delivered:
            <?php echo $delivered_count; ?>
        </div>
    </div>

    <?php if ($success): ?>
        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-6">
            <?php echo $success; ?>
        </div>
    <?php endif; ?>
    <?php if ($error): ?>
        <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-6">
            <?php echo $error; ?>
        </div>
    <?php endif; ?>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
        <!-- Available Orders -->
        <div>
            <h2 class="text-xl font-bold mb-4 text-orange-600">Available for Pickup</h2>
            <?php if (empty($available_orders)): ?>
                <p class="text-gray-500 bg-white p-6 rounded shadow">No orders available for pickup right now.</p>
            <?php else: ?>
                <div class="space-y-4">
                    <?php foreach ($available_orders as $order): ?>
                        <div class="bg-white p-6 rounded-lg shadow hover:shadow-md transition">
                            <div class="flex justify-between mb-2">
                                <h3 class="font-bold">Order #
                                    <?php echo $order['id']; ?>
                                </h3>
                                <span class="text-sm font-bold text-orange-600">$
                                    <?php echo $order['total_amount']; ?>
                                </span>
                            </div>
                            <div class="text-sm space-y-2 mb-4">
                                <p><span class="font-semibold">Restaurant:</span>
                                    <?php echo htmlspecialchars($order['restaurant_name']); ?>
                                </p>
                                <p class="text-gray-500 pl-4 border-l-2 border-gray-300">
                                    <?php echo htmlspecialchars($order['restaurant_address']); ?>
                                </p>

                                <p><span class="font-semibold">Customer:</span>
                                    <?php echo htmlspecialchars($order['customer_name']); ?>
                                </p>
                                <p class="text-gray-500 pl-4 border-l-2 border-gray-300">
                                    <?php echo htmlspecialchars($order['delivery_address']); ?>
                                </p>
                            </div>
                            <form method="POST" action="">
                                <input type="hidden" name="order_id" value="<?php echo $order['id']; ?>">
                                <button type="submit" name="action" value="pickup"
                                    class="w-full bg-orange-500 text-white font-bold py-2 rounded hover:bg-orange-600 transition">Pick
                                    Up</button>
                            </form>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>

        <!-- Active Deliveries -->
        <div>
            <h2 class="text-xl font-bold mb-4 text-blue-600">My Active Deliveries</h2>
            <?php if (empty($active_deliveries)): ?>
                <p class="text-gray-500 bg-white p-6 rounded shadow">No active deliveries.</p>
            <?php else: ?>
                <div class="space-y-4">
                    <?php foreach ($active_deliveries as $order): ?>
                        <div class="bg-white p-6 rounded-lg shadow border-l-4 border-blue-500">
                            <div class="flex justify-between mb-2">
                                <h3 class="font-bold">Order #
                                    <?php echo $order['id']; ?>
                                </h3>
                                <span class="bg-blue-100 text-blue-800 text-xs font-bold px-2 py-1 rounded">Out for
                                    Delivery</span>
                            </div>
                            <div class="text-sm space-y-2 mb-4">
                                <p><span class="font-semibold">Drop Location:</span></p>
                                <p class="text-lg font-medium">
                                    <?php echo htmlspecialchars($order['delivery_address']); ?>
                                </p>
                                <p class="text-gray-500">Customer:
                                    <?php echo htmlspecialchars($order['customer_name']); ?>
                                </p>
                            </div>
                            <form method="POST" action="">
                                <input type="hidden" name="order_id" value="<?php echo $order['id']; ?>">
                                <button type="submit" name="action" value="deliver"
                                    class="w-full bg-green-500 text-white font-bold py-2 rounded hover:bg-green-600 transition">Mark
                                    as Delivered</button>
                            </form>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>