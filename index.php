<?php get_header(); ?>

<section id="hero">
  <div class="hero-bg" style="background-image:url('<?php echo get_template_directory_uri(); ?>/images/hero.jpg');"></div>
  <div class="hero-overlay"></div>
  <div class="container">
    <div class="hero-content">
      <p class="hero-eyebrow">FAA Certified &middot; Part 145 Repair Station &middot; Minden, Nevada</p>
      <h1 class="hero-title">
        Turbine Aircraft<br>Maintenance
      </h1>
      <p class="hero-desc">Aces Aircraft Maintenance specializes in turbine aircraft maintenance and inspections for turboprops, light jets, and more &mdash; based at Minden-Tahoe Airport in Northern Nevada.</p>
      <div class="hero-actions">
        <a href="tel:<?php echo esc_attr( aces_get_config('phone_raw') ); ?>" class="btn btn-primary">&#9990;&nbsp; <?php echo esc_html( aces_get_config('phone') ); ?></a>
        <a href="#services" class="btn btn-outline">View Services</a>
      </div>
    </div>
  </div>
  <div class="hero-badge">
    <div class="hero-stat"><div class="hero-stat-num">FAA</div><div class="hero-stat-label">Certified Shop</div></div>
    <div class="hero-divider"></div>
    <div class="hero-stat"><div class="hero-stat-num">Part 145</div><div class="hero-stat-label">Repair Station</div></div>
  </div>
  <div class="scroll-hint"><span>Scroll</span><div class="scroll-dot"></div></div>
</section>

<div id="trust-bar">
  <div class="container"><div class="trust-inner">
    <div class="trust-item"><span class="trust-icon">&#9992;</span> Turbine Specialists</div>
    <div class="trust-item"><span class="trust-icon">&#128295;</span> Part 145 Repair Station</div>
    <div class="trust-item"><span class="trust-icon">&#128203;</span> Full Logbook Documentation</div>
    <div class="trust-item"><span class="trust-icon">&#128205;</span> Minden-Tahoe Airport (MEV)</div>
    <div class="trust-item"><span class="trust-icon">&#11088;</span> Turboprops &middot; Light Jets</div>
  </div></div>
</div>

<section id="services">
  <div class="container">
    <div class="services-header">
      <p class="section-label reveal">Our Services</p>
      <h2 class="section-title reveal reveal-delay-1">Expert Turbine Aircraft Services,<br>Start to Finish</h2>
      <p class="section-subtitle reveal reveal-delay-2">From scheduled inspections to complex engine and avionics work, our certified team keeps your turbine aircraft airworthy and operating at peak performance.</p>
    </div>
    <div class="services-grid">
      <div class="service-card reveal reveal-delay-1"><div class="service-icon">&#128269;</div><p class="service-title">Airframe Inspections</p><p class="service-desc">Comprehensive major and minor airframe inspections for turbine aircraft. Our certified team performs thorough airframe, engine, and systems checks with complete logbook documentation to keep your aircraft airworthy.</p></div>
      <div class="service-card reveal reveal-delay-2"><div class="service-icon">&#9881;&#65039;</div><p class="service-title">Turbine Engine Service</p><p class="service-desc">Scheduled and unscheduled turboprop and turbofan engine maintenance, hot section inspections, and engine removal and installation &mdash; performed to OEM specifications.</p></div>
      <div class="service-card reveal reveal-delay-3"><div class="service-icon">&#128225;</div><p class="service-title">Avionics</p><p class="service-desc">Installation, upgrades, and troubleshooting for modern avionics &mdash; GPS, ADS-B Out, transponders, autopilots, and glass panel systems for turbine aircraft.</p></div>
      <div class="service-card reveal reveal-delay-4"><div class="service-icon">&#128295;&#65039;</div><p class="service-title">Repairs and Alterations</p><p class="service-desc">Sheet metal, structural repairs, and alterations to manufacturer specifications. From minor skin work to significant damage assessment, restoration, and approved modifications on turbine airframes.</p></div>
      <div class="service-card reveal reveal-delay-5"><div class="service-icon">&#9878;&#65039;</div><p class="service-title">Component Overhaul</p><p class="service-desc">Authorized component overhaul and repair for turbine aircraft systems. We return components to airworthy condition per manufacturer and FAA standards, with full documentation and traceability.</p></div>
      <div class="service-card reveal reveal-delay-6"><div class="service-icon">&#9889;</div><p class="service-title">AOG Support</p><p class="service-desc">Aircraft on Ground? We offer priority AOG support to get your turbine aircraft back in the air as quickly as possible &mdash; minimizing downtime and keeping your operation moving.</p></div>
    </div>
  </div>
