<?php require_once __DIR__ . '/../includes/constants.php'; ?>
</main>

<footer class="relative overflow-hidden bg-slate-950 text-slate-300">
  <div class="pointer-events-none absolute -right-24 -top-24 h-72 w-72 rounded-full bg-blue-500/10 blur-3xl" aria-hidden="true"></div>
  <div class="pointer-events-none absolute -bottom-32 left-1/4 h-64 w-64 rounded-full bg-orange-500/10 blur-3xl" aria-hidden="true"></div>

  <div class="relative mx-auto max-w-7xl px-4 pt-14">
    <div class="grid gap-10 border-b border-white/10 pb-10 sm:grid-cols-2 lg:grid-cols-12">
      <div class="lg:col-span-4">
        <a href="<?php echo url(''); ?>" class="inline-flex items-center gap-3 rounded-xl focus:outline-none focus:ring-2 focus:ring-orange-400 focus:ring-offset-4 focus:ring-offset-slate-950">
          <img src="<?php echo url('assets/images/logo.png'); ?>" alt="" class="h-12 w-12 rounded-xl object-contain">
          <span>
            <span class="block text-lg font-bold tracking-tight text-white" style="font-family: Poppins, sans-serif;"><?php echo esc_html(APP_NAME); ?></span>
            <span class="block text-xs font-medium uppercase tracking-[0.16em] text-slate-400">Medical Missions</span>
          </span>
        </a>
        <p class="mt-5 max-w-sm text-sm leading-6 text-slate-400">Bringing life-saving medical care and the hope of the Gospel to underserved communities worldwide.</p>
        <div class="mt-6 flex items-center gap-3" aria-label="Social media links">
          <a href="https://www.facebook.com/" target="_blank" rel="noopener noreferrer" aria-label="Facebook" title="Facebook" class="inline-flex h-10 w-10 items-center justify-center rounded-xl border border-white/10 bg-white/5 text-slate-300 transition hover:border-blue-400/50 hover:bg-blue-500/15 hover:text-white focus:outline-none focus:ring-2 focus:ring-blue-400">
            <svg aria-hidden="true" class="h-5 w-5" viewBox="0 0 24 24" fill="currentColor"><path d="M24 12.073C24 5.405 18.627 0 12 0S0 5.405 0 12.073c0 6.019 4.388 11.016 10.125 11.927v-8.437H7.078v-3.49h3.047V9.414c0-3.025 1.792-4.697 4.533-4.697 1.312 0 2.686.236 2.686.236v2.97H15.83c-1.491 0-1.956.93-1.956 1.886v2.264h3.328l-.532 3.49h-2.796V24C19.612 23.089 24 18.092 24 12.073z"/></svg>
          </a>
          <a href="https://x.com/" target="_blank" rel="noopener noreferrer" aria-label="X, formerly Twitter" title="X" class="inline-flex h-10 w-10 items-center justify-center rounded-xl border border-white/10 bg-white/5 text-slate-300 transition hover:border-white/30 hover:bg-white/10 hover:text-white focus:outline-none focus:ring-2 focus:ring-slate-300">
            <svg aria-hidden="true" class="h-4 w-4" viewBox="0 0 24 24" fill="currentColor"><path d="M18.901 1.153h3.68L14.54 10.06 24 22.847h-7.406l-5.8-7.584-6.64 7.584H.471l8.6-9.831L0 1.153h7.594l5.243 6.932zm-1.294 19.447h2.039L6.486 3.282H4.298z"/></svg>
          </a>
          <a href="https://www.instagram.com/" target="_blank" rel="noopener noreferrer" aria-label="Instagram" title="Instagram" class="inline-flex h-10 w-10 items-center justify-center rounded-xl border border-white/10 bg-white/5 text-slate-300 transition hover:border-pink-400/50 hover:bg-pink-500/15 hover:text-white focus:outline-none focus:ring-2 focus:ring-pink-400">
            <svg aria-hidden="true" class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><rect x="3" y="3" width="18" height="18" rx="5"/><circle cx="12" cy="12" r="4"/><circle cx="18" cy="6" r="1" fill="currentColor" stroke="none"/></svg>
          </a>
        </div>
      </div>

      <nav aria-label="Footer quick links" class="lg:col-span-2">
        <h2 class="mb-5 text-sm font-bold uppercase tracking-[0.16em] text-white">Explore</h2>
        <ul class="space-y-3 text-sm">
          <li><a href="<?php echo url('about'); ?>" class="transition hover:text-white focus:outline-none focus:text-white">About us</a></li>
          <li><a href="<?php echo url('trips/upcoming'); ?>" class="transition hover:text-white focus:outline-none focus:text-white">Mission trips</a></li>
          <li><a href="<?php echo url('get-involved'); ?>" class="transition hover:text-white focus:outline-none focus:text-white">Get involved</a></li>
          <li><a href="<?php echo url('blog'); ?>" class="transition hover:text-white focus:outline-none focus:text-white">Stories &amp; updates</a></li>
        </ul>
      </nav>

      <nav aria-label="Footer programs" class="lg:col-span-3">
        <h2 class="mb-5 text-sm font-bold uppercase tracking-[0.16em] text-white">Our programs</h2>
        <ul class="space-y-3 text-sm">
          <li><a href="<?php echo url('doc-care'); ?>" class="transition hover:text-white focus:outline-none focus:text-white">Doc Care</a></li>
          <li><a href="<?php echo url('dinna-care'); ?>" class="transition hover:text-white focus:outline-none focus:text-white">Dinna Care</a></li>
          <li><a href="<?php echo url('arome-care'); ?>" class="transition hover:text-white focus:outline-none focus:text-white">Arome Care</a></li>
          <li><a href="<?php echo url('future-programs'); ?>" class="transition hover:text-white focus:outline-none focus:text-white">Future programs</a></li>
        </ul>
      </nav>

      <div class="lg:col-span-3">
        <h2 class="mb-5 text-sm font-bold uppercase tracking-[0.16em] text-white">Get in touch</h2>
        <div class="space-y-4 text-sm">
          <a href="mailto:rcnmedicalcenter@gmail.com" class="group flex items-start gap-3 rounded-lg focus:outline-none focus:ring-2 focus:ring-orange-400">
            <svg aria-hidden="true" class="mt-0.5 h-5 w-5 shrink-0 text-orange-400" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><rect x="3" y="4.5" width="18" height="15" rx="2"/><path d="m4 6 8 6 8-6" stroke-linecap="round" stroke-linejoin="round"/></svg>
            <span><span class="block font-semibold text-white">Email</span><span class="break-all text-slate-400 transition group-hover:text-white">rcnmedicalcenter@gmail.com</span></span>
          </a>
          <a href="tel:+2347071383938" class="group flex items-start gap-3 rounded-lg focus:outline-none focus:ring-2 focus:ring-orange-400">
            <svg aria-hidden="true" class="mt-0.5 h-5 w-5 shrink-0 text-orange-400" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M5 3h3l2 5-2 1.5a15 15 0 0 0 6.5 6.5L16 14l5 2v3a2 2 0 0 1-2 2C10 21 3 14 3 5a2 2 0 0 1 2-2Z" stroke-linecap="round" stroke-linejoin="round"/></svg>
            <span><span class="block font-semibold text-white">Phone</span><span class="text-slate-400 transition group-hover:text-white">07071383938</span></span>
          </a>
        </div>
        <a href="<?php echo url('partners#donate-now'); ?>" class="mt-6 inline-flex items-center justify-center rounded-xl px-4 py-2.5 text-sm font-semibold text-white shadow-lg transition hover:opacity-90 focus:outline-none focus:ring-2 focus:ring-orange-300 focus:ring-offset-2 focus:ring-offset-slate-950" style="background: <?php echo RCN_GRADIENT; ?>;">Partner with us</a>
      </div>
    </div>

    <div class="flex flex-col gap-4 py-5 text-xs text-slate-500 sm:flex-row sm:items-center sm:justify-between">
      <p>&copy; <?php echo date('Y'); ?> <?php echo esc_html(APP_NAME); ?>. All rights reserved.</p>
      <div class="flex flex-wrap items-center gap-x-5 gap-y-2">
        <a href="<?php echo url('privacy-policy'); ?>" class="transition hover:text-white">Privacy</a>
        <a href="<?php echo url('terms'); ?>" class="transition hover:text-white">Terms</a>
        <a href="<?php echo url('admin/login'); ?>" class="transition hover:text-white">Admin</a>
        <span class="text-slate-600">Designed &amp; developed by <a href="https://wa.me/2347032078859" target="_blank" rel="noopener noreferrer" class="font-semibold text-slate-400 transition hover:text-white">Pinnacle Tech Hub</a></span>
      </div>
    </div>
  </div>
