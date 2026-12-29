<?php
namespace fx_builder\builder;
if ( ! defined( 'WPINC' ) ) {
    die;
}
new Front();

/**
 * Front-End Implementation
 * @since 1.0.0
 */
class Front {

    public function __construct() {

        /* Filter content with FX Builder content. */
        add_filter( 'the_content', [ $this, 'content_filter' ], 1 );

        /* Enqueue Scripts */
        add_action( 'wp_enqueue_scripts', [ $this, 'scripts' ], 1 );

        /* Post Class */
        add_filter( 'post_class', [ $this, 'post_class' ], 10, 3 );
    }

    /**
     * Content Filter
     * This will format content with FX Builder data.
     */
    public function content_filter( $content ) {
        $post_id   = get_the_ID();
        $post_type = get_post_type( $post_id );
        if ( ! post_type_supports( $post_type, 'fx_builder' ) || ! get_post_meta( $post_id, '_fxb_active', true ) ) {
            return $content;
        }

        /* Until the password is entered, $content is the password form. */
        if ( post_password_required( $post_id ) ) {
            return $content;
        }

        $builder = Functions::content( $post_id ); // Item content is already run through wpautop.
        if ( false === $builder ) {
            return $content;
        }

        /* Skip wpautop for this post only; it is restored after this post so later posts in the loop keep their paragraphs. */
        if ( has_filter( 'the_content', 'wpautop' ) ) {
            remove_filter( 'the_content', 'wpautop' );
            add_filter( 'the_content', [ $this, 'restore_wpautop' ], 11 );
        }
        return $builder;
    }

    /**
     * Put wpautop back after a builder post has been rendered.
     */
    public function restore_wpautop( $content ) {
        add_filter( 'the_content', 'wpautop' );
        remove_filter( 'the_content', [ $this, 'restore_wpautop' ], 11 );
        return $content;
    }

    /**
     * Front-End Scripts
     */
    public function scripts() {
        if ( apply_filters( 'fx_builder_css', true ) ) {
            wp_enqueue_style( 'fx-builder', URI . 'assets/front.css', [], VERSION );
            $medium = max( 320, min( 1920, absint( get_option( 'fxb_breakpoint_medium', 768 ) ) ) );
            $small  = max( 320, min( 1920, absint( get_option( 'fxb_breakpoint_small', 480 ) ) ) );
            $inline = sprintf(
                '@media screen and (max-width:%dpx){.fxb-container .fxb-row>.fxb-wrap{grid-template-columns:1fr 1fr}}',
                $medium
            ) . sprintf(
                '@media screen and (max-width:%dpx){.fxb-container .fxb-row>.fxb-wrap{grid-template-columns:1fr}}',
                $small
            );
            if ( get_option( 'fxb_hide_empty_paragraphs', 1 ) ) {
                $inline .= '.fxb-container p:empty{display:none}';
            }
            wp_add_inline_style( 'fx-builder', $inline );
        }
    }

    /**
     * Post Class
     */
    public function post_class( $classes, $class, $post_id ) {
        $post_type = get_post_type( $post_id );
        if ( ! post_type_supports( $post_type, 'fx_builder' ) ) {
            return $classes;
        }
        $active = get_post_meta( $post_id, '_fxb_active', true );
        if ( $active ) {
            $classes[] = 'fx-builder-entry';
        }
        return $classes;
    }
}
