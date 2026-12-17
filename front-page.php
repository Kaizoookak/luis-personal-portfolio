<?php
/**
 * Front Page Template
 *
 * @package LuisPortfolio
 */

get_header();
?>

<main id="primary" class="site-main">

    <?php get_template_part('template-parts/sections/hero'); ?>

    <?php get_template_part('template-parts/sections/about'); ?>

    <?php get_template_part('template-parts/sections/skills'); ?>

    <?php get_template_part('template-parts/sections/what-i-bring'); ?>

    <?php get_template_part('template-parts/sections/projects'); ?>

    <?php get_template_part('template-parts/sections/development-process'); ?>

    <?php get_template_part('template-parts/sections/journey'); ?>

    <?php get_template_part('template-parts/sections/beyond-code'); ?>

    <?php get_template_part('template-parts/sections/contact'); ?>

</main>

<?php get_footer(); ?>


