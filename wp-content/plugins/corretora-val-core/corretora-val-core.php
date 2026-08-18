<?php
/**
 * Plugin Name:       Corretora Val Core
 * Plugin URI:        https://corretoraval.com.br
 * Description:       Funcionalidades principais da Corretora Val: CPTs, taxonomias, meta fields, galeria, configurações, dashboard, leads e admin.
 * Version:           1.2.0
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
define( 'CVC_VERSION', '1.2.0' );
define( 'CVC_DIR',     plugin_dir_path( __FILE__ ) );
define( 'CVC_URI',     plugin_dir_url( __FILE__ ) );

// Módulos
require_once CVC_DIR . 'inc/class-post-types.php';
require_once CVC_DIR . 'inc/class-taxonomies.php';
require_once CVC_DIR . 'inc/class-meta-fields.php';
require_once CVC_DIR . 'inc/class-settings.php';
require_once CVC_DIR . 'inc/class-dashboard.php';
require_once CVC_DIR . 'inc/class-leads.php';
require_once CVC_DIR . 'inc/class-admin.php';

// Inicializa
add_action( 'plugins_loaded', function () {
    CVC_Post_Types::init();
    CVC_Taxonomies::init();
    CVC_Meta_Fields::init();
    CVC_Settings::init();
    CVC_Dashboard::init();
    CVC_Leads::init();
    CVC_Admin::init();
} );
