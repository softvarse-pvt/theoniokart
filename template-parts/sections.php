<?php
if (!defined('ABSPATH')) exit;

/**
 * Resolve navigation URLs for Multi-page vs SPA mode.
 */
function onio_nav_url($slug, $is_spa = false) {
    $slug = ltrim((string) $slug, '/');
    if ($is_spa) {
        return $slug === '' || $slug === 'home' ? '#home' : '#' . $slug;
    }
    return $slug === '' || $slug === 'home' ? home_url('/') : home_url('/' . $slug);
}

/**
 * Render the Electric Minimalism Hero section.
 */
function onio_render_hero($is_spa = false) {
    $packages_url = onio_nav_url('packages', $is_spa);
    ?>
    <section class="hero">
      <div class="shell hero-grid">
        <div class="hero-copy">
          <h1 class="display">Ideas<br>into Impact.</h1>
          <p class="hero-subtitle">Observe. Navigate. Inspire. Optimize.</p>
          <div class="hero-actions">
            <a class="btn btn-neon btn-hero" href="<?php echo esc_url($packages_url); ?>"<?php echo $is_spa ? ' data-spa-link="packages"' : ''; ?>>Explore Packages <span aria-hidden="true">→</span></a>
          </div>
          <div class="metric-row" aria-label="Impact metrics">
            <div class="metric">
              <strong>4<span class="metric-x">x</span></strong>
              <span class="metric-label">More Reach</span>
            </div>
            <div class="metric">
              <strong>3<span class="metric-x">x</span></strong>
              <span class="metric-label">Higher Engagement</span>
            </div>
            <div class="metric">
              <strong>2<span class="metric-x">x</span></strong>
              <span class="metric-label">Business Growth</span>
            </div>
          </div>
        </div>
      </div>
      <div class="hero-art" aria-hidden="true">
        <svg class="hero-svg" viewBox="0 0 370 550" fill="none" xmlns="http://www.w3.org/2000/svg" preserveAspectRatio="xMaxYMid meet">
          <defs>
            <radialGradient id="onioRingBody" cx="28%" cy="28%" r="76%">
              <stop offset="0%" stop-color="#24262B"/>
              <stop offset="55%" stop-color="#17181C"/>
              <stop offset="100%" stop-color="#0E0F12"/>
            </radialGradient>
            <linearGradient id="onioRingFold" x1="170" y1="430" x2="365" y2="530" gradientUnits="userSpaceOnUse">
              <stop offset="0%" stop-color="#121317"/>
              <stop offset="35%" stop-color="#2D2F34"/>
              <stop offset="68%" stop-color="#4A4C52"/>
              <stop offset="100%" stop-color="#222428"/>
            </linearGradient>
            <clipPath id="onioOuterClip">
              <circle cx="344" cy="316" r="218"/>
            </clipPath>
            <mask id="onioRingCutout">
              <rect width="370" height="550" fill="white"/>
              <circle cx="364" cy="316" r="108" fill="black"/>
            </mask>
          </defs>
          <circle cx="248" cy="220" r="208" fill="#D5F66E"/>
          <g mask="url(#onioRingCutout)">
            <g clip-path="url(#onioOuterClip)">
              <circle cx="344" cy="316" r="218" fill="url(#onioRingFold)"/>
              <path d="M126 100 H570 V445 C470 482, 265 480, 156 420 L126 390 Z" fill="url(#onioRingBody)"/>
            </g>
          </g>
        </svg>
      </div>
    </section>
    <?php
}

/**
 * Render the Home below-the-fold sections.
 */
