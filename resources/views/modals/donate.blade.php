<!-- Donate Modal -->
<div class="modal fade" id="donateModal" tabindex="-1" aria-labelledby="donateModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg">
    <div class="modal-content" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white;">
      <div class="modal-header border-0">
        <h5 class="modal-title fw-bold" id="donateModalLabel">Support Our Development</h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body p-4">
        <p class="mb-4">Your support helps us continue developing amazing compression technology! Choose your preferred cryptocurrency:</p>
        <div class="row g-3">
          <div class="col-md-6">
            <div class="card bg-white text-dark border-0 shadow">
              <div class="card-body text-center p-4">
                <i class="fab fa-bitcoin fa-3x text-warning mb-3"></i>
                <h5 class="card-title">Bitcoin (BTC)</h5>
                <p class="card-text small mb-3">bc1qxy2kgdygjrsqtzq2n0yrf2493p83kkfjhx0wlh</p>
                <button class="btn btn-warning" onclick="copyToClipboard('bc1qxy2kgdygjrsqtzq2n0yrf2493p83kkfjhx0wlh')">Copy Address</button>
              </div>
            </div>
          </div>
          <div class="col-md-6">
            <div class="card bg-white text-dark border-0 shadow">
              <div class="card-body text-center p-4">
                <i class="fab fa-ethereum fa-3x text-primary mb-3"></i>
                <h5 class="card-title">Ethereum (ETH)</h5>
                <p class="card-text small mb-3">0x742d35Cc6634C0532925a3b844Bc454e4438f44e</p>
                <button class="btn btn-primary" onclick="copyToClipboard('0x742d35Cc6634C0532925a3b844Bc454e4438f44e')">Copy Address</button>
              </div>
            </div>
          </div>
        </div>
        <div class="alert alert-success mt-3 d-none" id="copyAlert" role="alert">
          Address copied to clipboard!
        </div>
      </div>
    </div>
  </div>
</div>