<footer class="site-footer">
  <div class="shell">
    <div class="footer-grid">
      <div><a class="brand logo-link" href="<?php echo esc_url(home_url('/')); ?>"><img src="<?php echo esc_url(get_template_directory_uri() . '/assets/onio-logo.jpg'); ?>" alt="ONIO"></a><p style="max-width:380px;color:#667078">Transparent marketing. Effective execution.</p></div>
      <div><strong>Explore</strong><p><a href="<?php echo esc_url(home_url('/packages')); ?>">Packages</a></p><p><a href="<?php echo esc_url(home_url('/services')); ?>">Services</a></p><p><a href="<?php echo esc_url(home_url('/about')); ?>">About</a></p><p><a href="<?php echo esc_url(home_url('/how-it-works')); ?>">How It Works</a></p></div>
      <div><strong>Get in touch</strong><p><a href="<?php echo esc_url(home_url('/contact')); ?>">Contact</a></p><p><a href="<?php echo esc_url(home_url('/book')); ?>">Free Consultation</a></p><p><a href="<?php echo esc_url(home_url('/faqs')); ?>">FAQs</a></p><p><a href="<?php echo esc_url(home_url('/resources')); ?>">Brand Book Guide</a></p></div>
    </div>
    <div class="footer-bottom"><span>© <?php echo date('Y'); ?> ONIO. ALL RIGHTS RESERVED.</span><span>STRATEGY / BRAND / GROWTH</span></div>
  </div>
</footer>
<div class="pay-modal" id="payModal" role="dialog" aria-modal="true" aria-label="Checkout">
  <div class="pay-box">
    <button class="pay-close" type="button" aria-label="Close">×</button>
    <span class="eyebrow">Secure checkout</span>
    <h2>Continue with PayPal</h2>
    <?php $paypal = get_theme_mod('neon_paypal_url', ''); ?>
    <?php if ($paypal && strpos($paypal, 'paypalme/') === false): ?>
      <p style="color:#aaa">You will be redirected to PayPal to complete your purchase securely.</p>
      <a class="btn btn-neon" href="<?php echo esc_url($paypal); ?>" target="_blank" rel="noopener">Open PayPal checkout</a>
    <?php else: ?>
      <p style="color:#aaa">Checkout is not configured yet. Add your PayPal checkout URL in Appearance → Customize → Booking &amp; Payments.</p>
      <a class="btn btn-neon" href="<?php echo esc_url(home_url('/contact')); ?>">Contact ONIO</a>
    <?php endif; ?>
  </div>
</div>
<script>
document.querySelector('.menu-toggle').addEventListener('click',()=>document.querySelector('.nav').classList.toggle('open'));
const modal=document.querySelector('#payModal');
document.querySelectorAll('.pay-open').forEach(b=>b.addEventListener('click',()=>modal.classList.add('open')));
document.querySelector('.pay-close').addEventListener('click',()=>modal.classList.remove('open'));
modal.addEventListener('click',e=>{if(e.target===modal)modal.classList.remove('open')});
document.querySelectorAll('.filter-row button').forEach(button=>button.addEventListener('click',()=>{
  document.querySelectorAll('.filter-row button').forEach(b=>b.classList.remove('active'));button.classList.add('active');
}));
</script>
<?php wp_footer(); ?>
</body></html>
