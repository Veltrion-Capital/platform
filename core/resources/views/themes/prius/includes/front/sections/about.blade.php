<style>
  .vc-about-section {
    background-color: #0B1320;
    padding: 80px 0;
    border-bottom: 1px solid #1F2E47;
    color: #94A3B8;
  }

  .vc-about-img-wrap {
    border-radius: 16px;
    overflow: hidden;
    border: 1px solid #1F2E47;
    box-shadow: 0 20px 44px rgba(0, 0, 0, 0.4);
    background-color: #131E30;
  }

  .vc-about-img-wrap img {
    width: 100%;
    height: auto;
    display: block;
    object-fit: cover;
  }

  .vc-about-card {
    background-color: #131E30;
    border: 1px solid #1F2E47;
    border-radius: 14px;
    padding: 24px;
    height: 100%;
  }

  .vc-about-card h4 {
    color: #D4A853 !important;
    font-size: 1rem;
    font-weight: 700;
    letter-spacing: 0.06em;
    text-transform: uppercase;
    margin-bottom: 10px;
  }

  .vc-about-card p {
    color: #94A3B8 !important;
    font-size: 0.94rem;
    line-height: 1.65;
    margin: 0;
  }

  .vc-about-list {
    list-style: none;
    padding: 0;
    margin: 0;
  }

  .vc-about-list li {
    color: #E2E8F0 !important;
    font-size: 0.93rem;
    padding: 8px 0;
    border-bottom: 1px solid rgba(31, 46, 71, 0.65);
    display: flex;
    align-items: flex-start;
    gap: 10px;
  }

  .vc-about-list li:last-child {
    border-bottom: none;
  }

  .vc-about-list li::before {
    content: "\25C6";
    color: #D4A853;
    font-size: 0.75rem;
    margin-top: 3px;
  }

  .vc-corp-table {
    width: 100%;
    border-collapse: collapse;
    margin-top: 10px;
  }

  .vc-corp-table th,
  .vc-corp-table td {
    padding: 11px 14px;
    border-bottom: 1px solid #1F2E47;
    font-size: 0.9rem;
    text-align: left;
  }

  .vc-corp-table th {
    color: #94A3B8 !important;
    font-weight: 600;
    width: 42%;
  }

  .vc-corp-table td {
    color: #FFFFFF !important;
    font-weight: 500;
  }
</style>