function onio_render_home_body($is_spa = false) {
    $packages_url  = onio_nav_url('packages', $is_spa);
    $book_url      = onio_nav_url('book', $is_spa);
    $services_url  = onio_nav_url('services', $is_spa);
    $about_url     = onio_nav_url('about', $is_spa);
    $resources_url = onio_nav_url('resources', $is_spa);

    $what_we_do = array(
        array('01', 'Strategy & Planning', 'Understand your audience, identify opportunities, and create a marketing direction that aligns with your goals.'),
        array('02', 'Social Media Management', 'From content calendars to creative production and publishing, we manage your social presence consistently.'),
        array('03', 'SEO & Content Marketing', 'Build your online visibility with keyword-focused content, website recommendations, and search-friendly strategies.'),
        array('04', 'Paid Advertising', 'Plan and manage advertising campaigns across selected digital platforms, with performance tracking and optimisation.'),
        array('05', 'Branding & Identity', 'Build a recognisable brand with a clear identity, personality, visual direction, and brand guidelines.'),
    );

    $why_onio = array(
        array('Upfront pricing', 'Know the cost before you commit.'),
        array('Defined deliverables', 'Understand exactly what your package includes.'),
        array('No hidden charges', 'Additional services are discussed and approved before any extra work begins.'),
        array('Flexible engagement', 'Work month-to-month without mandatory long-term contracts.'),
        array('A clear approval process', 'Review your content before it goes live.'),
        array('Consistent communication', 'Stay informed through weekly updates and monthly performance reports.'),
    );
    ?>
    <section class="section intro-section">
      <div class="shell split intro-split">
        <div>
          <span class="eyebrow">Transparent marketing. Effective execution.</span>
          <h2 class="section-title">You have a business to run. Marketing shouldn’t become another full-time job.</h2>
          <p class="section-lead">You focus on your business. We’ll take care of your marketing. No hidden processes. No vague deliverables. Just clear strategies, thoughtful creativity, and marketing you can understand.</p>
          <div class="btn-row">
            <a class="btn btn-neon" href="<?php echo esc_url($packages_url); ?>"<?php echo $is_spa ? ' data-spa-link="packages"' : ''; ?>>Explore Our Packages <span aria-hidden="true">→</span></a>
            <a class="btn btn-outline" href="<?php echo esc_url($book_url); ?>" data-calendly-popup="<?php echo esc_attr(onio_calendly_url()); ?>"<?php echo $is_spa ? ' data-spa-link="book"' : ''; ?>>Book a Free Consultation</a>
          </div>
        </div>
        <div class="clarity-panel">
          <p class="clarity-panel-lead">ONIO helps startups and growing businesses plan, create, and manage their marketing without the confusion of juggling multiple freelancers, unclear pricing, or complicated agency processes.</p>
          <p class="clarity-panel-sub">Choose a package, understand exactly what’s included, and let us take care of the execution.</p>
          <ul class="check-list">
            <li>Clear deliverables.</li>
            <li>Upfront pricing.</li>
            <li>No mandatory long-term contracts.</li>
            <li>A team handling the work, with you in control of approvals.</li>
          </ul>
        </div>
      </div>
    </section>

    <section class="section">
      <div class="shell">
        <div class="section-head">
          <div>
            <span class="eyebrow">What we do</span>
            <h2>Marketing, without the unnecessary complications.</h2>
            <p class="lead">Good marketing requires more than posting regularly or running advertisements. It needs direction, consistency, and execution that makes sense for your business. ONIO brings these pieces together under one roof.</p>
          </div>
          <a class="btn btn-outline" href="<?php echo esc_url($services_url); ?>"<?php echo $is_spa ? ' data-spa-link="services"' : ''; ?>>All Services <span aria-hidden="true">→</span></a>
        </div>
        <div class="grid-5">
          <?php foreach ($what_we_do as $item): ?>
            <article class="card">
              <span class="card-no card-no-circle"><?php echo esc_html($item[0]); ?></span>
              <h3><?php echo esc_html($item[1]); ?></h3>
              <p><?php echo esc_html($item[2]); ?></p>
            </article>
          <?php endforeach; ?>
        </div>
      </div>
    </section>

    <section class="section">
      <div class="shell">
        <div class="section-head">
          <div>
            <span class="eyebrow">Why ONIO?</span>
            <h2>You shouldn’t have to guess what you’re paying for.</h2>
            <p class="lead">We believe marketing services should be easier to understand and easier to manage.</p>
          </div>
        </div>
        <div class="grid-3">
          <?php foreach ($why_onio as $index => $reason): ?>
            <article class="card card-compact">
              <span class="card-no card-no-circle"><?php echo esc_html(sprintf('%02d', $index + 1)); ?></span>
              <h3><?php echo esc_html($reason[0]); ?></h3>
              <p><?php echo esc_html($reason[1]); ?></p>
            </article>
          <?php endforeach; ?>
        </div>
      </div>
    </section>

    <section class="section approach-section">
      <div class="shell">
        <div class="approach-card">
          <div class="approach-grid">
            <div>
              <span class="approach-eyebrow">The ONIO approach</span>
              <h2>Observe. Navigate.<br>Inspire. Optimize.</h2>
              <p>Marketing shouldn’t be complicated to understand. It should be thoughtful to plan and consistent to execute.</p>
              <a class="approach-link" href="<?php echo esc_url($about_url); ?>"<?php echo $is_spa ? ' data-spa-link="about"' : ''; ?>>About ONIO <span aria-hidden="true">→</span></a>
            </div>
            <ul class="approach-pillars">
              <li><strong>Observe</strong> your business, audience, and market.</li>
              <li><strong>Navigate</strong> the right marketing direction.</li>
              <li><strong>Inspire</strong> through relevant ideas and creative execution.</li>
              <li><strong>Optimize</strong> using performance insights and continuous improvement.</li>
            </ul>
          </div>
          <div class="approach-rings" aria-hidden="true"></div>
          <div class="approach-dot-sm" aria-hidden="true"></div>
          <div class="approach-dot-lg" aria-hidden="true"></div>
        </div>
      </div>
    </section>

    <section class="section lead-banner-section">
      <div class="shell">
        <div class="lead-banner">
          <div>
            <span class="eyebrow">Free resource</span>
            <h2>Your Brand Deserves More Than <span class="accent-underline">Just a Logo.</span></h2>
            <p>Download <strong>The Brand Book Starter Guide</strong> — a practical introduction to building a consistent, recognisable brand identity.</p>
          </div>
          <div class="btn-row">
            <a class="btn btn-neon" href="<?php echo esc_url($resources_url); ?>"<?php echo $is_spa ? ' data-spa-link="resources"' : ''; ?>>Get My Free Guide <span aria-hidden="true">→</span></a>
            <a class="btn btn-outline" href="<?php echo esc_url($packages_url); ?>"<?php echo $is_spa ? ' data-spa-link="packages"' : ''; ?>>Explore Packages</a>
          </div>
        </div>
      </div>
    </section>
    <?php
}

