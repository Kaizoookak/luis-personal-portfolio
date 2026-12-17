
<footer class="site-footer">
    <div class="container">

        <div class="footer-top">
            <a href="<?php echo esc_url(home_url('/')); ?>"
               class="site-logo"
               aria-label="Luis Karl Consolacion - Home">
                <img
                    src="<?php echo esc_url(get_theme_file_uri('/assets/images/branding/LKC.webp')); ?>"
                    alt="LKC - Luis Karl Consolacion"
                    class="site-logo-image"
                    width="64"
                    height="64"
                    loading="lazy"
                >
            </a>

            <p class="footer-message">
                Learning, building, and growing through technology.
            </p>

            <a href="<?php echo esc_url(home_url('/#home')); ?>" class="back-to-top">
                Back to top &uarr;
            </a>
        </div>

        <div class="footer-bottom">
            <p>
                &copy; <?php echo esc_html(wp_date('Y')); ?>
                Luis Karl Consolacion. All rights reserved.
            </p>

            <p class="footer-credit">
                Designed &amp; developed with curiosity.
            </p>
        </div>

    </div>
</footer>

<?php wp_footer(); ?>
</body>
</html>
