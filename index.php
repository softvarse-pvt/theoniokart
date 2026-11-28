<?php
get_header();
$slug = '';
if (is_singular()) $slug = get_post_field('post_name', get_queried_object_id());
if (is_front_page() || (!$slug && is_home())) $slug = 'home';

if ($slug === 'marketplace' || $slug === 'packages'): ?>
<main>
  <section class="page-hero"><div class="shell"><span class="eyebrow">Packages</span><h1>Clear packages.<br><span style="color:var(--neon)">Clear pricing.</span></h1><p style="max-width:620px">Choose the level of marketing support your business needs. Month-to-month · USD · No surprises.</p></div></section>
  <section class="section"><div class="shell">
    <div class="filter-row"><button class="active">All</button><button>Strategy</button><button>Branding</button><button>Growth</button></div>
    <div class="product-grid">
      <article class="product"><div class="product-visual">01</div><div class="product-info"><span class="card-no">SOCIAL STARTER</span><h3>$699 / month</h3><p>Up to 2 platforms · 12–16 monthly content pieces · 6–8 short-form videos · Planning, design, copywriting, publishing and reporting.</p><div style="display:flex;justify-content:space-between;align-items:center"><span class="price">Monthly</span><button class="btn btn-outline pay-open">Buy</button></div></div></article>
      <article class="product"><div class="product-visual" style="color:var(--cyan)">02</div><div class="product-info"><span class="card-no">GROWTH PARTNER · POPULAR</span><h3>$1,299 / month</h3><p>Up to 3 platforms · 16–20 content pieces · Approximately 10–14 short-form videos · SEO strategy and 6–8 SEO articles monthly.</p><div style="display:flex;justify-content:space-between;align-items:center"><span class="price">Monthly</span><button class="btn btn-outline pay-open">Buy</button></div></div></article>
      <article class="product"><div class="product-visual">03</div><div class="product-info"><span class="card-no">DIGITAL SCALE</span><h3>$2,499 / month</h3><p>Up to 5 platforms · 20–24 content pieces · Paid advertising · SEO · 10–12 SEO articles monthly · Campaign planning and reporting.</p><div style="display:flex;justify-content:space-between;align-items:center"><span class="price">Monthly</span><button class="btn btn-outline pay-open">Buy</button></div></div></article>
    </div>
  </div></section>
</main>

<?php elseif ($slug === 'services'): ?>
<main>
  <section class="page-hero"><div class="shell"><span class="eyebrow">Services</span><h1>Everything your marketing needs.<br><span style="color:#171b23">In one place.</span></h1><p style="max-width:620px;font-size:19px">Whether you're building your brand from scratch or improving existing marketing, ONIO offers practical services designed around your business.</p></div></section>
  <section class="section"><div class="shell"><div class="grid-3">
    <article class="card"><span class="card-no">01</span><h3>Social Media Management</h3><p>Social strategy, content calendars, creative design, short-form video, copywriting, publishing and monthly reporting.</p></article>
    <article class="card"><span class="card-no">02</span><h3>Search Engine Optimization</h3><p>Keyword research, SEO content strategy, on-page recommendations, blog content and website improvement guidance.</p></article>
    <article class="card"><span class="card-no">03</span><h3>Paid Advertising</h3><p>Campaign strategy, audience research, ad creative, setup, management, optimisation and reporting. Advertising spend is paid directly to the platform.</p></article>
  </div></div></section>
  <section class="section"><div class="shell split"><div><span class="eyebrow">Branding & Identity</span><p class="big-copy">Build a recognisable brand that people understand and remember.</p></div><div><p class="quote">From positioning and personality to logo systems, typography and the complete digital brand guidelines.</p><a class="btn btn-neon" href="<?php echo esc_url(home_url('/packages')); ?>">Explore The Brand Book</a></div></div></section>
</main>

