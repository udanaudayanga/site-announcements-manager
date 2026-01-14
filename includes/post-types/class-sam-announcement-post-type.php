<?php
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

class SAM_Announcement_Post_Type {

    public function __construct() {
        add_action( 'init', [ $this, 'register_post_type' ] );
    }

    public function register_post_type() {

        $labels = [
            'name'          => 'Announcements',
            'singular_name' => 'Announcement',
        ];

        $args = [
            'labels'             => $labels,
            'public'             => false,
            'show_ui'            => true,
            'show_in_menu'       => true,
            'show_in_rest'       => true,
            'supports'           => [ 'title', 'editor', 'revisions' ],
            'exclude_from_search'=> true,
            'publicly_queryable' => false,
            'show_in_nav_menus'  => false,
        ];

        register_post_type( 'sam_announcement', $args );
    }
}

new SAM_Announcement_Post_Type();
