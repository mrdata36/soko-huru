<?php
session_start();
$is_logged_in = isset($_SESSION['user_id']);
?>
<!DOCTYPE html>
<html lang="sw">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Soko Huru</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-50">
    <nav class="bg-blue-600 text-white p-4 shadow-lg">
        <div class="container mx-auto flex justify-between items-center">
            <h1 class="text-2xl font-bold">Soko Huru</h1>
            <div>
                <?php if($is_logged_in): ?>
                    <a href="admin_upload.php" class="bg-green-500 text-white px-4 py-2 rounded hover:bg-green-600 mr-2 transition">
                        + Uza Bidhaa
                    </a>
                    <button id="logout-btn" class="px-4 hover:text-gray-200">Logout</button>
                <?php else: ?>
                    <button id="nav-login-btn" class="px-4 hover:text-gray-200 focus:outline-none">Login</button>
                    <button id="nav-register-btn" class="bg-white text-blue-600 px-4 py-2 rounded hover:bg-gray-100 transition shadow-sm">Register</button>
                <?php endif; ?>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <div class="relative bg-white overflow-hidden">
        <div class="max-w-7xl mx-auto">
            <div class="relative z-10 pb-8 bg-white sm:pb-16 md:pb-20 lg:max-w-2xl lg:w-full lg:pb-28 xl:pb-32">
                <svg class="hidden lg:block absolute right-0 inset-y-0 h-full w-48 text-white transform translate-x-1/2" fill="currentColor" viewBox="0 0 100 100" preserveAspectRatio="none" aria-hidden="true">
                    <polygon points="50,0 100,0 50,100 0,100" />
                </svg>
                <main class="mt-10 mx-auto max-w-7xl px-4 sm:mt-12 sm:px-6 md:mt-16 lg:mt-20 lg:px-8 xl:mt-28">
                    <div class="sm:text-center lg:text-left">
                        <h1 class="text-4xl tracking-tight font-extrabold text-gray-900 sm:text-5xl md:text-6xl">
                            <span class="block xl:inline">Soko Huru</span>
                            <span class="block text-blue-600 text-3xl sm:text-4xl mt-2">Biashara yako, Soko lako.</span>
                        </h1>
                        <p class="mt-3 text-base text-gray-500 sm:mt-5 sm:text-lg sm:max-w-xl sm:mx-auto md:mt-5 md:text-xl lg:mx-0">
                            Jukwaa la kisasa la kuuza na kununua bidhaa mtandaoni. Ungana na wauzaji na wanunuzi kwa urahisi na haraka.
                        </p>
                        <div class="mt-5 sm:mt-8 sm:flex sm:justify-center lg:justify-start">
                            <div class="rounded-md shadow">
                                <a href="#bidhaa" class="w-full flex items-center justify-center px-8 py-3 border border-transparent text-base font-medium rounded-md text-white bg-blue-600 hover:bg-blue-700 md:py-4 md:text-lg md:px-10">
                                    Anza Kununua
                                </a>
                            </div>
                            <div class="mt-3 sm:mt-0 sm:ml-3">
                                <?php if($is_logged_in): ?>
                                    <a href="admin_upload.php" class="w-full flex items-center justify-center px-8 py-3 border border-transparent text-base font-medium rounded-md text-blue-700 bg-blue-100 hover:bg-blue-200 md:py-4 md:text-lg md:px-10">
                                        Uza Bidhaa
                                    </a>
                                <?php else: ?>
                                    <button id="hero-register-btn" onclick="document.getElementById('nav-register-btn').click()" class="w-full flex items-center justify-center px-8 py-3 border border-transparent text-base font-medium rounded-md text-blue-700 bg-blue-100 hover:bg-blue-200 md:py-4 md:text-lg md:px-10">
                                        Jisajili Sasa
                                    </button>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                </main>
            </div>
        </div>
        <div class="lg:absolute lg:inset-y-0 lg:right-0 lg:w-1/2">
            <img class="h-56 w-full object-cover sm:h-72 md:h-96 lg:w-full lg:h-full" src="https://images.unsplash.com/photo-1556740758-90de374c12ad?ixlib=rb-1.2.1&auto=format&fit=crop&w=1350&q=80" alt="Shopping">
        </div>
    </div>

    <!-- Guide Section -->
    <div class="py-12 bg-gray-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="lg:text-center">
                <h2 class="text-base text-blue-600 font-semibold tracking-wide uppercase">Mwongozo</h2>
                <p class="mt-2 text-3xl leading-8 font-extrabold tracking-tight text-gray-900 sm:text-4xl">
                    Jinsi Mfumo Unavyofanya Kazi
                </p>
                <p class="mt-4 max-w-2xl text-xl text-gray-500 lg:mx-auto">
                    Hatua tatu rahisi za kuanza kutumia Soko Huru.
                </p>
            </div>

            <div class="mt-10">
                <dl class="space-y-10 md:space-y-0 md:grid md:grid-cols-3 md:gap-x-8 md:gap-y-10">
                    <div class="relative group">
                        <dt>
                            <div class="absolute flex items-center justify-center h-12 w-12 rounded-md bg-blue-500 text-white group-hover:scale-110 transition-transform duration-300">
                                <svg class="h-6 w-6" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z" />
                                </svg>
                            </div>
                            <p class="ml-16 text-lg leading-6 font-medium text-gray-900">1. Fungua Akaunti</p>
                        </dt>
                        <dd class="mt-2 ml-16 text-base text-gray-500">
                            Jisajili bure ili uweze kuwasiliana na wauzaji au kuweka bidhaa zako sokoni.
                        </dd>
                    </div>

                    <div class="relative group">
                        <dt>
                            <div class="absolute flex items-center justify-center h-12 w-12 rounded-md bg-blue-500 text-white group-hover:scale-110 transition-transform duration-300">
                                <svg class="h-6 w-6" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12" />
                                </svg>
                            </div>
                            <p class="ml-16 text-lg leading-6 font-medium text-gray-900">2. Weka Bidhaa</p>
                        </dt>
                        <dd class="mt-2 ml-16 text-base text-gray-500">
                            Piga picha bidhaa yako, weka maelezo na bei, kisha pakia ili ionekane kwa wote.
                        </dd>
                    </div>

                    <div class="relative group">
                        <dt>
                            <div class="absolute flex items-center justify-center h-12 w-12 rounded-md bg-blue-500 text-white group-hover:scale-110 transition-transform duration-300">
                                <svg class="h-6 w-6" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8h2a2 2 0 012 2v6a2 2 0 01-2 2h-2v4l-4-4H9a1.994 1.994 0 01-1.414-.586m0 0L11 14h4a2 2 0 002-2V6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2v4l.586-.586z" />
                                </svg>
                            </div>
                            <p class="ml-16 text-lg leading-6 font-medium text-gray-900">3. Wasiliana na Uze</p>
                        </dt>
                        <dd class="mt-2 ml-16 text-base text-gray-500">
                            Chat na wateja au piga simu moja kwa moja ili kukamilisha biashara.
                        </dd>
                    </div>
                </dl>
            </div>
        </div>
    </div>

    <div class="container mx-auto mt-8 p-4">
        <div class="flex justify-between items-end mb-6">
            <h2 id="bidhaa" class="text-3xl font-bold text-gray-800">Bidhaa Mpya</h2>
            <div class="hidden md:block text-gray-500 text-sm">Gundua bidhaa bora kutoka kwa wauzaji wanaoaminika.</div>
        </div>
        
        <div id="product-list" class="grid grid-cols-1 md:grid-cols-3 gap-6">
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

    <!-- Floating Chat Button -->
    <button id="floating-chat-btn" class="fixed bottom-6 right-6 bg-blue-600 text-white p-4 rounded-full shadow-xl hover:bg-blue-700 transition transform hover:scale-110 z-40 flex items-center justify-center group">
        <!-- Chat Icon SVG -->
        <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z" />
        </svg>
        <span class="absolute right-full mr-3 bg-gray-800 text-white text-xs px-2 py-1 rounded opacity-0 group-hover:opacity-100 transition whitespace-nowrap">Chat Nasi</span>
    </button>

    <!-- OVERLAYS & MODALS -->
    
    <!-- Backdrop Overlay (Shared) -->
    <div id="modal-backdrop" class="fixed inset-0 bg-black bg-opacity-50 backdrop-blur-sm z-50 hidden transition-opacity duration-300"></div>

    <!-- Login Modal -->
    <div id="login-modal" class="fixed inset-0 z-50 flex items-center justify-center hidden pointer-events-none">
        <div class="bg-white rounded-xl shadow-2xl w-full max-w-md mx-4 p-8 transform scale-95 opacity-0 transition-all duration-300 pointer-events-auto relative" id="login-modal-content">
            <button class="close-modal absolute top-4 right-4 text-gray-400 hover:text-gray-600">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
            </button>
            <h2 class="text-2xl font-bold text-center text-gray-800 mb-6">Karibu Tena</h2>
            <div id="login-error" class="hidden bg-red-100 text-red-700 px-4 py-2 rounded mb-4 text-sm"></div>
            <form id="modal-login-form" class="space-y-4">
                <div>
                    <label class="block text-gray-700 text-sm font-bold mb-2">Barua Pepe</label>
                    <input type="email" name="email" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent outline-none transition" required placeholder="mfano@email.com">
                </div>
                <div>
                    <label class="block text-gray-700 text-sm font-bold mb-2">Nenosiri</label>
                    <input type="password" name="password" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent outline-none transition" required placeholder="••••••••">
                </div>
                <button type="submit" class="w-full bg-blue-600 text-white font-bold py-3 rounded-lg hover:bg-blue-700 transition shadow-md">Ingia</button>
            </form>
            <p class="mt-6 text-center text-gray-600 text-sm">
                Huna akaunti? <button id="switch-to-register" class="text-blue-600 hover:underline font-medium">Jisajili hapa</button>
            </p>
        </div>
    </div>

    <!-- Register Modal -->
    <div id="register-modal" class="fixed inset-0 z-50 flex items-center justify-center hidden pointer-events-none">
        <div class="bg-white rounded-xl shadow-2xl w-full max-w-md mx-4 p-8 transform scale-95 opacity-0 transition-all duration-300 pointer-events-auto relative" id="register-modal-content">
            <button class="close-modal absolute top-4 right-4 text-gray-400 hover:text-gray-600">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
            </button>
            <h2 class="text-2xl font-bold text-center text-gray-800 mb-6">Fungua Akaunti</h2>
            <div id="register-error" class="hidden bg-red-100 text-red-700 px-4 py-2 rounded mb-4 text-sm"></div>
            <form id="modal-register-form" class="space-y-4">
                <div>
                    <label class="block text-gray-700 text-sm font-bold mb-2">Jina la Mtumiaji</label>
                    <input type="text" name="username" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent outline-none transition" required placeholder="Jina lako">
                </div>
                <div>
                    <label class="block text-gray-700 text-sm font-bold mb-2">Barua Pepe</label>
                    <input type="email" name="email" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent outline-none transition" required placeholder="mfano@email.com">
                </div>
                <div>
                    <label class="block text-gray-700 text-sm font-bold mb-2">Nenosiri</label>
                    <input type="password" name="password" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent outline-none transition" required placeholder="••••••••">
                </div>
                <button type="submit" class="w-full bg-green-600 text-white font-bold py-3 rounded-lg hover:bg-green-700 transition shadow-md">Jisajili</button>
            </form>
            <p class="mt-6 text-center text-gray-600 text-sm">
                Una akaunti? <button id="switch-to-login" class="text-blue-600 hover:underline font-medium">Ingia hapa</button>
            </p>
        </div>
    </div>

    <!-- Chat Panel (Floating Overlay) -->
    <div id="chat-panel" class="fixed bottom-24 right-6 w-80 md:w-96 bg-white rounded-2xl shadow-2xl z-50 hidden flex-col border border-gray-200 overflow-hidden transition-all duration-300 transform origin-bottom-right scale-90 opacity-0">
        <!-- Header -->
        <div class="bg-blue-600 p-4 flex justify-between items-center text-white">
            <div class="flex items-center space-x-2">
                <div class="w-2 h-2 bg-green-400 rounded-full animate-pulse"></div>
                <h3 class="font-bold">Mawasiliano</h3>
            </div>
            <button id="close-chat" class="hover:bg-blue-700 p-1 rounded">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
            </button>
        </div>
        
        <!-- Messages Area -->
        <div id="chat-messages" class="flex-1 p-4 bg-gray-50 overflow-y-auto h-64 space-y-3">
            <div class="text-center text-gray-400 text-sm my-4">Anza kuchat na muuzaji hapa.</div>
            <!-- Messages will appear here -->
        </div>

        <!-- Input Area -->
        <div class="p-3 bg-white border-t border-gray-100">
            <form id="chat-form" class="flex space-x-2">
                <input type="text" placeholder="Andika ujumbe..." class="flex-1 border border-gray-300 rounded-full px-4 py-2 focus:outline-none focus:border-blue-500 text-sm">
                <button type="submit" class="bg-blue-600 text-white p-2 rounded-full hover:bg-blue-700 transition">
                    <svg class="w-5 h-5 transform rotate-90" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"></path></svg>
                </button>
            </form>
        </div>
    </div>

    <script src="assets/js/app.js"></script>
</body>
</html>
