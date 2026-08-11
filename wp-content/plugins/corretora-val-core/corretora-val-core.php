<?php
/**
 * Plugin Name:       Corretora Val Core
 * Plugin URI:        https://corretoraval.com.br
 * Description:       Funcionalidades principais da Corretora Val: CPTs, taxonomias, meta fields, admin e integrações.
 * Version:           1.0.0
 * Author:            Corretora Val
 * Author URI:        https://corretoraval.com.br
 * Text Domain:       corretora-val-core
 * Domain Path:       /languages
 * Requires at least: 6.0
 * Requires PHP:      8.0
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

// Constantes
define( 'CVC_VERSION', '1.0.0' );
define( 'CVC_DIR',     plugin_dir_path( __FILE__ ) );
define( 'CVC_URI',     plugin_dir_url( __FILE__ ) );

// Módulos
require_once CVC_DIR . 'inc/class-post-types.php';
require_once CVC_DIR . 'inc/class-taxonomies.php';
require_once CVC_DIR . 'inc/class-meta-fields.php';
require_once CVC_DIR . 'inc/class-admin.php';

// Inicializa
add_action( 'plugins_loaded', function () {
    CVC_Post_Types::init();
    CVC_Taxonomies::init();
    CVC_Meta_Fields::init();
    CVC_Admin::init();
} );