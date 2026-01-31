<?php


if (!isRestaurantOwner()) {
    redirect('auth/login');
}

$user_id = $_SESSION['user_id'];
$restaurant = null;
$error = '';
$success = '';

// Check if user has a restaurant
$stmt = $pdo->prepare("SELECT * FROM restaurants WHERE owner_id = ?");
$stmt->execute([$user_id]);
$restaurant = $stmt->fetch();

// Handle Restaurant Creation/Update
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['save_restaurant'])) {
    $name = sanitize($_POST['name']);
    $description = sanitize($_POST['description']);
    $address = sanitize($_POST['address']);
    $image_url = sanitize($_POST['image_url']); // Simple text input for now, upload later if needed

    if (empty($name) || empty($address)) {
        $error = "Name and Address are required.";
    } else {
        if ($restaurant) {
            // Update
            $stmt = $pdo->prepare("UPDATE restaurants SET name=?, description=?, address=?, image_url=? WHERE id=?");
            $stmt->execute([$name, $description, $address, $image_url, $restaurant['id']]);
            $success = "Restaurant details updated.";
        } else {
            // Create
            $stmt = $pdo->prepare("INSERT INTO restaurants (owner_id, name, description, address, image_url) VALUES (?, ?, ?, ?, ?)");
            $stmt->execute([$user_id, $name, $description, $address, $image_url]);
            $success = "Restaurant profile created.";
        }
        // Refresh
        $stmt = $pdo->prepare("SELECT * FROM restaurants WHERE owner_id = ?");
        $stmt->execute([$user_id]);
        $restaurant = $stmt->fetch();
    }
}
?>

<div class="container mx-auto mt-8">
    <h1 class="text-3xl font-bold mb-6 text-gray-800">Restaurant Dashboard</h1>

    <?php if ($success): ?>
        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
            <?php echo $success; ?>
        </div>
    <?php endif; ?>

    <div class="grid grid-cols-1 md:grid-cols-4 gap-6">
        <!-- Sidebar Navigation -->
        <div class="bg-white p-4 rounded-lg shadow h-fit">
            <nav class="flex flex-col space-y-2">
                <a href="<?php echo url('restaurant/dashboard'); ?>"
                    class="p-2 bg-orange-100 text-orange-700 rounded font-medium">Profile</a>
                <?php if ($restaurant): ?>
                    <a href="<?php echo url('restaurant/menu'); ?>"
                        class="p-2 hover:bg-gray-100 text-gray-700 rounded transition">Manage Menu</a>
                    <a href="<?php echo url('restaurant/orders'); ?>"
                        class="p-2 hover:bg-gray-100 text-gray-700 rounded transition">Orders</a>
                <?php endif; ?>
            </nav>
        </div>

        <!-- Main Content -->
        <div class="md:col-span-3 bg-white p-6 rounded-lg shadow">
            <h2 class="text-xl font-bold mb-4">
                <?php echo $restaurant ? 'Edit Profile' : 'Create Restaurant Profile'; ?>
            </h2>

            <form method="POST" action="">
                <div class="mb-4">
                    <label class="block text-gray-700 text-sm font-bold mb-2">Restaurant Name *</label>
                    <input type="text" name="name" value="<?php echo $restaurant['name'] ?? ''; ?>"
                        class="w-full px-3 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-orange-500"
                        required>
                </div>

                <div class="mb-4">
                    <label class="block text-gray-700 text-sm font-bold mb-2">Description</label>
                    <textarea name="description"
                        class="w-full px-3 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-orange-500"><?php echo $restaurant['description'] ?? ''; ?></textarea>
                </div>

                <div class="mb-4">
                    <label class="block text-gray-700 text-sm font-bold mb-2">Address *</label>
                    <textarea name="address"
                        class="w-full px-3 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-orange-500"
                        required><?php echo $restaurant['address'] ?? ''; ?></textarea>
                </div>

                <div class="mb-6">
                    <label class="block text-gray-700 text-sm font-bold mb-2">Image URL (Optional)</label>
                    <input type="text" name="image_url" value="<?php echo $restaurant['image_url'] ?? ''; ?>"
                        placeholder="https://example.com/image.jpg"
                        class="w-full px-3 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-orange-500">
                </div>

                <button type="submit" name="save_restaurant"
                    class="bg-orange-500 text-white font-bold py-2 px-6 rounded-lg hover:bg-orange-600 transition duration-300">
                    <?php echo $restaurant ? 'Update Profile' : 'Create Profile'; ?>
                </button>
            </form>
        </div>
    </div>
</div>