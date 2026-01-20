<!DOCTYPE html>
<html>
<head>
    <title>Admin Login</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 flex items-center justify-center min-h-screen">
<form method="POST" action="{{ route('admin.login.submit') }}" class="bg-white p-6 rounded shadow w-full max-w-sm">
    @csrf
    <h2 class="text-xl font-bold mb-4 text-center">Admin Login</h2>
    <input name="login" placeholder="Email or Mobile" class="w-full border p-2 mb-3 rounded" required>
    <input type="password" name="password" placeholder="Password" class="w-full border p-2 mb-4 rounded" required>
    <button class="bg-indigo-600 text-white w-full py-2 rounded">Login</button>
</form>
</body>
</html>