/**
 * Render the Services page/section.
 */
function onio_render_services($is_spa = false) {
    $packages_url = onio_nav_url('packages', $is_spa);
    $book_url     = onio_nav_url('book', $is_spa);

    $services = array(
        array(
            '01',
            'Social Media Management',
            'A consistent social presence requires planning, creativity, and regular execution.',
            array(
                'Social media strategy and content planning.',
                'Monthly content calendars.',
                'Creative design and short-form video content.',
                'Captions, copywriting, and hashtags.',
                'Scheduling and publishing.',
                'Platform-specific content recommendations.',
                'Performance tracking and reporting.',
            ),
            '',
        ),
        array(
            '02',
            'Search Engine Optimization',
            'Help your business become easier to discover online.',
            array(
                'Keyword research and mapping.',
                'SEO content strategy.',
                'On-page SEO recommendations and agreed implementation.',
                'SEO-focused blog content.',
                'Website content recommendations.',
                'Performance monitoring.',
            ),
            '',
        ),
        array(
            '03',
            'Paid Advertising',
            'Reach the right audience through structured digital advertising campaigns.',
            array(
                'Campaign strategy and planning.',
                'Audience and targeting research.',
                'Ad creative and copy recommendations.',
                'Campaign setup and management.',
                'Performance monitoring.',
                'Campaign optimisation and reporting.',
            ),
            'Advertising spend is separate and paid directly by the client to the advertising platform.',
        ),
        array(
            '04',
            'Branding & Brand Identity',
            'Your brand is more than a logo. It’s how people recognise, understand, and remember your business.',
            array(
                'Brand discovery and positioning.',
                'Brand personality and voice.',
                'Logo concepts and variations.',
                'Colour palette.',
                'Typography.',
                'Visual identity direction.',
                'Brand applications and guidelines.',
                'Final brand book.',
            ),
            '',
        ),
    );
    ?>
    <section class="page-hero">
      <div class="shell">
        <span class="eyebrow">Services</span>
        <h1>Everything your marketing needs.<br><span class="accent-underline">In one place.</span></h1>
        <p class="lead">Whether you’re building your brand from scratch or looking to improve your existing marketing, ONIO offers practical services designed around your business requirements.</p>
      </div>
    </section>
    <section class="section">
      <div class="shell">
        <div class="grid-2">
          <?php foreach ($services as $svc): ?>
            <article class="card service-card">
              <span class="card-no card-no-circle"><?php echo esc_html($svc[0]); ?></span>
              <h3><?php echo esc_html($svc[1]); ?></h3>
              <p class="service-desc"><?php echo esc_html($svc[2]); ?></p>
              <span class="list-heading">What’s included:</span>
              <ul class="check-list">
                <?php foreach ($svc[3] as $point): ?>
                  <li><?php echo esc_html($point); ?></li>
                <?php endforeach; ?>
              </ul>
              <?php if ($svc[4] !== ''): ?>
                <p class="service-note"><?php echo esc_html($svc[4]); ?></p>
              <?php endif; ?>
            </article>
          <?php endforeach; ?>
        </div>
        <div class="section-cta-bar">
          <div>
            <h3>Ready to pick the right scope?</h3>
            <p>Compare our monthly packages or book a free consultation to align on deliverables.</p>
          </div>
          <div class="btn-row">
            <a class="btn btn-neon" href="<?php echo esc_url($packages_url); ?>"<?php echo $is_spa ? ' data-spa-link="packages"' : ''; ?>>Explore Packages <span aria-hidden="true">→</span></a>
            <a class="btn btn-outline" href="<?php echo esc_url($book_url); ?>" data-calendly-popup="<?php echo esc_attr(onio_calendly_url()); ?>"<?php echo $is_spa ? ' data-spa-link="book"' : ''; ?>>Book a Free Consultation</a>
          </div>
        </div>
      </div>
    </section>
    <?php
}

