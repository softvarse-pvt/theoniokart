<?php
$is_spa = function_exists('onio_is_spa_mode') ? onio_is_spa_mode() : false;
$switch_url = $is_spa ? home_url('/?view=multipage') : home_url('/?view=spa');
$switch_label = $is_spa ? 'Switch to Multi-Page Version' : 'Switch to SPA Version';
?>
<footer class="site-footer">
  <div class="shell">
    <div class="footer-grid">
      <div class="footer-brand">
        <a class="brand logo-link footer-logo" href="<?php echo esc_url(onio_nav_url('home', $is_spa)); ?>"<?php echo $is_spa ? ' data-spa-link="home"' : ''; ?>>
          <img src="<?php echo esc_url(get_template_directory_uri() . '/assets/onio-logo.jpg'); ?>" alt="ONIO">
        </a>
        <p class="footer-tagline"><strong>Ideas into Impact.</strong><br>Transparent marketing. Effective execution. Helping businesses build, manage, and grow their marketing with clarity.</p>
        <div class="version-switch-wrap">
          <span class="version-badge"><?php echo $is_spa ? 'SPA Version' : 'Multi-Page Version'; ?></span>
          <a class="version-switch-link" href="<?php echo esc_url($switch_url); ?>"><?php echo esc_html($switch_label); ?> →</a>
        </div>
      </div>
      <div class="footer-col">
        <strong>Explore</strong>
        <p><a href="<?php echo esc_url(onio_nav_url('home', $is_spa)); ?>"<?php echo $is_spa ? ' data-spa-link="home"' : ''; ?>>Home</a></p>
        <p><a href="<?php echo esc_url(onio_nav_url('services', $is_spa)); ?>"<?php echo $is_spa ? ' data-spa-link="services"' : ''; ?>>Services</a></p>
        <p><a href="<?php echo esc_url(onio_nav_url('packages', $is_spa)); ?>"<?php echo $is_spa ? ' data-spa-link="packages"' : ''; ?>>Packages</a></p>
        <p><a href="<?php echo esc_url(onio_nav_url('about', $is_spa)); ?>"<?php echo $is_spa ? ' data-spa-link="about"' : ''; ?>>About</a></p>
        <p><a href="<?php echo esc_url(onio_nav_url('how-it-works', $is_spa)); ?>"<?php echo $is_spa ? ' data-spa-link="how-it-works"' : ''; ?>>How It Works</a></p>
      </div>
      <div class="footer-col">
        <strong>Get in touch</strong>
        <p><a href="<?php echo esc_url(onio_nav_url('contact', $is_spa)); ?>"<?php echo $is_spa ? ' data-spa-link="contact"' : ''; ?>>Contact</a></p>
        <p><a href="<?php echo esc_url(onio_nav_url('book', $is_spa)); ?>"<?php echo $is_spa ? ' data-spa-link="book"' : ''; ?>>Free Consultation</a></p>
        <p><a href="<?php echo esc_url(onio_nav_url('faqs', $is_spa)); ?>"<?php echo $is_spa ? ' data-spa-link="faqs"' : ''; ?>>FAQs</a></p>
      </div>
      <div class="footer-col">
        <strong>Resources</strong>
        <p><a href="<?php echo esc_url(onio_nav_url('resources', $is_spa)); ?>"<?php echo $is_spa ? ' data-spa-link="resources"' : ''; ?>>The Brand Book Starter Guide</a></p>
        <p><a href="<?php echo esc_url(onio_nav_url('packages', $is_spa)); ?>"<?php echo $is_spa ? ' data-spa-link="packages"' : ''; ?>>The Brand Book ($999)</a></p>
      </div>
    </div>
    <div class="footer-bottom">
      <span>© <?php echo date('Y'); ?> ONIO. All rights reserved.</span>
      <span class="footer-legal">Privacy Policy · Terms &amp; Conditions · Refund &amp; Cancellation Policy</span>
      <span>Observe. Navigate. Inspire. Optimize.</span>
    </div>
  </div>
</footer>

<div class="pay-modal" id="payModal" role="dialog" aria-modal="true" aria-label="Checkout">
  <div class="pay-box">
    <button class="pay-close" type="button" aria-label="Close">×</button>
    <span class="eyebrow">Secure checkout</span>
    <h2 id="payPlanTitle">Continue with PayPal</h2>
    <p id="payPlanMeta" class="pay-plan-meta" hidden></p>
    <?php $paypal = get_theme_mod('neon_paypal_url', ''); ?>
    <?php if ($paypal && strpos($paypal, 'paypalme/') === false): ?>
      <p style="color:#555954">Complete checkout to unlock onboarding and schedule your included free consultation.</p>
      <a class="btn btn-neon" href="<?php echo esc_url($paypal); ?>" target="_blank" rel="noopener">Open PayPal checkout <span aria-hidden="true">→</span></a>
    <?php else: ?>
      <p style="color:#555954">Direct checkout is being configured. Add your PayPal checkout URL in Appearance → Customize → Booking &amp; Payments, or start with a free consultation.</p>
      <div class="btn-row">
        <a class="btn btn-neon" href="<?php echo esc_url(onio_nav_url('book', $is_spa)); ?>"<?php echo $is_spa ? ' data-spa-link="book" data-close-modal' : ''; ?>>Book Free Consultation <span aria-hidden="true">→</span></a>
        <a class="btn btn-outline" href="<?php echo esc_url(onio_nav_url('contact', $is_spa)); ?>"<?php echo $is_spa ? ' data-spa-link="contact" data-close-modal' : ''; ?>>Contact ONIO</a>
      </div>
    <?php endif; ?>
  </div>
