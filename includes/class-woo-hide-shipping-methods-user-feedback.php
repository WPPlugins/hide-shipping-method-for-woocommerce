<?php

/**
 * Plugin review class.
 * Prompts users to give a review of the plugin on WordPress.org after a period of usage.
 *
 * Heavily based on code by CoBlocks
 * https://github.com/coblocks/coblocks/blob/master/includes/admin/class-coblocks-feedback.php
 *
 * @package   HideShipping
 * @author    theDotstore from HideShipping
 * @link      https://editorshideshipping.com
 * @license   http://opensource.org/licenses/gpl-2.0.php GNU Public License
 */
// Exit if accessed directly.
if ( !defined( 'ABSPATH' ) ) {
    exit;
}
/**
 * Main Feedback Notice Class
 */
class HideShipping_User_Feedback
{
    /**
     * Slug.
     *
     * @var string $slug
     */
    private  $slug ;
    /**
     * Name.
     *
     * @var string $name
     */
    private  $name ;
    /**
     * Time limit.
     *
     * @var string $time_limit
     */
    private  $time_limit ;
    /**
     * No Bug Option.
     *
     * @var string $nobug_option
     */
    public  $nobug_option ;
    /**
     * Activation Date Option.
     *
     * @var string $date_option
     */
     /**
     * Checkout Our Premium Plugin.
     *
     * @var string $slug
     */
    private  $copp1_option ;
    public  $date_option ;
    /**
     * Class constructor.
     *
     * @param string $args Arguments.
     */
    public function __construct( $args )
    {
        $this->slug = $args['slug'];
        $this->name = $args['name'];
        $this->date_option = $this->slug . '_activation_date';
        $this->nobug_option = $this->slug . '_no_bug';
        $this->copp1_option = $this->slug . '_copp1';
        $this->sticky_transient = $this->slug;

        if ( isset( $args['time_limit'] ) ) {
            $this->time_limit = $args['time_limit'];
        } else {
            $this->time_limit = WEEK_IN_SECONDS;
        }
        
        // Add actions.
        add_action( 'admin_init', array( $this, 'check_installation_date' ) );
        add_action( 'admin_init', array( $this, 'set_no_bug' ), 5 );
    }
    
    /**
     * Seconds to words.
     *
     * @param string $seconds Seconds in time.
     */
    public function seconds_to_words( $seconds )
    {
        // Get the years.
        $years = intval( $seconds ) / YEAR_IN_SECONDS % 100;
        
        if ( $years > 1 ) {
            /* translators: Number of years */
            return sprintf( __( '%s years', 'block-options' ), $years );
        } elseif ( $years > 0 ) {
            return __( 'a year', 'block-options' );
        }
        
        // Get the weeks.
        $weeks = intval( $seconds ) / WEEK_IN_SECONDS % 52;
        
        if ( $weeks > 1 ) {
            /* translators: Number of weeks */
            return sprintf( __( '%s weeks', 'block-options' ), $weeks );
        } elseif ( $weeks > 0 ) {
            return __( 'a week', 'block-options' );
        }
        
        // Get the days.
        $days = intval( $seconds ) / DAY_IN_SECONDS % 7;
        
        if ( $days > 1 ) {
            /* translators: Number of days */
            return sprintf( __( '%s days', 'block-options' ), $days );
        } elseif ( $days > 0 ) {
            return __( 'a day', 'block-options' );
        }
        
        // Get the hours.
        $hours = intval( $seconds ) / HOUR_IN_SECONDS % 24;
        
        if ( $hours > 1 ) {
            /* translators: Number of hours */
            return sprintf( __( '%s hours', 'block-options' ), $hours );
        } elseif ( $hours > 0 ) {
            return __( 'an hour', 'block-options' );
        }
        
        // Get the minutes.
        $minutes = intval( $seconds ) / MINUTE_IN_SECONDS % 60;
        
        if ( $minutes > 1 ) {
            /* translators: Number of minutes */
            return sprintf( __( '%s minutes', 'block-options' ), $minutes );
        } elseif ( $minutes > 0 ) {
            return __( 'a minute', 'block-options' );
        }
        
        // Get the seconds.
        $seconds = intval( $seconds ) % 60;
        
        if ( $seconds > 1 ) {
            /* translators: Number of seconds */
            return sprintf( __( '%s seconds', 'block-options' ), $seconds );
        } elseif ( $seconds > 0 ) {
            return __( 'a second', 'block-options' );
        }
    
    }
    
