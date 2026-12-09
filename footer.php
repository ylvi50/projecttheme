
  </div><!-- #content -->

  <?php
  $imprint_page = get_page_by_path( 'imprint' );
  if ( ! $imprint_page ) {
    $imprint_page = get_page_by_path( 'impressum' );
  }

  $privacy_policy_url = get_privacy_policy_url();
  if ( ! $privacy_policy_url ) {
    $privacy_page = get_page_by_path( 'privacy-policy' );
    if ( ! $privacy_page ) {
      $privacy_page = get_page_by_path( 'datenschutz' );
    }
    if ( ! $privacy_page ) {
      $privacy_page = get_page_by_path( 'datenschutzerklaerung' );
    }
    if ( $privacy_page ) {
      $privacy_policy_url = get_permalink( $privacy_page );
    }
  }
  ?>

  <footer id="colophon" class="site-footer footer-module">
    <div class="footer-content container-lg">
      <div class="footer-module__columns">
        <section class="footer-module__column">
          <h2 class="footer-module__heading"><?php esc_html_e( 'Contact us', 'textdomaintomodify' ); ?></h2>
          <address class="footer-module__contact">
            <span><?php echo esc_html( 'Musterstraße 18' ); ?></span>
            <a href="tel:+436606289168"><?php echo esc_html( '+43 660 62 89 168' ); ?></a>
            <a href="mailto:sports@area.at"><?php echo esc_html( 'sports@area.at' ); ?></a>
          </address>
        </section>

        <section class="footer-module__column">
          <h2 class="footer-module__heading"><?php esc_html_e( 'Socials', 'textdomaintomodify' ); ?></h2>
          <ul class="footer-module__socials">
            <li>
              <span class="footer-module__social-link" role="img" aria-label="Instagram">
                <svg viewBox="0 0 24 24" aria-hidden="true" focusable="false">
                  <rect x="3" y="3" width="18" height="18" rx="5"></rect>
                  <circle cx="12" cy="12" r="4"></circle>
                  <circle class="footer-module__icon-dot" cx="18" cy="6" r="1"></circle>
                </svg>
              </span>
            </li>
            <li>
              <span class="footer-module__social-link" role="img" aria-label="Facebook">
                <svg viewBox="0 0 24 24" aria-hidden="true" focusable="false">
                  <path d="M14 21v-8h3l.5-4H14V7c0-1.2.4-2 2-2h1.7V1.4C17 1.2 15.8 1 14.5 1 11 1 9 3.1 9 6.8V9H6v4h3v8z"></path>
                </svg>
              </span>
            </li>
            <li>
              <span class="footer-module__social-link" role="img" aria-label="YouTube">
                <svg viewBox="0 0 24 24" aria-hidden="true" focusable="false">
                  <rect x="2" y="5" width="20" height="14" rx="4"></rect>
                  <path class="footer-module__icon-play" d="m10 9 5 3-5 3z"></path>
                </svg>
              </span>
            </li>
          </ul>
        </section>

        <section class="footer-module__column">
          <h2 class="footer-module__heading"><?php esc_html_e( 'Sponsor by', 'textdomaintomodify' ); ?></h2>
          <ul class="footer-module__sponsors">
            <li><?php echo esc_html( 'Raiffeisen' ); ?></li>
            <li><?php echo esc_html( 'Sportshop.at' ); ?></li>
            <li><?php echo esc_html( 'Stadt Graz' ); ?></li>
          </ul>
        </section>
      </div>

      <?php if ( $imprint_page || $privacy_policy_url ) : ?>
        <nav class="footer-module__legal" aria-label="<?php esc_attr_e( 'Legal information', 'textdomaintomodify' ); ?>">
          <ul class="footer-module__legal-list">
            <?php if ( $imprint_page ) : ?>
              <li><a href="<?php echo esc_url( get_permalink( $imprint_page ) ); ?>"><?php esc_html_e( 'Imprint', 'textdomaintomodify' ); ?></a></li>
            <?php endif; ?>
            <?php if ( $privacy_policy_url ) : ?>
              <li><a href="<?php echo esc_url( $privacy_policy_url ); ?>"><?php esc_html_e( 'Privacy Policy', 'textdomaintomodify' ); ?></a></li>
            <?php endif; ?>
          </ul>
        </nav>
      <?php endif; ?>
    </div>
  </footer><!-- #colophon -->
</div><!-- #page -->

<?php wp_footer(); ?>

</body>
</html>
