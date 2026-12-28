<style>
  .vc-plans-section {
    background-color: #0B1320;
    padding: 80px 0;
    border-bottom: 1px solid #1F2E47;
  }

  .vc-section-eyebrow {
    display: inline-block;
    color: #D4A853 !important;
    font-size: 0.78rem;
    font-weight: 700;
    letter-spacing: 0.16em;
    text-transform: uppercase;
    margin-bottom: 10px;
  }

  .vc-section-title {
    color: #FFFFFF !important;
    font-size: clamp(1.75rem, 3.5vw, 2.5rem);
    font-weight: 700;
    margin-bottom: 12px;
  }

  .vc-section-desc {
    color: #94A3B8 !important;
    font-size: 1rem;
    max-width: 620px;
    margin: 0 auto 44px;
  }

  .vc-plan-card {
    background-color: #131E30;
    border: 1px solid #1F2E47;
    border-radius: 16px;
    padding: 28px 24px;
    height: 100%;
    display: flex;
    flex-direction: column;
    justify-content: space-between;
    transition: all 0.25s ease;
  }

  .vc-plan-card:hover {
    background-color: #18263D;
    border-color: #D4A853;
    transform: translateY(-4px);
    box-shadow: 0 18px 36px rgba(0, 0, 0, 0.35);
  }

  .vc-plan-badge {
    display: inline-block;
    background-color: rgba(212, 168, 83, 0.14);
    color: #D4A853 !important;
    font-size: 0.8rem;
    font-weight: 700;
    letter-spacing: 0.08em;
    text-transform: uppercase;
    padding: 6px 12px;
    border-radius: 6px;
    margin-bottom: 18px;
  }

  .vc-plan-rate {
    color: #FFFFFF !important;
    font-size: 2.25rem;
    font-weight: 700;
    line-height: 1.1;
    margin-bottom: 6px;
  }

  .vc-plan-duration {
    color: #94A3B8 !important;
    font-size: 0.88rem;
    margin-bottom: 22px;
    padding-bottom: 18px;
    border-bottom: 1px solid #1F2E47;
  }

  .vc-plan-specs {
    list-style: none;
    padding: 0;
    margin: 0 0 26px;
  }

  .vc-plan-specs li {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 9px 0;
    border-bottom: 1px solid rgba(31, 46, 71, 0.6);
    font-size: 0.92rem;
  }

  .vc-plan-specs li:last-child {
    border-bottom: none;
  }

  .vc-spec-label {
    color: #94A3B8 !important;
  }

  .vc-spec-value {
    color: #FFFFFF !important;
    font-weight: 600;
  }
</style>

@foreach ($view_data['sections']->where('name', 'plans') as $section)
<section id="plans" class="vc-plans-section">
  <div class="container">
    <div class="text-center">
      <span class="vc-section-eyebrow">STRUCTURED PORTFOLIOS</span>
      <h2 class="vc-section-title">{!! json_decode($section->content)->section_heading !!}</h2>
      <div class="vc-section-desc">
        {!! json_decode($section->content)->section_text !!}
      </div>
    </div>

    <div class="row g-4 justify-content-center">
      @foreach ($view_data['plans'] as $plan)
      <div class="col-lg-4 col-xl-3 col-md-6">
        <div class="vc-plan-card">
          <div>
            <span class="vc-plan-badge">{{ $plan->name }}</span>
            <div class="vc-plan-rate">
              @if ($plan->return_type == 'fixed')
                {{ formatAmount($plan->return) }}
              @else
                {{ $plan->return . '%' }}
              @endif
            </div>
            <div class="vc-plan-duration">
              After
              @if ($plan->duration < 2)
                {{ $plan->duration . ' ' . $plan->duration_type }}
              @else
                {{ $plan->duration . ' ' . $plan->duration_type . 's' }}
              @endif
            </div>

            <ul class="vc-plan-specs">
              @if ($plan->amount_type == 'fixed')
                <li>
                  <span class="vc-spec-label">Investment</span>
                  <span class="vc-spec-value">{{ formatAmount($plan->min_amount) }}</span>
                </li>
              @else
                <li>
                  <span class="vc-spec-label">Minimum</span>
                  <span class="vc-spec-value">{{ formatAmount($plan->min_amount) }}</span>
                </li>
                <li>
                  <span class="vc-spec-label">Maximum</span>
                  <span class="vc-spec-value">{{ formatAmount($plan->max_amount) }}</span>
                </li>
              @endif
              <li>
                <span class="vc-spec-label">Payout Interval</span>
                <span class="vc-spec-value">{{ ucwords($plan->return_interval) }}</span>
              </li>
              <li>
                <span class="vc-spec-label">Total Return</span>
                <span class="vc-spec-value" style="color: #D4A853 !important;">
                  @if ($plan->return_type == 'fixed')
                    {{ formatAmount($plan->return) . ' + Capital' }}
                  @else
                    {{ $plan->return . '% + Capital' }}
                  @endif
                </span>
              </li>
            </ul>
          </div>

          <a href="{{ route('user.investments.new') }}" class="vc-btn-gold w-100">Invest Now</a>
        </div>
      </div>
      @endforeach
    </div>
  </div>
</section>
@endforeach
