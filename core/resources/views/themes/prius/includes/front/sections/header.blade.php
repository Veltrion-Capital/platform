<style>
  :root {
    --vc-bg: #0B1320;
    --vc-card: #131E30;
    --vc-card-hover: #18263D;
    --vc-border: #1F2E47;
    --vc-gold: #D4A853;
    --vc-gold-hover: #E0B866;
    --vc-text: #F8FAFC;
    --vc-muted: #94A3B8;
  }

  body, .body-overlay {
    background-color: var(--vc-bg) !important;
    color: var(--vc-text) !important;
  }

  .vc-header {
    background-color: rgba(11, 19, 32, 0.96);
    backdrop-filter: blur(10px);
    border-bottom: 1px solid var(--vc-border);
    position: sticky;
    top: 0;
    z-index: 999;
    padding: 16px 0;
  }

  .vc-brand {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    text-decoration: none !important;
    font-size: 1.25rem;
    font-weight: 700;
    letter-spacing: 0.08em;
    color: #FFFFFF !important;
    text-transform: uppercase;
  }

  .vc-brand span {
    color: var(--vc-gold);
    font-weight: 600;
  }

  .vc-nav-links {
    display: flex;
    align-items: center;
    gap: 28px;
    list-style: none;
    margin: 0;
    padding: 0;
  }

  .vc-nav-links a {
    color: var(--vc-muted) !important;
    font-size: 0.92rem;
    font-weight: 500;
    text-decoration: none !important;
    transition: color 0.2s ease;
  }

  .vc-nav-links a:hover {
    color: var(--vc-gold) !important;
  }

  .vc-btn-gold {
    background-color: var(--vc-gold) !important;
    color: #0B1320 !important;
    font-weight: 600 !important;
    font-size: 0.92rem;
    padding: 10px 22px;
    border-radius: 8px;
    border: 1px solid var(--vc-gold) !important;
    text-decoration: none !important;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    transition: all 0.2s ease;
  }

  .vc-btn-gold:hover {
    background-color: var(--vc-gold-hover) !important;
    transform: translateY(-1px);
  }

  .vc-btn-outline {
    background-color: var(--vc-card) !important;
    color: #FFFFFF !important;
    font-weight: 500 !important;
    font-size: 0.92rem;
    padding: 10px 22px;
    border-radius: 8px;
    border: 1px solid var(--vc-border) !important;
    text-decoration: none !important;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    transition: all 0.2s ease;
  }

  .vc-btn-outline:hover {
    border-color: var(--vc-gold) !important;
    color: var(--vc-gold) !important;
  }

  .vc-mobile-toggle {
    background: transparent;
    border: 1px solid var(--vc-border);
    color: #FFFFFF;
    border-radius: 8px;
    padding: 6px 12px;
    font-size: 1.2rem;
    cursor: pointer;
  }

  @media (max-width: 991px) {
    .vc-nav-menu {
      display: none;
      width: 100%;
      padding-top: 16px;
      margin-top: 16px;
      border-top: 1px solid var(--vc-border);
    }
    .vc-nav-menu.active {
      display: block;
    }
    .vc-nav-links {
      flex-direction: column;
      align-items: flex-start;
      gap: 14px;
      margin-bottom: 16px;
    }
  }
</style>

<header class="vc-header">
  <div class="container">
    <div class="d-flex flex-wrap align-items-center justify-content-between">
      <a href="{{ url('/') }}" class="vc-brand">
        VELTRION <span>CAPITAL</span>
      </a>

      <button type="button" class="vc-mobile-toggle d-lg-none" onclick="document.getElementById('vcNavMenu').classList.toggle('active')" aria-label="Toggle Menu">
        &#9776;
      </button>

      <div id="vcNavMenu" class="vc-nav-menu d-lg-flex align-items-center gap-4">
        <ul class="vc-nav-links">
          <li><a href="{{ url('/') }}">Home</a></li>
          <li><a href="{{ route('about') }}">About</a></li>
          <li><a href="{{ route('plans') }}">Plans</a></li>
          <li><a href="{{ route('faq') }}">FAQ</a></li>
          <li><a href="{{ route('contact') }}">Contact</a></li>
        </ul>

        <div class="d-flex align-items-center gap-2 mt-2 mt-lg-0">
          @auth
            <a href="{{ route('user.dashboard') }}" class="vc-btn-gold">Dashboard</a>
          @else
            <a href="{{ route('login') }}" class="vc-btn-outline">Sign in</a>
            <a href="{{ route('register') }}" class="vc-btn-gold">Get Started</a>
          @endauth
        </div>
      </div>
    </div>
  </div>
</header>
