<?php
if (isLoggedIn()) {
    redirect('home');
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $email = sanitize($_POST['email']);
    $password = $_POST['password'];

    if (empty($email) || empty($password)) {
        $error = "Please fill in all fields.";
    } else {
        $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ?");
        $stmt->execute([$email]);
        $user = $stmt->fetch();

        if ($user && password_verify($password, $user['password'])) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['name'] = $user['name'];
            $_SESSION['role'] = $user['role'];
            $_SESSION['email'] = $user['email'];

            // Redirect based on role
            switch ($user['role']) {
                case 'admin':
                    redirect('admin/dashboard');
                    break;
                case 'restaurant_owner':
                    redirect('restaurant/dashboard');
                    break;
                case 'customer':
                    redirect('customer/restaurants');
                    break;
                case 'delivery_partner':
                    redirect('delivery/dashboard');
                    break;
                default:
                    redirect('home');
            }
        } else {
            $error = "Invalid email or password.";
        }
    }
}

?>

<div class="max-w-md mx-auto bg-white p-8 border border-gray-200 rounded-lg shadow-sm mt-16">
    <h2 class="text-2xl font-bold text-center mb-6 text-gray-800">Login</h2>

    <?php if ($error): ?>
        <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
            <?php echo $error; ?>
        </div>
    <?php endif; ?>

    <form method="POST" action="">
        <div class="mb-4">
            <label class="block text-gray-700 text-sm font-bold mb-2">Email Address</label>
            <input type="email" name="email"
                class="w-full px-3 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-orange-500"
                required>
        </div>

        <div class="mb-6">
            <label class="block text-gray-700 text-sm font-bold mb-2">Password</label>
            <input type="password" name="password"
                class="w-full px-3 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-orange-500"
                required>
        </div>

        <button type="submit"
            class="w-full bg-orange-500 text-white font-bold py-2 px-4 rounded-lg hover:bg-orange-600 transition duration-300">Login</button>
    </form>

    <p class="text-center mt-4 text-sm text-gray-600">Don't have an account? <a
            href="<?php echo url('auth/register'); ?>" class="text-orange-600 hover:underline">Register here</a></p>
</div>