<?php elseif ($slug === 'resources'): ?>
<main>
  <section class="page-hero"><div class="shell"><span class="eyebrow">Free resource</span><h1>Your brand deserves more than just a logo.</h1><p style="max-width:650px;font-size:19px">The Brand Book Starter Guide — a practical introduction to building a consistent, recognisable brand identity.</p></div></section>
  <section class="section"><div class="shell split"><div><span class="eyebrow">Inside the guide</span><div class="grid-3" style="grid-template-columns:1fr 1fr;gap:10px"><article class="card" style="min-height:150px"><h3>Positioning & Personality</h3><p>Understand how your brand should be perceived.</p></article><article class="card" style="min-height:150px"><h3>Logo & Colour Systems</h3><p>Build consistent visual foundations.</p></article><article class="card" style="min-height:150px"><h3>Typography & Voice</h3><p>Make every message feel recognisably yours.</p></article><article class="card" style="min-height:150px"><h3>Brand Checklist</h3><p>A starter framework for documenting your brand.</p></article></div></div>
  <form class="contact-form"><span class="eyebrow">Get your free copy</span><input type="text" name="name" placeholder="Full name" required><input type="email" name="email" placeholder="Email address" required><button class="btn btn-neon" type="submit">Get My Free Guide</button><small style="color:var(--muted)">By requesting this guide, you agree to receive it by email.</small></form></div></section>
</main>

<?php elseif ($slug === 'about'): ?>
<main>
  <section class="page-hero"><div class="shell"><span class="eyebrow">About ONIO</span><h1>A marketing partner built around <span style="color:var(--neon)">clarity.</span></h1></div></section>
  <section class="section"><div class="shell split">
    <div><span class="eyebrow">Our story</span><p class="big-copy">Thoughtful marketing should be easier to understand and easier to manage.</p></div>
    <div><p class="quote">With over eight years of experience and work across more than 50 brands, ONIO brings strategy, creativity and a dedicated execution team together.</p><p style="color:var(--muted)">We work with startups and growing businesses building identities, improving their marketing or preparing to scale. We believe in understanding before execution, clear communication and accountability for what we deliver.</p></div>
  </div></section>
</main>

<?php elseif ($slug === 'how-it-works'): ?>
<main>
  <section class="page-hero"><div class="shell"><span class="eyebrow">How It Works</span><h1>Simple process.<br><span style="color:var(--neon)">No unnecessary back and forth.</span></h1></div></section>
  <section class="section"><div class="shell"><div class="grid-3">
    <article class="card"><span class="card-no">01</span><h3>Choose your package</h3><p>Select the level of support that suits your business.</p></article>
    <article class="card"><span class="card-no">02</span><h3>Book a consultation</h3><p>We discuss your goals, existing marketing and expectations.</p></article>
    <article class="card"><span class="card-no">03</span><h3>Get onboarded</h3><p>Share brand assets, account access and business details.</p></article>
    <article class="card"><span class="card-no">04</span><h3>Strategy & planning</h3><p>We research, plan and prepare your marketing calendar.</p></article>
    <article class="card"><span class="card-no">05</span><h3>Review & approve</h3><p>Planned content is shared approximately 7–10 days ahead.</p></article>
    <article class="card"><span class="card-no">06</span><h3>We execute & improve</h3><p>We handle agreed work and report weekly and monthly.</p></article>
  </div></div></section>
</main>

<?php elseif ($slug === 'faqs'): ?>
<main>
  <section class="page-hero"><div class="shell"><span class="eyebrow">FAQs</span><h1>Everything you might want to know before getting started.</h1></div></section>
  <section class="section"><div class="shell grid-3">
    <article class="card"><h3>Do I need marketing experience?</h3><p>Not at all. ONIO handles strategy, planning, creative production and execution.</p></article>
    <article class="card"><h3>Are there long-term contracts?</h3><p>No. Monthly packages operate month-to-month.</p></article>
    <article class="card"><h3>Can I upgrade later?</h3><p>Yes. You can discuss an upgrade whenever your business needs more support.</p></article>
    <article class="card"><h3>Are there hidden charges?</h3><p>No. Package pricing is upfront and additional work is approved before it begins.</p></article>
    <article class="card"><h3>Do I approve content?</h3><p>Yes. You review planned content before it is scheduled or published.</p></article>
    <article class="card"><h3>Does it include ad spend?</h3><p>No. Advertising budgets are separate and paid directly to each platform.</p></article>
  </div></section>
</main>

<?php elseif ($slug === 'book'): ?>
<main>
  <section class="page-hero"><div class="shell"><span class="eyebrow">04 / Book</span><h1>LET'S FIND<br><span style="color:var(--neon)">THE EDGE.</span></h1></div></section>
  <section class="section"><div class="shell">
    <?php $calendly = get_theme_mod('neon_calendly_url', ''); ?>
    <?php if ($calendly && strpos($calendly, 'your-account') === false): ?>
      <div class="calendly-wrap"><iframe src="<?php echo esc_url($calendly); ?>" title="Calendly scheduling" loading="lazy"></iframe></div>
    <?php else: ?>
      <div class="card"><span class="eyebrow">Scheduling setup required</span><h2>Book your free consultation</h2><p>Add your Calendly event URL in Appearance → Customize → Booking &amp; Payments to enable online scheduling.</p><a class="btn btn-neon" href="<?php echo esc_url(home_url('/contact')); ?>">Contact ONIO</a></div>
    <?php endif; ?>
  </div></section>
