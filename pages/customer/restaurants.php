<?php


// Allow guests to browse? Yes.

$stmt = $pdo->query("SELECT * FROM restaurants ORDER BY created_at DESC");
$restaurants = $stmt->fetchAll();
?>

<div class="container mx-auto px-4 py-8">
    <h1 class="text-3xl font-bold mb-8 text-center text-gray-800">Find Restaurants Near You</h1>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
        <?php foreach ($restaurants as $rest): ?>
            <div class="bg-white rounded-lg shadow-md overflow-hidden hover:shadow-lg transition duration-300">
                <?php if ($rest['image_url']): ?>
                    <img src="<?php echo htmlspecialchars($rest['image_url']); ?>"
                        alt="<?php echo htmlspecialchars($rest['name']); ?>" class="w-full h-48 object-cover">
                <?php else: ?>
                    <div class="w-full h-48 bg-gray-200 flex items-center justify-center text-gray-500">
                        No Image
                    </div>
                <?php endif; ?>

                <div class="p-6">
                    <h2 class="text-xl font-bold mb-2 text-gray-800">
                        <?php echo htmlspecialchars($rest['name']); ?>
                    </h2>
                    <p class="text-gray-600 mb-4 text-sm line-clamp-2">
                        <?php echo htmlspecialchars($rest['description']); ?>
                    </p>
                    <div class="flex justify-between items-center text-sm text-gray-500 mb-4">
                        <span>📍
                            <?php echo htmlspecialchars(substr($rest['address'], 0, 25)); ?>...
                        </span>
                    </div>
                    <a href="<?php echo url('customer/menu') . '&id=' . $rest['id']; ?>"
                        class="block text-center w-full bg-orange-500 text-white font-semibold py-2 px-4 rounded hover:bg-orange-600 transition">View
                        Menu</a>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
</div>