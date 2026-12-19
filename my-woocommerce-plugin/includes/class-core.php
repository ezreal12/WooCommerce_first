<?php
/**
 * The core plugin class.
 *
 * This is used to define internationalization, admin-specific hooks, and
 * public-facing site hooks.
 *
 * Also maintains the unique identifier of this plugin as well as the current
 * version of the plugin.
 *
 * @link       https://example.com
 * @since      1.0.0
 *
 * @package    MyWooCommercePlugin
 * @subpackage MyWooCommercePlugin/includes
 */

namespace MyWooCommercePlugin;

/**
 * The core plugin class.
 *
 * @since      1.0.0
 * @package    MyWooCommercePlugin
 * @subpackage MyWooCommercePlugin/includes
 * @author     Your Name <email@example.com>
 */
class Core {

	/**
	 * The single instance of the class.
	 *
	 * @since 1.0.0
	 * @var Core|null
	 */
	protected static $instance = null;

	/**
	 * The unique identifier of this plugin.
	 *
	 * @since    1.0.0
	 * @access   protected
	 * @var      string    $plugin_name    The string used to uniquely identify this plugin.
	 */
	protected $plugin_name;

	/**
	 * The current version of the plugin.
	 *
	 * @since    1.0.0
	 * @access   protected
	 * @var      string    $version    The current version of the plugin.
	 */
	protected $version;

	/**
	 * The loader that's responsible for maintaining and registering all hooks that power
	 * the plugin.
	 *
	 * @since    1.0.0
	 * @access   protected
	 * @var      Loader    $loader    Maintains and registers all hooks for the plugin.
	 */
	protected $loader;

	/**
	 * Main Core Instance.
	 *
	 * Ensures only one instance of Core is loaded or can be loaded.
	 *
	 * @since 1.0.0
	 * @static
	 * @return Core - Main instance.
	 */
	public static function get_instance() {
		if ( null === self::$instance ) {
			self::$instance = new self();
		}
		return self::$instance;
	}

	/**
	 * Define the core functionality of the plugin.
	 *
	 * Set the plugin name and the plugin version that can be used throughout the plugin.
	 * Load the dependencies, define the locale, and set the hooks for the admin area and
	 * the public-facing side of the site.
	 *
	 * @since    1.0.0
	 */
	protected function __construct() {
		if ( defined( 'MY_WOOCOMMERCE_PLUGIN_VERSION' ) ) {
			$this->version = MY_WOOCOMMERCE_PLUGIN_VERSION;
		} else {
			$this->version = '1.0.0';
		}
		$this->plugin_name = 'my-woocommerce-plugin';

		$this->load_dependencies();
		$this->set_locale();
		$this->define_admin_hooks();
		$this->define_public_hooks();
		$this->define_woocommerce_hooks();
	}

	/**
	 * Prevent cloning of the instance.
	 *
	 * @since 1.0.0
	 */
	private function __clone() {
		// Singleton pattern: prevent cloning.
	}

	/**
	 * Prevent unserializing of the instance.
	 *
	 * @since 1.0.0
	 */
	public function __wakeup() {
		// Singleton pattern: prevent unserialization.
	}

	/**
	 * Load the required dependencies for this plugin.
	 *
	 * Include the following files that make up the plugin:
	 *
	 * - Loader: Orchestrates the hooks of the plugin.
	 * - I18n: Defines internationalization functionality.
	 * - Admin: Defines all hooks for the admin area.
	 * - Public_Hooks: Defines all hooks for the public side of the site.
	 *
	 * Create an instance of the loader which will be used to register the hooks
	 * with WordPress.
	 *
	 * @since    1.0.0
	 * @access   private
	 */
	private function load_dependencies() {
		/**
		 * The class responsible for orchestrating the actions and filters of the
		 * core plugin.
		 */
		require_once MY_WOOCOMMERCE_PLUGIN_PATH . 'includes/class-loader.php';

		/**
		 * The class responsible for defining internationalization functionality
		 * of the plugin.
		 */
		require_once MY_WOOCOMMERCE_PLUGIN_PATH . 'includes/class-i18n.php';

		/**
		 * The class responsible for defining all actions that occur in the admin area.
		 */
		require_once MY_WOOCOMMERCE_PLUGIN_PATH . 'admin/class-admin.php';

		/**
		 * The class responsible for defining all actions that occur in the public-facing
		 * side of the site.
		 */
		require_once MY_WOOCOMMERCE_PLUGIN_PATH . 'public/class-public.php';

		$this->loader = new Loader();
	}

