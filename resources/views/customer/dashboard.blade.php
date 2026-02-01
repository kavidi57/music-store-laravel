<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Music Store</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100">
    <nav class="bg-white shadow">
        <div class="max-w-7xl mx-auto px-4 py-6 flex justify-between items-center">
            <h1 class="text-2xl font-bold">Music Store</h1>
            <div>
                <span class="mr-4">Welcome, User!</span>
                <form action="{{ route('logout') }}" method="POST" class="inline">
                    @csrf
                    <button type="submit" class="text-blue-500 hover:text-blue-700">Logout</button>
                </form>
            </div>
        </div>
    </nav>
    <div class="max-w-7xl mx-auto px-4 py-6">
        <p>Browse Albums here...</p>
    </div>
</body>
</html>
