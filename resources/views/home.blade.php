<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    @include('layout.head')
</head>
<body>
    <!-- Navigation -->
    @include('layout.banner')

    <!-- Hero Section -->
    <section class="bg-gradient-to-br from-blue-600 via-purple-600 to-blue-800 text-white py-24">
        <div class="container mx-auto px-6">
            <div class="max-w-4xl mx-auto text-center">
                <h1 class="text-4xl md:text-6xl font-bold mb-6 leading-tight">
                    Compress Files with
                    <span class="bg-gradient-to-r from-yellow-400 to-orange-500 bg-clip-text text-transparent">AI Power</span>
                </h1>
                <p class="text-lg md:text-xl mb-8 text-blue-100 max-w-2xl mx-auto leading-relaxed">
                    Advanced file compression technology that reduces file sizes by up to 90%
                    while maintaining quality. Process images, videos, and documents instantly.
                </p>
                <div class="flex flex-col sm:flex-row gap-4 justify-center">
                    <button onclick="showPurchaseModal()" class="bg-white text-blue-600 hover:bg-blue-50 font-semibold px-8 py-4 rounded-lg transition-all duration-200 transform hover:scale-105 shadow-lg">
                        Start Compressing - $4.99
                    </button>
                    <button onclick="showDonateModal()" class="border-2 border-white text-white hover:bg-white hover:text-blue-600 font-semibold px-8 py-4 rounded-lg transition-all duration-200">
                        Support Our Mission
                    </button>
                </div>
            </div>
        </div>
    </section>

    <!-- Features Section -->
    <section class="py-16 bg-gray-50">
        <div class="container mx-auto px-6">
            <div class="text-center mb-12">
                <h2 class="text-3xl font-bold mb-4 text-gray-900">Why Choose Singularity?</h2>
                <p class="text-lg text-gray-600 max-w-2xl mx-auto">
                    Our AI-powered compression technology delivers unparalleled results
                    with lightning-fast processing and enterprise-grade security.
                </p>
            </div>

            <div class="grid md:grid-cols-3 gap-6">
                <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-100 text-center hover:shadow-md transition-shadow">
                    <div class="w-12 h-12 bg-blue-100 rounded-lg flex items-center justify-center mx-auto mb-4">
                        <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path>
                        </svg>
                    </div>
                    <h3 class="text-lg font-semibold mb-2 text-gray-900">Lightning Fast</h3>
                    <p class="text-gray-600 text-sm">Process files in seconds with our optimized algorithms and cloud infrastructure.</p>
                </div>

                <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-100 text-center hover:shadow-md transition-shadow">
                    <div class="w-12 h-12 bg-green-100 rounded-lg flex items-center justify-center mx-auto mb-4">
                        <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                    </div>
                    <h3 class="text-lg font-semibold mb-2 text-gray-900">Lossless Quality</h3>
                    <p class="text-gray-600 text-sm">Maintain original quality while achieving maximum compression ratios.</p>
                </div>

                <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-100 text-center hover:shadow-md transition-shadow">
                    <div class="w-12 h-12 bg-purple-100 rounded-lg flex items-center justify-center mx-auto mb-4">
                        <svg class="w-6 h-6 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path>
                        </svg>
                    </div>
                    <h3 class="text-lg font-semibold mb-2 text-gray-900">Secure & Private</h3>
                    <p class="text-gray-600 text-sm">Your files are encrypted and automatically deleted after processing.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- File Upload Section -->
    <section class="py-16 bg-white">
        <div class="container mx-auto px-6">
            <div class="max-w-4xl mx-auto">
                <div class="text-center mb-10">
                    <h2 class="text-3xl font-bold mb-4 text-gray-900">Compress Your Files</h2>
                    <p class="text-lg text-gray-600">
                        Upload your files and get compressed versions instantly.
                        Supports images, videos, documents, and archives.
                    </p>
                </div>

                <div class="bg-white border-2 border-dashed border-gray-300 rounded-xl p-8 text-center hover:border-blue-400 transition-colors">
                    <svg class="w-12 h-12 text-gray-400 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12"></path>
                    </svg>
                    <h3 class="text-lg font-medium mb-2 text-gray-900">Drop files here or click to upload</h3>
                    <p class="text-gray-500 mb-4 text-sm">Maximum file size: 100MB per file</p>
                    <input type="file" id="file-upload" class="hidden" multiple accept="image/*,video/*,audio/*,.pdf,.doc,.docx,.txt,.zip,.rar">
                    <button onclick="document.getElementById('file-upload').click()" class="bg-blue-600 hover:bg-blue-700 text-white font-medium px-6 py-3 rounded-lg transition-colors">
                        Choose Files
                    </button>
                </div>

                <div id="file-list" class="mt-6 space-y-3 hidden">
                    <!-- File list will be populated here -->
                </div>

                <div class="mt-6 text-center">
                    <button id="compress-btn" class="bg-green-600 hover:bg-green-700 text-white font-semibold text-lg px-8 py-3 rounded-lg hidden transition-colors" onclick="startCompression()">
                        Compress Files - $4.99
                    </button>
                </div>
            </div>
        </div>
    </section>

    <!-- Testimonials Section -->
    <section class="py-16 bg-gray-50">
        <div class="container mx-auto px-6">
            <div class="text-center mb-12">
                <h2 class="text-3xl font-bold mb-4 text-gray-900">What Our Users Say</h2>
                <p class="text-lg text-gray-600">Join thousands of satisfied users worldwide</p>
            </div>

            <div class="grid md:grid-cols-3 gap-6">
                <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-100">
                    <div class="flex items-center mb-4">
                        <div class="w-10 h-10 bg-blue-100 rounded-full flex items-center justify-center mr-3">
                            <span class="text-blue-600 font-bold text-sm">JD</span>
                        </div>
                        <div>
                            <h4 class="font-semibold text-sm text-gray-900">John Doe</h4>
                            <p class="text-gray-500 text-xs">Web Developer</p>
                        </div>
                    </div>
                    <p class="text-gray-600 text-sm italic">"Reduced my website load time by 70% with Singularity. The quality is incredible!"</p>
                </div>

                <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-100">
                    <div class="flex items-center mb-4">
                        <div class="w-10 h-10 bg-green-100 rounded-full flex items-center justify-center mr-3">
                            <span class="text-green-600 font-bold text-sm">SM</span>
                        </div>
                        <div>
                            <h4 class="font-semibold text-sm text-gray-900">Sarah Miller</h4>
                            <p class="text-gray-500 text-xs">Content Creator</p>
                        </div>
                    </div>
                    <p class="text-gray-600 text-sm italic">"Perfect for optimizing my video content. Fast, reliable, and the results are amazing."</p>
                </div>

                <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-100">
                    <div class="flex items-center mb-4">
                        <div class="w-10 h-10 bg-purple-100 rounded-full flex items-center justify-center mr-3">
                            <span class="text-purple-600 font-bold text-sm">RB</span>
                        </div>
                        <div>
                            <h4 class="font-semibold text-sm text-gray-900">Robert Brown</h4>
                            <p class="text-gray-500 text-xs">Business Owner</p>
                        </div>
                    </div>
                    <p class="text-gray-600 text-sm italic">"Saved thousands in bandwidth costs. This tool pays for itself every month."</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Contact Section -->
    @include('layout.contact')

    <!-- Footer -->
    @include('layout.footer')

    <!-- Modals -->
    @include('modals.donate')
    @include('modals.purchase')

    <script>

        // Modal functions
        function showDonateModal() {
            const modal = new bootstrap.Modal(document.getElementById('donateModal'));
            modal.show();
        }

        function showPurchaseModal() {
            const modal = new bootstrap.Modal(document.getElementById('purchaseModal'));
            modal.show();
        }

        function copyToClipboard(text) {
            navigator.clipboard.writeText(text).then(() => {
                // Show success message
                const alert = document.getElementById('copyAlert');
                alert.classList.remove('d-none');
                setTimeout(() => alert.classList.add('d-none'), 3000);
            });
        }

        function purchaseWithCrypto() {
            // Integrate with Coinbase Commerce
            window.open('https://commerce.coinbase.com/checkout/12345678-1234-1234-1234-123456789012', '_blank');
        }

        function purchaseWithFiat() {
            // Integrate with Stripe
            window.open('https://buy.stripe.com/test_1234567890', '_blank');
        }
    </script>
</body>
</html>
