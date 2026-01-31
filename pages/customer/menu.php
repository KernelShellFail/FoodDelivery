<?php


if (!isset($_GET['id'])) {
    redirect('customer/restaurants');
}

$restaurant_id = $_GET['id'];
$stmt = $pdo->prepare("SELECT * FROM restaurants WHERE id = ?");
$stmt->execute([$restaurant_id]);
$restaurant = $stmt->fetch();

if (!$restaurant) {
    redirect('customer/restaurants');
}

// Handle Add to Cart
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['add_to_cart'])) {
    if (!isset($_SESSION['cart'])) {
        $_SESSION['cart'] = [];
    }

    // Check if cart has items from another restaurant
    if (!empty($_SESSION['cart']) && isset($_SESSION['cart_restaurant_id']) && $_SESSION['cart_restaurant_id'] != $restaurant_id) {
        $error = "You can only order from one restaurant at a time. Clear cart?";
        // For simplicity, just error. Proper UX is to ask to clear.
    } else {
        $_SESSION['cart_restaurant_id'] = $restaurant_id;
        $item_id = $_POST['item_id'];
        $price = $_POST['price'];
        $name = $_POST['name'];
        $quantity = 1;

        if (isset($_SESSION['cart'][$item_id])) {
            $_SESSION['cart'][$item_id]['quantity']++;
        } else {
            $_SESSION['cart'][$item_id] = [
                'id' => $item_id,
                'name' => $name,
                'price' => $price,
                'quantity' => $quantity
            ];
        }
        $success = "Added to cart!";
    }
}

$stmt = $pdo->prepare("SELECT * FROM menu_items WHERE restaurant_id = ? AND is_available = 1");
$stmt->execute([$restaurant_id]);
$menu_items = $stmt->fetchAll();
?>

<div class="container mx-auto px-4 py-8">
    <!-- Restaurant Header -->
    <div class="bg-white rounded-lg shadow-sm p-8 mb-8 text-center md:text-left">
        <h1 class="text-3xl font-bold text-gray-900 mb-2">
            <?php echo htmlspecialchars($restaurant['name']); ?>
        </h1>
        <p class="text-gray-600 mb-4">
            <?php echo htmlspecialchars($restaurant['description']); ?>
        </p>
        <p class="text-gray-500 text-sm">📍
            <?php echo htmlspecialchars($restaurant['address']); ?>
        </p>
    </div>

    <!-- Menu -->
    <h2 class="text-2xl font-bold mb-6">Menu</h2>

    <?php if (isset($success)): ?>
        <div class="fixed bottom-4 right-4 bg-green-500 text-white px-6 py-3 rounded-lg shadow-lg animate-bounce z-50">
            <?php echo $success; ?>
            <a href="<?php echo url('customer/cart'); ?>" class="underline ml-2">View Cart</a>
        </div>
    <?php endif; ?>

    <?php if (isset($error)): ?>
        <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-6">
            <?php echo $error; ?>
            <a href="<?php echo url('customer/cart'); ?>&clear=1" class="underline ml-2 font-bold">Clear Cart & Start New
                Order?</a>
        </div>
    <?php endif; ?>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        <?php foreach ($menu_items as $item): ?>
            <form method="POST" action="<?php echo url('customer/menu') . '&id=' . $restaurant['id']; ?>"
                class="bg-white rounded-lg shadow hover:shadow-md transition p-4 flex flex-col justify-between">
                <div>
                    <?php if ($item['image_url']): ?>
                        <img src="<?php echo htmlspecialchars($item['image_url']); ?>"
                            class="w-full h-40 object-cover rounded-md mb-4">
                    <?php endif; ?>
                    <h3 class="font-bold text-lg mb-1">
                        <?php echo htmlspecialchars($item['name']); ?>
                    </h3>
                    <p class="text-gray-600 text-sm mb-3">
                        <?php echo htmlspecialchars($item['description']); ?>
                    </p>
                </div>

                <div class="flex justify-between items-center mt-4">
                    <span class="font-bold text-lg text-orange-600">$
                        <?php echo $item['price']; ?>
                    </span>
                    <input type="hidden" name="item_id" value="<?php echo $item['id']; ?>">
                    <input type="hidden" name="price" value="<?php echo $item['price']; ?>">
                    <input type="hidden" name="name" value="<?php echo htmlspecialchars($item['name']); ?>">
                    <button type="submit" name="add_to_cart"
                        class="bg-orange-100 text-orange-600 px-4 py-2 rounded-full font-semibold hover:bg-orange-200 transition text-sm">
                        + Add
                    </button>
                </div>
            </form>
        <?php endforeach; ?>
    </div>
</div>