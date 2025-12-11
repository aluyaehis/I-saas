<!doctype html>
<html>

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gray-100 flex items-center justify-center h-screen">
    <div class="bg-white p-8 rounded shadow-md w-full max-w-md">
        <h2 class="text-2xl font-serif text-center mb-6">Login</h2>
        <form action="../public/index.php?action=login_user" method="POST">
            <div>
                <label class="block mb-1">Email</label>
                <input type="email" name="email" required class="w-full border p-2 rounded">
            </div>
            <div>
                <label class="block mb-1">Password</label>
                <input type="password" name="password" required class="w-full border p-2 rounded">
            </div>
            <button type="submit" class="w-full bg-green-500 text-white p-2 rounded hover:bg-green-700">Login</button>
        </form>

        <p class="mt-4 text-center">
            <a href="../auth/forgot_password.php" class="text-blue-400">Forget Password?</a>
        </p>
    </div>
</body>

</html>