<section id="about" class="vc-about-section">
  <div class="container">
    <!-- Top Overview Row -->
    <div class="row g-5 align-items-center mb-5">
      <div class="col-lg-6">
        <div class="vc-about-img-wrap" style="height: 440px; background: #131E30;">
          <!-- TradingView Widget BEGIN -->
          <div class="tradingview-widget-container" style="height: 100%; width: 100%;">
            <div class="tradingview-widget-container__widget" style="height: 100%; width: 100%;"></div>
            <script type="text/javascript" src="https://s3.tradingview.com/external-embedding/embed-widget-market-overview.js" async>
            {
              "colorTheme": "dark",
              "dateRange": "12M",
              "showChart": true,
              "locale": "en",
              "width": "100%",
              "height": "100%",
              "largeChartUrl": "",
              "isTransparent": true,
              "showSymbolLogo": true,
              "showFloatingTooltip": true,
              "plotLineColorGrowing": "rgba(212, 168, 83, 1)",
              "plotLineColorFalling": "rgba(239, 68, 68, 1)",
              "gridLineColor": "rgba(31, 46, 71, 0.4)",
              "scaleFontColor": "rgba(148, 163, 184, 1)",
              "belowLineFillColorGrowing": "rgba(212, 168, 83, 0.12)",
              "belowLineFillColorFalling": "rgba(239, 68, 68, 0.12)",
              "belowLineFillColorGrowingBottom": "rgba(19, 30, 48, 0)",
              "belowLineFillColorFallingBottom": "rgba(19, 30, 48, 0)",
              "symbolActiveColor": "rgba(212, 168, 83, 0.18)",
              "tabs": [
                {
                  "title": "Digital Assets",
                  "symbols": [
                    { "s": "BINANCE:BTCUSDT", "d": "Bitcoin / USDT" },
                    { "s": "BINANCE:ETHUSDT", "d": "Ethereum / USDT" },
                    { "s": "BINANCE:SOLUSDT", "d": "Solana / USDT" },
                    { "s": "BINANCE:XRPUSDT", "d": "Ripple / USDT" }
                  ]
                },
                {
                  "title": "Commodities & FX",
                  "symbols": [
                    { "s": "OANDA:XAUUSD", "d": "Gold / USD" },
                    { "s": "FX:EURUSD", "d": "EUR / USD" },
                    { "s": "FX:GBPUSD", "d": "GBP / USD" }
                  ]
                }
              ]
            }
            </script>
          </div>
          <!-- TradingView Widget END -->
        </div>
      </div>

      <div class="col-lg-6">
        <span class="vc-section-eyebrow">ABOUT THE COMPANY</span>
        <h2 class="vc-section-title">Building Financial Opportunities Through Digital Assets</h2>
        <p style="color: #94A3B8 !important; font-size: 1rem; line-height: 1.7; margin-bottom: 16px;">
          Veltrion Capital is a financial investment company focused on cryptocurrency and digital asset portfolio management. The company is built around a disciplined approach to digital asset markets, combining portfolio diversification, strategic asset allocation, risk management, and technology-driven investment operations.
        </p>
        <p style="color: #94A3B8 !important; font-size: 1rem; line-height: 1.7; margin-bottom: 26px;">
          Our objective is to provide a structured investment experience supported by transparency, responsible management, and a commitment to protecting clients' interests.
        </p>

        <div class="d-flex flex-wrap gap-3">
          <a href="{{ route('about') }}" class="vc-btn-gold">Company Profile</a>
          <a href="{{ route('contact') }}" class="vc-btn-outline">Contact Us</a>
        </div>
      </div>
    </div>

    <!-- Mission, Vision & Commitment -->
    <div class="row g-4 mb-5">
      <div class="col-md-4">
        <div class="vc-about-card">
          <h4>Our Mission</h4>
          <p>To create accessible and responsible digital investment opportunities through innovation, disciplined portfolio management, and transparent operations.</p>
        </div>
      </div>
      <div class="col-md-4">
        <div class="vc-about-card">
          <h4>Our Vision</h4>
          <p>To establish Veltrion Capital as an internationally recognized name in digital asset investment and portfolio management.</p>
        </div>
      </div>
      <div class="col-md-4">
        <div class="vc-about-card">
          <h4>Our Commitment</h4>
          <p>Veltrion Capital is committed to developing a secure, transparent, and professionally managed digital investment platform with structured compliance and operational controls.</p>
        </div>
      </div>
    </div>

    <!-- Services, Core Values & Corporate Information -->
    <div class="row g-4">
      <div class="col-lg-4">
        <div class="vc-about-card">
          <h4>Our Services</h4>
          <ul class="vc-about-list">
            <li><span><strong>Digital Asset Investment</strong> – Cryptocurrency-focused investment strategies.</span></li>
            <li><span><strong>Portfolio Management</strong> – Managed and diversified digital asset portfolios.</span></li>
            <li><span><strong>Asset Allocation</strong> – Strategic allocation across approved digital assets.</span></li>
            <li><span><strong>Portfolio Monitoring</strong> – Ongoing monitoring and performance reporting.</span></li>
            <li><span><strong>Client Investment Accounts</strong> – Digital account access and portfolio insights.</span></li>
            <li><span><strong>Risk Management</strong> – Structured controls for managing digital asset exposure.</span></li>
          </ul>
        </div>
      </div>

      <div class="col-lg-4">
        <div class="vc-about-card">
          <h4>Investment Approach &amp; Values</h4>
          <p style="margin-bottom: 14px;">
            We follow a diversified approach across established digital assets such as Bitcoin, Ethereum, and vetted stablecoins, guided by:
          </p>
          <ul class="vc-about-list">
            <li><span>Integrity and honesty</span></li>
            <li><span>Transparency and accountability</span></li>
            <li><span>Security and client protection</span></li>
            <li><span>Innovation and technology</span></li>
            <li><span>Professional responsibility</span></li>
            <li><span>Long-term business development</span></li>
          </ul>
        </div>
      </div>

      <div class="col-lg-4">
        <div class="vc-about-card">
          <h4>Corporate Information</h4>
          <table class="vc-corp-table">
            <tr>
              <th>Company Name</th>
              <td>Veltrion Capital</td>
            </tr>
            <tr>
              <th>Industry</th>
              <td>Financial Services / Digital Assets</td>
            </tr>
            <tr>
              <th>Business Focus</th>
              <td>Cryptocurrency Investment &amp; Portfolio Management</td>
            </tr>
            <tr>
              <th>Target Market</th>
              <td>International</td>
            </tr>
            <tr>
              <th>Website</th>
              <td>veltrioncapital.co.za</td>
            </tr>
            <tr>
              <th>Funding Method</th>
              <td>Cryptocurrency &amp; Manual Deposit</td>
            </tr>
            <tr>
              <th>Portfolio Strategy</th>
              <td>Diversified Digital Assets</td>
            </tr>
          </table>
        </div>
      </div>
    </div>
  </div>
</section>
