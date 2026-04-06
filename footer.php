<footer id="footer">
  <div class="container">
    <div class="footer-inner">
      <div class="footer-top">
        <div>
          <div class="footer-logo">
            <?php if ( has_custom_logo() ) : the_custom_logo(); else : ?>
              <img src="<?php echo get_template_directory_uri(); ?>/images/logo.svg" alt="Aces Aircraft Logo" width="60" height="40" style="display:block;width:60px;height:40px;" />
            <?php endif; ?>
            <div>
              <span class="footer-brand-name">Aces Aircraft</span>
              <span style="font-size:.62rem;letter-spacing:.12em;text-transform:uppercase;color:var(--gold);display:block">Maintenance</span>
            </div>
          </div>
          <p class="footer-tagline"><?php echo esc_html( aces_get_config('footer_tagline') ); ?></p>
          <span class="cert-badge">FAA Certificated</span>
          <span class="cert-badge" style="margin-left:6px;">CRS 441R632D</span>
        </div>
        <div>
          <p class="footer-col-title">Services</p>
          <ul class="footer-links">
            <li><a href="#services">Airframe Inspections</a></li>
            <li><a href="#services">Turbine Engine Service</a></li>
            <li><a href="#services">Avionics</a></li>
            <li><a href="#services">Repairs and Alterations</a></li>
            <li><a href="#services">Component Overhaul</a></li>
            <li><a href="#services">AOG Support</a></li>
          </ul>
        </div>
        <div>
          <p class="footer-col-title">Contact</p>
          <ul class="footer-links">
            <li><a href="tel:<?php echo esc_attr( aces_get_config('phone_raw') ); ?>"><?php echo esc_html( aces_get_config('phone') ); ?></a></li>
            <li><a href="mailto:<?php echo esc_attr( aces_get_config('email') ); ?>"><?php echo esc_html( aces_get_config('email') ); ?></a></li>
            <li><a href="#contact"><?php echo esc_html( aces_get_config('address_line1') ); ?></a></li>
            <li><a href="#contact"><?php echo esc_html( aces_get_config('address_line2') ); ?></a></li>
            <li><a href="#contact"><?php echo esc_html( aces_get_config('airport') ); ?></a></li>
          </ul>
        </div>
      </div>
      <div class="footer-bottom">
        <p>&copy; <?php echo esc_html( aces_get_config('copyright_year') ); ?> Aces Aircraft Maintenance. All rights reserved.</p>
        <p>Minden, Nevada &middot; <?php echo esc_html( aces_get_config('airport') ); ?></p>
      </div>
    </div>
  </div>
</footer>

<script>
  const navbar=document.getElementById('navbar');
  window.addEventListener('scroll',()=>{navbar.classList.toggle('scrolled',window.scrollY>40)},{passive:true});
  const hamburger=document.getElementById('hamburger'),mobileMenu=document.getElementById('mobile-menu');
  hamburger.addEventListener('click',()=>{hamburger.classList.toggle('open');mobileMenu.classList.toggle('open')});
  mobileMenu.querySelectorAll('a').forEach(l=>{l.addEventListener('click',()=>{hamburger.classList.remove('open');mobileMenu.classList.remove('open')})});
  const ro=new IntersectionObserver(e=>{e.forEach(en=>{if(en.isIntersecting){en.target.classList.add('visible');ro.unobserve(en.target)}})},{threshold:.12,rootMargin:'0px 0px -36px 0px'});
  document.querySelectorAll('.reveal').forEach(el=>ro.observe(el));
  const secs=document.querySelectorAll('section[id]'),nls=document.querySelectorAll('.nav-links a');
  const so=new IntersectionObserver(e=>{e.forEach(en=>{if(en.isIntersecting){const id=en.target.getAttribute('id');nls.forEach(l=>{l.style.color=l.getAttribute('href')==='#'+id?'var(--gold)':''})}})},{threshold:.4});
  secs.forEach(s=>so.observe(s));
</script>

<?php wp_footer(); ?>
</body>
</html>
