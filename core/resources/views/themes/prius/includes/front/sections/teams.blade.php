<style>
  .vc-team-section {
    background-color: #0B1320;
    padding: 80px 0;
    border-bottom: 1px solid #1F2E47;
    color: #94A3B8;
  }
  .vc-team-card {
    background-color: #131E30;
    border: 1px solid #1F2E47;
    border-radius: 16px;
    overflow: hidden;
    height: 100%;
    transition: all 0.25s ease;
  }
  .vc-team-card:hover {
    border-color: #D4A853;
    transform: translateY(-4px);
    box-shadow: 0 18px 36px rgba(0, 0, 0, 0.35);
  }
  .vc-team-avatar {
    width: 100%;
    height: 270px;
    object-fit: cover;
    object-position: top center;
    display: block;
    background-color: #080E18;
    border-bottom: 1px solid #1F2E47;
  }
  .vc-team-body {
    padding: 22px;
  }
  .vc-team-role {
    color: #D4A853 !important;
    font-size: 0.98rem;
    font-weight: 700;
    margin-bottom: 8px;
  }
  .vc-team-desc {
    color: #94A3B8 !important;
    font-size: 0.9rem;
    line-height: 1.6;
    margin: 0;
  }
  .vc-team-commitment {
    background-color: #131E30;
    border: 1px solid #1F2E47;
    border-left: 4px solid #D4A853;
    border-radius: 14px;
    padding: 26px 28px;
    margin-top: 44px;
  }
</style>

<section id="team" class="vc-team-section">
  <div class="container">
    <!-- Top Intro & Boardroom Visual -->
    <div class="row g-5 align-items-center mb-5">
      <div class="col-lg-6">
        <span class="vc-section-eyebrow">OUR TEAM</span>
        <h2 class="vc-section-title">The People Behind Veltrion Capital</h2>
        <p style="color: #94A3B8 !important; font-size: 1rem; line-height: 1.7; margin-bottom: 14px;">
          At Veltrion Capital, we believe that strong leadership, professional expertise, and responsible decision-making are essential to building a sustainable financial business.
        </p>
        <p style="color: #94A3B8 !important; font-size: 1rem; line-height: 1.7; margin-bottom: 24px;">
          Our team structure brings together financial management, digital asset research, technology, security, compliance, and customer relations to support the company's vision.
        </p>
        <div class="d-flex flex-wrap gap-3">
          <a href="#leadership-grid" class="vc-btn-gold">Meet Our Leadership</a>
          <a href="{{ route('contact') }}" class="vc-btn-outline">Contact Our Team</a>
        </div>
      </div>

      <div class="col-lg-6">
        <div class="vc-about-img-wrap">
          <img
            src="{{ asset('public/assets/imgs/veltrion-team-boardroom.jpg') }}"
            onerror="this.onerror=null;this.src='{{ asset('public/assets/themes/prius/assets/images/banner/veltrion-hero.jpg') }}';"
            alt="Veltrion Capital Executive Boardroom"
          >
        </div>
      </div>
    </div>

    <!-- Leadership & Departments Grid -->
    <div id="leadership-grid" class="text-center mb-4">
      <span class="vc-section-eyebrow">GOVERNANCE &amp; OPERATIONS</span>
      <h3 style="color: #FFFFFF !important; font-size: 1.75rem; font-weight: 700;">Our Leadership &amp; Departments</h3>
    </div>

    @php
      $leaders = [
        [
          'role' => 'Chief Executive Officer (CEO)',
          'img' => 'veltrion-ceo.jpg',
          'desc' => 'Provides strategic leadership, oversees company operations, and guides the long-term direction of Veltrion Capital.'
        ],
        [
          'role' => 'Chief Financial Officer (CFO)',
          'img' => 'veltrion-cfo.jpg',
          'desc' => 'Oversees financial planning, financial reporting, budgeting, and internal financial controls.'
        ],
        [
          'role' => 'Head of Investment Management',
          'img' => 'veltrion-investments.jpg',
          'desc' => 'Oversees investment research, portfolio allocation, market analysis, and investment risk monitoring.'
        ],
        [
          'role' => 'Chief Technology Officer (CTO)',
          'img' => 'veltrion-cto.jpg',
          'desc' => 'Oversees the digital platform, technical infrastructure, software development, and cybersecurity coordination.'
        ],
        [
          'role' => 'Head of Compliance & Risk',
          'img' => 'veltrion-compliance.jpg',
          'desc' => 'Oversees compliance policies, customer verification, regulatory monitoring, and risk controls.'
        ],
        [
          'role' => 'Head of Client Relations',
          'img' => 'veltrion-relations.jpg',
          'desc' => 'Coordinates customer support, client communication, and service quality.'
        ]
      ];
    @endphp

    <div class="row g-4">
      @foreach ($leaders as $leader)
      <div class="col-md-6 col-lg-4">
        <div class="vc-team-card">
          <img
            src="{{ asset('public/assets/imgs/' . $leader['img']) }}"
            onerror="this.onerror=null;this.src='{{ asset('files/teams/user.png') }}';"
            alt="{{ $leader['role'] }}"
            class="vc-team-avatar"
          >
          <div class="vc-team-body">
            <h4 class="vc-team-role">{{ $leader['role'] }}</h4>
            <p class="vc-team-desc">{{ $leader['desc'] }}</p>
          </div>
        </div>
      </div>
      @endforeach
    </div>

    <!-- Team Commitment Card -->
    <div class="vc-team-commitment">
      <h4 style="color: #D4A853 !important; font-size: 1rem; font-weight: 700; letter-spacing: 0.06em; text-transform: uppercase; margin-bottom: 8px;">
        Our Team Commitment
      </h4>
      <p style="color: #E2E8F0 !important; font-size: 0.96rem; line-height: 1.65; margin: 0;">
        We are committed to building a culture of integrity, accountability, innovation, and responsible financial management. Every department has an important role in supporting the company's standards and objectives.
      </p>
    </div>
  </div>
</section>