/**
 * Render the Packages page/section.
 */
function onio_render_packages($is_spa = false) {
    $contact_url = onio_nav_url('contact', $is_spa);

    $packages = array(
        array(
            'num'      => '01',
            'tag'      => 'Social Starter · Best for getting started',
            'name'     => 'Social Starter',
            'price'    => '$699 / month',
            'summary'  => 'For businesses ready to establish a consistent social media presence.',
            'category' => 'monthly',
            'featured' => false,
            'items'    => array(
                'Up to 2 social media platforms.',
                '12–16 monthly content pieces.',
                '6–8 short-form videos included within the content count.',
                'Monthly content planning.',
                'Creative design and copywriting.',
                'Scheduling and publishing.',
                'Monthly performance reporting.',
                'Up to 3 rounds of revisions.',
            ),
            'note'     => '',
        ),
        array(
            'num'      => '02',
            'tag'      => 'Growth Partner · Popular choice',
            'name'     => 'Growth Partner',
            'price'    => '$1,299 / month',
            'summary'  => 'For businesses looking to strengthen their social presence and invest in search visibility.',
            'category' => 'monthly',
            'featured' => true,
            'items'    => array(
                'Up to 3 social media platforms.',
                '16–20 monthly content pieces.',
                'Approximately 10–14 short-form videos included within the content count.',
                'Monthly content strategy and planning.',
                'Creative design, copywriting, and publishing.',
                'Foundational SEO strategy and keyword mapping.',
                '6–8 SEO-focused articles per month.',
                'Agreed on-page SEO work.',
                'Website improvement recommendations.',
                'Monthly reporting.',
                'Up to 5 rounds of revisions.',
            ),
            'note'     => '',
        ),
        array(
            'num'      => '03',
            'tag'      => 'Digital Scale',
            'name'     => 'Digital Scale',
            'price'    => '$2,499 / month',
            'summary'  => 'For businesses ready for a more comprehensive digital marketing approach.',
            'category' => 'monthly',
            'featured' => false,
            'items'    => array(
                'Up to 5 platforms (Facebook, Instagram, LinkedIn, Google Business Profile, and one additional agreed platform).',
                '20–24 monthly content pieces.',
                'Paid advertising management across up to 2–3 agreed channels.',
                'SEO strategy and optimisation.',
                '10–12 SEO-focused articles per month.',
                'Campaign planning and performance monitoring.',
                'Creative direction and content production.',
                'Monthly reporting and optimisation.',
            ),
            'note'     => 'Advertising budget is not included. Specific campaign scope, platform access, and implementation requirements are agreed during onboarding.',
        ),
    );

    $brand_book_items = array(
        'Brand discovery and positioning.',
        'Brand personality and voice.',
        'Logo design and variations.',
        'Colour palette.',
        'Typography system.',
        'Visual direction and design references.',
        'Brand assets and applications.',
        'Complete digital brand guidelines.',
    );

    $important_notes = array(
        'Monthly packages are billed monthly.',
        'No mandatory long-term contracts.',
        'Advertising spend is separate from management fees.',
        'Package deliverables are defined before work begins.',
        'Upgrades can be discussed whenever your business needs change.',
        'Revisions are limited to the number stated in each package.',
    );
    ?>
    <section class="page-hero">
      <div class="shell">
        <span class="eyebrow">Packages</span>
        <h1>Clear packages.<br><span class="accent-underline">Clear pricing. No surprises.</span></h1>
        <p class="lead">Choose the level of marketing support your business needs. Every package comes with defined deliverables, a clear workflow, and room to scale as your requirements change.</p>
        <p class="package-meta">Monthly packages · USD · Month-to-month engagement</p>
      </div>
    </section>

    <section class="section">
      <div class="shell">
        <div class="filter-row" role="tablist" aria-label="Filter packages">
          <button class="active" type="button" data-filter="all">All</button>
          <button type="button" data-filter="monthly">Monthly packages</button>
          <button type="button" data-filter="onetime">One-time service</button>
        </div>

        <div class="product-grid" data-package-group="monthly">
          <?php foreach ($packages as $pkg): ?>
            <article class="product<?php echo $pkg['featured'] ? ' product-featured' : ''; ?>" data-package-category="monthly">
              <div class="product-visual"><?php echo esc_html($pkg['num']); ?></div>
              <div class="product-info">
                <span class="card-no"><?php echo esc_html($pkg['tag']); ?></span>
                <h3><?php echo esc_html($pkg['price']); ?></h3>
                <p class="product-summary"><?php echo esc_html($pkg['summary']); ?></p>
                <span class="list-heading">What’s included</span>
                <ul class="check-list">
                  <?php foreach ($pkg['items'] as $item): ?>
                    <li><?php echo esc_html($item); ?></li>
                  <?php endforeach; ?>
                </ul>
                <?php if ($pkg['note'] !== ''): ?>
                  <p class="package-footnote"><?php echo esc_html($pkg['note']); ?></p>
                <?php endif; ?>
                <div class="product-foot">
                  <span class="price">Month-to-month</span>
                  <button
                    class="btn <?php echo $pkg['featured'] ? 'btn-neon' : 'btn-outline'; ?> pay-open"
                    type="button"
                    data-plan="<?php echo esc_attr($pkg['name'] . ' — ' . $pkg['price']); ?>">
                    Select Package <span aria-hidden="true">→</span>
                  </button>
                </div>
              </div>
            </article>
          <?php endforeach; ?>
        </div>

        <div class="brand-book-card" data-package-category="onetime">
          <div class="brand-book-head">
            <div>
              <span class="eyebrow">One-time service · The Brand Book</span>
              <h2>A brand identity you can build on.</h2>
              <p>A complete brand foundation for businesses that want a recognisable, consistent identity.</p>
            </div>
            <div class="brand-book-price">
              <strong>$999</strong>
              <span>One-time investment</span>
            </div>
          </div>
          <div class="brand-book-grid">
            <ul class="check-list check-list-2col">
              <?php foreach ($brand_book_items as $bb): ?>
                <li><?php echo esc_html($bb); ?></li>
              <?php endforeach; ?>
            </ul>
            <div class="brand-book-cta">
              <button class="btn btn-neon btn-hero pay-open" type="button" data-plan="The Brand Book — $999 (One-time)">Build My Brand <span aria-hidden="true">→</span></button>
            </div>
          </div>
        </div>

        <div class="split package-notes-grid">
          <div class="card">
            <span class="card-no">Custom add-ons</span>
            <h3>Need something beyond your package?</h3>
            <p>Not every business has the same requirements. If you need additional services, platforms, or deliverables, we can discuss an upgrade or a separate add-on before proceeding.</p>
            <p style="margin-top:12px"><strong>You will always know the additional cost before approving the work.</strong></p>
            <div style="margin-top:22px">
              <a class="btn btn-outline" href="<?php echo esc_url($contact_url); ?>"<?php echo $is_spa ? ' data-spa-link="contact"' : ''; ?>>Discuss Custom Scope <span aria-hidden="true">→</span></a>
            </div>
          </div>
          <div class="card">
            <span class="card-no">Transparency</span>
            <h3>Important package notes</h3>
            <ul class="check-list" style="margin-top:14px">
              <?php foreach ($important_notes as $note): ?>
                <li><?php echo esc_html($note); ?></li>
              <?php endforeach; ?>
            </ul>
          </div>
        </div>
      </div>
    </section>
    <?php
}

