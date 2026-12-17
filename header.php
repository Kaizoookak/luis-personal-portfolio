
<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo('charset'); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <script>
        (function () {
            try {
                const savedTheme = localStorage.getItem('portfolio-theme');
                document.documentElement.setAttribute(
                    'data-theme',
                    savedTheme === 'dark' ? 'dark' : 'light'
                );
            } catch (error) {
                document.documentElement.setAttribute('data-theme', 'light');
            }
        })();
    </script>

    <?php wp_head(); ?>
</head>

<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<header class="site-header">
    <div class="container header-container">

        <!-- LKC BRAND LOGO -->
        <a href="<?php echo esc_url(home_url('/')); ?>"
           class="site-logo"
           aria-label="Luis Karl Consolacion - Home">

            <img
                src="<?php echo esc_url(get_theme_file_uri('/assets/images/branding/LKC.webp')); ?>"
                alt="LKC - Luis Karl Consolacion"
                class="site-logo-image"
                width="64"
                height="64"
                fetchpriority="high"
            >

        </a>

        <button class="menu-toggle" aria-label="Toggle navigation"
            aria-expanded="false" aria-controls="primary-navigation">
            <span></span>
            <span></span>
            <span></span>
        </button>

        <nav id="primary-navigation" class="primary-navigation">
            <a href="<?php echo esc_url(home_url('/')); ?>">Home</a>
            <a href="<?php echo esc_url(home_url('/#about')); ?>">About</a>
            <a href="<?php echo esc_url(home_url('/#skills')); ?>">Skills</a>
            <a href="<?php echo esc_url(home_url('/#projects')); ?>">Projects</a>
            <a href="<?php echo esc_url(home_url('/#contact')); ?>">Contact</a>

            <button
                type="button"
                class="theme-toggle"
                id="theme-toggle"
                aria-label="Switch to light mode"
                title="Switch to light mode"
            >
                <span class="theme-toggle-icon" aria-hidden="true">?</span>
            </button>

            <a href="<?php echo esc_url(home_url('/#contact')); ?>" class="header-cta">
                Let's Talk <span>&#8599;</span>
            </a>
        </nav>

    </div>
</header>
