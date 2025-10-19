
<nav class="fixed top-0 w-full bg-white/95 backdrop-blur-sm border-b border-gray-200 z-50">
  <div class="container mx-auto px-4">
    <div class="flex items-center justify-between h-16">
      <!-- Logo -->
      <div class="flex items-center">
        <a href="#page-top" class="text-2xl font-bold text-gradient">
          Singularity
        </a>
      </div>

      <!-- Desktop Navigation -->
      <div class="hidden md:flex items-center space-x-8">
        <a href="#features" class="text-gray-700 hover:text-blue-600 transition-colors">Features</a>
        <a href="#compress" class="text-gray-700 hover:text-blue-600 transition-colors">Compress</a>
        <a href="#testimonials" class="text-gray-700 hover:text-blue-600 transition-colors">Testimonials</a>
        <a href="#contact" class="text-gray-700 hover:text-blue-600 transition-colors">Contact</a>
      </div>

      <!-- CTA Buttons -->
      <div class="flex items-center space-x-3">
        <button onclick="showDonateModal()" class="text-gray-700 hover:text-blue-600 transition-colors hidden sm:block">
          Donate
        </button>
        <button onclick="showPurchaseModal()" class="btn-primary text-sm">
          Start Compressing
        </button>
      </div>

      <!-- Mobile menu button -->
      <div class="md:hidden">
        <button type="button" class="text-gray-700 hover:text-blue-600" id="mobile-menu-button">
          <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path>
          </svg>
        </button>
      </div>
    </div>

    <!-- Mobile Navigation -->
    <div class="md:hidden hidden" id="mobile-menu">
      <div class="px-2 pt-2 pb-3 space-y-1 bg-white border-t border-gray-200">
        <a href="#features" class="block px-3 py-2 text-gray-700 hover:text-blue-600 transition-colors">Features</a>
        <a href="#compress" class="block px-3 py-2 text-gray-700 hover:text-blue-600 transition-colors">Compress</a>
        <a href="#testimonials" class="block px-3 py-2 text-gray-700 hover:text-blue-600 transition-colors">Testimonials</a>
        <a href="#contact" class="block px-3 py-2 text-gray-700 hover:text-blue-600 transition-colors">Contact</a>
        <div class="px-3 py-2">
          <button onclick="showDonateModal()" class="text-gray-700 hover:text-blue-600 transition-colors">
            Donate
          </button>
        </div>
      </div>
    </div>
  </div>
</nav>
<header>
  <div id="banner" class="hero-section position-relative d-flex align-items-center" style="background: linear-gradient(135deg, rgba(102, 126, 234, 0.9) 0%, rgba(118, 75, 162, 0.9) 100%), url('/img/3218_Computer-power-abstract-binary-code.jpg'); background-size: cover; background-position: center; min-height: 100vh;">
    <div class="container text-center text-white">
      <div class="intro-text">
        <h1 class="display-4 fw-bold mb-4" style="text-shadow: 2px 2px 4px rgba(0,0,0,0.5);">{{ __('home.intro-lead-in') }}</h1>
        <h2 class="h3 mb-5" style="text-shadow: 1px 1px 2px rgba(0,0,0,0.5);">{{ __('home.intro-heading') }}</h2>
        <div class="d-flex justify-content-center gap-3 flex-wrap">
          <a href="#services" class="btn btn-light btn-lg px-4 py-3 fw-bold">Explore Services</a>
          <button class="btn btn-warning btn-lg px-4 py-3 fw-bold" onclick="showPurchaseModal()">Get Started - $49.99</button>
        </div>
      </div>
    </div>
    <div class="hero-overlay position-absolute top-0 start-0 w-100 h-100" style="background: linear-gradient(45deg, rgba(255,255,255,0.1) 0%, rgba(255,255,255,0.05) 100%);"></div>
  </div>
</header>
