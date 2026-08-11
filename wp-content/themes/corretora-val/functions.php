<?php
/**
 * Corretora Val — functions.php
 * Ponto de entrada do tema. Carrega os módulos de configuração.
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

// Constantes do tema
define( 'CV_THEME_VERSION', '1.0.0' );
define( 'CV_THEME_DIR',     get_template_directory() );
define( 'CV_THEME_URI',     get_template_directory_uri() );

// Módulos
require_once CV_THEME_DIR . '/inc/setup.php';
require_once CV_THEME_DIR . '/inc/enqueue.php';
require_once CV_THEME_DIR . '/inc/helpers.php';