<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo('charset'); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <?php wp_head(); ?>
</head>

<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<header class="site-header">
    <div class="container header-container">

        <a href="<?php echo esc_url(home_url('/')); ?>" class="site-logo">
            <span class="logo-bracket">&lt;</span>LK<span class="logo-bracket">/&gt;</span>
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

            <a href="<?php echo esc_url(home_url('/#contact')); ?>" class="header-cta">
                Let's Talk <span>↗</span>
            </a>
        </nav>

    </div>
</header>
