<?php
$page_title = 'Partner With Us - Support Our Mission';
$page_description = 'Choose a secure multi-currency giving option to support medical missions, healthcare outreach, and Gospel-centered service.';
require_once __DIR__ . '/includes/payment_helpers.php';
?>
<?php $hero_enable = false; ?>
<?php include __DIR__ . '/includes/header.php'; ?>
<?php
$paypalAction = PAYPAL_USE_SANDBOX ? 'https://www.sandbox.paypal.com/cgi-bin/webscr' : 'https://www.paypal.com/cgi-bin/webscr';
$paypalNotifyUrl = payment_absolute_url('api/paypal/ipn.php');
$paypalReturnUrl = filter_var(PAYPAL_RETURN_URL, FILTER_VALIDATE_URL) ? PAYPAL_RETURN_URL : payment_absolute_url(ltrim(PAYPAL_RETURN_URL, '/'));
$paypalCancelUrl = filter_var(PAYPAL_CANCEL_URL, FILTER_VALIDATE_URL) ? PAYPAL_CANCEL_URL : payment_absolute_url(ltrim(PAYPAL_CANCEL_URL, '/'));
$gatewayAvailability = [
  'paypal' => [
    'enabled' => (bool) PAYPAL_BUSINESS_EMAIL,
    'one_time' => (bool) PAYPAL_BUSINESS_EMAIL,
    'recurring' => (bool) PAYPAL_BUSINESS_EMAIL,
  ],
  'paystack' => [
    'enabled' => (bool) PAYSTACK_SECRET_KEY,
    'one_time' => (bool) PAYSTACK_SECRET_KEY,
    'recurring' => [
      'NGN' => (bool) PAYSTACK_SECRET_KEY,
      'USD' => false,
      'GBP' => false,
      'EUR' => false,
    ],
  ],
  'flutterwave' => [
    'enabled' => (bool) FLUTTERWAVE_SECRET_KEY,
    'one_time' => (bool) FLUTTERWAVE_SECRET_KEY,
    'recurring' => [
      'NGN' => payment_flutterwave_plan_for_currency('NGN') !== '',
      'USD' => payment_flutterwave_plan_for_currency('USD') !== '',
      'GBP' => payment_flutterwave_plan_for_currency('GBP') !== '',
      'EUR' => payment_flutterwave_plan_for_currency('EUR') !== '',
    ],
  ],
];
?>

