<?php
/**
 * Plugin Name: WC On Sale Products Filter
 * Description: Adds "On Sale" filter to WooCommerce products list in admin panel.
 * Author: Konrad Karpieszuk
 * Version: 1.0.0
 * Text Domain: wc-on-sale-products-filter
 * Domain Path: /languages/
 * Requires at least: 5.8
 * Requires PHP: 7.2
 * Requires Plugins: woocommerce
 * License: GPL v2 or later
 */

// Prevent direct access
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

// Initialize the plugin after all plugins are loaded
add_action( 'plugins_loaded', function() {
	// Check if WooCommerce is active
	if ( ! class_exists( 'WooCommerce' ) ) {
		add_action( 'admin_notices', function() {
			?>
			<div class="notice notice-error">
				<p><?php esc_html_e( 'WC On Sale Products Filter requires WooCommerce to be installed and active.', 'wc-on-sale-products-filter' ); ?></p>
			</div>
			<?php
		} );
		return;
	}

	// Load the filter class
	require_once __DIR__ . '/src/OnSaleFilter.php';

	// Initialize the filter
	new \WC_On_Sale_Products_Filter\OnSaleFilter();
} );

