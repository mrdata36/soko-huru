document.addEventListener('DOMContentLoaded', () => {
    const productList = document.getElementById('product-list');
    const createProductForm = document.getElementById('create-product-form');
    const logoutBtn = document.getElementById('logout-btn');

    // Modal Elements
    const navLoginBtn = document.getElementById('nav-login-btn');
    const navRegisterBtn = document.getElementById('nav-register-btn');
    const modalBackdrop = document.getElementById('modal-backdrop');
    const loginModal = document.getElementById('login-modal');
    const registerModal = document.getElementById('register-modal');
    const closeButtons = document.querySelectorAll('.close-modal');
    const switchToRegister = document.getElementById('switch-to-register');
    const switchToLogin = document.getElementById('switch-to-login');
    
    // Chat Elements
    const floatingChatBtn = document.getElementById('floating-chat-btn');
    const chatPanel = document.getElementById('chat-panel');
    const closeChatBtn = document.getElementById('close-chat');
    const chatForm = document.getElementById('chat-form');

    // Modal Forms
    const modalLoginForm = document.getElementById('modal-login-form');
    const modalRegisterForm = document.getElementById('modal-register-form');

    if(productList) {
        fetchProducts();
    }

    // --- MODAL LOGIC ---
    function openModal(modal) {
        modalBackdrop.classList.remove('hidden');
        modal.classList.remove('hidden');
        // Animation classes
        setTimeout(() => {
            modalBackdrop.classList.remove('opacity-0');
            const content = modal.querySelector('div[id$="-content"]');
            content.classList.remove('scale-95', 'opacity-0');
            content.classList.add('scale-100', 'opacity-100');
        }, 10);
    }

    function closeModal(modal) {
        const content = modal.querySelector('div[id$="-content"]');
        content.classList.remove('scale-100', 'opacity-100');
        content.classList.add('scale-95', 'opacity-0');
        modalBackdrop.classList.add('opacity-0');
        
        setTimeout(() => {
            modal.classList.add('hidden');
            modalBackdrop.classList.add('hidden');
        }, 300);
    }

    if(navLoginBtn) navLoginBtn.addEventListener('click', () => openModal(loginModal));
    if(navRegisterBtn) navRegisterBtn.addEventListener('click', () => openModal(registerModal));
    
    closeButtons.forEach(btn => {
        btn.addEventListener('click', (e) => {
            const modal = e.target.closest('.fixed.inset-0.z-50'); // Find parent modal
            closeModal(modal);
        });
    });

    modalBackdrop.addEventListener('click', () => {
        if(!loginModal.classList.contains('hidden')) closeModal(loginModal);
        if(!registerModal.classList.contains('hidden')) closeModal(registerModal);
    });

    if(switchToRegister) {
        switchToRegister.addEventListener('click', () => {
            closeModal(loginModal);
            setTimeout(() => openModal(registerModal), 300);
        });
    }

    if(switchToLogin) {
        switchToLogin.addEventListener('click', () => {
            closeModal(registerModal);
            setTimeout(() => openModal(loginModal), 300);
        });
    }

    // --- CHAT LOGIC ---
    function toggleChat() {
        if(chatPanel.classList.contains('hidden')) {
            chatPanel.classList.remove('hidden');
            setTimeout(() => {
                chatPanel.classList.remove('scale-90', 'opacity-0');
                chatPanel.classList.add('scale-100', 'opacity-100');
            }, 10);
        } else {
            chatPanel.classList.remove('scale-100', 'opacity-100');
            chatPanel.classList.add('scale-90', 'opacity-0');
            setTimeout(() => chatPanel.classList.add('hidden'), 300);
        }
    }

    if(floatingChatBtn) floatingChatBtn.addEventListener('click', toggleChat);
    if(closeChatBtn) closeChatBtn.addEventListener('click', toggleChat);
    
    if(chatForm) {
        chatForm.addEventListener('submit', (e) => {
            e.preventDefault();
            const input = chatForm.querySelector('input');
            if(input.value.trim()) {
                const msgs = document.getElementById('chat-messages');
                msgs.innerHTML += `<div class="flex justify-end"><div class="bg-blue-600 text-white px-4 py-2 rounded-lg rounded-br-none text-sm max-w-[80%]">${input.value}</div></div>`;
                input.value = '';
                msgs.scrollTop = msgs.scrollHeight;
            }
        });
    }

    // --- FORM HANDLERS ---
    if(modalLoginForm) modalLoginForm.addEventListener('submit', handleLogin);
    if(modalRegisterForm) modalRegisterForm.addEventListener('submit', handleRegister);

    if(createProductForm) {
        createProductForm.addEventListener('submit', handleCreateProduct);
    }

    if(logoutBtn) {
        logoutBtn.addEventListener('click', handleLogout);
    }
});

