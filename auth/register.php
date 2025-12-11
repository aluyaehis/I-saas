<!doctype html>
<html>

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <!-- REPLACE WITH TAILWIND V3 -->
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gray-300 flex items-center justify-center h-screen">
    <div class="bg-white p-8 rounded shadow-md w-full max-w-md">
        <h2 class="text-2xl font-serif mb-6 text-center">Create Account</h2>
        <form action="../public/index.php?action=register_user" method="POST" class="space-y-4">
            <div>
                <label class="block mb-1">Name</label>
                <input type="text" name="name" required class="w-full border p-2 rounded">
            </div>
            <div>
                <label class="block mb-1">Email</label>
                <input type="email" name="email" require class="w-full border p-2 rounded">
            </div>
            <div>
                <label class="block mb-1">Password</label>
                <input type="password" name="password" required class="w-full border p-2 rounded">
            </div>
            <button type="submit" class="w-full bg-blue-500 text-white p-2 rounded hover:bg-blue">Register</button>
        </form>
    </div>
</body>

</html>