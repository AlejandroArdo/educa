<?php
/**
 * The header for our theme
 *
 * This is the template that displays all of the <head> section and everything up until <div id="content">
 *
 * @package Edilberto_Hub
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

<body <?php body_class('bg-background text-foreground'); ?>>
<div id="page" class="site min-h-screen flex flex-col">
    <a class="skip-link screen-reader-text" href="#content"><?php esc_html_e( 'Skip to content', 'edilberto-hub' ); ?></a>

    <header id="masthead" class="site-header bg-background/80 backdrop-blur-sm sticky top-0 z-50 border-b">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center h-16">
                <div class="flex-shrink-0">
                    <a href="<?php echo esc_url( home_url( '/' ) ); ?>" rel="home" class="text-2xl font-bold text-primary">
                        Edilberto.pe
                    </a>
                </div>
                <nav class="hidden md:flex md:space-x-8">
                    <a href="/cursos" class="text-muted-foreground hover:text-primary transition-colors">Cursos</a>
                    <a href="/certificados" class="text-muted-foreground hover:text-primary transition-colors">Certificados</a>
                    <a href="/contacto" class="text-muted-foreground hover:text-primary transition-colors">Contacto</a>
                </nav>
                <div class="hidden md:block">
                    <a href="#" class="bg-primary text-primary-foreground hover:bg-primary/90 px-4 py-2 rounded-md text-sm font-medium">
                        Iniciar Sesión
                    </a>
                </div>
            </div>
        </div>
    </header>

    <div id="content" class="site-content flex-grow">