<section id="giving-guide" class="relative overflow-hidden bg-slate-950 text-white">
  <div class="absolute inset-0 opacity-20" style="background-image: url('<?php echo url('assets/images/hero4.jpg'); ?>'); background-size: cover; background-position: center;"></div>
  <div class="absolute inset-0 bg-gradient-to-br from-slate-950 via-slate-900/95 to-blue-950/95"></div>
  <div class="relative mx-auto max-w-7xl px-4 py-8 md:py-10">
    <div class="mb-6 flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
      <div>
        <div class="inline-flex items-center gap-2 rounded-full border border-white/15 bg-white/10 px-3 py-1.5 text-xs font-semibold uppercase tracking-[0.18em] text-blue-100">
          <span class="h-2 w-2 rounded-full bg-emerald-400"></span> Giving options
        </div>
        <h1 class="mt-3 text-3xl font-bold leading-tight md:text-4xl">Support missions and compassionate care</h1>
        <p class="mt-2 max-w-3xl text-sm leading-relaxed text-slate-300 md:text-base">Choose an available channel below. Online checkout currently supports NGN through Paystack.</p>
      </div>
      <a href="#donate-now" class="inline-flex shrink-0 items-center justify-center rounded-xl px-5 py-3 font-semibold text-white shadow-lg transition hover:opacity-90" style="background: <?php echo RCN_GRADIENT; ?>;">Donate online</a>
    </div>

    <div id="giving-options" class="grid gap-3 sm:grid-cols-2 xl:grid-cols-4">
      <article class="rounded-2xl border border-white/10 bg-white p-5 text-slate-900 shadow-lg">
        <div class="flex items-center justify-between gap-3">
          <h2 class="text-lg font-bold">Online giving</h2>
          <span class="rounded-full bg-emerald-100 px-2.5 py-1 text-xs font-bold text-emerald-800">Available</span>
        </div>
        <div class="mt-3 rounded-xl bg-emerald-50 p-3">
          <div class="flex items-center justify-between gap-2"><span class="font-semibold text-emerald-950">Paystack</span><span class="text-xs font-semibold text-emerald-700">NGN</span></div>
          <p class="mt-1 text-xs text-emerald-900">One-time and monthly checkout</p>
        </div>
        <div class="mt-2 flex items-center justify-between gap-2 rounded-xl bg-slate-50 px-3 py-2"><span class="text-sm font-medium text-slate-700">PayPal</span><span class="rounded-full bg-amber-100 px-2 py-1 text-[11px] font-semibold text-amber-800">Coming soon</span></div>
        <div class="mt-2 flex items-center justify-between gap-2 rounded-xl bg-slate-50 px-3 py-2"><span class="text-sm font-medium text-slate-700">Flutterwave</span><span class="rounded-full bg-amber-100 px-2 py-1 text-[11px] font-semibold text-amber-800">Coming soon</span></div>
      </article>

      <article class="rounded-2xl border border-white/10 bg-white p-5 text-slate-900 shadow-lg">
        <div class="flex items-center justify-between gap-3"><h2 class="text-lg font-bold">Interac e-Transfer</h2><span class="rounded-full bg-emerald-100 px-2.5 py-1 text-xs font-bold text-emerald-800">Canada</span></div>
        <p class="mt-2 text-sm text-slate-600">Send your donation to this email address.</p>
        <div class="mt-4 break-all rounded-xl border border-slate-200 bg-slate-50 px-3 py-3 text-sm font-semibold text-slate-900">rcnmedicalmissions@gmail.com</div>
        <button type="button" class="mt-3 w-full rounded-xl bg-emerald-800 px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-emerald-900 focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:ring-offset-2" onclick="copyText('rcnmedicalmissions@gmail.com', 'Interac email copied')">Copy email</button>
      </article>

      <article class="rounded-2xl border border-white/10 bg-white p-5 text-slate-900 shadow-lg">
        <div class="flex items-center justify-between gap-3"><h2 class="text-lg font-bold">Zelle</h2><span class="rounded-full bg-blue-100 px-2.5 py-1 text-xs font-bold text-blue-800">USA</span></div>
        <p class="mt-2 text-sm text-slate-600">Send your donation to this email address.</p>
        <div class="mt-4 break-all rounded-xl border border-slate-200 bg-slate-50 px-3 py-3 text-sm font-semibold text-slate-900">rcnmedicalmissions@gmail.com</div>
        <button type="button" class="mt-3 w-full rounded-xl bg-blue-800 px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-blue-900 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2" onclick="copyText('rcnmedicalmissions@gmail.com', 'Zelle email copied')">Copy email</button>
      </article>

      <article class="rounded-2xl border border-white/10 bg-white p-5 text-slate-900 shadow-lg">
        <div class="flex items-center justify-between gap-3"><h2 class="text-lg font-bold">TapTap / LemFi</h2><span class="rounded-full bg-violet-100 px-2.5 py-1 text-xs font-bold text-violet-800">Transfer</span></div>
        <p class="mt-2 text-sm text-slate-600">Use these recipient details in the app.</p>
        <dl class="mt-3 space-y-2 text-sm">
          <div class="flex justify-between gap-2"><dt class="text-slate-500">Bank</dt><dd class="font-semibold text-slate-900">First Bank</dd></div>
          <div class="flex justify-between gap-2"><dt class="text-slate-500">Account name</dt><dd class="text-right font-semibold text-slate-900">RCN Medical Center Ltd/gte</dd></div>
          <div class="flex justify-between gap-2"><dt class="text-slate-500">Account no.</dt><dd class="font-mono font-bold tracking-wide text-slate-950">2045571486</dd></div>
        </dl>
        <button type="button" class="mt-3 w-full rounded-xl bg-violet-800 px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-violet-900 focus:outline-none focus:ring-2 focus:ring-violet-500 focus:ring-offset-2" onclick="copyText('First Bank | RCN Medical Center Ltd/gte | 2045571486', 'TapTap / LemFi bank details copied')">Copy bank details</button>
      </article>
    </div>

    <div class="mt-3 rounded-2xl border border-white/10 bg-white p-5 text-slate-900 shadow-lg sm:p-6">
      <div class="flex flex-col gap-2 sm:flex-row sm:items-start sm:justify-between">
        <div>
          <h2 class="text-lg font-bold">Direct bank transfer</h2>
          <p class="mt-1 text-sm text-slate-600">Guaranty Trust Bank · RCN MEDICAL CENTER LTDGTE · SWIFT GTBINGLA</p>
        </div>
        <span class="w-fit rounded-full bg-slate-100 px-3 py-1 text-xs font-semibold text-slate-600">Manual option</span>
      </div>
      <div class="mt-4 grid gap-2 sm:grid-cols-2 lg:grid-cols-4">
        <div class="flex items-center justify-between gap-2 rounded-xl border border-slate-200 bg-slate-50 px-3 py-2"><div><div class="text-xs font-bold uppercase tracking-wide text-slate-500">NGN</div><div class="font-mono font-bold text-slate-950">3003878404</div></div><button type="button" class="text-xs font-semibold text-blue-700 hover:underline" onclick="copyText('GUARANTY TRUST BANK | RCN MEDICAL CENTER LTDGTE | 3003878404 | SWIFT: GTBINGLA', 'NGN details copied')">Copy</button></div>
        <div class="flex items-center justify-between gap-2 rounded-xl border border-slate-200 bg-slate-50 px-3 py-2"><div><div class="text-xs font-bold uppercase tracking-wide text-slate-500">USD</div><div class="font-mono font-bold text-slate-950">3003878428</div></div><button type="button" class="text-xs font-semibold text-blue-700 hover:underline" onclick="copyText('GUARANTY TRUST BANK | RCN MEDICAL CENTER LTDGTE | 3003878428 | SWIFT: GTBINGLA', 'USD details copied')">Copy</button></div>
        <div class="flex items-center justify-between gap-2 rounded-xl border border-slate-200 bg-slate-50 px-3 py-2"><div><div class="text-xs font-bold uppercase tracking-wide text-slate-500">GBP</div><div class="font-mono font-bold text-slate-950">3003878318</div></div><button type="button" class="text-xs font-semibold text-blue-700 hover:underline" onclick="copyText('GUARANTY TRUST BANK | RCN MEDICAL CENTER LTDGTE | 3003878318 | SWIFT: GTBINGLA', 'GBP details copied')">Copy</button></div>
        <div class="flex items-center justify-between gap-2 rounded-xl border border-slate-200 bg-slate-50 px-3 py-2"><div><div class="text-xs font-bold uppercase tracking-wide text-slate-500">EUR</div><div class="font-mono font-bold text-slate-950">3003878291</div></div><button type="button" class="text-xs font-semibold text-blue-700 hover:underline" onclick="copyText('GUARANTY TRUST BANK | RCN MEDICAL CENTER LTDGTE | 3003878291 | SWIFT: GTBINGLA', 'EUR details copied')">Copy</button></div>
      </div>
    </div>
  </div>
