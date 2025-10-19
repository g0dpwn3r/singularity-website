<!-- Purchase Modal -->
<div class="modal fade" id="purchaseModal" tabindex="-1" aria-labelledby="purchaseModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg">
    <div class="modal-content" style="background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%); color: white;">
      <div class="modal-header border-0">
        <h5 class="modal-title fw-bold" id="purchaseModalLabel">Purchase File Compression</h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body p-4">
        <div class="text-center mb-4">
          <h3 class="fw-bold">$4.99</h3>
          <p class="mb-0">One-time payment per compression session</p>
        </div>
        <div class="row g-3">
          <div class="col-12">
            <button class="btn btn-warning w-100 py-3 fw-bold mb-3" onclick="purchaseWithCrypto()">
              <i class="fab fa-bitcoin me-2"></i>Pay with Crypto (BTC/ETH/USDT)
            </button>
          </div>
          <div class="col-12">
            <button class="btn btn-light w-100 py-3 fw-bold" onclick="purchaseWithFiat()">
              <i class="fas fa-credit-card me-2"></i>Pay with Card/Bank (USD/EUR)
            </button>
          </div>
        </div>
        <div class="mt-4 small opacity-75">
          <p>• Instant file processing after payment</p>
          <p>• Download compressed files immediately</p>
          <p>• Supports all major file formats</p>
          <p>• 100MB maximum file size</p>
        </div>
      </div>
    </div>
  </div>
</div>