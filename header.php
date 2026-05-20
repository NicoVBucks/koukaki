<?php
/**
 * The header for our theme
 *
 * This is the template that displays all of the <head> section and everything up until <div id="content">
 *
 * @link https://developer.wordpress.org/themes/basics/template-files/#template-partials
 *
 * @package Fleurs_d\'oranger_&_Chats_errants
 */

?>
<!doctype html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<link rel="profile" href="https://gmpg.org/xfn/11">

	<?php wp_head(); ?>
</head>

<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<div id="page" class="site">
	<a class="skip-link screen-reader-text" href="#primary"><?php esc_html_e( 'Skip to content', 'foce' ); ?></a>

	<header id="masthead" class="site-header">

		<nav id="site-navigation" class="main-navigation">

    <a class="site-title-header" href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php bloginfo( 'name' ); ?></a>

    <button class="menu-toggle" aria-controls="primary-menu" aria-expanded="false">
        <span class="line"></span>
        <span class="line"></span>
        <span class="line"></span>
    </button>

    

    <ul class="nav-menu">

    <div class="menu-ouvert">
        
        <div class="images-menu">
            <img src="<?php echo esc_url( get_stylesheet_directory_uri() ); ?>/assets/images/minorchid.png" alt="Orchidée" class="orchidee">
            <img src="<?php echo esc_url( get_stylesheet_directory_uri() ); ?>/assets/images/minflower.png" alt="Fleur" class="fleur">
            <img src="<?php echo esc_url( get_stylesheet_directory_uri() ); ?>/assets/images/minsunflower.png" alt="Marguerite" class="marguerite">
            <img src="<?php echo esc_url( get_stylesheet_directory_uri() ); ?>/assets/images/minhibiscusfooter.png" alt="Fleur hibiscus" class="hibiscus">
            <img src="<?php echo esc_url( get_stylesheet_directory_uri() ); ?>/assets/images/minRandomFlower.png" alt="Fleur random" class="fleurMauve">
            <img src="<?php echo esc_url( get_stylesheet_directory_uri() ); ?>/assets/images/minchatmauve.png" alt="Chat mauve" class="chat-mauve">
            <img src="<?php echo esc_url( get_stylesheet_directory_uri() ); ?>/assets/images/minchatorange.png" alt="Chat orange" class="chat-orange">
            <img src="<?php echo esc_url( get_stylesheet_directory_uri() ); ?>/assets/images/minchatgris.png" alt="Chat gris" class="chat-gris">
        </div>
    </div>

    <li class="menu-logo">
        <img src="<?php echo esc_url( get_template_directory_uri() ); ?>/assets/images/logo2.png" alt="Fleurs d'oranger & chats errants">
    </li>
    <li><a href="#story">Histoire</a></li>
    <li><a href="#characters">Personnages</a></li>
    <li><a href="#place">Lieu</a></li>
    <li><a href="#studio">Studio Koukaki</a></li>

            <div class="footer-burger">
                <ul class="burger-menu-footer-link">
                    <li><a href="#colophon">STUDIO KOUKAKI</a></li>
                </ul>
            </div>

    </ul>
        </nav>
        <!-- #site-navigation -->
	</header><!-- #masthead -->