    /**
     * Check date on admin initiation and add to admin notice if it was more than the time limit.
     */
    public function check_installation_date()
    {
        $this_day = date( 'Y-m-d' );
        $today = date_create( $this_day );
        //$this_day
        $today_date_form = date_format( $today, 'Y-m-d' );

        if ( !get_site_option( $this->nobug_option ) || false === get_site_option( $this->nobug_option ) ) {
            add_site_option( $this->date_option, time() );
            // Retrieve the activation date.
            $install_date = get_site_option( $this->date_option );
            // If difference between install date and now is greater than time limit, then display notice.
            if ( time() - $install_date > $this->time_limit ) {
                add_action( 'admin_notices', array( $this, 'display_admin_notice' ) );
            }
        }

        /*
         * Check date when user has clicked on 'no thanks' button for checkout our premium plugins
         */
        $check_sticky_copp1_note_cancel = get_transient( $this->sticky_transient . 'sticky_copp1_note_cancel' );
        $check_sticky_copp1_note_cancel_format = '';
        if ( !empty($check_sticky_copp1_note_cancel) ) {
            $check_sticky_copp1_note_cancel_format = date_format( $check_sticky_copp1_note_cancel, 'Y-m-d' );
        }
        /*
         * Check interval based on 2 days for checkout our premium plugins
         */
        //if ( $current_diff % 2 == 0 ) {
            
            if ( $check_sticky_copp1_note_cancel_format !== $today_date_form ) {
                set_transient( $this->sticky_transient . 'sticky_coppbf_note', '1' );
            } else {
                set_transient( $this->sticky_transient . 'sticky_coppbf_note', '0' );
            }
        
        //}
        /*
         * Check if all condition match for checkout our premium plugins
         */
        $check_sticky_copp_note = get_transient( $this->sticky_transient . 'sticky_copp_note' );
        if ( '1' === $check_sticky_copp_note ) {
            add_action( 'admin_notices', array( $this, 'display_notice_for_copp' ) );
        }
        /*
         * Check if all condition match for checkout our premium plugins
         */
        $check_sticky_copp_note1 = get_transient( $this->sticky_transient . 'sticky_coppbf_note' );
        if ( '1' === $check_sticky_copp_note1 ) {
            add_action( 'admin_notices', array( $this, 'display_notice_for_copp1' ) );
        }
    
    }
    