</footer>

<?php require_once __DIR__ . '/../config/csrf.php'; ?>

<!-- Enhanced Engagement Panel (renamed to avoid ad-blockers) -->
<div id="engagePanel" role="dialog" aria-modal="true" aria-labelledby="promoTitle"
  class="fixed bottom-6 right-6 z-40 max-w-sm w-80 bg-white border border-gray-200 rounded-2xl shadow-2xl p-6 transition-all duration-300 transform translate-y-6 opacity-0 pointer-events-auto hidden">
  <div class="flex items-start gap-4">
    <img src="<?php echo url('assets/images/hero1.jpg'); ?>" alt="Outreach Mission"
      class="w-16 h-16 object-cover rounded-xl shadow-sm">
    <div class="flex-1">
      <h3 id="promoTitle" class="font-semibold text-gray-900 text-lg mb-1">Get Outreach Resources</h3>
      <p class="text-sm text-gray-600 mb-4">Download our latest mission kit or send us a quick message.</p>
      <div class="flex items-center gap-2 mb-4">
        <a href="<?php echo url('resources'); ?>"
          class="flex-1 inline-flex items-center justify-center gap-2 px-3 py-2 rounded-lg text-white text-sm font-medium shadow-sm hover:shadow-md transition-all duration-200"
          style="background: <?php echo RCN_GRADIENT; ?>;">
          <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
            <path d="M21 15v4a2 2 0 01-2 2H5a2 2 0 01-2-2v-4M17 8l-5-5-5 5M12 3v12" class="icon-stroke"
              stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
          </svg>
          Download
        </a>
        <button type="button" data-engage-close
          class="px-3 py-2 rounded-lg border border-gray-300 text-gray-700 hover:bg-gray-50 text-sm transition-colors duration-200">Later</button>
      </div>
      <form method="post" action="<?php echo url('contact'); ?>" class="space-y-3">
        <?php echo csrf_field(); ?>
        <input type="hidden" name="recaptcha_token" id="recaptcha_token_quick">
        <div class="grid grid-cols-2 gap-2">
          <input name="name"
            class="border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-orange-500 focus:border-transparent"
            placeholder="Name" required>
          <input name="email" type="email"
            class="border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-orange-500 focus:border-transparent"
            placeholder="Email" required>
        </div>
        <textarea name="message"
          class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-orange-500 focus:border-transparent"
          rows="2" placeholder="Your message..." required></textarea>
        <button
          class="w-full px-3 py-2 rounded-lg text-white text-sm font-medium shadow-sm hover:shadow-md transition-all duration-200"
          style="background: <?php echo RCN_GRADIENT; ?>;" type="submit">
          Send Message
        </button>
      </form>
    </div>
    <button type="button" data-engage-close class="p-1 rounded-lg hover:bg-gray-100 transition-colors duration-200"
      aria-label="Close promo panel">
      <svg class="h-5 w-5 text-gray-500" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
        <path d="M6 6l12 12M18 6L6 18" class="icon-stroke" stroke="currentColor" stroke-width="2"
          stroke-linecap="round" />
      </svg>
    </button>
  </div>
</div>

<script src="<?php echo url('assets/js/app.js'); ?>"></script>
<?php if (!empty(RECAPTCHA_SITE_KEY)): ?>
  <script src="https://www.google.com/recaptcha/api.js?render=<?php echo esc_attr(RECAPTCHA_SITE_KEY); ?>"></script>
  <script>
    // Populate reCAPTCHA token for quick contact form in engagement panel
    (function(){
      try {
        if (window.grecaptcha && typeof grecaptcha.ready === 'function') {
          grecaptcha.ready(function() {
            grecaptcha.execute('<?php echo esc_attr(RECAPTCHA_SITE_KEY); ?>', { action: 'contact_quick' })
              .then(function(token) {
                var el = document.getElementById('recaptcha_token_quick');
                if (el) el.value = token;
              });
          });
        }
      } catch (e) { /* silently ignore */ }
    })();
  </script>
<?php endif; ?>
</body>

</html>
