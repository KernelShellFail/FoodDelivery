<?php


if (!isCustomer()) {
    redirect('auth/login');
}

$user_id = $_SESSION['user_id'];

// Fetch Orders
$stmt = $pdo->prepare("
    SELECT o.*, r.name as restaurant_name 
    FROM orders o 
    JOIN restaurants r ON o.restaurant_id = r.id 
    WHERE o.customer_id = ? 
    ORDER BY o.created_at DESC
");
$stmt->execute([$user_id]);
$orders = $stmt->fetchAll();
?>

<div class="container mx-auto px-4 py-8 max-w-4xl">
    <h1 class="text-3xl font-bold mb-8 text-gray-800">My Orders</h1>

    <?php if (isset($_GET['success'])): ?>
        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-6">Order placed successfully!
        </div>
    <?php endif; ?>

    <?php if (empty($orders)): ?>
        <p class="text-gray-500">You haven't placed any orders yet.</p>
    <?php else: ?>
        <div class="space-y-6">
            <?php foreach ($orders as $order): ?>
                <div class="bg-white rounded-lg shadow overflow-hidden border border-gray-100">
                    <div class="p-4 bg-gray-50 flex justify-between items-center border-b">
                        <div>
                            <span class="font-bold text-lg text-gray-800">
                                <?php echo htmlspecialchars($order['restaurant_name']); ?>
                            </span>
                            <span class="text-sm text-gray-500 ml-2">#
                                <?php echo $order['id']; ?>
                            </span>
                        </div>
                        <span class="text-sm text-gray-500">
                            <?php echo date('M d, Y h:i A', strtotime($order['created_at'])); ?>
                        </span>
                    </div>

                    <div class="p-4 flex flex-col md:flex-row justify-between items-center">
                        <div class="mb-4 md:mb-0">
                            <span class="px-3 py-1 rounded-full text-xs font-bold uppercase tracking-wide
                            <?php
                            if ($order['status'] == 'pending')
                                echo 'bg-yellow-100 text-yellow-800';
                            elseif ($order['status'] == 'confirmed')
                                echo 'bg-blue-100 text-blue-800';
                            elseif ($order['status'] == 'delivered')
                                echo 'bg-green-100 text-green-800';
                            elseif ($order['status'] == 'cancelled')
                                echo 'bg-red-100 text-red-800';
                            else
                                echo 'bg-gray-100 text-gray-800';
                            ?>
                        ">
                                <?php echo $order['status']; ?>
                            </span>
                        </div>

                        <div class="font-bold text-xl text-gray-800">$
                            <?php echo $order['total_amount']; ?>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</div>