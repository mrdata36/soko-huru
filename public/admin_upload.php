<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="sw">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin - Pakia Bidhaa</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100">
    <div class="min-h-screen flex">
        <!-- Sidebar -->
        <div class="hidden md:flex flex-col w-64 bg-gray-800 text-white">
            <div class="flex items-center justify-center h-16 bg-gray-900 text-xl font-bold">
                Soko Huru Admin
            </div>
            <div class="flex-1 flex flex-col overflow-y-auto">
                <nav class="flex-1 px-2 py-4 space-y-2">
                    <a href="index.php" class="flex items-center px-4 py-2 text-gray-300 hover:bg-gray-700 hover:text-white rounded-md">
                        🏠 Nyumbani
                    </a>
                    <a href="admin_upload.php" class="flex items-center px-4 py-2 bg-gray-900 text-white rounded-md">
                        ➕ Pakia Bidhaa
                    </a>
                    <!-- Add more links if needed -->
                </nav>
            </div>
        </div>

        <!-- Main Content -->
        <div class="flex-1 flex flex-col">
            <header class="bg-white shadow">
                <div class="max-w-7xl mx-auto py-6 px-4 sm:px-6 lg:px-8 flex justify-between items-center">
                    <h1 class="text-3xl font-bold text-gray-900">
                        Pakia Bidhaa Mpya
                    </h1>
                    <a href="index.php" class="text-blue-600 hover:text-blue-800">Rudi kwenye Soko</a>
                </div>
            </header>

            <main class="flex-1 overflow-y-auto p-6">
                <div class="max-w-4xl mx-auto bg-white p-8 rounded-lg shadow-md">
                    <div id="error-message" class="hidden bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4 text-sm"></div>
                    <div id="success-message" class="hidden bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4 text-sm"></div>

                    <form id="create-product-form" class="space-y-6" enctype="multipart/form-data">
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <label class="block text-gray-700 text-sm font-bold mb-2">Jina la Bidhaa</label>
                                <input type="text" name="title" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent" required placeholder="Mfano: iPhone 15 Pro">
                            </div>
                            <div>
                                <label class="block text-gray-700 text-sm font-bold mb-2">Bei (Tsh)</label>
                                <input type="number" name="price" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent" required placeholder="Mfano: 2500000">
                            </div>
                        </div>

                        <div>
                            <label class="block text-gray-700 text-sm font-bold mb-2">Namba ya Simu</label>
                            <input type="tel" name="phone" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent" required placeholder="07XXXXXXXX">
                        </div>

                        <div>
                            <label class="block text-gray-700 text-sm font-bold mb-2">Maelezo ya Bidhaa</label>
                            <textarea name="description" rows="4" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent" placeholder="Elezea sifa za bidhaa yako..."></textarea>
                        </div>

                        <div>
                            <label class="block text-gray-700 text-sm font-bold mb-2">Picha ya Bidhaa</label>
                            <div class="flex items-center justify-center w-full">
                                <label class="flex flex-col w-full h-32 border-4 border-blue-200 border-dashed hover:bg-gray-100 hover:border-gray-300 group">
                                    <div class="flex flex-col items-center justify-center pt-7">
                                        <svg class="w-8 h-8 text-gray-400 group-hover:text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                                        <p class="pt-1 text-sm tracking-wider text-gray-400 group-hover:text-gray-600">Chagua Picha</p>
                                    </div>
                                    <input type="file" name="image" accept="image/*" class="opacity-0" />
                                </label>
                            </div>
                        </div>

                        <div class="flex justify-end">
                            <button type="submit" class="bg-blue-600 text-white font-bold py-3 px-6 rounded-lg hover:bg-blue-700 transition duration-200 shadow-md flex items-center">
                                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12"></path></svg>
                                Pakia Bidhaa
                            </button>
                        </div>
                    </form>
                </div>

                <!-- Product List Section -->
                <div class="container mx-auto mt-12">
                    <h2 class="text-3xl font-bold mb-6 text-gray-800">Bidhaa Zote Sokoni</h2>
                    <div id="product-list" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                        <!-- Skeleton Loaders (Loading State) -->
                        <?php for($i=0; $i<3; $i++): ?>
                        <div class="animate-pulse bg-white rounded-lg shadow-sm border border-gray-100 overflow-hidden">
                            <div class="aspect-square bg-gray-200"></div>
                            <div class="p-3 space-y-3">
                                <div class="h-4 bg-gray-200 rounded w-3/4"></div>
                                <div class="h-4 bg-gray-200 rounded w-1/2"></div>
                                <div class="h-10 bg-gray-200 rounded w-full mt-2"></div>
                            </div>
                        </div>
                        <?php endfor; ?>
                    </div>
                </div>
            </main>
        </div>
    </div>
    <script src="assets/js/app.js"></script>
</body>
</html>