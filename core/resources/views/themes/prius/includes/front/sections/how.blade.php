<style>
  .vc-step-card {
    background-color: #131E30;
    border: 1px solid #1F2E47;
    border-radius: 14px;
    padding: 22px;
    height: 100%;
    transition: border-color 0.2s ease;
  }
  .vc-step-card:hover {
    border-color: #D4A853;
  }
  .vc-step-badge {
    display: inline-block;
    background: rgba(212, 168, 83, 0.14);
    color: #D4A853 !important;
    font-size: 0.75rem;
    font-weight: 700;
    letter-spacing: 0.1em;
    text-transform: uppercase;
    padding: 4px 10px;
    border-radius: 6px;
    margin-bottom: 12px;
  }
  .vc-step-card h5 {
    color: #FFFFFF !important;
    font-size: 1.02rem;
    font-weight: 600;
    margin-bottom: 8px;
  }
  .vc-step-card p {
    color: #94A3B8 !important;
    font-size: 0.9rem;
    line-height: 1.6;
    margin: 0;
  }
</style>

<section id="how" class="vc-section-dark" style="background-color: #080E18;">
  <div class="container">
    <div class="row g-5 align-items-center mb-5">
      <div class="col-lg-6 order-lg-2">
        <span class="vc-section-eyebrow">HOW TO INVEST</span>
        <h2 class="vc-section-title">Getting Started With Veltrion Capital</h2>
        <p style="color: #94A3B8 !important; font-size: 1rem; line-height: 1.7; margin-bottom: 24px;">
          Getting started with Veltrion Capital is structured and straightforward—from identity verification to portfolio monitoring and withdrawal requests.
        </p>
        <a href="{{ route('register') }}" class="vc-btn-gold">Create Account</a>
      </div>
      <div class="col-lg-6 order-lg-1">
        <div class="vc-about-img-wrap">
          <img
            src="{{ asset('public/assets/imgs/veltrion-how.jpg') }}"
            onerror="this.onerror=null;this.src='{{ asset('public/assets/themes/prius/assets/images/calculate-profit/thumb.png') }}';"
            alt="Portfolio Management Dashboard"
          >
        </div>
      </div>
    </div>

    <div class="row g-4">
      @php
        $steps = [
          ['Step 1', 'Create an Account', 'Register on our website using your correct personal information and verify your email address.'],
          ['Step 2', 'Complete Verification', 'Complete the required identity verification and eligibility checks before accessing investment services.'],
          ['Step 3', 'Explore Investment Options', 'Review the available investment strategies, minimum investment requirements, fees, risks, and investment periods.'],
          ['Step 4', 'Fund Your Account', 'Where your country and account are eligible, follow the approved cryptocurrency or manual deposit instructions.'],
          ['Step 5', 'Portfolio Management', 'Once an investment is validly accepted, the portfolio is managed according to its disclosed investment strategy and terms.'],
          ['Step 6', 'Monitor Your Investment', 'Access your account to review investment information, transactions, and available performance reports.'],
          ['Step 7', 'Request a Withdrawal', 'Submit a withdrawal request under the applicable account terms, verification requirements, and processing procedures.']
        ];
      @endphp
      @foreach ($steps as $st)
      <div class="col-md-6 col-lg-3">
        <div class="vc-step-card">
          <span class="vc-step-badge">{{ $st[0] }}</span>
          <h5>{{ $st[1] }}</h5>
          <p>{{ $st[2] }}</p>
        </div>
      </div>
      @endforeach
    </div>
  </div>
</section>
