/**
 * Modern JavaScript for Singularity Software
 * Removed Vue.js dependency to avoid conflicts
 */

require('./bootstrap');

// File upload functionality
document.addEventListener('DOMContentLoaded', function() {
    // Mobile menu toggle
    const mobileMenuButton = document.getElementById('mobile-menu-button');
    const mobileMenu = document.getElementById('mobile-menu');

    if (mobileMenuButton && mobileMenu) {
        mobileMenuButton.addEventListener('click', function() {
            mobileMenu.classList.toggle('hidden');
        });
    }

    // File upload functionality
    const fileUpload = document.getElementById('file-upload');
    const fileList = document.getElementById('file-list');
    const compressBtn = document.getElementById('compress-btn');

    if (fileUpload) {
        fileUpload.addEventListener('change', function(e) {
            handleFiles(Array.from(e.target.files));
        });
    }

    // Drag and drop functionality
    const dropZone = document.querySelector('.border-2.border-dashed');
    if (dropZone) {
        ['dragenter', 'dragover', 'dragleave', 'drop'].forEach(eventName => {
            dropZone.addEventListener(eventName, preventDefaults, false);
        });

        function preventDefaults(e) {
            e.preventDefault();
            e.stopPropagation();
        }

        ['dragenter', 'dragover'].forEach(eventName => {
            dropZone.addEventListener(eventName, highlight, false);
        });

        ['dragleave', 'drop'].forEach(eventName => {
            dropZone.addEventListener(eventName, unhighlight, false);
        });

        function highlight(e) {
            dropZone.classList.add('border-blue-500', 'bg-blue-50');
        }

        function unhighlight(e) {
            dropZone.classList.remove('border-blue-500', 'bg-blue-50');
        }

        dropZone.addEventListener('drop', handleDrop, false);

        function handleDrop(e) {
            const dt = e.dataTransfer;
            const files = dt.files;
            handleFiles(Array.from(files));
        }
    }

    function handleFiles(files) {
        // Simple file handling - in production, this would upload to server
        console.log('Files selected:', files);

        if (files.length > 0 && fileList && compressBtn) {
            fileList.classList.remove('hidden');
            compressBtn.classList.remove('hidden');

            fileList.innerHTML = files.map((file, index) => `
                <div class="flex items-center justify-between bg-gray-50 p-3 rounded">
                    <div class="flex items-center">
                        <svg class="w-5 h-5 text-gray-500 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                        </svg>
                        <span class="text-sm">${file.name}</span>
                        <span class="text-xs text-gray-500 ml-2">(${(file.size / 1024 / 1024).toFixed(2)} MB)</span>
                    </div>
                    <button onclick="removeFile(${index})" class="text-red-500 hover:text-red-700">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                        </svg>
                    </button>
                </div>
            `).join('');
        }
    }

    window.removeFile = function(index) {
        // Remove file from list - simplified version
        const fileItems = fileList.querySelectorAll('.flex.items-center.justify-between');
        if (fileItems[index]) {
            fileItems[index].remove();
        }

        // Hide elements if no files left
        const remainingFiles = fileList.querySelectorAll('.flex.items-center.justify-between');
        if (remainingFiles.length === 0) {
            fileList.classList.add('hidden');
            compressBtn.classList.add('hidden');
        }
    };
});

// Modal functions
window.showDonateModal = function() {
    const modal = new bootstrap.Modal(document.getElementById('donateModal'));
    modal.show();
};

window.showPurchaseModal = function() {
    const modal = new bootstrap.Modal(document.getElementById('purchaseModal'));
    modal.show();
};

window.copyToClipboard = function(text) {
    navigator.clipboard.writeText(text).then(() => {
        const alert = document.getElementById('copyAlert');
        if (alert) {
            alert.classList.remove('d-none');
            setTimeout(() => alert.classList.add('d-none'), 3000);
        }
    });
};

window.purchaseWithCrypto = function() {
    // Integrate with Coinbase Commerce
    window.open('https://commerce.coinbase.com/checkout/12345678-1234-1234-1234-123456789012', '_blank');
};

window.purchaseWithFiat = function() {
    // Integrate with Stripe
    window.open('https://buy.stripe.com/test_1234567890', '_blank');
};