/**
 * Render the How It Works page/section.
 */
function onio_render_how_it_works($is_spa = false) {
    $packages_url = onio_nav_url('packages', $is_spa);

    $steps = array(
        array('01', 'Choose your package', 'Explore our packages and select the level of support that suits your business.'),
        array('02', 'Book your free consultation', 'Before we begin, we discuss your business, goals, existing marketing, and expectations. This helps us align the package with your requirements.'),
        array('03', 'Get onboarded', 'We collect the necessary information, brand assets, account access, and business details to get started.'),
        array('04', 'Strategy and planning', 'We research, plan, and prepare your marketing calendar in advance.'),
        array('05', 'Review and approve', 'Your planned content is shared approximately 7–10 days before the scheduled publishing period, giving you time to review and provide feedback.'),
        array('06', 'We execute', 'Once approved, our team handles the agreed creative work, scheduling, publishing, and campaign management.'),
        array('07', 'Track and improve', 'You receive weekly updates and monthly performance reports so you can understand what’s happening and what can be improved.'),
    );

    $journey = array(
        array('Explore', 'Browse services and packages.'),
        array('Compare', 'Understand pricing, inclusions, and deliverables.'),
        array('Select', 'Choose a monthly package or one-time Brand Book.'),
        array('Checkout', 'Complete payment through the website.'),
        array('Consult', 'Schedule the included free consultation.'),
        array('Onboard', 'Complete the onboarding process and share business assets.'),
        array('Collaborate', 'Review calendars, approve content, and receive updates.'),
    );
    ?>
    <section class="page-hero">
      <div class="shell">
        <span class="eyebrow">How It Works</span>
        <h1>Simple process.<br><span class="accent-underline">No unnecessary back and forth.</span></h1>
        <p class="lead">We want working with a marketing agency to feel organised, predictable, and straightforward.</p>
      </div>
    </section>

    <section class="section">
      <div class="shell">
        <div class="grid-3">
          <?php foreach ($steps as $step): ?>
            <article class="card">
              <span class="card-no card-no-circle"><?php echo esc_html($step[0]); ?></span>
              <h3><?php echo esc_html($step[1]); ?></h3>
              <p><?php echo esc_html($step[2]); ?></p>
            </article>
          <?php endforeach; ?>
        </div>

        <div class="approach-card" style="margin-top:36px">
          <span class="approach-eyebrow">Your workflow</span>
          <h2>You stay in control. We handle the execution.</h2>
          <p style="max-width:620px">You don’t need to manage multiple freelancers, chase deadlines, or coordinate every little task. We take responsibility for the agreed marketing work while keeping you informed and involved in the decisions that matter.</p>
          <a class="approach-link" href="<?php echo esc_url($packages_url); ?>"<?php echo $is_spa ? ' data-spa-link="packages"' : ''; ?>>Choose Your Package <span aria-hidden="true">→</span></a>
        </div>

        <div style="margin-top:56px">
          <span class="eyebrow">Customer journey</span>
          <h2 class="section-title" style="margin-top:10px">Select, purchase, onboard, execute.</h2>
          <div class="journey-strip">
            <?php foreach ($journey as $idx => $j): ?>
              <div class="journey-item">
                <span class="card-no card-no-circle"><?php echo esc_html(sprintf('%02d', $idx + 1)); ?></span>
                <strong><?php echo esc_html($j[0]); ?></strong>
                <span><?php echo esc_html($j[1]); ?></span>
              </div>
            <?php endforeach; ?>
          </div>
        </div>
      </div>
    </section>
    <?php
}