    /**
     * Display the admin notice.
     */
    public function display_admin_notice()
    {
        $screen = get_current_screen();
        
        if ( isset( $screen->base ) && 'woocommerce_page_whsm-start-page' === $screen->base ) {
            $no_bug_url = wp_nonce_url( admin_url( 'plugins.php?' . $this->nobug_option . '=true' ), 'editorshideshipping-feedback-nounce' );
            $time = $this->seconds_to_words( time() - get_site_option( $this->date_option ) );
            ?>

		<style>
		.notice.editorshideshipping-notice {
			border-left-color: #272c51 !important;
			padding: 20px;
		}
		.rtl .notice.editorshideshipping-notice {
			border-right-color: #272c51 !important;
		}
		.notice.notice.editorshideshipping-notice .editorshideshipping-notice-inner {
			display: table;
			width: 100%;
		}
		.notice.editorshideshipping-notice .editorshideshipping-notice-inner .editorshideshipping-notice-icon,
		.notice.editorshideshipping-notice .editorshideshipping-notice-inner .editorshideshipping-notice-content,
		.notice.editorshideshipping-notice .editorshideshipping-notice-inner .editorshideshipping-install-now {
			display: table-cell;
			vertical-align: middle;
		}
		.notice.editorshideshipping-notice .editorshideshipping-notice-icon {
			color: #509ed2;
			font-size: 13px;
			width: 60px;
		}
		.notice.editorshideshipping-notice .editorshideshipping-notice-icon img {
			width: 64px;
		}
		.notice.editorshideshipping-notice .editorshideshipping-notice-content {
			padding: 0 40px 0 20px;
		}
		.notice.editorshideshipping-notice p {
			padding: 0;
			margin: 0;
		}
		.notice.editorshideshipping-notice h3 {
			margin: 0 0 5px;
		}
		.notice.editorshideshipping-notice .editorshideshipping-install-now {
			text-align: center;
		}
		.notice.editorshideshipping-notice .editorshideshipping-install-now .editorshideshipping-install-button {
			padding: 6px 50px;
			height: auto;
			line-height: 20px;
			background: #32396a;
			border-color: #272c51 #0f153e #040823;
			box-shadow: 0 1px 0 #0d1f82;
			text-shadow: 0 -1px 1px #272c51, 1px 0 1px #171b3e, 0 1px 1px #0a1035, -1px 0 1px #040721;
		}
		.notice.editorshideshipping-notice .editorshideshipping-install-now .editorshideshipping-install-button:hover {
			background: #272c51;
		}
		.notice.editorshideshipping-notice a.no-thanks {
			display: block;
			margin-top: 10px;
			color: #72777c;
			text-decoration: none;
		}

		.notice.editorshideshipping-notice a.no-thanks:hover {
			color: #444;
		}

		@media (max-width: 767px) {

			.notice.notice.editorshideshipping-notice .editorshideshipping-notice-inner {
				display: block;
			}
			.notice.editorshideshipping-notice {
				padding: 20px !important;
			}
			.notice.editorshideshipping-noticee .editorshideshipping-notice-inner {
				display: block;
			}
			.notice.editorshideshipping-notice .editorshideshipping-notice-inner .editorshideshipping-notice-content {
				display: block;
				padding: 0;
			}
			.notice.editorshideshipping-notice .editorshideshipping-notice-inner .editorshideshipping-notice-icon {
				display: none;
			}

			.notice.editorshideshipping-notice .editorshideshipping-notice-inner .editorshideshipping-install-now {
				margin-top: 20px;
				display: block;
				text-align: left;
			}

			.notice.editorshideshipping-notice .editorshideshipping-notice-inner .no-thanks {
				display: inline-block;
				margin-left: 15px;
			}
		}
		</style>
		<div class="notice updated editorshideshipping-notice">
			<div class="editorshideshipping-notice-inner">
				<div class="editorshideshipping-notice-icon">
					<?php 
            /* translators: 1. Name */
            ?>
					<img src="<?php 
            echo  esc_url( WHSM_PLUGIN_URL . '/admin/images/plugn-login-128.png' ) ;
            ?>" alt="<?php 
            printf( esc_attr__( '%s WordPress Plugin', 'block-options' ), esc_attr( $this->name ) );
            ?>" />
				</div>
				<div class="editorshideshipping-notice-content">
					<?php 
            /* translators: 1. Name */
            ?>
					<h3><?php 
            printf( esc_html__( 'Are you enjoying %s Plugin?', 'block-options' ), esc_html( $this->name ) );
            ?></h3>
					<p>
						<?php 
            /* translators: 1. Name, 2. Time */
            ?>
						<?php 
            printf( esc_html__( 'You have been using %1$s for %2$s now. Mind leaving a review to let us know know what you think? We\'d really appreciate it!', 'block-options' ), esc_html( $this->name ), esc_html( $time ) );
            ?>
					</p>
				</div>
				<div class="editorshideshipping-install-now">
					<?php 
            $review_url = '';
            $review_url = esc_url( 'https://wordpress.org/plugins/woo-hide-shipping-methods/#reviews' );
            printf( '<a href="%1$s" class="button button-primary editorshideshipping-install-button" target="_blank">%2$s</a>', esc_url( $review_url ), esc_html__( 'Leave a Review', 'block-options' ) );
            ?>
					<a href="<?php 
            echo  esc_url( $no_bug_url ) ;
            ?>" class="no-thanks"><?php 
            echo  esc_html__( 'No thanks / I already have', 'block-options' ) ;
            ?></a>
				</div>
			</div>
		</div>
			<?php 
        }
    
    }
    
