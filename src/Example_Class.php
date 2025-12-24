<?php

declare( strict_types = 1 );

namespace VendorName\PluginName;

defined( 'ABSPATH' ) or exit;

/**
 * Example class.
 *
 * @since 1.0.0
 */
class Example_Class {

	/**
	 * Constructor.
	 *
	 * @since 1.0.0
	 */
	public function __construct() {
		add_action( 'wp_footer', array( $this, 'method_example' ) );
		add_action( 'wp_enqueue_scripts', array( $this, 'enqueue_example' ) );

        add_action( "admin_menu", [ $this, "add_menu" ]);
        add_action( "admin_init", [ $this, "add_capability" ]);
	}

    function add_menu() {
        add_menu_page(
            "My Plugin",               // page title
            "My Plugin",               // menu title
            "manage_my_plugin",        // custom capability
            PLUGIN_NAME_PLUGIN_BASENAME,            // menu slug
            [ $this, "render_admin_page" ],       // callback
            "dashicons-admin-generic", // icon url
            6                          // position
        );
    }

    function add_capability() {
        $roles = array("administrator", "editor");

        foreach ($roles as $role) {
            $role = get_role($role);
            $role->add_cap("manage_my_plugin");
        }
    }
    public function render_admin_page() {

        ?>

            <h2>My Plugin</h2>

            <div class="wrap">
                <button onclick="location.href=location.href+'&previewAudio=1'" type="button">Preview</button>
                <button onclick="location.href=location.href+'&previewAudio=1&saveAudio=1'" type="button">Save</button>
                <button onclick="location.href=location.href+'&previewAudio=0&saveAudio=0'" type="button">Close</button>

        <?php

        if (!isset($_REQUEST['previewAudio']) or $_REQUEST['previewAudio'] !== '1') {
            return;
        }

        $posts = get_posts([
            'post_type'      => 'attachment',
            'post_mime_type' => 'audio/mpeg',
            'posts_per_page' => -1,
            'fields'         => 'ids',
            'order'          => 'ASC',
        ]);

        $list = [];
        $names = [];

        $dir = WP_CONTENT_DIR . '/uploads/stream' . time() . '/';

        if (isset($_REQUEST['saveAudio']) and $_REQUEST['saveAudio'] === '1') {
            mkdir($dir);
        }

        for ($i = 0; $i < 5; $i++) {

            shuffle($posts);

            foreach ( $posts as $post_id ) {
                $meta = wp_get_attachment_metadata( $post_id );
                $file = get_attached_file( $post_id );
                $tags = wp_read_audio_metadata( $file );

                $title = (!empty($tags['artist']) and !empty($tags['title'])) ?
                    trim($tags['artist']) . ' - ' . trim($tags['title']) : get_the_title( $post_id );

                $key = sprintf('%04d', $post_id) . $meta['length'];
                $list[] = $key;
                $names[ $post_id ] = $title;

                if (isset($_REQUEST['saveAudio']) and $_REQUEST['saveAudio'] === '1') {
                    copy($file, $dir . $post_id . '.mp3');
                }
            }

            if (isset($_REQUEST['saveAudio']) and $_REQUEST['saveAudio'] === '1') {
                file_put_contents( $dir . 'streamMap.json', json_encode( $list ) );
                file_put_contents( $dir . 'names.json', json_encode( $names ) );
                echo '<h3>Saved: ' . count($list) . '</h3>';
            }
        }

        ?>

            <pre>
                <?php print_r( $list ); ?>
                <?php print_r( $names ); ?>
            </pre>
        </div>

        <?php
    }


    /**
	 * Method example.
	 *
	 * @return void
	 * @since 1.0.0
	 */
	public function method_example(): void {
		esc_html_e( 'Example method for Plugin Name.', 'plugin-name' );
	}

	/**
	 * Enqueue example.
	 *
	 * @return void
	 * @since 1.0.0
	 */
	public function enqueue_example(): void {
		// Enqueue the bundled CSS.
		wp_enqueue_style(
			'plugin-name-bundle',
			PLUGIN_NAME_PLUGIN_DIR_URL . 'assets/bundle/example-bundle.min.css',
			array(),
			PLUGIN_NAME_PLUGIN_VERSION
		);

		// Enqueue the bundled JavaScript.
		wp_enqueue_script(
			'plugin-name-bundle',
			PLUGIN_NAME_PLUGIN_DIR_URL . 'assets/bundle/example-bundle.min.js',
			array( 'wp-i18n' ), // Dependencies.
			PLUGIN_NAME_PLUGIN_VERSION,
			true // Load in footer.
		);

		// Set script translations.
		wp_set_script_translations(
			'plugin-name-bundle',
			'plugin-name',
			PLUGIN_NAME_PLUGIN_DIR_PATH . 'i18n/languages'
		);

		// Enqueue the static CSS.
		wp_enqueue_style(
			'plugin-name-static',
			PLUGIN_NAME_PLUGIN_DIR_URL . 'assets/static/example-css.min.css',
			array(),
			PLUGIN_NAME_PLUGIN_VERSION
		);

		// Enqueue the static JavaScript.
		wp_enqueue_script(
			'plugin-name-static',
			PLUGIN_NAME_PLUGIN_DIR_URL . 'assets/static/example-js.min.js',
			array( 'wp-i18n' ), // Dependencies.
			PLUGIN_NAME_PLUGIN_VERSION,
			true // Load in footer.
		);

		// Set script translations.
		wp_set_script_translations(
			'plugin-name-static',
			'plugin-name',
			PLUGIN_NAME_PLUGIN_DIR_PATH . 'i18n/languages'
		);
	}
}