</section>

<section id="about">
  <div class="container">
    <div class="about-inner">
      <div class="about-visual reveal">
        <div class="about-image-wrap">
          <img src="<?php echo get_template_directory_uri(); ?>/images/about.jpg" alt="Minden-Tahoe Airport" loading="lazy"/>
          <div class="about-image-overlay"></div>
        </div>
        <div class="about-badge">
          <span class="about-badge-num">MEV</span>
          <span class="about-badge-label">Minden-Tahoe Airport</span>
        </div>
      </div>
      <div class="about-content">
        <p class="section-label reveal">About Us</p>
        <h2 class="section-title reveal reveal-delay-1">Precision Maintenance.<br>Local Commitment.</h2>
        <p class="about-text reveal reveal-delay-2">Aces Aircraft Maintenance is a full-service turbine aircraft maintenance shop based at Minden-Tahoe Airport in Minden, Nevada. We specialize in turboprops, light jets, and other turbine-powered aircraft.</p>
        <p class="about-text reveal reveal-delay-2">Our FAA-certificated Part 145 Repair Station brings deep turbine expertise and a hands-on approach to every aircraft in our hangar. We believe in honest assessments, fair pricing, and keeping you flying.</p>
        <ul class="about-list">
          <li class="reveal reveal-delay-3">FAA-certificated Part 145 Repair Station</li>
          <li class="reveal reveal-delay-3">Specialists in turboprop and light jet maintenance</li>
          <li class="reveal reveal-delay-4">Transparent communication and honest estimates</li>
          <li class="reveal reveal-delay-4">Convenient access at Minden-Tahoe Airport (MEV)</li>
          <li class="reveal reveal-delay-5">Fast turnarounds without cutting corners</li>
        </ul>
      </div>
    </div>
  </div>
</section>

<section id="contact">
  <div class="container">
    <p class="section-label reveal">Get In Touch</p>
    <h2 class="section-title reveal reveal-delay-1" style="margin-bottom:12px">Ready to Schedule Service?</h2>
    <p class="section-subtitle reveal reveal-delay-2">Give us a call or send an email &mdash; we&rsquo;ll get back to you promptly to discuss your aircraft&rsquo;s needs.</p>
    <div class="contact-grid">
      <div class="contact-card reveal reveal-delay-1"><div class="contact-icon">&#128222;</div><div><p class="contact-card-label">Phone</p><p class="contact-card-value"><a href="tel:<?php echo esc_attr( aces_get_config('phone_raw') ); ?>" class="contact-card-link"><?php echo esc_html( aces_get_config('phone') ); ?></a></p><p class="contact-card-note">Call us during business hours</p></div></div>
      <div class="contact-card reveal reveal-delay-2"><div class="contact-icon">&#9993;&#65039;</div><div><p class="contact-card-label">Email</p><p class="contact-card-value"><a href="mailto:<?php echo esc_attr( aces_get_config('email') ); ?>" class="contact-card-link"><?php echo esc_html( aces_get_config('email') ); ?></a></p><p class="contact-card-note">Typical response within 24 hours</p></div></div>
      <div class="contact-card reveal reveal-delay-3"><div class="contact-icon">&#128205;</div><div><p class="contact-card-label">Location</p><p class="contact-card-value"><?php echo esc_html( aces_get_config('address_line1') ); ?></p><p class="contact-card-note"><?php echo esc_html( aces_get_config('address_line2') ); ?> &middot; <?php echo esc_html( aces_get_config('airport') ); ?></p></div></div>
      <div class="contact-card reveal reveal-delay-4"><div class="contact-icon">&#128336;</div><div><p class="contact-card-label">Hours of Operation</p><p class="contact-card-value"><?php echo esc_html( aces_get_config('hours_label') ); ?></p><p class="contact-card-note"><?php echo esc_html( aces_get_config('hours_note') ); ?></p></div></div>
    </div>
  </div>
</section>

<?php get_footer(); ?>