    /**
     * Display notice for checkout our premium plugins.
     */
    public function display_notice_for_copp1()
    {
        $no_bug_url = wp_nonce_url( admin_url( 'plugins.php?' . $this->copp1_option . '=true' ), 'editorshideshipping_plugin_feedback_copp1-nounce' );
        $time = $this->seconds_to_words( time() - get_site_option( $this->date_option ) );
        ?>

<style>
		.notice.editorshideshipping-notice {
			border-left-color: #272c51 !important;
			padding: 20px;
		}
		.rtl .notice.editorshideshipping-notice {
			border-right-color: #272c51 !important;
		}
		.notice.notice.editorshideshipping-notice .editorshideshipping-notice-inner {
			display: table;
			width: 100%;
		}
		.notice.editorshideshipping-notice .editorshideshipping-notice-inner .editorshideshipping-notice-icon,
		.notice.editorshideshipping-notice .editorshideshipping-notice-inner .editorshideshipping-notice-content,
		.notice.editorshideshipping-notice .editorshideshipping-notice-inner .editorshideshipping-install-now {
			display: table-cell;
			vertical-align: middle;
		}
		.notice.editorshideshipping-notice .editorshideshipping-notice-icon {
			color: #509ed2;
			font-size: 13px;
			width: 60px;
		}
		.notice.editorshideshipping-notice .editorshideshipping-notice-icon img {
			width: 64px;
		}
		.notice.editorshideshipping-notice .editorshideshipping-notice-content {
			padding: 0 40px 0 20px;
		}
		.notice.editorshideshipping-notice p {
			padding: 0;
			margin: 0;
		}
		.notice.editorshideshipping-notice h3 {
			margin: 0 0 5px;
		}
		.notice.editorshideshipping-notice .editorshideshipping-install-now {
			text-align: center;
		}
		.notice.editorshideshipping-notice .editorshideshipping-install-now .editorshideshipping-install-button {
			padding: 6px 50px;
			height: auto;
			line-height: 20px;
			background: #32396a;
			border-color: #272c51 #0f153e #040823;
			box-shadow: 0 1px 0 #0d1f82;
			text-shadow: 0 -1px 1px #272c51, 1px 0 1px #171b3e, 0 1px 1px #0a1035, -1px 0 1px #040721;
		}
		.notice.editorshideshipping-notice .editorshideshipping-install-now .editorshideshipping-install-button:hover {
			background: #272c51;
		}
		.notice.editorshideshipping-notice a.no-thanks {
			display: block;
			margin-top: 10px;
			color: #72777c;
			text-decoration: none;
		}

		.notice.editorshideshipping-notice a.no-thanks:hover {
			color: #444;
		}

		@media (max-width: 767px) {

			.notice.notice.editorshideshipping-notice .editorshideshipping-notice-inner {
				display: block;
			}
			.notice.editorshideshipping-notice {
				padding: 20px !important;
			}
			.notice.editorshideshipping-noticee .editorshideshipping-notice-inner {
				display: block;
			}
			.notice.editorshideshipping-notice .editorshideshipping-notice-inner .editorshideshipping-notice-content {
				display: block;
				padding: 0;
			}
			.notice.editorshideshipping-notice .editorshideshipping-notice-inner .editorshideshipping-notice-icon {
				display: none;
			}

			.notice.editorshideshipping-notice .editorshideshipping-notice-inner .editorshideshipping-install-now {
				margin-top: 20px;
				display: block;
				text-align: left;
			}

			.notice.editorshideshipping-notice .editorshideshipping-notice-inner .no-thanks {
				display: inline-block;
				margin-left: 15px;
			}
		}
		</style>
		<div class="notice updated editorshideshipping-notice">
			<div class="editorshideshipping-notice-inner">
				<div class="editorshideshipping-notice-icon">
					<?php 
            /* translators: 1. Name */
            ?>
					<img src="<?php 
            echo  esc_url( WHSM_PLUGIN_URL . '/admin/images/plugn-login-128.png' ) ;
            ?>" alt="<?php 
            printf( esc_attr__( '%s WordPress Plugin', 'block-options' ), esc_attr( $this->name ) );
            ?>" />
				</div>
				<div class="editorshideshipping-notice-content">
					<?php 
            /* translators: 1. Name */
            ?>
					<h3>
						<?php 
        echo esc_html__( 'Save 50% OFF on Upgrade to Premium WooCommerce Plugin. GRAB BLACK FRIDAY SALE OFFER.', 'advanced-flat-rate-shipping-for-woocommerce' );
        ?>
                    </h3>
                    <h3>
						<?php 
        echo __( 'Use Coupon code: <u><b>BFCMFLASH50</b></u>', 'advanced-flat-rate-shipping-for-woocommerce' );
        ?>
					</h3>
				</div>
				<div class="editorshideshipping-install-now">
                <?php 
        printf( '<a href="%1$s" class="button button-primary editorsFlatRate-install-button" target="_blank">%2$s</a>', esc_url( whsm_fs()->get_upgrade_url() ), esc_html__( 'UPGRADE NOW', 'advanced-flat-rate-shipping-for-woocommerce' ) );

        ?>
                    <a href="<?php 
        echo  esc_url( $no_bug_url ) ;
        ?>" class="no-thanks"><?php 
        echo  esc_html__( 'No thanks', 'woocommerce-blocker-prevent-fake-orders-and-blacklist-fraud-customers' ) ;
        ?></a>
				</div>
			</div>
		</div>
		<?php 
    }

    /**
     * Set the plugin to no longer bug users if user asks not to be.
     */
    public function set_no_bug()
    {
        $this_day = date( 'Y-m-d' );
        $today = date_create( $this_day );
        // phpcs:ignore
        $get_nonce = filter_input( INPUT_GET, '_wpnonce', FILTER_SANITIZE_STRING );
        // Bail out if not on correct page.
        // phpcs:ignore
        if ( !isset( $_GET['_wpnonce'] ) || !current_user_can( 'manage_options' )) {
            return;
        }
        if ( wp_verify_nonce( $get_nonce, 'editorshideshipping_plugin_feedback_copp1-nounce' ) ) {
            delete_transient( $this->sticky_transient . 'sticky_copp1_note' );
            set_transient( $this->sticky_transient . 'sticky_copp1_note_cancel', $today );
        } else {
            add_site_option( $this->nobug_option, true );
        }
        
    }

}
/*
* Instantiate the HideShipping_User_Feedback class.
*/
new HideShipping_User_Feedback( array(
    'slug'       => 'editorshideshipping_plugin_feedback',
    'name'       => __( 'Hide Shipping Method For WooCommerce', 'block-options' ),
    'time_limit' => WEEK_IN_SECONDS,
) );