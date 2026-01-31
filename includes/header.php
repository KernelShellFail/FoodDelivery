<?php
// Header partial
// Assumes functions.php and db have been included by the controller
$page = $_GET['page'] ?? 'home';

function navClass($linkPage)
{
    global $page;
    $base = "px-3 py-2 rounded-md text-sm font-medium transition-colors duration-200 ";
    if ($page === $linkPage) {
        return $base . "text-orange-600 bg-orange-50";
    }
    return $base . "text-gray-700 hover:text-orange-600 hover:bg-gray-50";
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Food Delivery System</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="<?php echo asset('assets/css/style.css'); ?>">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <!-- Alpine.js for minimal JS interactions -->
    <script defer src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <style>
        body {
            font-family: 'Inter', sans-serif;
        }
    </style>
</head>

<body class="bg-gray-50 text-gray-800 flex flex-col min-h-screen">

    <nav class="bg-white shadow-sm sticky top-0 z-50" x-data="{ mobileOpen: false }">
        <div class="container mx-auto px-4">
            <div class="flex justify-between h-16">
                <!-- Logo -->
                <div class="flex-shrink-0 flex items-center">
                    <a href="<?php echo url('home'); ?>"
                        class="text-2xl font-bold text-orange-600 flex items-center gap-2">
                        <span>🍔</span> FoodDelivery
                    </a>
                </div>

                <!-- Desktop Menu -->
                <div class="hidden md:flex space-x-4 items-center">
                    <a href="<?php echo url('home'); ?>" class="<?php echo navClass('home'); ?>">Home</a>
                    <a href="<?php echo url('customer/restaurants'); ?>"
                        class="<?php echo navClass('customer/restaurants'); ?>">Restaurants</a>

                    <?php if (isset($_SESSION['user_id'])): ?>
                        <?php if ($_SESSION['role'] === 'customer'): ?>
                            <a href="<?php echo url('customer/cart'); ?>"
                                class="<?php echo navClass('customer/cart'); ?>">Cart</a>
                            <a href="<?php echo url('customer/orders'); ?>"
                                class="<?php echo navClass('customer/orders'); ?>">My Orders</a>
                        <?php elseif ($_SESSION['role'] === 'restaurant_owner'): ?>
                            <a href="<?php echo url('restaurant/dashboard'); ?>"
                                class="<?php echo navClass('restaurant/dashboard'); ?>">Dashboard</a>
                        <?php elseif ($_SESSION['role'] === 'delivery_partner'): ?>
                            <a href="<?php echo url('delivery/dashboard'); ?>"
                                class="<?php echo navClass('delivery/dashboard'); ?>">Dashboard</a>
                        <?php elseif ($_SESSION['role'] === 'admin'): ?>
                            <a href="<?php echo url('admin/dashboard'); ?>"
                                class="<?php echo navClass('admin/dashboard'); ?>">Admin Panel</a>
                        <?php endif; ?>

                        <div class="border-l pl-4 ml-2 border-gray-200 flex items-center gap-3">
                            <span class="text-sm text-gray-500">Hi,
                                <?php echo htmlspecialchars($_SESSION['name']); ?></span>
                            <a href="<?php echo url('logout'); ?>"
                                class="bg-red-50 text-red-600 hover:bg-red-100 px-3 py-1.5 rounded-md text-sm font-medium transition">
                                Logout
                            </a>
                        </div>
                    <?php else: ?>
                        <div class="border-l pl-4 ml-2 border-gray-200 flex items-center gap-3">
                            <a href="<?php echo url('auth/login'); ?>"
                                class="text-gray-600 hover:text-orange-600 font-medium px-3 py-2 text-sm">Login</a>
                            <a href="<?php echo url('auth/register'); ?>"
                                class="bg-orange-500 text-white px-4 py-2 rounded-lg text-sm font-medium hover:bg-orange-600 transition shadow-sm hover:shadow">
                                Sign Up
                            </a>
                        </div>
                    <?php endif; ?>
                </div>

                <!-- Mobile menu button -->
                <div class="flex items-center md:hidden">
                    <button @click="mobileOpen = !mobileOpen" type="button"
                        class="text-gray-500 hover:text-gray-600 focus:outline-none focus:text-gray-600"
                        aria-label="Toggle menu">
                        <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M4 6h16M4 12h16M4 18h16" />
                        </svg>
                    </button>
                </div>
            </div>
        </div>

        <!-- Mobile Menu -->
        <div class="md:hidden border-t border-gray-100" x-show="mobileOpen" x-transition>
            <div class="px-2 pt-2 pb-3 space-y-1 sm:px-3 bg-white">
                <a href="<?php echo url('home'); ?>"
                    class="block px-3 py-2 rounded-md text-base font-medium text-gray-700 hover:text-orange-600 hover:bg-gray-50">Home</a>
                <a href="<?php echo url('customer/restaurants'); ?>"
                    class="block px-3 py-2 rounded-md text-base font-medium text-gray-700 hover:text-orange-600 hover:bg-gray-50">Restaurants</a>

                <?php if (isset($_SESSION['user_id'])): ?>
                    <!-- Add role based links here for mobile similarity -->
                    <a href="<?php echo url('logout'); ?>"
                        class="block w-full text-left px-3 py-2 rounded-md text-base font-medium text-red-600 hover:bg-red-50">Logout</a>
                <?php else: ?>
                    <a href="<?php echo url('auth/login'); ?>"
                        class="block px-3 py-2 rounded-md text-base font-medium text-gray-700 hover:text-orange-600 hover:bg-gray-50">Login</a>
                    <a href="<?php echo url('auth/register'); ?>"
                        class="block px-3 py-2 rounded-md text-base font-medium text-orange-600 hover:bg-orange-50">Sign
                        Up</a>
                <?php endif; ?>
            </div>
        </div>
    </nav>

    <main class="flex-grow container mx-auto px-4 py-6">