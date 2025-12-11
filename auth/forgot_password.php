<!doctype html>
<html>

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gray-100 flex items-center justify-center h-screen">
    <div class="bg-white p-8 rounded shadow-md w-full max-w-md">
        <h2 class="text-2xl font-bold mb-6 text-center">Forget Password</h2>
        <form action="../public/index.php?action=forgot_password" method="POST" class="space-y-4">
            <div>
                <label class="block mb-1">Enter your email</label>
                <input type="email" name="email" required class="w-full border rounded p-2">
            </div>

            <button type="submit" class="w-full bg-yellow-500 text-white p-2 rounded hover:bg-yellow-700">Send Reset Link</button>
        </form>
    </div>

</body>

</html>