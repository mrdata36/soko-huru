    <div class="container mx-auto mt-8 p-4">
        <h2 class="text-3xl font-bold mb-6 text-gray-800">Bidhaa Mpya</h2>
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
    <script src="assets/js/app.js"></script>

