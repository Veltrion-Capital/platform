<style>
  .vc-section-dark {
    background-color: #0B1320;
    padding: 80px 0;
    border-bottom: 1px solid #1F2E47;
    color: #94A3B8;
  }
  .vc-why-card {
    background-color: #131E30;
    border: 1px solid #1F2E47;
    border-radius: 14px;
    padding: 24px;
    height: 100%;
    transition: all 0.2s ease;
  }
  .vc-why-card:hover {
    border-color: #D4A853;
    background-color: #18263D;
    transform: translateY(-2px);
  }
  .vc-why-card h5 {
    color: #FFFFFF !important;
    font-size: 1.05rem;
    font-weight: 600;
    margin-bottom: 8px;
  }
  .vc-why-card p {
    color: #94A3B8 !important;
    font-size: 0.92rem;
    line-height: 1.6;
    margin: 0;
  }
  .vc-why-dot {
    width: 34px;
    height: 34px;
    border-radius: 8px;
    background: rgba(212, 168, 83, 0.14);
    color: #D4A853;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    font-weight: 700;
    margin-bottom: 14px;
  }
</style>

<section id="why" class="vc-section-dark">
  <div class="container">
    <div class="row g-5 align-items-center mb-5">
      <div class="col-lg-6">
        <span class="vc-section-eyebrow">WHY CHOOSE US</span>
        <h2 class="vc-section-title">Disciplined Digital Asset Management</h2>
        <p style="color: #94A3B8 !important; font-size: 1rem; line-height: 1.7; margin-bottom: 14px;">
          At Veltrion Capital, we believe successful digital asset management requires discipline, transparency, innovation, and responsible decision-making.
        </p>
        <p style="color: #94A3B8 !important; font-size: 1rem; line-height: 1.7; margin: 0;">
          We focus on providing a structured investment experience supported by technology, portfolio diversification, and professional management.
        </p>
      </div>
      <div class="col-lg-6">
        <div class="vc-about-img-wrap">
          <img
            src="{{ asset('public/assets/imgs/veltrion-why.jpg') }}"
            onerror="this.onerror=null;this.src='{{ asset('public/assets/themes/prius/assets/images/banner/veltrion-hero.jpg') }}';"
            alt="Veltrion Capital Institutional Desk"
          >
        </div>
      </div>
    </div>

    <div class="row g-4">
      <div class="col-md-6 col-lg-4">
        <div class="vc-why-card">
          <div class="vc-why-dot">01</div>
          <h5>Strategic Portfolio Management</h5>
          <p>Structured approaches to managing diversified digital asset portfolios.</p>
        </div>
      </div>
      <div class="col-md-6 col-lg-4">
        <div class="vc-why-card">
          <div class="vc-why-dot">02</div>
          <h5>Transparency</h5>
          <p>Clear information about investment terms, fees, risks, and account activity.</p>
        </div>
      </div>
      <div class="col-md-6 col-lg-4">
        <div class="vc-why-card">
          <div class="vc-why-dot">03</div>
          <h5>Security-Focused Operations</h5>
          <p>Appropriate safeguards for customer accounts and digital assets.</p>
        </div>
      </div>
      <div class="col-md-6 col-lg-4">
        <div class="vc-why-card">
          <div class="vc-why-dot">04</div>
          <h5>Professional Approach</h5>
          <p>Research-driven processes and responsible portfolio oversight.</p>
        </div>
      </div>
      <div class="col-md-6 col-lg-4">
        <div class="vc-why-card">
          <div class="vc-why-dot">05</div>
          <h5>Client Support</h5>
          <p>Assistance and information throughout the customer experience.</p>
        </div>
      </div>
      <div class="col-md-6 col-lg-4">
        <div class="vc-why-card">
          <div class="vc-why-dot">06</div>
          <h5>Technology-Driven Platform</h5>
          <p>Convenient access to investment information and account activity.</p>
        </div>
      </div>
    </div>
  </div>
</section>
