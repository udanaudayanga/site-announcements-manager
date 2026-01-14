<?php
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

class SAM_Announcement_Visibility {

    public static function is_visible( $post_id ) {

        $post = get_post( $post_id );

        if ( ! $post || $post->post_type !== 'sam_announcement' ) {
            return false;
        }

        if ( $post->post_status !== 'publish' ) {
            return false;
        }

        $now = current_time( 'timestamp' );

        $start  = (int) get_post_meta( $post_id, '_sam_start_date', true );
        $expiry = (int) get_post_meta( $post_id, '_sam_expiry_date', true );

        if ( $start && $start > $now ) {
            return false;
        }

        if ( $expiry && $expiry <= $now ) {
            return false;
        }

        return true;
    }
}