</section>

<section id="donate-now" class="bg-gradient-to-br from-slate-50 via-white to-blue-50 py-20">
  <div class="max-w-7xl mx-auto px-4">
    <div class="grid xl:grid-cols-[1.2fr_0.8fr] gap-8">
      <div class="rounded-3xl border border-slate-200 bg-white shadow-2xl shadow-slate-200/60 overflow-hidden">
        <div class="border-b border-slate-200 bg-slate-950 px-8 py-7 text-white">
          <div class="text-sm uppercase tracking-[0.25em] text-blue-200 mb-2">Donation Planner</div>
          <h2 class="text-3xl font-bold">Choose Amount, Currency, Frequency, and Gateway</h2>
          <p class="text-slate-300 mt-3">We only show gateways that fit your current selection and account setup.</p>
        </div>
        <div class="p-8">
          <form id="donationForm" class="space-y-8">
            <div class="grid md:grid-cols-2 gap-5">
              <div>
                <label for="donorName" class="block text-sm font-semibold text-slate-700 mb-2">Full Name</label>
                <input id="donorName" name="name" type="text" placeholder="Your full name" class="w-full rounded-2xl border border-slate-300 px-4 py-3 text-slate-900 focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-200">
              </div>
              <div>
                <label for="donorEmail" class="block text-sm font-semibold text-slate-700 mb-2">Email Address</label>
                <input id="donorEmail" name="email" type="email" required placeholder="you@example.com" class="w-full rounded-2xl border border-slate-300 px-4 py-3 text-slate-900 focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-200">
              </div>
            </div>

            <div>
              <div class="block text-sm font-semibold text-slate-700 mb-3">Donation Type</div>
              <div class="grid sm:grid-cols-2 gap-3" id="typeSelector">
                <button type="button" class="donation-toggle active rounded-2xl border border-slate-300 px-5 py-4 text-left transition" data-group="type" data-value="one_time">
                  <span class="block text-sm font-semibold text-slate-900">One-Time Gift</span>
                  <span class="mt-1 block text-sm text-slate-500">Give once right now.</span>
                </button>
                <button type="button" class="donation-toggle rounded-2xl border border-slate-300 px-5 py-4 text-left transition" data-group="type" data-value="recurring">
                  <span class="block text-sm font-semibold text-slate-900">Monthly Partnership</span>
                  <span class="mt-1 block text-sm text-slate-500">Support the mission every month.</span>
                </button>
              </div>
            </div>

            <div>
              <div class="block text-sm font-semibold text-slate-700 mb-3">Currency</div>
              <div class="grid grid-cols-2 md:grid-cols-4 gap-3" id="currencySelector">
                <button type="button" class="currency-toggle active rounded-2xl border border-slate-300 px-4 py-4 font-semibold text-slate-800 transition" data-currency="NGN">NGN</button>
                <button type="button" class="currency-toggle cursor-not-allowed rounded-2xl border border-slate-200 bg-slate-100 px-4 py-4 font-semibold text-slate-400 opacity-70" data-currency="USD" disabled aria-disabled="true" title="USD online donations are coming soon">USD <span class="block text-xs font-normal">Coming soon</span></button>
                <button type="button" class="currency-toggle cursor-not-allowed rounded-2xl border border-slate-200 bg-slate-100 px-4 py-4 font-semibold text-slate-400 opacity-70" data-currency="GBP" disabled aria-disabled="true" title="GBP online donations are coming soon">GBP <span class="block text-xs font-normal">Coming soon</span></button>
                <button type="button" class="currency-toggle cursor-not-allowed rounded-2xl border border-slate-200 bg-slate-100 px-4 py-4 font-semibold text-slate-400 opacity-70" data-currency="EUR" disabled aria-disabled="true" title="EUR online donations are coming soon">EUR <span class="block text-xs font-normal">Coming soon</span></button>
              </div>
            </div>

            <div>
              <div class="flex items-center justify-between mb-3">
                <label for="donationAmount" class="block text-sm font-semibold text-slate-700">Donation Amount</label>
                <span id="amountHint" class="text-sm text-slate-500">Recommended amounts change with currency.</span>
              </div>
              <div class="relative">
                <span id="amountCurrencyPrefix" class="absolute left-4 top-1/2 -translate-y-1/2 text-slate-500 font-semibold">NGN</span>
                <input id="donationAmount" name="amount" type="number" min="1" step="0.01" required class="w-full rounded-2xl border border-slate-300 pl-20 pr-4 py-4 text-lg text-slate-900 focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-200" placeholder="10000">
              </div>
              <div id="amountSuggestions" class="mt-3 flex flex-wrap gap-2"></div>
            </div>

            <div>
              <div class="block text-sm font-semibold text-slate-700 mb-3">Available Gateways</div>
              <div id="gatewayOptions" class="space-y-3"></div>
              <p id="gatewaySummary" class="mt-3 text-sm text-slate-600"></p>
            </div>

            <div class="rounded-2xl border border-slate-200 bg-slate-50 p-4 text-sm text-slate-600">
              Your donation is processed through secure checkout, and you will see confirmation after payment is successfully completed.
            </div>

            <div class="flex flex-wrap items-center gap-4">
              <button type="submit" id="donationSubmit" class="inline-flex items-center justify-center rounded-2xl px-7 py-4 font-semibold text-white shadow-lg hover:opacity-95" style="background: <?php echo RCN_GRADIENT; ?>;">
                Continue To Secure Checkout
              </button>
              <span class="text-sm text-slate-500">Other giving channels and bank details are shown at the top of this page.</span>
            </div>
          </form>
        </div>
      </div>

      <div class="space-y-6">
        <div class="rounded-3xl border border-slate-200 bg-slate-950 p-7 text-white shadow-lg">
          <div class="text-sm uppercase tracking-[0.2em] text-blue-200 mb-3">Monthly Impact</div>
          <div class="space-y-3">
            <div class="rounded-2xl bg-white/10 p-4">Equivalent of a steady supply of medicines, consumables, and patient support for outreach clinics.</div>
            <div class="rounded-2xl bg-white/10 p-4">Supports training, mission logistics, and continuity for local healthcare partnerships.</div>
            <div class="rounded-2xl bg-white/10 p-4">Helps the team respond faster to urgent and seasonal medical needs.</div>
          </div>
        </div>
        <div class="rounded-3xl border border-slate-200 bg-slate-50 p-7 shadow-lg">
          <div class="text-sm uppercase tracking-[0.2em] text-blue-700 mb-3">Why Monthly Giving</div>
          <h3 class="text-2xl font-bold text-slate-900 mb-4">Predictable Support Creates Sustainable Impact</h3>
          <div class="space-y-3 text-sm leading-relaxed text-slate-600">
            <p>Monthly partners help us plan mission schedules, stock medical supplies, and sustain outreach beyond one-off campaigns.</p>
            <p>Recurring giving also helps the team commit to follow-up care, volunteer coordination, and community health support with confidence.</p>
          </div>
        </div>
        <div class="rounded-3xl border border-slate-200 bg-slate-950 p-7 text-white shadow-lg">
          <div class="text-sm uppercase tracking-[0.2em] text-blue-200 mb-4">Questions</div>
          <div class="space-y-4 text-slate-200">
            <div>
              <div class="font-semibold text-white mb-1">Is my donation secure?</div>
              <p class="text-sm">Paystack sends online donations through secure checkout, and successful payments are re-verified server-side before confirmation.</p>
            </div>
            <div>
              <div class="font-semibold text-white mb-1">Which gateway should I use internationally?</div>
              <p class="text-sm">Online checkout currently supports NGN through Paystack. For international donations, use one of the direct giving options or bank transfer details above.</p>
            </div>
            <div>
              <div class="font-semibold text-white mb-1">Can I still give by transfer?</div>
              <p class="text-sm">Yes. Manual bank transfer details for NGN, USD, GBP, and EUR remain available at the top of this page.</p>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<script>
  (function() {
    if (!window.Swal) {
      const script = document.createElement('script');
      script.src = 'https://cdn.jsdelivr.net/npm/sweetalert2@11';
      document.head.appendChild(script);
    }

    const state = {
      type: 'one_time',
      currency: 'NGN',
      gateway: null
    };
    const onlineCurrencies = ['NGN'];

    const supportMatrix = {
      one_time: {
        NGN: ['paystack', 'flutterwave'],
        USD: ['flutterwave', 'paypal'],
        GBP: ['flutterwave', 'paypal'],
        EUR: ['flutterwave', 'paypal']
      },
      recurring: {
        NGN: ['flutterwave', 'paystack'],
        USD: ['flutterwave', 'paypal'],
        GBP: ['flutterwave', 'paypal'],
        EUR: ['flutterwave', 'paypal']
      }
    };

    const gatewayAvailability = <?php echo json_encode($gatewayAvailability, JSON_UNESCAPED_SLASHES); ?>;
    const paypalConfig = {
      action: <?php echo json_encode($paypalAction); ?>,
      business: <?php echo json_encode(PAYPAL_BUSINESS_EMAIL); ?>,
      notifyUrl: <?php echo json_encode($paypalNotifyUrl); ?>,
      returnUrl: <?php echo json_encode($paypalReturnUrl); ?>,
      cancelUrl: <?php echo json_encode($paypalCancelUrl); ?>
    };

    const amountPresets = {
      NGN: { one_time: [5000, 10000, 25000, 50000], recurring: [5000, 10000, 20000, 50000] },
      USD: { one_time: [25, 50, 100, 250], recurring: [15, 25, 50, 100] },
      GBP: { one_time: [20, 50, 100, 200], recurring: [10, 25, 50, 100] },
      EUR: { one_time: [20, 50, 100, 200], recurring: [10, 25, 50, 100] }
    };

    const gatewayMeta = {
      paypal: {
        title: 'PayPal',
        badge: 'Global',
        border: 'border-blue-200',
        bg: 'bg-blue-50',
        text: 'Best for USD, GBP, and EUR international donor familiarity and broad donor comfort.'
      },
      paystack: {
        title: 'Paystack',
        badge: 'Nigeria-first',
        border: 'border-emerald-200',
        bg: 'bg-emerald-50',
        text: 'Best for NGN donations, including flexible monthly giving with saved card authorization.'
      },
      flutterwave: {
        title: 'Flutterwave',
        badge: 'Multi-currency',
        border: 'border-purple-200',
        bg: 'bg-purple-50',
        text: 'Best for strong international card and multi-currency coverage.'
      }
    };

    const donationForm = document.getElementById('donationForm');
    const donationAmount = document.getElementById('donationAmount');
    const amountPrefix = document.getElementById('amountCurrencyPrefix');
    const amountHint = document.getElementById('amountHint');
    const amountSuggestions = document.getElementById('amountSuggestions');
    const gatewayOptions = document.getElementById('gatewayOptions');
    const gatewaySummary = document.getElementById('gatewaySummary');
    const submitButton = document.getElementById('donationSubmit');

    function notify(icon, title, text) {
      if (window.Swal) {
        Swal.fire({ icon, title, text, confirmButtonColor: '#2563eb' });
      } else {
        window.alert(title + (text ? ': ' + text : ''));
      }
    }

    function toast(message) {
      if (window.Swal) {
        const Toast = Swal.mixin({
          toast: true,
          position: 'top-end',
          showConfirmButton: false,
          timer: 2400,
          timerProgressBar: true
        });
        Toast.fire({ icon: 'success', title: message });
      }
    }

    function copyText(value, message) {
      navigator.clipboard.writeText(value).then(function() {
        toast(message || 'Copied');
      }).catch(function() {
        notify('error', 'Copy failed', 'Please copy the details manually.');
      });
    }

    window.copyText = copyText;

    function getGatewayCards() {
      const base = supportMatrix[state.type][state.currency] || [];
      return base.map(function(gateway) {
        const config = gatewayAvailability[gateway] || {};
        let available = false;
        let note = 'Currently unavailable for this option.';

        if (!config.enabled) {
          note = 'Not configured yet.';
        } else if (state.type === 'one_time' && config.one_time) {
          available = true;
          note = 'Available now.';
        } else if (state.type === 'recurring') {
          if (gateway === 'paypal' && config.recurring) {
            available = true;
            note = 'Available now.';
          } else if (config.recurring && config.recurring[state.currency]) {
            available = true;
            note = gateway === 'paystack'
              ? 'Available now. Monthly giving uses a secure first card charge, then reuses the saved authorization for future monthly billing.'
              : 'Available now.';
          } else {
            note = 'Not configured for ' + state.currency + ' monthly giving yet.';
          }
        }

        return {
          gateway: gateway,
          available: available,
          note: note
        };
      }).filter(function(item) { return item.available; });
    }

    function setActiveButton(selector, attribute, value) {
      document.querySelectorAll(selector).forEach(function(button) {
        if (button.disabled) return;
        const isActive = button.getAttribute(attribute) === value;
        button.classList.toggle('active', isActive);
        button.setAttribute('aria-pressed', isActive ? 'true' : 'false');
        if (isActive) {
          button.classList.add('border-slate-950', 'bg-slate-950', 'text-white', 'shadow-lg');
          button.classList.remove('border-slate-300', 'text-slate-800');
        } else {
          button.classList.remove('border-slate-950', 'bg-slate-950', 'text-white', 'shadow-lg');
          button.classList.add('border-slate-300', 'text-slate-800');
        }

        const title = button.querySelector('span.block');
        const description = button.querySelector('span.mt-1');
        if (title) {
          title.classList.toggle('text-white', isActive);
          title.classList.toggle('text-slate-900', !isActive);
        }
        if (description) {
          description.classList.toggle('text-white/75', isActive);
          description.classList.toggle('text-slate-500', !isActive);
        }
      });
    }

    function renderAmountSuggestions() {
      const presets = (amountPresets[state.currency] || {})[state.type] || [];
      amountPrefix.textContent = state.currency;
      amountHint.textContent = state.type === 'recurring'
        ? 'Choose a monthly amount in ' + state.currency + '.'
        : 'Choose a one-time amount in ' + state.currency + '.';
      amountSuggestions.innerHTML = '';
      presets.forEach(function(value) {
        const button = document.createElement('button');
        button.type = 'button';
        button.className = 'rounded-full border border-slate-300 px-4 py-2 text-sm font-semibold text-slate-700 hover:border-blue-500 hover:text-blue-700';
        button.textContent = state.currency + ' ' + value;
        button.addEventListener('click', function() {
          donationAmount.value = value;
        });
        amountSuggestions.appendChild(button);
      });
      if (!donationAmount.value) {
        donationAmount.value = presets[1] || presets[0] || '';
      }
    }

    function renderGateways() {
      const gatewayCards = getGatewayCards();
      const availableGateways = gatewayCards.filter(function(item) { return item.available; }).map(function(item) { return item.gateway; });

      if (!gatewayCards.length) {
        state.gateway = null;
        gatewayOptions.innerHTML = '<div class="rounded-2xl border border-amber-200 bg-amber-50 px-4 py-4 text-sm text-amber-800">Online checkout is unavailable for this selection. Please use the bank transfer options below.</div>';
        gatewaySummary.textContent = 'Bank transfer is available for manual donations.';
        return;
      }

      if (!availableGateways.includes(state.gateway)) {
        state.gateway = availableGateways[0] || null;
      }

      gatewayOptions.innerHTML = gatewayCards.map(function(item) {
        const gateway = item.gateway;
        const meta = gatewayMeta[gateway];
        const checked = state.gateway === gateway;
        const disabled = !item.available;
        return '' +
          '<label class="gateway-card flex items-start gap-4 rounded-2xl border p-4 transition ' + meta.border + ' ' + meta.bg + (disabled ? ' opacity-60 cursor-not-allowed' : ' cursor-pointer') + '">' +
            '<input class="mt-1 h-4 w-4" type="radio" name="gateway" value="' + gateway + '"' + (checked ? ' checked' : '') + (disabled ? ' disabled' : '') + '>' +
            '<div class="flex-1">' +
              '<div class="flex flex-wrap items-center gap-2 mb-1">' +
                '<span class="font-semibold text-slate-900">' + meta.title + '</span>' +
                '<span class="rounded-full bg-white/90 px-2 py-1 text-xs font-semibold text-slate-600">' + meta.badge + '</span>' +
                '<span class="rounded-full px-2 py-1 text-xs font-semibold ' + (item.available ? 'bg-emerald-100 text-emerald-700' : 'bg-amber-100 text-amber-700') + '">' + (item.available ? 'Available' : 'Unavailable') + '</span>' +
              '</div>' +
              '<p class="text-sm text-slate-600">' + meta.text + '</p>' +
              '<p class="mt-2 text-xs ' + (item.available ? 'text-emerald-700' : 'text-amber-700') + '">' + item.note + '</p>' +
            '</div>' +
          '</label>';
      }).join('');

      gatewayOptions.querySelectorAll('input[name="gateway"]').forEach(function(input) {
        input.addEventListener('change', function() {
          state.gateway = this.value;
          renderGatewaySummary();
        });
      });

      renderGatewaySummary();
    }

    function renderGatewaySummary() {
      if (!state.gateway) {
        gatewaySummary.textContent = 'No online gateway is configured for this selection. Please use the bank transfer options below.';
        return;
      }
      const label = gatewayMeta[state.gateway].title;
      const frequency = state.type === 'recurring' ? 'monthly' : 'one-time';
      gatewaySummary.textContent = label + ' is ready for your ' + frequency + ' ' + state.currency + ' donation.';
    }

    function buildPaypalReference() {
      return 'paypal_' + Date.now() + '_' + Math.random().toString(36).slice(2, 8);
    }

    function submitPaypal(data) {
      const reference = buildPaypalReference();
      const custom = JSON.stringify({
        gateway: 'paypal',
        type: state.type,
        currency: state.currency,
        reference: reference
      });
      const form = document.createElement('form');
      form.method = 'post';
      form.action = paypalConfig.action;

      const fields = state.type === 'recurring'
        ? {
            cmd: '_xclick-subscriptions',
            business: paypalConfig.business,
            item_name: 'RCN Mission Hospital Monthly Partnership',
            currency_code: state.currency,
            a3: String(data.amount),
            p3: '1',
            t3: 'M',
            src: '1',
            sra: '1',
            no_note: '1',
            return: paypalConfig.returnUrl,
            cancel_return: paypalConfig.cancelUrl,
            notify_url: paypalConfig.notifyUrl,
            custom: custom
          }
        : {
            cmd: '_donations',
            business: paypalConfig.business,
            item_name: 'RCN Mission Hospital Donation',
            currency_code: state.currency,
            amount: String(data.amount),
            no_shipping: '1',
            return: paypalConfig.returnUrl,
            cancel_return: paypalConfig.cancelUrl,
            notify_url: paypalConfig.notifyUrl,
            custom: custom
          };

      Object.keys(fields).forEach(function(key) {
        const input = document.createElement('input');
        input.type = 'hidden';
        input.name = key;
        input.value = fields[key];
        form.appendChild(input);
      });

      document.body.appendChild(form);
      form.submit();
    }

    async function submitGatewayInit(data) {
      submitButton.disabled = true;
      submitButton.textContent = 'Preparing checkout...';
      try {
        const response = await fetch('<?php echo url('api/payments/init.php'); ?>', {
          method: 'POST',
          headers: { 'Content-Type': 'application/json' },
          body: JSON.stringify({
            gateway: state.gateway,
            type: state.type,
            currency: state.currency,
            amount: data.amount,
            email: data.email,
            name: data.name
          })
        });
        const json = await response.json();
        if (!json || !json.ok || !json.data || !json.data.redirect_url) {
          throw new Error((json && json.data && json.data.error) || 'Unable to initialize checkout.');
        }
        window.location.href = json.data.redirect_url;
      } catch (error) {
        notify('error', 'Checkout error', error.message || 'Unable to initialize payment.');
      } finally {
        submitButton.disabled = false;
        submitButton.textContent = 'Continue To Secure Checkout';
      }
    }

    donationForm.addEventListener('submit', function(event) {
      event.preventDefault();
      const email = document.getElementById('donorEmail').value.trim();
      const name = document.getElementById('donorName').value.trim();
      const amount = parseFloat(donationAmount.value);

      if (!email || !/.+@.+\..+/.test(email)) {
        notify('error', 'Invalid email', 'Please enter a valid email address.');
        return;
      }
      if (!amount || amount <= 0) {
        notify('error', 'Invalid amount', 'Please enter a valid donation amount.');
        return;
      }
      if (!state.gateway) {
        notify('error', 'No gateway available', 'Please use the bank transfer options below.');
        return;
      }

      const payload = { email: email, name: name || 'Donor', amount: amount };
      if (state.gateway === 'paypal') {
        submitPaypal(payload);
        return;
      }
      submitGatewayInit(payload);
    });

    document.querySelectorAll('.donation-toggle').forEach(function(button) {
      button.addEventListener('click', function() {
        state.type = this.dataset.value;
        setActiveButton('.donation-toggle', 'data-value', state.type);
        renderAmountSuggestions();
        renderGateways();
      });
    });

    document.querySelectorAll('.currency-toggle').forEach(function(button) {
      button.addEventListener('click', function() {
        if (this.disabled || !onlineCurrencies.includes(this.dataset.currency)) return;
        state.currency = this.dataset.currency;
        setActiveButton('.currency-toggle', 'data-currency', state.currency);
        renderAmountSuggestions();
        renderGateways();
      });
    });

    setActiveButton('.donation-toggle', 'data-value', state.type);
    setActiveButton('.currency-toggle', 'data-currency', state.currency);
    renderAmountSuggestions();
    renderGateways();
  })();
</script>

<?php include __DIR__ . '/includes/footer.php'; ?>
