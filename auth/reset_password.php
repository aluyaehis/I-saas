<!doctype html>
<html>

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gray-100 flex items-center justify-center h-screen">

    <div class="bg-white p-8 rounded shadow-md w-full max-w-md">
        <h2 class="text-2xl font-bold mb-6 text-center">Reset Password</h2>

        <form action="../public/index.php?action=reset_password" method="POST" class="space-y-4">

            <input type="hidden" name="token" value="<?php echo $_GET['token'] ?? ''; ?>">

            <div>
                <label class="block mb-1">New Password</label>
                <input type="password" name="password" required class="w-full border p-2 rounded">
            </div>

            <div>
                <label class="block mb-1">Confirm Password</label>
                <input type="password" name="password_confirm" required class="w-full border p-2 rounded">
            </div>

            <button type="submit" class="w-full bg-red-500 text-white p-2 rounded hover:bg-red-600">Reset Password</button>

        </form>
    </div>

</body>

</html>