	/**
	 * Define the locale for this plugin for internationalization.
	 *
	 * Uses the I18n class in order to set the domain and to register the hook
	 * with WordPress.
	 *
	 * @since    1.0.0
	 * @access   private
	 */
	private function set_locale() {
		$plugin_i18n = new I18n();

		$this->loader->add_action( 'plugins_loaded', $plugin_i18n, 'load_plugin_textdomain' );
	}

	/**
	 * Register all of the hooks related to the admin area functionality
	 * of the plugin.
	 *
	 * @since    1.0.0
	 * @access   private
	 */
	private function define_admin_hooks() {
		$plugin_admin = new Admin( $this->get_plugin_name(), $this->get_version() );

		// Enqueue styles and scripts.
		$this->loader->add_action( 'admin_enqueue_scripts', $plugin_admin, 'enqueue_styles' );
		$this->loader->add_action( 'admin_enqueue_scripts', $plugin_admin, 'enqueue_scripts' );

		// Add admin menu.
		$this->loader->add_action( 'admin_menu', $plugin_admin, 'add_admin_menu' );

		// Register settings.
		$this->loader->add_action( 'admin_init', $plugin_admin, 'register_settings' );
	}

	/**
	 * Register all of the hooks related to the public-facing functionality
	 * of the plugin.
	 *
	 * @since    1.0.0
	 * @access   private
	 */
	private function define_public_hooks() {
		$plugin_public = new PublicHooks( $this->get_plugin_name(), $this->get_version() );

		// Enqueue styles and scripts.
		$this->loader->add_action( 'wp_enqueue_scripts', $plugin_public, 'enqueue_styles' );
		$this->loader->add_action( 'wp_enqueue_scripts', $plugin_public, 'enqueue_scripts' );
	}

	/**
	 * Register all of the hooks related to WooCommerce functionality.
	 *
	 * @since    1.0.0
	 * @access   private
	 */
	private function define_woocommerce_hooks() {
		// Example: Add custom product field.
		$this->loader->add_action( 'woocommerce_product_options_general_product_data', $this, 'add_custom_product_field' );
		$this->loader->add_action( 'woocommerce_process_product_meta', $this, 'save_custom_product_field' );

		// Example: Modify product price.
		// $this->loader->add_filter( 'woocommerce_get_price_html', $this, 'modify_price_html', 10, 2 );
	}

	/**
	 * Add custom product field to admin.
	 *
	 * @since    1.0.0
	 */
	public function add_custom_product_field() {
		global $post;

		echo '<div class="options_group">';

		woocommerce_wp_text_input(
			array(
				'id'          => '_my_custom_field',
				'label'       => __( 'My Custom Field', 'my-woocommerce-plugin' ),
				'placeholder' => __( 'Enter custom value', 'my-woocommerce-plugin' ),
				'desc_tip'    => true,
				'description' => __( 'This is a custom field description.', 'my-woocommerce-plugin' ),
				'value'       => get_post_meta( $post->ID, '_my_custom_field', true ),
			)
		);

		echo '</div>';
	}

	/**
	 * Save custom product field.
	 *
	 * @since    1.0.0
	 * @param    int $post_id    The product ID.
	 */
	public function save_custom_product_field( $post_id ) {
		$custom_field = isset( $_POST['_my_custom_field'] ) ? sanitize_text_field( wp_unslash( $_POST['_my_custom_field'] ) ) : '';
		update_post_meta( $post_id, '_my_custom_field', $custom_field );
	}

	/**
	 * Run the loader to execute all of the hooks with WordPress.
	 *
	 * @since    1.0.0
	 */
	public function run() {
		$this->loader->run();
	}

	/**
	 * The name of the plugin used to uniquely identify it within the context of
	 * WordPress and to define internationalization functionality.
	 *
	 * @since     1.0.0
	 * @return    string    The name of the plugin.
	 */
	public function get_plugin_name() {
		return $this->plugin_name;
	}

	/**
	 * The reference to the class that orchestrates the hooks with the plugin.
	 *
	 * @since     1.0.0
	 * @return    Loader    Orchestrates the hooks of the plugin.
	 */
	public function get_loader() {
		return $this->loader;
	}

	/**
	 * Retrieve the version number of the plugin.
	 *
	 * @since     1.0.0
	 * @return    string    The version number of the plugin.
	 */
	public function get_version() {
		return $this->version;
	}
}