</div>

<script>
(function () {
  const toggle = document.querySelector('.menu-toggle');
  const nav = document.querySelector('.nav');
  if (toggle && nav) {
    toggle.addEventListener('click', () => {
      const open = nav.classList.toggle('open');
      toggle.setAttribute('aria-expanded', open ? 'true' : 'false');
    });
  }

  const modal = document.querySelector('#payModal');
  const planMeta = document.querySelector('#payPlanMeta');
  const closeModal = () => modal && modal.classList.remove('open');

  document.querySelectorAll('[data-calendly-popup]').forEach((link) => {
    link.addEventListener('click', (e) => {
      const url = link.getAttribute('data-calendly-popup');
      if (!url || !window.Calendly || typeof window.Calendly.initPopupWidget !== 'function') return;
      e.preventDefault();
      e.stopImmediatePropagation();
      window.Calendly.initPopupWidget({ url });
    });
  });

  document.querySelectorAll('.pay-open').forEach((btn) => {
    btn.addEventListener('click', () => {
      if (!modal) return;
      const plan = btn.getAttribute('data-plan');
      if (planMeta) {
        if (plan) {
          planMeta.textContent = 'Selected: ' + plan;
          planMeta.hidden = false;
        } else {
          planMeta.hidden = true;
        }
      }
      modal.classList.add('open');
    });
  });

  const payClose = document.querySelector('.pay-close');
  if (payClose) payClose.addEventListener('click', closeModal);
  if (modal) {
    modal.addEventListener('click', (e) => {
      if (e.target === modal) closeModal();
    });
  }
  document.querySelectorAll('[data-close-modal]').forEach((el) => {
    el.addEventListener('click', closeModal);
  });

  // Package filter tabs
  document.querySelectorAll('.filter-row').forEach((row) => {
    const scope = row.parentElement;
    row.querySelectorAll('button').forEach((button) => {
      button.addEventListener('click', () => {
        row.querySelectorAll('button').forEach((b) => b.classList.remove('active'));
        button.classList.add('active');
        const filter = button.getAttribute('data-filter') || 'all';
        scope.querySelectorAll('[data-package-category]').forEach((item) => {
          const cat = item.getAttribute('data-package-category');
          item.style.display = (filter === 'all' || filter === cat) ? '' : 'none';
        });
      });
    });
  });

  // Lead magnet form feedback
  document.querySelectorAll('[data-lead-form]').forEach((form) => {
    form.addEventListener('submit', (e) => {
      e.preventDefault();
      const feedback = form.querySelector('.form-feedback');
      if (feedback) feedback.hidden = false;
      form.reset();
    });
  });

  // SPA Router
  const spaApp = document.querySelector('[data-spa-app]');
  if (spaApp) {
    const views = Array.from(spaApp.querySelectorAll('[data-spa-view]'));
    const validRoutes = new Set(views.map((v) => v.getAttribute('data-spa-view')));

    const activateRoute = (route, updateHash) => {
      const target = validRoutes.has(route) ? route : 'home';
      views.forEach((v) => {
        const isTarget = v.getAttribute('data-spa-view') === target;
        v.classList.toggle('is-active', isTarget);
        v.hidden = !isTarget;
      });
      document.querySelectorAll('[data-spa-link]').forEach((link) => {
        link.classList.toggle('active', link.getAttribute('data-spa-link') === target);
      });
      if (nav && nav.classList.contains('open')) {
        nav.classList.remove('open');
        if (toggle) toggle.setAttribute('aria-expanded', 'false');
      }
      if (updateHash) {
        const nextHash = target === 'home' ? '#home' : '#' + target;
        if (window.location.hash !== nextHash) {
          history.pushState(null, '', nextHash);
        }
      }
      window.scrollTo({ top: 0, behavior: 'smooth' });
    };

    document.querySelectorAll('[data-spa-link]').forEach((link) => {
      link.addEventListener('click', (e) => {
        const route = link.getAttribute('data-spa-link');
        if (!route || !validRoutes.has(route)) return;
        e.preventDefault();
        activateRoute(route, true);
      });
    });

    const syncFromHash = () => {
      const raw = window.location.hash.replace(/^#/, '');
      activateRoute(raw || 'home', false);
    };
    window.addEventListener('hashchange', syncFromHash);
    syncFromHash();
  }
})();
</script>
<?php wp_footer(); ?>
</body></html>
