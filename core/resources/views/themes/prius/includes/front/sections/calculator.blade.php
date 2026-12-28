<style>
  .vc-calc-box {
    background-color: #131E30;
    border: 1px solid #1F2E47;
    border-radius: 16px;
    padding: 32px;
  }
  .vc-calc-label {
    color: #E2E8F0 !important;
    font-size: 0.88rem;
    font-weight: 600;
    margin-bottom: 8px;
    display: block;
  }
  .vc-calc-input, .vc-calc-select {
    background-color: #0B1320 !important;
    border: 1px solid #1F2E47 !important;
    color: #FFFFFF !important;
    border-radius: 10px;
    padding: 12px 14px;
    width: 100%;
    font-size: 0.95rem;
  }
  .vc-calc-input:focus, .vc-calc-select:focus {
    outline: none;
    border-color: #D4A853 !important;
  }
  .vc-calc-result-card {
    background-color: #0B1320;
    border: 1px solid #1F2E47;
    border-radius: 12px;
    padding: 18px 20px;
    margin-bottom: 14px;
  }
  .vc-calc-result-label {
    color: #94A3B8 !important;
    font-size: 0.84rem;
    margin-bottom: 4px;
  }
  .vc-calc-result-val {
    color: #FFFFFF !important;
    font-size: 1.5rem;
    font-weight: 700;
    margin: 0;
  }
  .vc-calc-hint {
    color: #D4A853 !important;
    font-size: 0.82rem;
    margin-top: 6px;
  }
</style>

<section id="calculator" class="vc-section-dark">
  <div class="container">
    <div class="text-center mb-5">
      <span class="vc-section-eyebrow">PROFIT CALCULATOR</span>
      <h2 class="vc-section-title">Calculate Your Plan Return</h2>
      <p style="color: #94A3B8 !important; max-width: 620px; margin: 0 auto;">
        Select an investment plan and enter your amount to calculate your expected return based on the plan's published terms.
      </p>
    </div>

    <div class="row justify-content-center">
      <div class="col-lg-10">
        <div class="vc-calc-box">
          <div class="row g-4 align-items-center">
            <div class="col-lg-6">
              <div class="mb-3">
                <label class="vc-calc-label" for="vcPlanSelect">Select Investment Plan</label>
                <select id="vcPlanSelect" class="vc-calc-select" onchange="vcOnPlanChange()">
                  @foreach ($view_data['plans'] as $plan)
                    <option
                      value="{{ $plan->id }}"
                      data-name="{{ $plan->name }}"
                      data-return="{{ $plan->return }}"
                      data-return-type="{{ $plan->return_type }}"
                      data-amount-type="{{ $plan->amount_type }}"
                      data-min="{{ $plan->min_amount }}"
                      data-max="{{ $plan->max_amount }}"
                      data-duration="{{ $plan->duration }}"
                      data-duration-type="{{ $plan->duration_type }}"
                      data-interval="{{ ucwords($plan->return_interval) }}"
                    >
                      {{ $plan->name }} ({{ $plan->return_type == 'fixed' ? formatAmount($plan->return) : $plan->return . '%' }} after {{ $plan->duration }} {{ $plan->duration < 2 ? $plan->duration_type : $plan->duration_type . 's' }})
                    </option>
                  @endforeach
                </select>
                <div id="vcPlanLimitHint" class="vc-calc-hint"></div>
              </div>

              <div class="mb-4">
                <label class="vc-calc-label" for="vcPlanAmount">Investment Amount (USD)</label>
                <input id="vcPlanAmount" type="number" class="vc-calc-input" value="100" min="0" step="any" oninput="vcCalcPlanReturn()">
                <div id="vcAmountWarning" style="color: #F87171; font-size: 0.82rem; margin-top: 6px; display: none;"></div>
              </div>

              <a href="{{ route('user.investments.new') }}" class="vc-btn-gold w-100">Invest in Selected Plan</a>
            </div>

            <div class="col-lg-6">
              <div class="vc-calc-result-card">
                <div class="vc-calc-result-label">Plan Rate &amp; Duration</div>
                <div id="vcResPlanRate" class="vc-calc-result-val" style="font-size: 1.25rem;">--</div>
              </div>

              <div class="vc-calc-result-card">
                <div class="vc-calc-result-label">Net Profit</div>
                <div id="vcResPlanProfit" class="vc-calc-result-val" style="color: #D4A853 !important;">USD 0.00</div>
              </div>

              <div class="vc-calc-result-card" style="margin-bottom: 0;">
                <div class="vc-calc-result-label">Total Return (Profit + Capital)</div>
                <div id="vcResPlanTotal" class="vc-calc-result-val">USD 0.00</div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<script>
  function vcFmtUsd(val) {
    return 'USD ' + Number(val).toLocaleString('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
  }

  function vcOnPlanChange() {
    var sel = document.getElementById('vcPlanSelect');
    if (!sel || !sel.options.length) return;
    var opt = sel.options[sel.selectedIndex];
    var amtType = opt.getAttribute('data-amount-type');
    var minAmt = parseFloat(opt.getAttribute('data-min')) || 0;
    var maxAmt = parseFloat(opt.getAttribute('data-max')) || 0;
    var amtInput = document.getElementById('vcPlanAmount');
    var hint = document.getElementById('vcPlanLimitHint');

    if (amtType === 'fixed') {
      amtInput.value = minAmt;
      amtInput.readOnly = true;
      hint.textContent = 'Fixed investment amount: ' + vcFmtUsd(minAmt);
    } else {
      amtInput.readOnly = false;
      amtInput.value = minAmt;
      hint.textContent = 'Allowed range: ' + vcFmtUsd(minAmt) + ' – ' + vcFmtUsd(maxAmt);
    }
    vcCalcPlanReturn();
  }

  function vcCalcPlanReturn() {
    var sel = document.getElementById('vcPlanSelect');
    if (!sel || !sel.options.length) return;
    var opt = sel.options[sel.selectedIndex];
    var retVal = parseFloat(opt.getAttribute('data-return')) || 0;
    var retType = opt.getAttribute('data-return-type');
    var amtType = opt.getAttribute('data-amount-type');
    var minAmt = parseFloat(opt.getAttribute('data-min')) || 0;
    var maxAmt = parseFloat(opt.getAttribute('data-max')) || 0;
    var dur = opt.getAttribute('data-duration');
    var durType = opt.getAttribute('data-duration-type');
    var interval = opt.getAttribute('data-interval');

    var amount = parseFloat(document.getElementById('vcPlanAmount').value) || 0;
    var warn = document.getElementById('vcAmountWarning');

    if (amtType !== 'fixed' && (amount < minAmt || amount > maxAmt)) {
      warn.style.display = 'block';
      warn.textContent = 'Please enter an amount between ' + vcFmtUsd(minAmt) + ' and ' + vcFmtUsd(maxAmt) + '.';
    } else {
      warn.style.display = 'none';
    }

    var profit = (retType === 'fixed') ? retVal : (amount * (retVal / 100));
    var total = amount + profit;
    var durLabel = dur + ' ' + (parseInt(dur) < 2 ? durType : durType + 's');
    var rateLabel = (retType === 'fixed' ? vcFmtUsd(retVal) : retVal + '%') + ' / ' + durLabel + ' (' + interval + ')';

    document.getElementById('vcResPlanRate').textContent = rateLabel;
    document.getElementById('vcResPlanProfit').textContent = vcFmtUsd(profit);
    document.getElementById('vcResPlanTotal').textContent = vcFmtUsd(total);
  }

  document.addEventListener('DOMContentLoaded', vcOnPlanChange);
</script>