/**
 * Render the About ONIO page/section.
 */
function onio_render_about($is_spa = false) {
    $book_url = onio_nav_url('book', $is_spa);
    ?>
    <section class="page-hero">
      <div class="shell">
        <span class="eyebrow">About ONIO</span>
        <h1>A marketing partner built around <span class="accent-underline">clarity.</span></h1>
      </div>
    </section>
    <section class="section">
      <div class="shell split">
        <div>
          <span class="eyebrow">Our story</span>
          <p class="big-copy">ONIO was created with a simple idea: businesses deserve access to thoughtful marketing without the complexity that often comes with managing an agency.</p>
          <div style="margin-top:28px">
            <a class="btn btn-neon" href="<?php echo esc_url($book_url); ?>" data-calendly-popup="<?php echo esc_attr(onio_calendly_url()); ?>"<?php echo $is_spa ? ' data-spa-link="book"' : ''; ?>>Book a Free Consultation <span aria-hidden="true">→</span></a>
          </div>
        </div>
        <div>
          <p class="quote">With over eight years of marketing experience and work across more than 50 brands, our founder understands that every business has different challenges, audiences, and priorities.</p>
          <p style="color:var(--muted);margin-bottom:16px">From startups building their first identity to established businesses looking for consistent marketing support, our approach is rooted in understanding before execution.</p>
          <p style="color:var(--muted);margin-bottom:28px">We bring together strategy, creativity, and a dedicated execution team to help businesses manage their marketing with greater clarity.</p>
          <div class="card">
            <span class="card-no">Our philosophy</span>
            <h3 style="margin-top:12px">Observe. Navigate. Inspire. Optimize.</h3>
            <p>We don’t believe in unnecessary jargon, exaggerated promises, or complicated processes. We believe in doing the work, communicating clearly, and being accountable for what we deliver.</p>
          </div>
        </div>
      </div>
    </section>
    <?php
}

/**
 * Render the Brand Book Starter Guide Lead Magnet page/section.
 */
