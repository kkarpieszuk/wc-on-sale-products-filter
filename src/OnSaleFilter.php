<?php
/**
 * OnSaleFilter class.
 *
 * Handles rendering and filtering of "On Sale" products in admin products list.
 */

namespace WC_On_Sale_Products_Filter;

/**
 * Class OnSaleFilter
 */
class OnSaleFilter {

	/**
	 * Constructor.
	 */
	public function __construct() {
		// Add filter to products admin list table
		add_filter( 'woocommerce_products_admin_list_table_filters', array( $this, 'add_on_sale_filter' ) );
		
		// Filter products query
		add_filter( 'request', array( $this, 'filter_products_query' ) );
	}

	/**
	 * Add on sale filter to the filters array.
	 *
	 * @param array $filters Array of filter callbacks.
	 * @return array
	 */
	public function add_on_sale_filter( $filters ) {
		$filters['on_sale'] = array( $this, 'render_on_sale_filter' );
		return $filters;
	}

	/**
	 * Render the on sale filter dropdown.
	 */
	public function render_on_sale_filter() {
		$current_on_sale = isset( $_GET['on_sale'] ) ? wc_clean( wp_unslash( $_GET['on_sale'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification.Recommended
		?>
		<select name="on_sale" id="dropdown_on_sale">
			<option value=""><?php esc_html_e( 'All', 'wc-on-sale-products-filter' ); ?></option>
			<option value="on_sale" <?php selected( 'on_sale', $current_on_sale, true ); ?>><?php esc_html_e( 'On Sale', 'wc-on-sale-products-filter' ); ?></option>
		</select>
		<?php
	}

	/**
	 * Filter products query to show only on sale products when filter is active.
	 *
	 * @param array $query_vars Query vars.
	 * @return array
	 */
	public function filter_products_query( $query_vars ) {
		global $pagenow, $typenow;

		// Only apply on products admin list page
		if ( 'edit.php' !== $pagenow || 'product' !== $typenow ) {
			return $query_vars;
		}

		// Check if on_sale filter is set
		if ( ! empty( $_GET['on_sale'] ) && 'on_sale' === $_GET['on_sale'] ) { // phpcs:ignore WordPress.Security.NonceVerification.Recommended
			$on_sale_ids = wc_get_product_ids_on_sale();

			// If no products on sale, return empty result
			if ( empty( $on_sale_ids ) ) {
				$query_vars['post__in'] = array( 0 );
				return $query_vars;
			}

			// If post__in already exists, merge with on_sale_ids (for compatibility with other filters)
			if ( ! empty( $query_vars['post__in'] ) ) {
				$query_vars['post__in'] = array_intersect( $query_vars['post__in'], $on_sale_ids );
				// If intersection is empty, return no results
				if ( empty( $query_vars['post__in'] ) ) {
					$query_vars['post__in'] = array( 0 );
				}
			} else {
				$query_vars['post__in'] = $on_sale_ids;
			}
		}

		return $query_vars;
	}
}