</main>

<?php elseif ($slug === 'contact'): ?>
<main>
  <section class="page-hero"><div class="shell"><span class="eyebrow">Contact</span><h1>Let's talk about your marketing.</h1></div></section>
  <section class="section"><div class="shell split">
    <div><span class="eyebrow">Start a conversation</span><h2 style="font-size:48px;line-height:1;margin:12px 0 30px">Not sure which package fits?</h2><p style="color:var(--muted)">Tell us what you're looking to achieve and where you need support. We'll help you understand the right direction.</p></div>
    <form class="contact-form" action="mailto:hello@nexamarket.example" method="post" enctype="text/plain">
      <input type="text" name="name" placeholder="Full name" required>
      <input type="text" name="business" placeholder="Business name" required>
      <input type="email" name="email" placeholder="Email address" required>
      <input type="url" name="website" placeholder="Website (optional)">
      <input type="text" name="industry" placeholder="Industry">
      <select name="service"><option>Social Media Management</option><option>Search Engine Optimization</option><option>Paid Advertising</option><option>Branding & Identity</option><option>Custom scope</option></select>
      <textarea name="brief" placeholder="Tell us about your business and requirements" required></textarea>
      <button class="btn btn-neon" type="submit">Book Your Free Consultation</button>
    </form>
  </div></section>
</main>

<?php else: ?>
<main>
  <section class="hero"><div class="shell hero-grid">
    <div class="hero-copy"><span class="eyebrow" style="display:flex;align-items:center;gap:10px;color:#171b23"><i style="width:20px;height:20px;border-radius:50%;background:var(--neon);display:inline-block"></i> Transparent marketing. Effective execution.</span><h1 class="display" style="font-size:72px;margin-top:38px">Ideas<br>into Impact.</h1><p style="font-weight:700">You have a business to run. Marketing shouldn't become another full-time job.</p><div style="display:flex;gap:12px;margin-top:34px"><a class="btn btn-neon" href="<?php echo esc_url(home_url('/packages')); ?>">Explore Our Packages →</a><a class="btn btn-outline" href="<?php echo esc_url(home_url('/book')); ?>">Free Consultation</a></div><div class="metric-row"><div class="metric"><strong style="font-size:28px">Clear</strong><span>Deliverables</span></div><div class="metric"><strong style="font-size:28px">Fixed</strong><span>Pricing</span></div><div class="metric"><strong style="font-size:28px">Flexible</strong><span>Engagement</span></div></div></div>
    <div class="hero-art" aria-label="ONIO abstract brand mark"><div class="orb"></div></div>
  </div></section>
  <section class="section" style="padding:30px 0 70px"><div class="shell">
    <div style="background:#171b23;color:#fff;border-radius:12px;padding:44px 55px;min-height:280px;position:relative;overflow:hidden">
      <span style="font-size:11px;letter-spacing:.12em;text-transform:uppercase">Our approach</span>
      <h2 style="font-size:38px;line-height:1.05;margin:16px 0 18px">Marketing,<br>without the complications.</h2>
      <p style="max-width:390px;color:#aeb6c1">ONIO brings strategy, social media, SEO, advertising and branding together under one roof.</p>
      <a href="<?php echo esc_url(home_url('/about')); ?>" style="color:var(--neon);font-size:13px;font-weight:800">Learn More →</a>
      <div style="position:absolute;width:190px;height:190px;border:1px solid #4a5062;border-radius:50%;right:120px;bottom:-80px;box-shadow:0 0 0 22px #171b23,0 0 0 23px #4a5062,0 0 0 45px #171b23,0 0 0 46px #4a5062"></div>
      <div style="position:absolute;width:30px;height:30px;border-radius:50%;background:var(--neon);right:260px;top:45px"></div>
      <div style="position:absolute;width:140px;height:140px;border-radius:50%;background:var(--neon);right:-70px;bottom:-70px"></div>
    </div>
  </div></section>
</main>
<?php endif;
get_footer();
