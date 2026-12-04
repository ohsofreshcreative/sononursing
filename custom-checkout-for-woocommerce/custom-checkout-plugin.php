<?php
/**
 * Plugin Name:       Niestandardowe Pola Checkout WooCommerce
 * Description:       Dodaje niestandardowe pola dla uczestnika, wybór typu faktury i zgody na stronie zamówienia WooCommerce.
 * Version:           1.0.0
 * Author:            ohsofreshcreative
 * License:           GPL-2.0+
 * License URI:       http://www.gnu.org/licenses/gpl-2.0.txt
 * Text Domain:       custom-checkout-plugin
 */

// Zabezpieczenie przed bezpośrednim dostępem
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

/**
 * Główna klasa wtyczki.
 */
final class Custom_Checkout_Plugin {

    /**
     * Wersja wtyczki.
     */
    const VERSION = '1.0.0';

    /**
     * Instancja klasy.
     */
    private static $_instance = null;

    /**
     * Gwarantuje, że istnieje tylko jedna instancja klasy (Singleton).
     */
    public static function instance() {
        if ( is_null( self::$_instance ) ) {
            self::$_instance = new self();
        }
        return self::$_instance;
    }

    /**
     * Konstruktor.
     */
    private function __construct() {
        $this->define_constants();
        $this->includes();
        $this->init_hooks();
    }

    /**
     * Definiowanie stałych.
     */
    private function define_constants() {
        define( 'CCP_PLUGIN_DIR', plugin_dir_path( __FILE__ ) );
        define( 'CCP_PLUGIN_URL', plugin_dir_url( __FILE__ ) );
    }

    /**
     * Dołączanie plików.
     */
    private function includes() {
        require_once CCP_PLUGIN_DIR . 'includes/class-checkout-fields.php';
        require_once CCP_PLUGIN_DIR . 'includes/class-checkout-validation.php';
        require_once CCP_PLUGIN_DIR . 'includes/class-checkout-agreements.php';
    }

    /**
     * Rejestracja hooków WordPressa.
     */
    private function init_hooks() {
        // Ładowanie skryptów JS
        add_action( 'wp_enqueue_scripts', [ $this, 'enqueue_scripts' ] );
        
        // Inicjalizacja klas z logiką
        new Checkout_Fields();
        new Checkout_Validation();
        new Checkout_Agreements();
    }

    /**
     * Rejestracja i ładowanie skryptów JS.
     */
    public function enqueue_scripts() {
        // Ładuj skrypt tylko na stronie zamówienia
        if ( function_exists( 'is_checkout' ) && is_checkout() ) {
            wp_enqueue_script(
                'custom-checkout-logic',
                CCP_PLUGIN_URL . 'assets/js/checkout-logic.js',
                [ 'jquery' ], // WooCommerce używa jQuery, więc dodajemy jako zależność
                self::VERSION,
                true // Ładuj w stopce
            );
        }
    }
}

/**
 * Inicjalizacja wtyczki.
 */
function custom_checkout_plugin_run() {
    return Custom_Checkout_Plugin::instance();
}

// Uruchom wtyczkę po załadowaniu wszystkich wtyczek
add_action( 'plugins_loaded', 'custom_checkout_plugin_run' );