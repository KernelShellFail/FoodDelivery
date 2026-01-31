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
    redirect('restaurant/dashboard'); // Must create profile first
}

$restaurant_id = $restaurant['id'];
$error = '';
$success = '';

// Handle Delete
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    $stmt = $pdo->prepare("DELETE FROM menu_items WHERE id = ? AND restaurant_id = ?");
    $stmt->execute([$id, $restaurant_id]);
    $success = "Item deleted successfully.";
}

// Handle Add/Edit
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = sanitize($_POST['name']);
    $description = sanitize($_POST['description']);
    $price = $_POST['price'];
    $image_url = sanitize($_POST['image_url']);
    $item_id = $_POST['item_id'] ?? null;

    if (empty($name) || empty($price)) {
        $error = "Name and Price are required.";
    } else {
        if ($item_id) {
            // Edit
            $stmt = $pdo->prepare("UPDATE menu_items SET name=?, description=?, price=?, image_url=? WHERE id=? AND restaurant_id=?");
            $stmt->execute([$name, $description, $price, $image_url, $item_id, $restaurant_id]);
            $success = "Item updated successfully.";
        } else {
            // Add
            $stmt = $pdo->prepare("INSERT INTO menu_items (restaurant_id, name, description, price, image_url) VALUES (?, ?, ?, ?, ?)");
            $stmt->execute([$restaurant_id, $name, $description, $price, $image_url]);
            $success = "Item added successfully.";
        }
    }
}

// Fetch Items
$stmt = $pdo->prepare("SELECT * FROM menu_items WHERE restaurant_id = ? ORDER BY created_at DESC");
$stmt->execute([$restaurant_id]);
$menu_items = $stmt->fetchAll();
?>

<div class="container mx-auto mt-8">
    <h1 class="text-3xl font-bold mb-6 text-gray-800">Manage Menu</h1>

    <?php if ($success): ?>
        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
            <?php echo $success; ?>
        </div>
    <?php endif; ?>
    <?php if ($error): ?>
        <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
            <?php echo $error; ?>
        </div>
    <?php endif; ?>

    <div class="grid grid-cols-1 md:grid-cols-4 gap-6">
        <!-- Sidebar Navigation -->
        <div class="bg-white p-4 rounded-lg shadow h-fit">
            <nav class="flex flex-col space-y-2">
                <a href="<?php echo url('restaurant/dashboard'); ?>"
                    class="p-2 hover:bg-gray-100 text-gray-700 rounded transition">Profile</a>
                <a href="<?php echo url('restaurant/menu'); ?>"
                    class="p-2 bg-orange-100 text-orange-700 rounded font-medium">Manage Menu</a>
                <a href="<?php echo url('restaurant/orders'); ?>"
                    class="p-2 hover:bg-gray-100 text-gray-700 rounded transition">Orders</a>
            </nav>
        </div>

        <!-- Main Content -->
        <div class="md:col-span-3">
            <!-- Add Item Form -->
            <div class="bg-white p-6 rounded-lg shadow mb-6">
                <h2 class="text-xl font-bold mb-4">Add New Item</h2>
                <form method="POST" action="">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div class="mb-4">
                            <label class="block text-gray-700 text-sm font-bold mb-2">Item Name *</label>
                            <input type="text" name="name"
                                class="w-full px-3 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-orange-500"
                                required>
                        </div>
                        <div class="mb-4">
                            <label class="block text-gray-700 text-sm font-bold mb-2">Price *</label>
                            <input type="number" step="0.01" name="price"
                                class="w-full px-3 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-orange-500"
                                required>
                        </div>
                    </div>

                    <div class="mb-4">
                        <label class="block text-gray-700 text-sm font-bold mb-2">Description</label>
                        <textarea name="description"
                            class="w-full px-3 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-orange-500"></textarea>
                    </div>

                    <div class="mb-4">
                        <label class="block text-gray-700 text-sm font-bold mb-2">Image URL</label>
                        <input type="text" name="image_url"
                            class="w-full px-3 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-orange-500">
                    </div>

                    <button type="submit"
                        class="bg-orange-500 text-white font-bold py-2 px-6 rounded-lg hover:bg-orange-600 transition duration-300">Add
                        Item</button>
                </form>
            </div>

            <!-- List Items -->
            <div class="bg-white p-6 rounded-lg shadow">
                <h2 class="text-xl font-bold mb-4">Current Menu</h2>
                <div class="overflow-x-auto">
                    <table class="min-w-full leading-normal">
                        <thead>
                            <tr>
                                <th
                                    class="px-5 py-3 border-b-2 border-gray-200 bg-gray-100 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">
                                    Item</th>
                                <th
                                    class="px-5 py-3 border-b-2 border-gray-200 bg-gray-100 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">
                                    Price</th>
                                <th
                                    class="px-5 py-3 border-b-2 border-gray-200 bg-gray-100 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">
                                    Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($menu_items as $item): ?>
                                <tr>
                                    <td class="px-5 py-5 border-b border-gray-200 bg-white text-sm">
                                        <div class="flex items-center">
                                            <?php if ($item['image_url']): ?>
                                                <div class="flex-shrink-0 w-10 h-10">
                                                    <img class="w-full h-full rounded-full object-cover"
                                                        src="<?php echo $item['image_url']; ?>" alt="" />
                                                </div>
                                            <?php endif; ?>
                                            <div class="ml-3">
                                                <p class="text-gray-900 whitespace-no-wrap font-semibold">
                                                    <?php echo $item['name']; ?>
                                                </p>
                                                <p class="text-gray-600 text-xs">
                                                    <?php echo substr($item['description'], 0, 50); ?>...
                                                </p>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="px-5 py-5 border-b border-gray-200 bg-white text-sm">
                                        <p class="text-gray-900 whitespace-no-wrap">$
                                            <?php echo $item['price']; ?>
                                        </p>
                                    </td>
                                    <td class="px-5 py-5 border-b border-gray-200 bg-white text-sm">
                                        <a href="?delete=<?php echo $item['id']; ?>" class="text-red-600 hover:text-red-900"
                                            onclick="return confirm('Are you sure?')">Delete</a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>