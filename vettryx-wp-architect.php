<?php
/**
 * Plugin Name: VETTRYX WP Architect
 * Plugin URI:  https://github.com/vettryx/vettryx-wp-architect
 * Description: Motor dinâmico da VETTRYX para criação de Custom Post Types (CPTs), Taxonomias, Meta Boxes e Shortcodes sem plugins de terceiros.
 * Version:     1.2.1
 * Requires at least: 6.4
 * Requires PHP: 8.2
 * Text Domain: vettryx-wp-architect
 * Author:      VETTRYX Tech
 * Author URI:  https://vettryx.com.br
 * License:     Proprietária (Uso Comercial Exclusivo)
 * Vettryx Icon: dashicons-layout
 */

// Segurança: Impede acesso direto ao arquivo
if (!defined('ABSPATH')) {
    exit;
}

// Carrega os módulos
require_once plugin_dir_path(__FILE__) . 'includes/admin-interface.php';
require_once plugin_dir_path(__FILE__) . 'includes/dynamic-engine.php';
require_once plugin_dir_path(__FILE__) . 'includes/meta-boxes.php';
require_once plugin_dir_path(__FILE__) . 'includes/shortcodes.php';

// Carrega integrações de terceiros apenas no momento seguro do Elementor
add_action('elementor/widgets/register', function ($widgets_manager) {
    if (!class_exists('\Elementor\Widget_Base')) {
        return;
    }

    $widget_file = plugin_dir_path(__FILE__) . 'includes/integrations/elementor-gallery-widget.php';
    if (file_exists($widget_file)) {
        require_once $widget_file;
        if (class_exists('Vettryx_Architect_Elementor_Gallery')) {
            $widgets_manager->register(new Vettryx_Architect_Elementor_Gallery());
        }
    }
});

/**
 * Classe principal de inicialização
 */
class Vettryx_WP_Architect {
    public function __construct() {
        new Vettryx_WP_Architect_Admin();
        new Vettryx_WP_Architect_Engine();
        new Vettryx_WP_Architect_Meta_Boxes();
        new Vettryx_WP_Architect_Shortcodes();
    }
}

// Inicializa o plugin
new Vettryx_WP_Architect();