async function fetchProducts() {
    try {
        const response = await fetch('../backend/api/products.php');
        const products = await response.json();
        const productList = document.getElementById('product-list');

        if (products.length === 0) {
            productList.innerHTML = `
                <div class="col-span-1 md:col-span-3 flex flex-col items-center justify-center py-16 px-4 text-center bg-white rounded-xl border-2 border-dashed border-gray-200 hover:border-blue-300 transition-colors duration-300">
                    <div class="bg-blue-50 p-5 rounded-full mb-4">
                        <svg class="w-12 h-12 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path>
                        </svg>
                    </div>
                    <h3 class="text-xl font-bold text-gray-800 mb-2">Hakuna Bidhaa Bado</h3>
                    <p class="text-gray-500 max-w-sm mb-6">Soko liko wazi! Kuwa wa kwanza kuweka bidhaa na uanze kupata wateja.</p>
                    <a href="admin_upload.php" class="inline-flex items-center px-6 py-3 border border-transparent text-base font-medium rounded-full shadow-sm text-white bg-blue-600 hover:bg-blue-700 transition transform hover:scale-105">
                        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path></svg>
                        Weka Bidhaa Mpya
                    </a>
                </div>
            `;
            return;
        }

        let htmlContent = '';
        products.forEach(product => {
            // Format price (e.g., 25000 -> 25,000)
            const formattedPrice = new Intl.NumberFormat('sw-TZ').format(product.price);
            
            htmlContent += `
                <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden hover:shadow-xl hover:scale-[1.02] transition duration-300 group">
                    <div class="aspect-square bg-gray-200 relative overflow-hidden">
                        <img src="${product.image_url || 'assets/img/placeholder.png'}" class="w-full h-full object-cover" loading="lazy" alt="${product.title}">
                        <!-- Overlay Buttons on Hover (Desktop) -->
                        <div class="absolute inset-0 bg-black bg-opacity-20 opacity-0 group-hover:opacity-100 transition flex items-center justify-center space-x-3">
                            <button onclick="openProductChat('${product.title}')" class="bg-white text-blue-600 p-2 rounded-full shadow-lg hover:bg-blue-50 transition transform hover:scale-110">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z" /></svg>
                            </button>
                        </div>
                    </div>
                    <div class="p-3">
                        <h3 class="font-medium text-gray-900 line-clamp-1">${product.title}</h3>
                        <p class="text-blue-600 font-bold mt-1">Tsh ${formattedPrice}</p>
                        
                        <div class="flex space-x-2 mt-3">
                            <a href="tel:${product.phone_number}" 
                               class="flex-1 bg-green-500 text-white text-center py-2 rounded-lg font-medium hover:bg-green-600 transition flex items-center justify-center space-x-1">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z" /></svg>
                                <span>Piga</span>
                            </a>
                            <button onclick="openProductChat('${product.title}')" class="flex-1 bg-blue-50 text-blue-600 border border-blue-200 text-center py-2 rounded-lg font-medium hover:bg-blue-100 transition">
                                Chat
                            </button>
                        </div>
                    </div>
                </div>
            `;
        });
        productList.innerHTML = htmlContent;
    } catch (error) {
        console.error('Error fetching products:', error);
    }
}

// Helper to open chat from product card
window.openProductChat = function(productTitle) {
    const chatPanel = document.getElementById('chat-panel');
    const msgs = document.getElementById('chat-messages');
    
    // Open chat
    chatPanel.classList.remove('hidden');
    setTimeout(() => {
        chatPanel.classList.remove('scale-90', 'opacity-0');
        chatPanel.classList.add('scale-100', 'opacity-100');
    }, 10);

    // Pre-fill message
    msgs.innerHTML = `<div class="flex justify-end"><div class="bg-blue-600 text-white px-4 py-2 rounded-lg rounded-br-none text-sm max-w-[80%]">Habari, nimeona ${productTitle}, bado ipo?</div></div>`;
}

