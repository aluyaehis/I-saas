<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: ../public/index.php?action=login");
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gray-100">
    <nav class="bg-white shadow p-4 flex justify-between items-center">
        <h1 class="text-xl font-serif">Invoicing Saas</h1>
        <div class="flex items-center space-x-4">
            <span class="text-gray-600">Hello, <?= htmlspecialchars($_SESSION['user_name']); ?></span>
            <a href="../public/index.php?action=logout" class="text-red-500 hover:text-red-700 font-semibold">Logout</a>
        </div>
    </nav>

    <div class="p-6">
        <h2 class="text-2xl font-semibold mb-4">Dashboard Overview</h2>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <div class="bg-white p-6 shadow rounded-lg">
                <h3 class="text-gray-500">Invoices</h3>
                <p class="text-3xl font-bold">0</p>
            </div>

            <div class="bg-white p-6 shadow rounded-lg">
                <h3 class="text-gray-500">Clients</h3>
                <p class="text-3xl font-bold">0</p>
            </div>

            <div class="bg-white p-6 shadow rounded-lg">
                <h3 class="text-gray-500">Revenue</h3>
                <p class="font-bold text-3xl">$0</p>
            </div>

        </div>

        <div class="mt-6">
            <a href="../public/index.php?action=create_invoice" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">Create New Invoice</a>
        </div>
    </div>

</body>

</html>