function onio_render_resources($is_spa = false) {
    $packages_url = onio_nav_url('packages', $is_spa);

    $inside_guide = array(
        'What a brand book is and why it matters.',
        'Understanding brand positioning and personality.',
        'Logo variations and usage.',
        'Choosing colours and typography.',
        'Defining your brand voice.',
        'Creating a consistent visual identity.',
        'A practical brand identity checklist.',
        'A starter framework for documenting your brand.',
    );
    ?>
    <section class="page-hero">
      <div class="shell">
        <span class="eyebrow">Free resource · The Brand Book Starter Guide</span>
        <h1>Your Brand Deserves More Than <span class="accent-underline">Just a Logo.</span></h1>
        <p class="lead">A practical introduction to building a consistent brand identity. Whether you’re starting a business or refining an existing identity, this guide will help you understand the elements that make a brand recognisable.</p>
      </div>
    </section>
    <section class="section">
      <div class="shell split">
        <div>
          <span class="eyebrow">Inside the guide</span>
          <h2 class="section-title" style="margin-top:10px;font-size:32px">Free downloadable guide · Delivered digitally</h2>
          <ul class="check-list" style="margin-top:20px">
            <?php foreach ($inside_guide as $point): ?>
              <li><?php echo esc_html($point); ?></li>
            <?php endforeach; ?>
          </ul>

          <div class="card" style="margin-top:32px">
            <span class="card-no">Why we created this guide</span>
            <h3 style="margin-top:12px">A strong brand needs consistency, not just an attractive logo.</h3>
            <p>At ONIO, we’ve worked on brand identities across different industries, and we believe every business should understand the foundation of its own brand. This guide is our way of helping business owners get started.</p>
          </div>
        </div>

        <div>
          <form class="contact-form lead-magnet-form" data-lead-form>
            <span class="eyebrow">Get your free copy</span>
            <h3 style="margin:4px 0 4px;font-size:24px;letter-spacing:-0.02em">Enter your details to receive the guide in your inbox.</h3>
            <input type="text" name="name" placeholder="Full name" required>
            <input type="email" name="email" placeholder="Email address" required>
            <button class="btn btn-neon" type="submit">Get My Free Guide <span aria-hidden="true">→</span></button>
            <small style="color:var(--muted)">By requesting this guide, you agree to receive it by email. Any additional marketing emails will be subject to your consent and privacy preferences.</small>
            <p class="form-feedback" hidden>Thank you! Your request for The Brand Book Starter Guide has been recorded.</p>
          </form>

          <div class="card" style="margin-top:22px;background:#141518;color:#fff;border-color:#141518">
            <div class="duo-dots" aria-hidden="true">
              <span class="dot-neon"></span>
              <span class="dot-pink"></span>
            </div>
            <h3 style="color:#fff;margin-top:16px">Explore our one-time Brand Book service.</h3>
            <p style="color:#B4B8BE;margin-bottom:20px">If you’d rather have an experienced team build your brand foundation, explore our $999 one-time Brand Book service.</p>
            <a class="btn btn-neon" href="<?php echo esc_url($packages_url); ?>"<?php echo $is_spa ? ' data-spa-link="packages"' : ''; ?>>Explore The Brand Book <span aria-hidden="true">→</span></a>
          </div>
        </div>
      </div>
    </section>
    <?php
}

/**
 * Render the FAQs page/section.
 */
function onio_render_faqs($is_spa = false) {
    $faqs = array(
        array('1. Do I need marketing experience to work with ONIO?', 'Not at all. We handle strategy, planning, creative production, and execution. You don’t need to understand marketing terminology or manage the technical side of things.'),
        array('2. Are there any long-term contracts?', 'No. Our monthly packages operate on a month-to-month basis. There are no mandatory long-term commitments.'),
        array('3. Can I upgrade my package later?', 'Absolutely. You can discuss an upgrade whenever your business requires additional support or a broader marketing scope.'),
        array('4. Are there any hidden charges?', 'No. Your package price and included deliverables are outlined upfront. Any additional work or services will be discussed and approved before being charged.'),
        array('5. Do I get to approve content before publishing?', 'Yes. We prepare your content calendar in advance and share it for your review and approval before scheduling and publishing.'),
        array('6. How far in advance will I receive my content calendar?', 'Our aim is to share planned content approximately 7–10 days before its scheduled publishing period.'),
        array('7. Does the package include advertising expenses?', 'No. Paid advertising management may be included in selected packages, but the actual advertising budget is separate and paid directly to the respective platform.'),
        array('8. Can I choose the social media platforms?', 'Yes. You can discuss your preferred platforms during the consultation. We’ll help align your selection with your audience and marketing goals, within your package limits.'),
        array('9. Do you offer customised services?', 'Yes. If you need additional services or deliverables beyond the listed packages, we can discuss a suitable scope and provide transparent pricing.'),
        array('10. Will I receive performance reports?', 'Yes. We provide weekly progress updates and monthly performance reports according to the scope of your selected package.'),
        array('11. What happens if I need more revisions?', 'Each package includes a defined number of revision rounds. Any additional revisions or scope changes will be discussed before proceeding.'),
        array('12. How do I get started?', 'Choose your preferred package, complete the checkout process, and book your free consultation. We’ll guide you through onboarding and the next steps.'),
    );
    ?>
    <section class="page-hero">
      <div class="shell">
        <span class="eyebrow">Frequently Asked Questions</span>
        <h1>Everything you might want to know before getting started.</h1>
      </div>
    </section>
    <section class="section">
      <div class="shell">
        <div class="faq-list">
          <?php foreach ($faqs as $idx => $faq): ?>
            <details class="faq-item"<?php echo $idx === 0 ? ' open' : ''; ?>>
              <summary><?php echo esc_html($faq[0]); ?></summary>
              <p><?php echo esc_html($faq[1]); ?></p>
            </details>
          <?php endforeach; ?>
        </div>
      </div>
    </section>
    <?php
}