async function handleLogin(e) {
    e.preventDefault();
    const formData = new FormData(e.target);
    const data = Object.fromEntries(formData.entries());
    const errorDiv = document.getElementById('login-error');
    const btn = e.target.querySelector('button');

    // Reset messages
    errorDiv.classList.add('hidden');
    const originalBtnText = btn.innerText;
    btn.innerText = 'Inahakiki...';
    btn.disabled = true;

    try {
        const response = await fetch('../backend/api/auth.php?action=login', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify(data)
        });
        const result = await response.json();

        if (result.user_id) {
            // Kama tupo kwenye login page, nenda index. Vinginevyo refresh (kwa modal)
            if (window.location.pathname.indexOf('login.php') !== -1) {
                window.location.href = 'index.php';
            } else {
                window.location.reload();
            }
        } else {
            errorDiv.textContent = result.message || result.error || 'Imeshindikana kuingia.';
            errorDiv.classList.remove('hidden');
            btn.innerText = originalBtnText;
            btn.disabled = false;
        }
    } catch (error) {
        console.error('Login error:', error);
        errorDiv.textContent = 'Tatizo la mtandao limetokea.';
        errorDiv.classList.remove('hidden');
        btn.innerText = originalBtnText;
        btn.disabled = false;
    }
}

async function handleCreateProduct(e) {
    e.preventDefault();
    const formData = new FormData(e.target);
    const errorDiv = document.getElementById('error-message');
    const successDiv = document.getElementById('success-message');
    const submitBtn = e.target.querySelector('button[type="submit"]');

    errorDiv.classList.add('hidden');
    successDiv.classList.add('hidden');
    submitBtn.disabled = true;
    submitBtn.textContent = 'Inapakia...';

    try {
        const response = await fetch('../backend/api/products.php', {
            method: 'POST',
            body: formData // FormData handles Content-Type automatically
        });
        const data = await response.json();

        if (data.message === "Bidhaa imewekwa kikamilifu.") {
            successDiv.textContent = data.message;
            successDiv.classList.remove('hidden');
            setTimeout(() => {
                window.location.href = 'index.php';
            }, 1500);
        } else {
            errorDiv.textContent = data.message || 'Imeshindikana.';
            errorDiv.classList.remove('hidden');
            submitBtn.disabled = false;
            submitBtn.textContent = 'Weka Bidhaa';
        }
    } catch (error) {
        console.error('Error:', error);
        errorDiv.textContent = 'Tatizo la mtandao.';
        errorDiv.classList.remove('hidden');
        submitBtn.disabled = false;
        submitBtn.textContent = 'Weka Bidhaa';
    }
}

async function handleLogout() {
    try {
        await fetch('../backend/api/auth.php?action=logout');
        window.location.reload();
    } catch (error) {
        console.error('Logout failed:', error);
    }
}

async function handleRegister(e) {
    e.preventDefault();
    const formData = new FormData(e.target);
    const data = Object.fromEntries(formData.entries());
    const errorDiv = document.getElementById('register-error');
    const btn = e.target.querySelector('button');

    errorDiv.classList.add('hidden');
    const originalBtnText = btn.innerText;
    btn.innerText = 'Inasajili...';
    btn.disabled = true;

    try {
        const response = await fetch('../backend/api/auth.php?action=register', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify(data)
        });
        const result = await response.json();

        if (result.message === "User registered successfully.") {
            const switchToLogin = document.getElementById('switch-to-login');
            if (switchToLogin) {
                // Modal mode
                switchToLogin.click();
            } else {
                // Standalone page mode
                window.location.href = 'login.php';
            }
        } else {
            errorDiv.textContent = result.message || result.error || 'Usajili umeshindikana.';
            errorDiv.classList.remove('hidden');
            btn.innerText = originalBtnText;
            btn.disabled = false;
        }
    } catch (error) {
        console.error('Register error:', error);
        errorDiv.textContent = 'Tatizo la mtandao limetokea.';
        errorDiv.classList.remove('hidden');
        btn.innerText = originalBtnText;
        btn.disabled = false;
    }
}
