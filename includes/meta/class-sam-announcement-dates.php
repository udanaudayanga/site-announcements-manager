<?php
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

class SAM_Announcement_Dates {

    public function __construct() {
        add_action( 'init', [ $this, 'register_meta' ] );
        add_action( 'save_post_sam_announcement', [ $this, 'save_meta' ] );
    }

    public function register_meta() {

        register_post_meta(
            'sam_announcement',
            '_sam_start_date',
            [
                'type'         => 'integer',
                'single'       => true,
                'show_in_rest' => true,
                'auth_callback'=> function () {
                    return current_user_can( 'edit_posts' );
                },
            ]
        );

        register_post_meta(
            'sam_announcement',
            '_sam_expiry_date',
            [
                'type'         => 'integer',
                'single'       => true,
                'show_in_rest' => true,
                'auth_callback'=> function () {
                    return current_user_can( 'edit_posts' );
                },
            ]
        );
    }

    public function save_meta( $post_id ) {

        if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
            return;
        }

        if ( ! current_user_can( 'edit_post', $post_id ) ) {
            return;
        }

        // Verify nonce.
        if (
            ! isset( $_POST['sam_announcement_dates_nonce'] ) ||
            ! wp_verify_nonce(
                $_POST['sam_announcement_dates_nonce'],
                'sam_announcement_dates'
            )
        ) {
            return;
        }


        if ( isset( $_POST['sam_start_date'] ) ) {
            $start = strtotime( sanitize_text_field( $_POST['sam_start_date'] ) );
            update_post_meta( $post_id, '_sam_start_date', $start ?: '' );
        }

        if ( isset( $_POST['sam_expiry_date'] ) ) {
            $expiry = strtotime( sanitize_text_field( $_POST['sam_expiry_date'] ) );
            update_post_meta( $post_id, '_sam_expiry_date', $expiry ?: '' );
        }
    }
}

new SAM_Announcement_Dates();