/**
 * Render the Free Consultation booking page/section.
 */
function onio_render_book($is_spa = false) {
    $contact_url = onio_nav_url('contact', $is_spa);
    $calendly    = onio_calendly_url();
    ?>
    <section class="page-hero">
      <div class="shell">
        <span class="eyebrow">Free consultation</span>
        <h1>Let’s align on your <span class="accent-underline">marketing goals.</span></h1>
      </div>
    </section>
    <section class="section">
      <div class="shell">
        <?php if ($calendly && strpos($calendly, 'your-account') === false): ?>
          <div class="calendly-wrap"><iframe src="<?php echo esc_url($calendly); ?>" title="Calendly scheduling" loading="lazy"></iframe></div>
        <?php else: ?>
          <div class="card">
            <span class="eyebrow">Scheduling setup</span>
            <h2 style="margin:14px 0 10px">Book your free consultation</h2>
            <p style="margin-bottom:24px">Add your Calendly event URL in Appearance → Customize → Booking &amp; Payments to enable inline scheduling, or send us your brief directly.</p>
            <a class="btn btn-neon" href="<?php echo esc_url($contact_url); ?>"<?php echo $is_spa ? ' data-spa-link="contact"' : ''; ?>>Contact ONIO <span aria-hidden="true">→</span></a>
          </div>
        <?php endif; ?>
      </div>
    </section>
    <?php
}

/**
 * Render the Contact page/section.
 */
function onio_render_contact($is_spa = false) {
    ?>
    <section class="page-hero">
      <div class="shell">
        <span class="eyebrow">Contact</span>
        <h1>Let’s talk about your marketing.</h1>
      </div>
    </section>
    <section class="section">
      <div class="shell split">
        <div>
          <span class="eyebrow">Start a conversation</span>
          <h2 class="section-title" style="margin-top:12px">Not sure which package makes sense for your business?</h2>
          <p class="section-lead">Let’s start with a conversation. Tell us a little about your business, what you’re looking to achieve, and where you need support. We’ll help you understand the right direction.</p>
          <p style="margin-top:20px"><a class="btn btn-outline" href="mailto:hello@onio.example">Have a question? Email us.</a></p>
        </div>
        <form class="contact-form" action="mailto:hello@onio.example" method="post" enctype="text/plain">
          <input type="text" name="name" placeholder="Full name" required>
          <input type="text" name="business" placeholder="Business name" required>
          <input type="email" name="email" placeholder="Email address" required>
          <input type="url" name="website" placeholder="Website (optional)">
          <input type="text" name="industry" placeholder="Industry">
          <select name="service" aria-label="Services you're interested in">
            <option value="">Services you’re interested in</option>
            <option>Social Starter ($699/mo)</option>
            <option>Growth Partner ($1,299/mo)</option>
            <option>Digital Scale ($2,499/mo)</option>
            <option>The Brand Book ($999 one-time)</option>
            <option>Social Media Management</option>
            <option>Search Engine Optimization</option>
            <option>Paid Advertising</option>
            <option>Branding &amp; Brand Identity</option>
            <option>Custom scope</option>
          </select>
          <textarea name="brief" placeholder="Tell us about your business and requirements" required></textarea>
          <button class="btn btn-neon" type="submit">Book Your Free Consultation <span aria-hidden="true">→</span></button>
        </form>
      </div>
    </section>
    <?php
}
