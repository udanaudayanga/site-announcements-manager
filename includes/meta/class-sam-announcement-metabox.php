<?php
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

class SAM_Announcement_Metabox {

    public function __construct() {
        add_action( 'add_meta_boxes', [ $this, 'register_metabox' ] );
    }

    public function register_metabox() {
        add_meta_box(
            'sam_announcement_dates',
            'Announcement Schedule',
            [ $this, 'render_metabox' ],
            'sam_announcement',
            'side',
            'default'
        );
    }

    public function render_metabox( $post ) {

        wp_nonce_field( 'sam_announcement_dates', 'sam_announcement_dates_nonce' );

        $start  = get_post_meta( $post->ID, '_sam_start_date', true );
        $expiry = get_post_meta( $post->ID, '_sam_expiry_date', true );

        $start_value  = $start ? date( 'Y-m-d', (int) $start ) : '';
        $expiry_value = $expiry ? date( 'Y-m-d', (int) $expiry ) : '';
        ?>
        <p>
            <label for="sam_start_date">Start Date</label><br />
            <input type="date" id="sam_start_date" name="sam_start_date" value="<?php echo esc_attr( $start_value ); ?>" />
        </p>

        <p>
            <label for="sam_expiry_date">Expiry Date</label><br />
            <input type="date" id="sam_expiry_date" name="sam_expiry_date" value="<?php echo esc_attr( $expiry_value ); ?>" />
        </p>
        <?php
    }
}

new SAM_Announcement_Metabox();
