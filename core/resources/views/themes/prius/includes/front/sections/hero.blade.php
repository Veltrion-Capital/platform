<style>
  .vc-hero {
    background: radial-gradient(circle at top right, #16243B 0%, #0B1320 65%);
    padding: 64px 0 72px;
    border-bottom: 1px solid #1F2E47;
  }

  .vc-eyebrow {
    display: inline-block;
    color: #D4A853;
    font-size: 0.78rem;
    font-weight: 700;
    letter-spacing: 0.16em;
    text-transform: uppercase;
    margin-bottom: 14px;
  }

  .vc-hero-title {
    color: #FFFFFF !important;
    font-size: clamp(2rem, 4.5vw, 3.25rem);
    font-weight: 700;
    line-height: 1.15;
    letter-spacing: -0.02em;
    margin-bottom: 18px;
  }

  .vc-hero-subtitle {
    color: #94A3B8 !important;
    font-size: 1.05rem;
    line-height: 1.65;
    max-width: 600px;
    margin-bottom: 28px;
  }

  .vc-hero-media {
    margin-top: 36px;
    border-radius: 16px;
    overflow: hidden;
    border: 1px solid #1F2E47;
    box-shadow: 0 24px 50px rgba(0, 0, 0, 0.45);
    background-color: #131E30;
  }

  .vc-hero-media img {
    width: 100%;
    max-height: 440px;
    object-fit: cover;
    display: block;
  }

  .vc-feature-grid {
    display: grid;
    grid-template-columns: repeat(2, 1fr);
    gap: 16px;
    margin-top: 24px;
  }

  @media (max-width: 576px) {
    .vc-feature-grid {
      grid-template-columns: 1fr;
    }
  }

  .vc-feature-card {
    background-color: #131E30;
    border: 1px solid #1F2E47;
    border-radius: 14px;
    padding: 20px 22px;
    text-decoration: none !important;
    transition: all 0.2s ease;
    display: block;
  }

  .vc-feature-card:hover {
    background-color: #18263D;
    border-color: #D4A853;
    transform: translateY(-2px);
  }

  .vc-feature-icon {
    width: 38px;
    height: 38px;
    border-radius: 10px;
    background-color: rgba(212, 168, 83, 0.12);
    color: #D4A853;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    margin-bottom: 14px;
    font-size: 1.1rem;
  }

  .vc-feature-title {
    color: #FFFFFF !important;
    font-size: 1.05rem;
    font-weight: 600;
    margin-bottom: 4px;
  }

  .vc-feature-desc {
    color: #94A3B8 !important;
    font-size: 0.88rem;
    margin: 0;
  }
</style>

<section class="vc-hero">
  <div class="container">
    <div class="row align-items-center">
      <div class="col-lg-10 mx-auto">
        <span class="vc-eyebrow">INVESTMENT MANAGEMENT</span>
        <h1 class="vc-hero-title">A clearer approach to managing your investments.</h1>
        <p class="vc-hero-subtitle">
          Explore structured investment plans, manage your capital, and monitor your portfolio through one secure institutional platform.
        </p>

        <div class="d-flex flex-wrap align-items-center gap-3">
          <a href="{{ route('plans') }}" class="vc-btn-gold">Explore plans</a>
          @auth
            <a href="{{ route('user.dashboard') }}" class="vc-btn-outline">Open Portfolio</a>
          @else
            <a href="{{ route('login') }}" class="vc-btn-outline">Sign in</a>
          @endauth
        </div>

        <div class="vc-hero-media">
          <img
            src="{{ asset('public/assets/themes/prius/assets/images/banner/veltrion-hero.jpg') }}"
            onerror="this.onerror=null;this.src='{{ asset('public/assets/themes/prius/assets/images/banner/veltrion-hero.jpg') }}?v=2';"
            alt="Veltrion Capital Financial District"
          >
        </div>

        <div class="vc-feature-grid">
          <a href="{{ auth()->check() ? route('user.deposit.index') : route('login') }}" class="vc-feature-card">
            <div class="vc-feature-icon">&#128179;</div>
            <div class="vc-feature-title">My Wallet</div>
            <p class="vc-feature-desc">Account management &amp; deposits</p>
          </a>

          <a href="{{ auth()->check() ? route('user.dashboard') : route('plans') }}" class="vc-feature-card">
            <div class="vc-feature-icon">&#128200;</div>
            <div class="vc-feature-title">Portfolio</div>
            <p class="vc-feature-desc">Real-time investment tracking</p>
          </a>
        </div>
      </div>
    </div>
  </div>
</section>
