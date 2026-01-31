<?php


if (!isAdmin()) {
    redirect('auth/login');
}

// Stats
$stats = [];
$stats['users'] = $pdo->query("SELECT COUNT(*) FROM users")->fetchColumn();
$stats['restaurants'] = $pdo->query("SELECT COUNT(*) FROM restaurants")->fetchColumn();
$stats['orders'] = $pdo->query("SELECT COUNT(*) FROM orders")->fetchColumn();
$stats['revenue'] = $pdo->query("SELECT SUM(total_amount) FROM orders WHERE status != 'cancelled'")->fetchColumn() ?: 0;

// Fetch Recent Orders
$recent_orders = $pdo->query("
    SELECT o.*, u.name as customer_name 
    FROM orders o 
    JOIN users u ON o.customer_id = u.id 
    ORDER BY created_at DESC LIMIT 5
")->fetchAll();

// Fetch Users List (Limited)
$users = $pdo->query("SELECT * FROM users ORDER BY created_at DESC LIMIT 5")->fetchAll();
?>

<div class="container mx-auto px-4 py-8">
    <h1 class="text-3xl font-bold mb-8 text-gray-800">Admin Dashboard</h1>

    <!-- Stats Cards -->
    <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
        <div class="bg-white p-6 rounded-lg shadow">
            <h3 class="text-gray-500 text-sm font-bold uppercase">Total Users</h3>
            <p class="text-3xl font-bold text-gray-800">
                <?php echo $stats['users']; ?>
            </p>
        </div>
        <div class="bg-white p-6 rounded-lg shadow">
            <h3 class="text-gray-500 text-sm font-bold uppercase">Restaurants</h3>
            <p class="text-3xl font-bold text-gray-800">
                <?php echo $stats['restaurants']; ?>
            </p>
        </div>
        <div class="bg-white p-6 rounded-lg shadow">
            <h3 class="text-gray-500 text-sm font-bold uppercase">Total Orders</h3>
            <p class="text-3xl font-bold text-gray-800">
                <?php echo $stats['orders']; ?>
            </p>
        </div>
        <div class="bg-white p-6 rounded-lg shadow">
            <h3 class="text-gray-500 text-sm font-bold uppercase">Total Revenue</h3>
            <p class="text-3xl font-bold text-green-600">$
                <?php echo number_format($stats['revenue'], 2); ?>
            </p>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
        <!-- Recent Orders -->
        <div class="bg-white rounded-lg shadow overflow-hidden">
            <div class="px-6 py-4 border-b border-gray-200">
                <h3 class="font-bold text-lg">Recent Orders</h3>
            </div>
            <table class="min-w-full text-left text-sm">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 font-medium text-gray-500">ID</th>
                        <th class="px-6 py-3 font-medium text-gray-500">Customer</th>
                        <th class="px-6 py-3 font-medium text-gray-500">Status</th>
                        <th class="px-6 py-3 font-medium text-gray-500">Amount</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    <?php foreach ($recent_orders as $order): ?>
                        <tr>
                            <td class="px-6 py-3">#
                                <?php echo $order['id']; ?>
                            </td>
                            <td class="px-6 py-3">
                                <?php echo htmlspecialchars($order['customer_name']); ?>
                            </td>
                            <td class="px-6 py-3">
                                <span
                                    class="px-2 py-1 rounded text-xs font-bold 
                                <?php echo ($order['status'] == 'completed' || $order['status'] == 'delivered') ? 'bg-green-100 text-green-800' : 'bg-yellow-100 text-yellow-800'; ?>">
                                    <?php echo $order['status']; ?>
                                </span>
                            </td>
                            <td class="px-6 py-3">$
                                <?php echo $order['total_amount']; ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>

        <!-- Recent Users -->
        <div class="bg-white rounded-lg shadow overflow-hidden">
            <div class="px-6 py-4 border-b border-gray-200">
                <h3 class="font-bold text-lg">New Users</h3>
            </div>
            <table class="min-w-full text-left text-sm">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 font-medium text-gray-500">Name</th>
                        <th class="px-6 py-3 font-medium text-gray-500">Role</th>
                        <th class="px-6 py-3 font-medium text-gray-500">Date</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    <?php foreach ($users as $user): ?>
                        <tr>
                            <td class="px-6 py-3">
                                <?php echo htmlspecialchars($user['name']); ?>
                            </td>
                            <td class="px-6 py-3 capitalize">
                                <?php echo str_replace('_', ' ', $user['role']); ?>
                            </td>
                            <td class="px-6 py-3 text-gray-500">
                                <?php echo date('M d', strtotime($user['created_at'])); ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>