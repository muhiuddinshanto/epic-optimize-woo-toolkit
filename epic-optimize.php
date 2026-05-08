<?php
/*
Plugin Name: Epic Optimize
Plugin URI: https://example.com/epic-optimize
Description: A powerful plugin to optimize your WooCommerce store with custom features like auto discounts, minimum order quantity, suggested quantity buttons, a custom order now button, and auto-generated invoices.
Version: 1.1.0
Author: Your Name
Author URI: https://example.com/your-profile
License: GPL2
Text Domain: epic-optimize
Domain Path: /languages
*/

// সুরক্ষা নিশ্চিত করতে
if ( ! defined( 'ABSPATH' ) ) {
    exit; // সরাসরি ফাইল অ্যাক্সেস প্রতিরোধ করুন
}

// WooCommerce সক্রিয় আছে কিনা তা নিশ্চিত করুন
if ( ! in_array( 'woocommerce/woocommerce.php', apply_filters( 'active_plugins', get_option( 'active_plugins' ) ) ) ) {
    return; // WooCommerce সক্রিয় না থাকলে প্লাগইন লোড করবে না
}

// =====================================================================
// প্লাগইন সেটিংস পেজ এবং ট্যাব ম্যানেজমেন্ট
// =====================================================================

// অ্যাডমিন মেনুতে সেটিংস পেজ যোগ করুন
function epic_optimize_add_admin_menu() {
    add_options_page(
        __( 'Epic Optimize Settings', 'epic-optimize' ), // পেজ টাইটেল
        __( 'Epic Optimize', 'epic-optimize' ), // মেনু টাইটেল
        'manage_options', // ক্যাপাবিলিটি
        'epic-optimize-settings', // মেনু স্ল্যাগ
        'epic_optimize_settings_page_callback' // কলব্যাক ফাংশন
    );
}
add_action( 'admin_menu', 'epic_optimize_add_admin_menu' );

// সেটিংস পেজের কন্টেন্ট
function epic_optimize_settings_page_callback() {
    ?>
    <div class="wrap">
        <h2><?php _e( 'Epic Optimize Settings', 'epic-optimize' ); ?></h2>
        <?php settings_errors(); // সেটিংস আপডেট মেসেজ দেখানোর জন্য ?>

        <?php
        $active_tab = isset( $_GET['tab'] ) ? $_GET['tab'] : 'general';
        ?>

        <h2 class="nav-tab-wrapper">
            <a href="?page=epic-optimize-settings&tab=general" class="nav-tab <?php echo $active_tab == 'general' ? 'nav-tab-active' : ''; ?>">
                <?php _e( 'General Settings', 'epic-optimize' ); ?>
            </a>
            <a href="?page=epic-optimize-settings&tab=auto_discount" class="nav-tab <?php echo $active_tab == 'auto_discount' ? 'nav-tab-active' : ''; ?>">
                <?php _e( 'Auto Discount', 'epic-optimize' ); ?>
            </a>
            <a href="?page=epic-optimize-settings&tab=min_order_quantity" class="nav-tab <?php echo $active_tab == 'min_order_quantity' ? 'nav-tab-active' : ''; ?>">
                <?php _e( 'Minimum Order Quantity', 'epic-optimize' ); ?>
            </a>
            <a href="?page=epic-optimize-settings&tab=suggested_quantity" class="nav-tab <?php echo $active_tab == 'suggested_quantity' ? 'nav-tab-active' : ''; ?>">
                <?php _e( 'Suggested Quantity Buttons', 'epic-optimize' ); ?>
            </a>
            <a href="?page=epic-optimize-settings&tab=order_now_button" class="nav-tab <?php echo $active_tab == 'order_now_button' ? 'nav-tab-active' : ''; ?>">
                <?php _e( 'Order Now Button', 'epic-optimize' ); ?>
            </a>
            <a href="?page=epic-optimize-settings&tab=invoice_generator" class="nav-tab <?php echo $active_tab == 'invoice_generator' ? 'nav-tab-active' : ''; ?>">
                <?php _e( 'Invoice Generator', 'epic-optimize' ); ?>
            </a>
        </h2>

        <form method="post" action="options.php">
            <?php
            // ট্যাগ অনুযায়ী সেটিংস সেকশন লোড করুন
            if ( $active_tab == 'general' ) {
                settings_fields( 'epic-optimize-general-settings' );
                do_settings_sections( 'epic-optimize-general-settings' );
            } elseif ( $active_tab == 'auto_discount' ) {
                settings_fields( 'epic-optimize-auto-discount-settings' );
                do_settings_sections( 'epic-optimize-auto-discount-settings' );
            } elseif ( $active_tab == 'min_order_quantity' ) {
                settings_fields( 'epic-optimize-min-order-quantity-settings' );
                do_settings_sections( 'epic-optimize-min-order-quantity-settings' );
            } elseif ( $active_tab == 'suggested_quantity' ) {
                settings_fields( 'epic-optimize-suggested-quantity-settings' );
                do_settings_sections( 'epic-optimize-suggested-quantity-settings' );
            } elseif ( $active_tab == 'order_now_button' ) {
                settings_fields( 'epic-optimize-order-now-button-settings' );
                do_settings_sections( 'epic-optimize-order-now-button-settings' );
            } elseif ( $active_tab == 'invoice_generator' ) {
                settings_fields( 'epic-optimize-invoice-generator-settings' );
                do_settings_sections( 'epic-optimize-invoice-generator-settings' );
            }
            submit_button();
            ?>
        </form>
    </div>
    <?php
}

// সেটিংস রেজিস্টার করার জন্য ফাংশন
function epic_optimize_settings_init() {
    // ----------------------------------------------------
    // জেনারেল সেটিংস (প্রতিটি ফাংশন চালু/বন্ধ করার জন্য)
    // ----------------------------------------------------
    add_settings_section(
        'epic_optimize_general_section', // সেকশন আইডি
        __( 'General Plugin Settings', 'epic-optimize' ), // সেকশন টাইটেল
        'epic_optimize_general_section_callback', // সেকশন বর্ণনা কলব্যাক
        'epic-optimize-general-settings' // পেজ স্ল্যাগ যেখানে সেকশনটি দেখাবে
    );

    add_settings_field(
        'epic_optimize_enable_auto_discount',
        __( 'Enable Auto Discount', 'epic-optimize' ),
        'epic_optimize_checkbox_callback',
        'epic-optimize-general-settings',
        'epic_optimize_general_section',
        array(
            'label_for' => 'epic_optimize_enable_auto_discount',
            'option_name' => 'epic_optimize_enable_auto_discount',
            'description' => __( 'Enable or disable the automatic cart discount feature.', 'epic-optimize' ),
        )
    );
    register_setting( 'epic-optimize-general-settings', 'epic_optimize_enable_auto_discount' );

    add_settings_field(
        'epic_optimize_enable_min_order_quantity',
        __( 'Enable Minimum Order Quantity', 'epic-optimize' ),
        'epic_optimize_checkbox_callback',
        'epic-optimize-general-settings',
        'epic_optimize_general_section',
        array(
            'label_for' => 'epic_optimize_enable_min_order_quantity',
            'option_name' => 'epic_optimize_enable_min_order_quantity',
            'description' => __( 'Enable or disable the minimum order quantity check.', 'epic-optimize' ),
        )
    );
    register_setting( 'epic-optimize-general-settings', 'epic_optimize_enable_min_order_quantity' );

    add_settings_field(
        'epic_optimize_enable_suggested_quantity',
        __( 'Enable Suggested Quantity Buttons', 'epic-optimize' ),
        'epic_optimize_checkbox_callback',
        'epic-optimize-general-settings',
        'epic_optimize_general_section',
        array(
            'label_for' => 'epic_optimize_enable_suggested_quantity',
            'option_name' => 'epic_optimize_enable_suggested_quantity',
            'description' => __( 'Enable or disable the suggested quantity buttons on product pages.', 'epic-optimize' ),
        )
    );
    register_setting( 'epic-optimize-general-settings', 'epic_optimize_enable_suggested_quantity' );

    add_settings_field(
        'epic_optimize_enable_order_now_button',
        __( 'Enable Custom Order Now Button', 'epic-optimize' ),
        'epic_optimize_checkbox_callback',
        'epic-optimize-general-settings',
        'epic_optimize_general_section',
        array(
            'label_for' => 'epic_optimize_enable_order_now_button',
            'option_name' => 'epic_optimize_enable_order_now_button',
            'description' => __( 'Enable or disable the custom "Order Now" button on product pages.', 'epic-optimize' ),
        )
    );
    register_setting( 'epic-optimize-general-settings', 'epic_optimize_enable_order_now_button' );

    add_settings_field(
        'epic_optimize_enable_invoice_generator',
        __( 'Enable Invoice Generator', 'epic-optimize' ),
        'epic_optimize_checkbox_callback',
        'epic-optimize-general-settings',
        'epic_optimize_general_section',
        array(
            'label_for' => 'epic_optimize_enable_invoice_generator',
            'option_name' => 'epic_optimize_enable_invoice_generator',
            'description' => __( 'Enable or disable the custom invoice generation feature.', 'epic-optimize' ),
        )
    );
    register_setting( 'epic-optimize-general-settings', 'epic_optimize_enable_invoice_generator' );


    // ----------------------------------------------------
    // অটো ডিসকাউন্ট সেটিংস
    // ----------------------------------------------------
    add_settings_section(
        'epic_optimize_discount_section', // সেকশন আইডি
        __( 'Auto Discount Settings', 'epic-optimize' ), // সেকশন টাইটেল
        'epic_optimize_discount_section_callback', // সেকশন বর্ণনা কলব্যাক
        'epic-optimize-auto-discount-settings' // পেজ স্ল্যাগ যেখানে সেকশনটি দেখাবে
    );

    add_settings_field(
        'epic_optimize_minimum_amount', // ফিল্ড আইডি
        __( 'Minimum Order Amount', 'epic-optimize' ), // ফিল্ড লেবেল
        'epic_optimize_text_input_callback', // ফিল্ড ইনপুট কলব্যাক
        'epic-optimize-auto-discount-settings', // পেজ স্ল্যাগ
        'epic_optimize_discount_section', // সেকশন আইডি
        array(
            'label_for' => 'epic_optimize_minimum_amount',
            'option_name' => 'epic_optimize_minimum_amount',
            'type' => 'number',
            'default' => 2200,
            'description' => __( 'Enter the minimum order amount to qualify for the discount.', 'epic-optimize' ),
        )
    );
    register_setting( 'epic-optimize-auto-discount-settings', 'epic_optimize_minimum_amount', 'absint' );

    add_settings_field(
        'epic_optimize_discount_amount', // ফিল্ড আইডি
        __( 'Discount Amount', 'epic-optimize' ), // ফিল্ড লেবেল
        'epic_optimize_text_input_callback', // ফিল্ড ইনপুট কলব্যাক
        'epic-optimize-auto-discount-settings', // পেজ স্ল্যাগ
        'epic_optimize_discount_section', // সেকশন আইডি
        array(
            'label_for' => 'epic_optimize_discount_amount',
            'option_name' => 'epic_optimize_discount_amount',
            'type' => 'number',
            'default' => 99,
            'description' => __( 'Enter the discount amount to be applied.', 'epic-optimize' ),
        )
    );
    register_setting( 'epic-optimize-auto-discount-settings', 'epic_optimize_discount_amount', 'absint' );

    add_settings_field(
        'epic_optimize_discount_message', // ফিল্ড আইডি
        __( 'Discount Message', 'epic-optimize' ), // ফিল্ড লেবেল
        'epic_optimize_text_input_callback', // ফিল্ড ইনপুট কলব্যাক
        'epic-optimize-auto-discount-settings', // পেজ স্ল্যাগ
        'epic_optimize_discount_section', // সেকশন আইডি
        array(
            'label_for' => 'epic_optimize_discount_message',
            'option_name' => 'epic_optimize_discount_message',
            'type' => 'text',
            'default' => '🎉 Congratulations! You saved %1$s%2$s', // %1$s for currency symbol, %2$s for discount amount
            'description' => __( 'Customize the discount message. Use %1$s for currency symbol and %2$s for discount amount.', 'epic-optimize' ),
            'sanitize_callback' => 'sanitize_text_field'
        )
    );
    register_setting( 'epic-optimize-auto-discount-settings', 'epic_optimize_discount_message' );


    // ----------------------------------------------------
    // মিনিমাম অর্ডার কোয়ান্টিটি সেটিংস
    // ----------------------------------------------------
    add_settings_section(
        'epic_optimize_min_quantity_section', // সেকশন আইডি
        __( 'Minimum Order Quantity Settings', 'epic-optimize' ), // সেকশন টাইটেল
        'epic_optimize_min_quantity_section_callback', // সেকশন বর্ণনা কলব্যাক
        'epic-optimize-min-order-quantity-settings' // পেজ স্ল্যাগ যেখানে সেকশনটি দেখাবে
    );

    add_settings_field(
        'epic_optimize_minimum_quantity', // ফিল্ড আইডি
        __( 'Minimum Total Quantity', 'epic-optimize' ), // ফিল্ড লেবেল
        'epic_optimize_text_input_callback', // ফিল্ড ইনপুট কলব্যাক
        'epic-optimize-min-order-quantity-settings', // পেজ স্ল্যাগ
        'epic_optimize_min_quantity_section', // সেকশন আইডি
        array(
            'label_for' => 'epic_optimize_minimum_quantity',
            'option_name' => 'epic_optimize_minimum_quantity',
            'type' => 'number',
            'default' => 5000,
            'description' => __( 'Enter the minimum total quantity required for checkout.', 'epic-optimize' ),
        )
    );
    register_setting( 'epic-optimize-min-order-quantity-settings', 'epic_optimize_minimum_quantity', 'absint' );

    add_settings_field(
        'epic_optimize_min_qty_redirect_url', // ফিল্ড আইডি
        __( 'Redirect URL on Error', 'epic-optimize' ), // ফিল্ড লেবেল
        'epic_optimize_text_input_callback', // ফিল্ড ইনপুট কলব্যাক
        'epic-optimize-min-order-quantity-settings', // পেজ স্ল্যাগ
        'epic_optimize_min_quantity_section', // সেকশন আইডি
        array(
            'label_for' => 'epic_optimize_min_qty_redirect_url',
            'option_name' => 'epic_optimize_min_qty_redirect_url',
            'type' => 'url',
            'default' => home_url(), // ডিফল্ট হিসেবে হোম পেজ
            'description' => __( 'URL to redirect to if the minimum quantity is not met. (e.g., https://example.com/shop)', 'epic-optimize' ),
            'sanitize_callback' => 'esc_url_raw'
        )
    );
    register_setting( 'epic-optimize-min-order-quantity-settings', 'epic_optimize_min_qty_redirect_url' );

    add_settings_field(
        'epic_optimize_min_qty_error_message', // ফিল্ড আইডি
        __( 'Minimum Quantity Error Message', 'epic-optimize' ), // ফিল্ড লেবেল
        'epic_optimize_text_input_callback', // ফিল্ড ইনপুট কলব্যাক
        'epic-optimize-min-order-quantity-settings', // পেজ স্ল্যাগ
        'epic_optimize_min_quantity_section', // সেকশন আইডি
        array(
            'label_for' => 'epic_optimize_min_qty_error_message',
            'option_name' => 'epic_optimize_min_qty_error_message',
            'type' => 'text',
            'default' => 'Sorry, the minimum order quantity is %1$s units. Please adjust your order quantity and try again.<br><a href="%2$s" style="color: #0073aa; text-decoration: underline;">Return to Home</a>',
            'description' => __( 'Customize the error message. Use %1$s for minimum quantity and %2$s for redirect URL.', 'epic-optimize' ),
            'sanitize_callback' => 'wp_kses_post' // HTML ট্যাগ রাখার জন্য wp_kses_post ব্যবহার করুন
        )
    );
    register_setting( 'epic-optimize-min-order-quantity-settings', 'epic_optimize_min_qty_error_message' );


    // ----------------------------------------------------
    // সাজেস্টেড কোয়ান্টিটি সেটিংস
    // ----------------------------------------------------
    add_settings_section(
        'epic_optimize_suggested_quantity_section', // সেকশন আইডি
        __( 'Suggested Quantity Buttons Settings', 'epic-optimize' ), // সেকশন টাইটেল
        'epic_optimize_suggested_quantity_section_callback', // সেকশন বর্ণনা কলব্যাক
        'epic-optimize-suggested-quantity-settings' // পেজ স্ল্যাগ যেখানে সেকশনটি দেখাবে
    );

    add_settings_field(
        'epic_optimize_suggested_quantities_list', // ফিল্ড আইডি
        __( 'Suggested Quantities (comma separated)', 'epic-optimize' ), // ফিল্ড লেবেল
        'epic_optimize_text_input_callback', // ফিল্ড ইনপুট কলব্যাক
        'epic-optimize-suggested-quantity-settings', // পেজ স্ল্যাগ
        'epic_optimize_suggested_quantity_section', // সেকশন আইডি
        array(
            'label_for' => 'epic_optimize_suggested_quantities_list',
            'option_name' => 'epic_optimize_suggested_quantities_list',
            'type' => 'text',
            'default' => '5000,7000,8000,10000', // ডিফল্ট মান
            'description' => __( 'Enter comma-separated quantities for the suggestion buttons (e.g., 5000,7500,10000).', 'epic-optimize' ),
            'sanitize_callback' => 'epic_optimize_sanitize_comma_separated_numbers'
        )
    );
    register_setting( 'epic-optimize-suggested-quantity-settings', 'epic_optimize_suggested_quantities_list' );

    add_settings_field(
        'epic_optimize_suggested_quantity_label', // ফিল্ড আইডি
        __( 'Quick Select Label Text', 'epic-optimize' ), // ফিল্ড লেবেল
        'epic_optimize_text_input_callback', // ফিল্ড ইনপুট কলব্যাক
        'epic-optimize-suggested-quantity-settings', // পেজ স্ল্যাগ
        'epic_optimize_suggested_quantity_section', // সেকশন আইডি
        array(
            'label_for' => 'epic_optimize_suggested_quantity_label',
            'option_name' => 'epic_optimize_suggested_quantity_label',
            'type' => 'text',
            'default' => 'Quick Select:', // ডিফল্ট মান
            'description' => __( 'Text for the label above the suggested quantity buttons.', 'epic-optimize' ),
            'sanitize_callback' => 'sanitize_text_field'
        )
    );
    register_setting( 'epic-optimize-suggested-quantity-settings', 'epic_optimize_suggested_quantity_label' );

    // ----------------------------------------------------
    // অর্ডার করুন বাটন সেটিংস
    // ----------------------------------------------------
    add_settings_section(
        'epic_optimize_order_now_button_section', // সেকশন আইডি
        __( 'Order Now Button Settings', 'epic-optimize' ), // সেকশন টাইটেল
        'epic_optimize_order_now_button_section_callback', // সেকশন বর্ণনা কলব্যাক
        'epic-optimize-order-now-button-settings' // পেজ স্ল্যাগ যেখানে সেকশনটি দেখাবে
    );

    add_settings_field(
        'epic_optimize_order_button_text', // ফিল্ড আইডি
        __( 'Button Text', 'epic-optimize' ), // ফিল্ড লেবেল
        'epic_optimize_text_input_callback', // ফিল্ড ইনপুট কলব্যাক
        'epic-optimize-order-now-button-settings', // পেজ স্ল্যাগ
        'epic_optimize_order_now_button_section', // সেকশন আইডি
        array(
            'label_for' => 'epic_optimize_order_button_text',
            'option_name' => 'epic_optimize_order_button_text',
            'type' => 'text',
            'default' => 'অর্ডার করুন',
            'description' => __( 'Text to display on the "Order Now" button.', 'epic-optimize' ),
            'sanitize_callback' => 'sanitize_text_field'
        )
    );
    register_setting( 'epic-optimize-order-now-button-settings', 'epic_optimize_order_button_text' );

    add_settings_field(
        'epic_optimize_order_button_bg_color', // ফিল্ড আইডি
        __( 'Button Background Color', 'epic-optimize' ), // ফিল্ড লেবেল
        'epic_optimize_color_picker_callback', // কালার পিকার কলব্যাক
        'epic-optimize-order-now-button-settings', // পেজ স্ল্যাগ
        'epic_optimize_order_now_button_section', // সেকশন আইডি
        array(
            'label_for' => 'epic_optimize_order_button_bg_color',
            'option_name' => 'epic_optimize_order_button_bg_color',
            'default' => '#e6f3dc',
            'description' => __( 'Choose the background color for the "Order Now" button.', 'epic-optimize' ),
            'sanitize_callback' => 'sanitize_hex_color'
        )
    );
    register_setting( 'epic-optimize-order-now-button-settings', 'epic_optimize_order_button_bg_color' );

    add_settings_field(
        'epic_optimize_order_button_text_color', // ফিল্ড আইডি
        __( 'Button Text Color', 'epic-optimize' ), // ফিল্ড লেবেল
        'epic_optimize_color_picker_callback', // কালার পিকার কলব্যাক
        'epic-optimize-order-now-button-settings', // পেজ স্ল্যাগ
        'epic_optimize_order_now_button_section', // সেকশন আইডি
        array(
            'label_for' => 'epic_optimize_order_button_text_color',
            'option_name' => 'epic_optimize_order_button_text_color',
            'default' => '#222',
            'description' => __( 'Choose the text color for the "Order Now" button.', 'epic-optimize' ),
            'sanitize_callback' => 'sanitize_hex_color'
        )
    );
    register_setting( 'epic-optimize-order-now-button-settings', 'epic_optimize_order_button_text_color' );

    add_settings_field(
        'epic_optimize_order_button_no_variation_message', // নতুন ফিল্ড আইডি
        __( 'No Variation Selected Message', 'epic-optimize' ), // ফিল্ড লেবেল
        'epic_optimize_text_input_callback', // ফিল্ড ইনপুট কলব্যাক
        'epic-optimize-order-now-button-settings', // পেজ স্ল্যাগ
        'epic_optimize_order_now_button_section', // সেকশন আইডি
        array(
            'label_for' => 'epic_optimize_order_button_no_variation_message',
            'option_name' => 'epic_optimize_order_button_no_variation_message',
            'type' => 'text',
            'default' => 'Please select a %s.', // %s for attribute name
            'description' => __( 'Customize the message when no variation is selected. Use %s for the attribute name (e.g., "size", "color"). For multiple variations, it will show a generic message. Default: "Please select a %s."', 'epic-optimize' ),
            'sanitize_callback' => 'sanitize_text_field'
        )
    );
    register_setting( 'epic-optimize-order-now-button-settings', 'epic_optimize_order_button_no_variation_message' );


    // ----------------------------------------------------
    // ইনভয়েস জেনারেটর সেটিংস
    // ----------------------------------------------------
    add_settings_section(
        'epic_optimize_invoice_generator_section', // সেকশন আইডি
        __( 'Invoice Generator Settings', 'epic-optimize' ), // সেকশন টাইটেল
        'epic_optimize_invoice_generator_section_callback', // সেকশন বর্ণনা কলব্যাক
        'epic-optimize-invoice-generator-settings' // পেজ স্ল্যাগ যেখানে সেকশনটি দেখাবে
    );

    add_settings_field(
        'epic_optimize_invoice_company_name', // ফিল্ড আইডি
        __( 'Company Name', 'epic-optimize' ), // ফিল্ড লেবেল
        'epic_optimize_text_input_callback', // ফিল্ড ইনপুট কলব্যাক
        'epic-optimize-invoice-generator-settings', // পেজ স্ল্যাগ
        'epic_optimize_invoice_generator_section', // সেকশন আইডি
        array(
            'label_for' => 'epic_optimize_invoice_company_name',
            'option_name' => 'epic_optimize_invoice_company_name',
            'type' => 'text',
            'default' => 'Bulk USA Pharma Online',
            'description' => __( 'The name of your company to display on the invoice.', 'epic-optimize' ),
            'sanitize_callback' => 'sanitize_text_field'
        )
    );
    register_setting( 'epic-optimize-invoice-generator-settings', 'epic_optimize_invoice_company_name' );

    add_settings_field(
        'epic_optimize_invoice_logo_url', // ফিল্ড আইডি
        __( 'Company Logo URL', 'epic-optimize' ), // ফিল্ড লেবেল
        'epic_optimize_media_upload_callback', // মিডিয়া আপলোড কলব্যাক
        'epic-optimize-invoice-generator-settings', // পেজ স্ল্যাগ
        'epic_optimize_invoice_generator_section', // সেকশন আইডি
        array(
            'label_for' => 'epic_optimize_invoice_logo_url',
            'option_name' => 'epic_optimize_invoice_logo_url',
            'default' => 'https://bulk.usapharmaonline.com/wp-content/uploads/2023/04/usapharma-footer-1.png',
            'description' => __( 'Enter the URL of your company logo. This will appear on the invoice. Recommended size: 180px width.', 'epic-optimize' ),
            'sanitize_callback' => 'esc_url_raw'
        )
    );
    register_setting( 'epic-optimize-invoice-generator-settings', 'epic_optimize_invoice_logo_url' );

    add_settings_field(
        'epic_optimize_invoice_company_address', // ফিল্ড আইডি
        __( 'Company Address', 'epic-optimize' ), // ফিল্ড লেবেল
        'epic_optimize_textarea_callback', // টেক্সটএরিয়া কলব্যাক
        'epic-optimize-invoice-generator-settings', // পেজ স্ল্যাগ
        'epic_optimize_invoice_generator_section', // সেকশন আইডি
        array(
            'label_for' => 'epic_optimize_invoice_company_address',
            'option_name' => 'epic_optimize_invoice_company_address',
            'default' => 'Holt Mi, 48842',
            'description' => __( 'Your company\'s address for the invoice.', 'epic-optimize' ),
            'sanitize_callback' => 'sanitize_textarea_field'
        )
    );
    register_setting( 'epic-optimize-invoice-generator-settings', 'epic_optimize_invoice_company_address' );

    add_settings_field(
        'epic_optimize_invoice_company_phone', // ফিল্ড আইডি
        __( 'Company Phone', 'epic-optimize' ), // ফিল্ড লেবেল
        'epic_optimize_text_input_callback', // ফিল্ড ইনপুট কলব্যাক
        'epic-optimize-invoice-generator-settings', // পেজ স্ল্যাগ
        'epic_optimize_invoice_generator_section', // সেকশন আইডি
        array(
            'label_for' => 'epic_optimize_invoice_company_phone',
            'option_name' => 'epic_optimize_invoice_company_phone',
            'type' => 'text',
            'default' => '+1 (661) 643-7772',
            'description' => __( 'Your company\'s phone number for the invoice.', 'epic-optimize' ),
            'sanitize_callback' => 'sanitize_text_field'
        )
    );
    register_setting( 'epic-optimize-invoice-generator-settings', 'epic_optimize_invoice_company_phone' );

    add_settings_field(
        'epic_optimize_invoice_company_email', // ফিল্ড আইডি
        __( 'Company Email', 'epic-optimize' ), // ফিল্ড লেবেল
        'epic_optimize_text_input_callback', // ফিল্ড ইনপুট কলব্যাক
        'epic-optimize-invoice-generator-settings', // পেজ স্ল্যাগ
        'epic_optimize_invoice_generator_section', // সেকশন আইডি
        array(
            'label_for' => 'epic_optimize_invoice_company_email',
            'option_name' => 'epic_optimize_invoice_company_email',
            'type' => 'email',
            'default' => 'kevinpoulson27@proton.me',
            'description' => __( 'Your company\'s email address for the invoice.', 'epic-optimize' ),
            'sanitize_callback' => 'sanitize_email'
        )
    );
    register_setting( 'epic-optimize-invoice-generator-settings', 'epic_optimize_invoice_company_email' );

    add_settings_field(
        'epic_optimize_invoice_primary_color', // ফিল্ড আইডি
        __( 'Invoice Primary Color', 'epic-optimize' ), // ফিল্ড লেবেল
        'epic_optimize_color_picker_callback', // কালার পিকার কলব্যাক
        'epic-optimize-invoice-generator-settings', // পেজ স্ল্যাগ
        'epic_optimize_invoice_generator_section', // সেকশন আইডি
        array(
            'label_for' => 'epic_optimize_invoice_primary_color',
            'option_name' => 'epic_optimize_invoice_primary_color',
            'default' => '#0073aa', // WooCommerce blue
            'description' => __( 'Choose the primary color for the invoice (e.g., header, table headings).', 'epic-optimize' ),
            'sanitize_callback' => 'sanitize_hex_color'
        )
    );
    register_setting( 'epic-optimize-invoice-generator-settings', 'epic_optimize_invoice_primary_color' );

    add_settings_field(
        'epic_optimize_invoice_accent_color', // ফিল্ড আইডি
        __( 'Invoice Accent Color', 'epic-optimize' ), // ফিল্ড লেবেল
        'epic_optimize_color_picker_callback', // কালার পিকার কলব্যাক
        'epic-optimize-invoice-generator-settings', // পেজ স্ল্যাগ
        'epic_optimize_invoice_generator_section', // সেকশন আইডি
        array(
            'label_for' => 'epic_optimize_invoice_accent_color',
            'option_name' => 'epic_optimize_invoice_accent_color',
            'default' => '#f5f9ff', // Light blue/gray
            'description' => __( 'Choose the accent color for the invoice (e.g., alternating table rows).', 'epic-optimize' ),
            'sanitize_callback' => 'sanitize_hex_color'
        )
    );
    register_setting( 'epic-optimize-invoice-generator-settings', 'epic_optimize_invoice_accent_color' );

    add_settings_field(
        'epic_optimize_invoice_text_color', // ফিল্ড আইডি
        __( 'Invoice Text Color', 'epic-optimize' ), // ফিল্ড লেবেল
        'epic_optimize_color_picker_callback', // কালার পিকার কলব্যাক
        'epic-optimize-invoice-generator-settings', // পেজ স্ল্যাগ
        'epic_optimize_invoice_generator_section', // সেকশন আইডি
        array(
            'label_for' => 'epic_optimize_invoice_text_color',
            'option_name' => 'epic_optimize_invoice_text_color',
            'default' => '#000000', // Black
            'description' => __( 'Choose the main text color for the invoice.', 'epic-optimize' ),
            'sanitize_callback' => 'sanitize_hex_color'
        )
    );
    register_setting( 'epic-optimize-invoice-generator-settings', 'epic_optimize_invoice_text_color' );


    add_settings_field(
        'epic_optimize_invoice_thankyou_text', // ফিল্ড আইডি
        __( 'Invoice Thank You Text', 'epic-optimize' ), // ফিল্ড লেবেল
        'epic_optimize_textarea_callback', // টেক্সটএরিয়া কলব্যাক
        'epic-optimize-invoice-generator-settings', // পেজ স্ল্যাগ
        'epic_optimize_invoice_generator_section', // সেকশন আইডি
        array(
            'label_for' => 'epic_optimize_invoice_thankyou_text',
            'option_name' => 'epic_optimize_invoice_thankyou_text',
            'default' => 'Thank you for shopping with %s!', // %s for company name
            'description' => __( 'Text to display at the bottom of the invoice. Use %s for your company name.', 'epic-optimize' ),
            'sanitize_callback' => 'sanitize_textarea_field'
        )
    );
    register_setting( 'epic-optimize-invoice-generator-settings', 'epic_optimize_invoice_thankyou_text' );

    add_settings_field(
        'epic_optimize_invoice_website_url', // ফিল্ড আইডি
        __( 'Invoice Website URL', 'epic-optimize' ), // ফিল্ড লেবেল
        'epic_optimize_text_input_callback', // ফিল্ড ইনপুট কলব্যাক
        'epic-optimize-invoice-generator-settings', // পেজ স্ল্যাগ
        'epic_optimize_invoice_generator_section', // সেকশন আইডি
        array(
            'label_for' => 'epic_optimize_invoice_website_url',
            'option_name' => 'epic_optimize_invoice_website_url',
            'type' => 'url',
            'default' => 'https://bulk.usapharmaonline.com',
            'description' => __( 'Your website URL to display on the invoice footer.', 'epic-optimize' ),
            'sanitize_callback' => 'esc_url_raw'
        )
    );
    register_setting( 'epic-optimize-invoice-generator-settings', 'epic_optimize_invoice_website_url' );


    // অ্যাডমিন স্টাইল এবং স্ক্রিপ্টEnqueue করার জন্য
    add_action( 'admin_enqueue_scripts', 'epic_optimize_admin_styles_scripts' );

}
add_action( 'admin_init', 'epic_optimize_settings_init' );

// সেকশন বর্ণনা কলব্যাক
function epic_optimize_general_section_callback() {
    echo '<p>' . __( 'Manage the general settings and enable/disable features of this plugin.', 'epic-optimize' ) . '</p>';
}

function epic_optimize_discount_section_callback() {
    echo '<p>' . __( 'Configure the settings for the automatic cart discount and message.', 'epic-optimize' ) . '</p>';
}

function epic_optimize_min_quantity_section_callback() {
    echo '<p>' . __( 'Configure the settings for the minimum order quantity requirement and error message.', 'epic-optimize' ) . '</p>';
}

function epic_optimize_suggested_quantity_section_callback() {
    echo '<p>' . __( 'Configure the quantities and label for the suggested quantity buttons.', 'epic-optimize' ) . '</p>';
}

function epic_optimize_order_now_button_section_callback() {
    echo '<p>' . __( 'Configure the text and appearance of the custom "Order Now" button and its messages.', 'epic-optimize' ) . '</p>';
}

function epic_optimize_invoice_generator_section_callback() {
    echo '<p>' . __( 'Configure the settings for the auto-generated invoices, including company details and colors.', 'epic-optimize' ) . '</p>';
}

// ইনপুট ফিল্ডের জন্য জেনেরিক কলব্যাক
function epic_optimize_text_input_callback( $args ) {
    $option_name = $args['option_name'];
    $type = isset( $args['type'] ) ? $args['type'] : 'text';
    $default = isset( $args['default'] ) ? $args['default'] : '';
    $description = isset( $args['description'] ) ? $args['description'] : '';
    // $sanitize_callback = isset( $args['sanitize_callback'] ) ? $args['sanitize_callback'] : 'sanitize_text_field'; // এখন সরাসরি রেজিস্টার সেটিং এ সেট করা হয়েছে

    $value = get_option( $option_name, $default );

    echo '<input type="' . esc_attr( $type ) . '" name="' . esc_attr( $option_name ) . '" value="' . esc_attr( $value ) . '" class="regular-text" />';
    if ( $description ) {
        echo '<p class="description">' . esc_html( $description ) . '</p>';
    }
}

// টেক্সটএরিয়া ফিল্ডের জন্য জেনেরিক কলব্যাক
function epic_optimize_textarea_callback( $args ) {
    $option_name = $args['option_name'];
    $default = isset( $args['default'] ) ? $args['default'] : '';
    $description = isset( $args['description'] ) ? $args['description'] : '';

    $value = get_option( $option_name, $default );

    echo '<textarea name="' . esc_attr( $option_name ) . '" rows="4" cols="50" class="large-text">' . esc_textarea( $value ) . '</textarea>';
    if ( $description ) {
        echo '<p class="description">' . esc_html( $description ) . '</p>';
    }
}

// চেকবক্স ফিল্ডের জন্য জেনেরিক কলব্যাক
function epic_optimize_checkbox_callback( $args ) {
    $option_name = $args['option_name'];
    $description = isset( $args['description'] ) ? $args['description'] : '';

    $checked = get_option( $option_name );
    echo '<input type="checkbox" name="' . esc_attr( $option_name ) . '" value="1" ' . checked( 1, $checked, false ) . ' />';
    if ( $description ) {
        echo '<p class="description">' . esc_html( $description ) . '</p>';
    }
}

// কালার পিকার ফিল্ডের জন্য জেনেরিক কলব্যাক
function epic_optimize_color_picker_callback( $args ) {
    $option_name = $args['option_name'];
    $default = isset( $args['default'] ) ? $args['default'] : '#ffffff';
    $description = isset( $args['description'] ) ? $args['description'] : '';

    $value = get_option( $option_name, $default );

    echo '<input type="text" name="' . esc_attr( $option_name ) . '" value="' . esc_attr( $value ) . '" class="epic-optimize-color-picker" data-default-color="' . esc_attr( $default ) . '" />';
    if ( $description ) {
        echo '<p class="description">' . esc_html( $description ) . '</p>';
    }
}

// মিডিয়া আপলোড ফিল্ডের জন্য জেনেরিক কলব্যাক
function epic_optimize_media_upload_callback( $args ) {
    $option_name = $args['option_name'];
    $default = isset( $args['default'] ) ? $args['default'] : '';
    $description = isset( $args['description'] ) ? $args['description'] : '';

    $value = get_option( $option_name, $default );
    $image_id = attachment_url_to_postid( $value ); // URL থেকে ID পাওয়ার চেষ্টা করুন

    echo '<input type="text" name="' . esc_attr( $option_name ) . '" id="' . esc_attr( $option_name ) . '_url" value="' . esc_url( $value ) . '" class="regular-text" />';
    echo '<button type="button" class="button epic-optimize-upload-button" data-target-field="' . esc_attr( $option_name ) . '_url">' . __( 'Upload Image', 'epic-optimize' ) . '</button>';
    echo '<p class="description">' . esc_html( $description ) . '</p>';
    if ( $value ) {
        echo '<div class="epic-optimize-image-preview" style="margin-top:10px;"><img src="' . esc_url( $value ) . '" style="max-width:150px; height:auto;" /></div>';
    }
}


// কমা সেপারেটেড নাম্বার স্যানিটাইজ করার জন্য কাস্টম ফাংশন
function epic_optimize_sanitize_comma_separated_numbers( $input ) {
    $numbers = explode( ',', $input );
    $sanitized_numbers = array();
    foreach ( $numbers as $number ) {
        $sanitized_numbers[] = absint( trim( $number ) );
    }
    // জিরো বা খালি মান বাদ দিন
    $sanitized_numbers = array_filter( $sanitized_numbers, function($value) { return $value > 0; });
    return implode( ',', $sanitized_numbers );
}

// =====================================================================
// অ্যাডমিন স্টাইল এবং স্ক্রিপ্ট এনকিউ
// =====================================================================

function epic_optimize_admin_styles_scripts( $hook_suffix ) {
    if ( 'settings_page_epic-optimize-settings' === $hook_suffix ) {
        // WordPress Color Picker script and style
        wp_enqueue_style( 'wp-color-picker' );
        wp_enqueue_script( 'wp-color-picker' );

        // WordPress Media Uploader scripts
        wp_enqueue_media();

        // Custom admin style
        wp_enqueue_style( 'epic-optimize-admin-style', plugin_dir_url( __FILE__ ) . 'assets/css/admin-style.css', array(), '1.0.0' );
        // Custom admin script for color picker and media uploader initialization
        wp_enqueue_script( 'epic-optimize-admin-script', plugin_dir_url( __FILE__ ) . 'assets/js/admin-script.js', array( 'jquery', 'wp-color-picker' ), '1.0.0', true );
    }
}

// =====================================================================
// 2. অটো ডিসকাউন্ট ফাংশন
// =====================================================================

add_action( 'woocommerce_cart_calculate_fees', 'epic_optimize_auto_discount_over_amount', 20, 1 );
function epic_optimize_auto_discount_over_amount( $cart ) {
    // যদি অটো ডিসকাউন্ট ফিচার চালু না থাকে, তাহলে ফিরে যান
    if ( ! get_option( 'epic_optimize_enable_auto_discount' ) ) {
        return;
    }

    if ( is_admin() && ! defined( 'DOING_AJAX' ) ) return;

    // সেটিংস থেকে মানগুলো নিন
    $minimum_amount = get_option( 'epic_optimize_minimum_amount', 2200 );
    $discount_amount = get_option( 'epic_optimize_discount_amount', 99 );
    $discount_message_template = get_option( 'epic_optimize_discount_message', '🎉 Congratulations! You saved %1$s%2$s' );

    // নিশ্চিত করুন যে মানগুলো সংখ্যা
    $minimum_amount = absint( $minimum_amount );
    $discount_amount = absint( $discount_amount );

    // যদি কার্টের সাবটোটাল সর্বনিম্ন টাকার পরিমাণ বা তার বেশি হয় এবং ডিসকাউন্ট পরিমাণ 0 এর বেশি হয়
    if ( $cart->subtotal >= $minimum_amount && $discount_amount > 0 ) {
        $message = sprintf(
            wp_kses_post( $discount_message_template ), // বার্তাটি স্যানিটাইজ করা হয়েছে
            get_woocommerce_currency_symbol(),
            $discount_amount
        );
        $cart->add_fee( $message, -$discount_amount );
    }
}

// =====================================================================
// 3. মিনিমাম অর্ডার কোয়ান্টিটি ফাংশন
// =====================================================================

add_action( 'woocommerce_checkout_process', 'epic_optimize_minimum_order_quantity_notice' );
function epic_optimize_minimum_order_quantity_notice() {
    // যদি মিনিমাম অর্ডার কোয়ান্টিটি ফিচার চালু না থাকে, তাহলে ফিরে যান
    if ( ! get_option( 'epic_optimize_enable_min_order_quantity' ) ) {
        return;
    }

    // সেটিংস থেকে মানগুলো নিন
    $minimum_quantity = get_option( 'epic_optimize_minimum_quantity', 5000 );
    $redirect_url = get_option( 'epic_optimize_min_qty_redirect_url', home_url() );
    $error_message_template = get_option( 'epic_optimize_min_qty_error_message', 'Sorry, the minimum order quantity is %1$s units. Please adjust your order quantity and try again.<br><a href="%2$s" style="color: #0073aa; text-decoration: underline;">Return to Home</a>' );

    // নিশ্চিত করুন যে মান সংখ্যা
    $minimum_quantity = absint( $minimum_quantity );
    $redirect_url = esc_url( $redirect_url ); // URL কে সুরক্ষিত করুন

    $total_quantity = 0;

    // কার্টে মোট পরিমাণ গণনা করুন
    foreach ( WC()->cart->get_cart() as $cart_item ) {
        $total_quantity += $cart_item['quantity'];
    }

    // যদি মোট পরিমাণ সর্বনিম্ন পরিমাণের চেয়ে কম হয়
    if ( $total_quantity < $minimum_quantity ) {
        $message = sprintf(
            wp_kses_post( $error_message_template ), // বার্তাটি স্যানিটাইজ করা হয়েছে
            $minimum_quantity,
            $redirect_url
        );
        wc_add_notice( $message, 'error' );
    }
}

// =====================================================================
// 4. সাজেস্টেড কোয়ান্টিটি বাটন ফাংশন
// =====================================================================

add_action( 'wp_footer', 'epic_optimize_add_quantity_suggestion_buttons_with_label' );
function epic_optimize_add_quantity_suggestion_buttons_with_label() {
    // যদি সাজেস্টেড কোয়ান্টিটি ফিচার চালু না থাকে, তাহলে ফিরে যান
    if ( ! get_option( 'epic_optimize_enable_suggested_quantity' ) ) {
        return;
    }

    // শুধুমাত্র প্রোডাক্ট পেজে দেখান
    if ( is_product() ) {
        // সেটিংস থেকে মানগুলো নিন
        $quantities_string = get_option( 'epic_optimize_suggested_quantities_list', '5000,7000,8000,10000' );
        $quantities_array = array_map( 'absint', explode( ',', $quantities_string ) );
        $quantities_array = array_filter( $quantities_array, function($value) { return $value > 0; }); // 0 বা খালি মান বাদ দিন

        $label_text = get_option( 'epic_optimize_suggested_quantity_label', 'Quick Select:' );
        ?>
        <script>
        document.addEventListener('DOMContentLoaded', function () {
            const qtyInput = document.querySelector('.quantity input.qty');
            if (!qtyInput) return;

            // PHP থেকে JavaScript ভেরিয়েবলে মান পাস করুন
            const suggestedQuantities = <?php echo wp_json_encode( $quantities_array ); ?>;
            const quickSelectLabel = <?php echo wp_json_encode( esc_html( $label_text ) ); ?>;

            if (suggestedQuantities.length === 0) return; // যদি কোন পরিমাণ না থাকে, তাহলে ফিরে যান

            // Create wrapper div
            const wrapper = document.createElement('div');
            wrapper.className = 'custom-quantity-buttons-epic';

            // Add label
            const label = document.createElement('div');
            label.className = 'qty-label-epic';
            label.innerText = quickSelectLabel; // সেটিংস থেকে লেবেল
            wrapper.appendChild(label);

            // Create buttons
            suggestedQuantities.forEach(function (qty) {
                const btn = document.createElement('button');
                btn.type = 'button';
                btn.innerText = qty;
                btn.className = 'qty-suggestion-button-epic';
                btn.addEventListener('click', function () {
                    qtyInput.value = qty;
                    // Trigger change event to update price/variations if any
                    qtyInput.dispatchEvent(new Event('change', { bubbles: true }));
                    jQuery(qtyInput).trigger('change'); // For jQuery-based WooCommerce themes
                });
                wrapper.appendChild(btn);
            });

            // Insert after quantity field
            const quantityField = document.querySelector('.quantity');
            if (quantityField) {
                quantityField.parentNode.insertBefore(wrapper, quantityField.nextSibling);
            }
        });
        </script>

        <style>
        /* Suggested Quantity Buttons Styles */
        .custom-quantity-buttons-epic {
            margin-top: 12px;
            clear: both; /* নিশ্চিত করে যে এটি ফ্লোটিং এলিমেন্টের পরে আসে */
        }
        .qty-label-epic {
            font-weight: bold;
            margin-bottom: 6px;
            color: #333;
        }
        .qty-suggestion-button-epic {
            margin: 4px 6px 4px 0;
            padding: 6px 14px;
            font-size: 14px;
            background-color: #0073aa;
            color: #fff;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            transition: background-color 0.3s ease;
        }
        .qty-suggestion-button-epic:hover {
            background-color: #005177;
        }
        </style>
        <?php
    }
}

// =====================================================================
// 5. অর্ডার করুন বাটন ফাংশন
// =====================================================================

add_action('wp_footer', 'epic_optimize_custom_order_now_button_final');
function epic_optimize_custom_order_now_button_final() {
    // যদি অর্ডার নাও বাটন ফিচার চালু না থাকে, তাহলে ফিরে যান
    if ( ! get_option( 'epic_optimize_enable_order_now_button' ) ) {
        return;
    }

    // সেটিংস থেকে মানগুলো নিন
    $button_text = get_option( 'epic_optimize_order_button_text', 'অর্ডার করুন' );
    $bg_color = get_option( 'epic_optimize_order_button_bg_color', '#e6f3dc' );
    $text_color = get_option( 'epic_optimize_order_button_text_color', '#222' );
    $no_variation_message_template = get_option( 'epic_optimize_order_button_no_variation_message', 'Please select a %s.' );

    ?>
    <script>
    jQuery(document).ready(function($) {

        const epicOptimizeButtonText = <?php echo wp_json_encode( esc_html( $button_text ) ); ?>;
        const epicOptimizeBgColor = <?php echo wp_json_encode( esc_attr( $bg_color ) ); ?>;
        const epicOptimizeTextColor = <?php echo wp_json_encode( esc_attr( $text_color ) ); ?>;
        const epicOptimizeNoVariationMessageTemplate = <?php echo wp_json_encode( esc_html( $no_variation_message_template ) ); ?>;

        function addOrderNowButton(form) {
            // যদি আগে থেকে বাটন না থাকে
            if ($(form).find('.custom-order-now-epic').length === 0) {
                var button = $('<a></a>')
                    .attr('href', '#')
                    .addClass('button custom-order-now-epic')
                    .css({
                        'margin-top': '10px',
                        'margin-left': '0', // Remove left margin for alignment
                        'display': 'block', // Default to block for single product
                        'padding': '12px 20px', // Match Add to Cart button padding
                        'font-size': '16px', // Match Add to Cart button font size
                        'background': epicOptimizeBgColor, // Dynamic background color
                        'color': epicOptimizeTextColor, // Dynamic text color
                        'border': '1px solid #8cbc68', // Border color similar to Add to Cart
                        'border-radius': '3px', // Slight rounding
                        'text-align': 'center',
                        'text-decoration': 'none',
                        'width': '100%', // Full width for single product
                        'box-sizing': 'border-box' // Ensure padding doesn't affect width
                    })
                    .text(epicOptimizeButtonText); // Dynamic button text

                // যদি Home page বা Shop page হয়
                if ($('body').hasClass('home') || $('body').hasClass('shop')) {
                    button.css({
                        'display': 'inline-block', // Inline-block to prevent wrapping
                        'width': 'auto', // Auto width to fit content
                        'min-width': '120px', // Minimum width to match Add to Cart
                        'padding': '8px 15px', // Smaller padding for homepage
                        'font-size': '14px' // Smaller font for homepage
                    });
                    // Center the button within the column
                    // $(form).find('.single_variation_wrap').css('text-align', 'center'); // This can cause issues, removing for now.
                }

                // Single product page এর জন্য
                // এটি WooCommerce product variations এর add-to-cart ফর্ম এর পরে যুক্ত হবে।
                // `.woocommerce-variation-add-to-cart` এর মধ্যে `.single_variation_wrap` থাকে
                const targetElement = $(form).find('.woocommerce-variation-add-to-cart');
                if (targetElement.length) {
                    targetElement.append(button);
                } else {
                    // For simple products or other cases, try appending after `.single_add_to_cart_button`
                    const simpleProductAddButton = $(form).find('.single_add_to_cart_button');
                    if (simpleProductAddButton.length) {
                        simpleProductAddButton.after(button);
                    } else {
                        // Fallback: If no specific target found, append to the form itself
                        $(form).append(button);
                    }
                }
            }
        }

        function updateOrderNowLink(form) {
            var variation_id = $(form).find('input.variation_id').val();
            var button = $(form).find('.custom-order-now-epic');

            if (variation_id && variation_id != 0) {
                var checkout_url = "<?php echo wc_get_checkout_url(); ?>";
                var quantity = $(form).find('input.qty').val(); // Get current quantity
                button.attr('href', checkout_url + '?add-to-cart=' + variation_id + '&quantity=' + quantity);
            } else {
                button.attr('href', '#');
            }
        }

        // Variation form detect করে বাটন বসানো ও আপডেট
        function initVariationButtons() {
            $('form.variations_form').each(function () {
                addOrderNowButton(this);
                updateOrderNowLink(this);
            });
             // For simple products, add the button
            $('form.cart:not(.variations_form)').each(function() {
                addOrderNowButton(this);
                var product_id = $(this).find('input[name="product_id"]').val() || $(this).find('button[name="add-to-cart"]').val();
                var button = $(this).find('.custom-order-now-epic');
                 if (product_id) {
                    var checkout_url = "<?php echo wc_get_checkout_url(); ?>";
                    var quantity = $(this).find('input.qty').val();
                    button.attr('href', checkout_url + '?add-to-cart=' + product_id + '&quantity=' + quantity);
                 }
            });
        }

        // ক্লিক করলে চেক করে রিডিরেক্ট
        $(document).on('click', '.custom-order-now-epic', function(e) {
            var form = $(this).closest('form.cart');
            var variation_id = form.find('input.variation_id').val();

            if (form.hasClass('variations_form') && (!variation_id || variation_id == 0)) {
                e.preventDefault();
                let message = epicOptimizeNoVariationMessageTemplate;
                const attributes = form.find('.variations select');
                const numAttributes = attributes.length;

                if (numAttributes === 1) {
                    // Get the name of the single attribute
                    const attributeName = attributes.eq(0).attr('data-attribute_name');
                    if (attributeName) {
                        const cleanAttributeName = attributeName.replace('attribute_', '').replace('pa_', '').replace(/-/g, ' '); // Clean up the name
                        message = message.replace('%s', cleanAttributeName);
                    } else {
                        message = 'Please select a variation.'; // Fallback if name is not found
                    }
                } else if (numAttributes > 1) {
                    message = 'Please select a variation.'; // Generic message for multiple variations
                } else {
                     message = 'Please select a variation.'; // Fallback for unexpected cases
                }

                alert(message);
            }
        });

        // Quantity input change হলে link আপডেট
        $(document).on('change', 'form.cart input.qty', function() { // Listen to quantity changes
            var form = $(this).closest('form.cart');
            updateOrderNowLink(form);
        });

        // Variation সিলেক্ট করলে লিংক আপডেট
        $(document).on('change', 'form.variations_form select', function () {
            var form = $(this).closest('form.variations_form');
            // Give WooCommerce a moment to update variation_id
            setTimeout(function() {
                updateOrderNowLink(form);
            }, 200);
        });

        // প্রথমবার লোড
        initVariationButtons();

        // Lazy Load বা Ajax দিয়ে variation form এলে detect করে
        const observer = new MutationObserver(mutations => {
            mutations.forEach(mutation => {
                mutation.addedNodes.forEach(node => {
                    if ($(node).find('form.variations_form').length || $(node).find('form.cart:not(.variations_form)').length) {
                        initVariationButtons();
                    }
                });
            });
        });

        observer.observe(document.body, {
            childList: true,
            subtree: true
        });

    });
    </script>
    <?php
}

// =====================================================================
// 6. ইনভয়েস অটো জেনারেটর ফাংশনালিটি
// =====================================================================

// ১. ইনভয়েস HTML দেখানোর জন্য URL হুক
add_action('init', function () {
    // যদি ইনভয়েস জেনারেটর ফিচার চালু না থাকে, তাহলে ফিরে যান
    if ( ! get_option( 'epic_optimize_enable_invoice_generator' ) ) {
        return;
    }

    if (isset($_GET['view_invoice'])) {
        $order_id = absint($_GET['view_invoice']);
        $order = wc_get_order($order_id);
        if (!$order) {
            wp_die('Invalid order.', 'Error', ['response' => 404]);
        }
        // নিশ্চিত করুন যে বর্তমান ইউজার এই অর্ডারের মালিক অথবা এডমিন
        if (!current_user_can('manage_woocommerce') && $order->get_user_id() !== get_current_user_id()) {
            wp_die('You do not have permission to view this invoice.', 'Permission Denied', ['response' => 403]);
        }
        echo generate_custom_invoice_html($order, true); // true মানে প্রিন্ট বাটন ও ইনস্ট্রাকশন দেখাবে
        exit;
    }
});

// ২. Thank You পেজ এবং অর্ডার ডিটেইল পেজে ইনভয়েস বাটন যোগ করা
add_action('woocommerce_thankyou', function ($order_id) {
    // যদি ইনভয়েস জেনারেটর ফিচার চালু না থাকে, তাহলে ফিরে যান
    if ( ! get_option( 'epic_optimize_enable_invoice_generator' ) ) {
        return;
    }

    $order = wc_get_order($order_id);
    if (!$order || $order->get_user_id() !== get_current_user_id()) {
        return; // শুধুমাত্র যদি ইউজার লগইন থাকে এবং তার নিজের অর্ডার হয়
    }

    $download_url = esc_url(add_query_arg(['download_invoice' => $order_id], site_url()));
    $view_url = esc_url(add_query_arg(['view_invoice' => $order_id], site_url()));
    ?>
    <p class="epic-optimize-invoice-button-wrap">
        <a href="#" onclick="epicHandleInvoiceClick(event)" class="button" style="background:#0073aa; color:#fff; padding:10px 18px; border-radius:5px; text-decoration:none;">
            🧾 View / Download Invoice
        </a>
    </p>
    <script>
    function epicIsMobileDevice() {
        return /Android|webOS|iPhone|iPad|iPod|BlackBerry|IEMobile|Opera Mini/i.test(navigator.userAgent);
    }

    function epicHandleInvoiceClick(e) {
        e.preventDefault();
        if (epicIsMobileDevice()) {
            window.location.href = '<?php echo $download_url; ?>';
        } else {
            window.open('<?php echo $view_url; ?>', '_blank');
        }
    }
    </script>
    <?php
});

// অর্ডার ডিটেইল পেজে বাটন
add_action('woocommerce_order_details_after_order_table', function ($order) {
    // যদি ইনভয়েস জেনারেটর ফিচার চালু না থাকে, তাহলে ফিরে যান
    if ( ! get_option( 'epic_optimize_enable_invoice_generator' ) ) {
        return;
    }

    if (!current_user_can('manage_woocommerce') && $order->get_user_id() !== get_current_user_id()) {
        return; // শুধুমাত্র যদি ইউজার লগইন থাকে এবং তার নিজের অর্ডার হয় অথবা এডমিন হয়
    }

    $order_id = $order->get_id();
    $download_url = esc_url(add_query_arg(['download_invoice' => $order_id], site_url()));
    $view_url = esc_url(add_query_arg(['view_invoice' => $order_id], site_url()));
    ?>
    <p class="epic-optimize-invoice-button-wrap">
        <a href="#" onclick="epicHandleInvoiceClick(event)" class="button" style="background:#0073aa; color:#fff; padding:10px 18px; border-radius:5px; text-decoration:none;">
            🧾 View / Download Invoice
        </a>
    </p>
    <script>
    // এই স্ক্রিপ্টটি একবারই লোড হওয়ার কথা, তাই নামগুলো অনন্য রাখা হয়েছে।
    // যদি Thank You পেজে এই স্ক্রিপ্ট লোড হয়, তাহলে অর্ডার ডিটেইল পেজে এটি পুনরায় লোড হবে না।
    if (typeof epicIsMobileDevice === 'undefined') {
        function epicIsMobileDevice() {
            return /Android|webOS|iPhone|iPad|iPod|BlackBerry|IEMobile|Opera Mini/i.test(navigator.userAgent);
        }
    }
    if (typeof epicHandleInvoiceClick === 'undefined') {
        function epicHandleInvoiceClick(e) {
            e.preventDefault();
            if (epicIsMobileDevice()) {
                window.location.href = '<?php echo $download_url; ?>';
            } else {
                window.open('<?php echo $view_url; ?>', '_blank');
            }
        }
    }
    </script>
    <?php
}, 10, 1); // 10 priority, 1 argument for order object

// ৩. ডাউনলোডের জন্য ইনভয়েস টেক্সট ফাইল
add_action('init', function () {
    // যদি ইনভয়েস জেনারেটর ফিচার চালু না থাকে, তাহলে ফিরে যান
    if ( ! get_option( 'epic_optimize_enable_invoice_generator' ) ) {
        return;
    }

    if (isset($_GET['download_invoice'])) {
        $order_id = absint($_GET['download_invoice']);
        $order = wc_get_order($order_id);
        if (!$order) {
            wp_die('Invalid order.', 'Error', ['response' => 404]);
        }

        // নিশ্চিত করুন যে বর্তমান ইউজার এই অর্ডারের মালিক অথবা এডমিন
        if (!current_user_can('manage_woocommerce') && $order->get_user_id() !== get_current_user_id()) {
            wp_die('You do not have permission to download this invoice.', 'Permission Denied', ['response' => 403]);
        }

        // সেটিংস থেকে তথ্য নিন
        $company_name = get_option('epic_optimize_invoice_company_name', 'Bulk USA Pharma Online');
        $company_address = get_option('epic_optimize_invoice_company_address', 'Holt Mi, 48842');
        $company_phone = get_option('epic_optimize_invoice_company_phone', '+1 (661) 643-7772');
        $company_email = get_option('epic_optimize_invoice_company_email', 'kevinpoulson27@proton.me');
        $thankyou_text_template = get_option('epic_optimize_invoice_thankyou_text', 'Thank you for shopping with %s!');
        $website_url = get_option('epic_optimize_invoice_website_url', 'https://bulk.usapharmaonline.com');

        header('Content-Type: text/plain'); // Plain text file
        header('Content-Disposition: attachment; filename="invoice-' . $order_id . '.txt"');
        header('Pragma: no-cache');
        header('Expires: 0');

        echo "INVOICE\n";
        echo "========================================\n";
        echo "Company: " . esc_html($company_name) . "\n";
        echo "Address:\n" . esc_html($company_address) . "\n";
        echo "Phone: " . esc_html($company_phone) . "\n";
        echo "Email: " . esc_html($company_email) . "\n";
        echo "========================================\n\n";

        echo "Order #: " . $order_id . "\n";
        echo "Date: " . $order->get_date_created()->date('Y-m-d') . "\n";
        echo "Customer Email: " . $order->get_billing_email() . "\n";
        echo "Phone: " . $order->get_billing_phone() . "\n";
        echo "Address:\n" . wp_strip_all_tags($order->get_formatted_billing_address()) . "\n";
        // Custom meta data যোগ করা
        $custom_meta = $order->get_meta_data();
        $allowed_meta_keys = ['is_vat_exempt', 'Customer_Note'];
        $meta_displayed = false; // flag to check if any meta is displayed
        if (!empty($custom_meta)) {
            foreach ($custom_meta as $meta) {
                $key = esc_html($meta->key);
                $value = esc_html($meta->value);
                if (in_array($key, $allowed_meta_keys)) {
                    if (!$meta_displayed) {
                        echo "\nAdditional Information:\n";
                        $meta_displayed = true;
                    }
                    echo "$key: $value\n";
                }
            }
        }
        echo "\n----------------------------------------\n";
        echo "Products:\n";
        foreach ($order->get_items() as $item) {
            $item_name = $item->get_name();
            echo $item_name . " (Qty: " . $item->get_quantity() . ") - Total: " . strip_tags(wc_price($item->get_total())) . "\n";
            // Item-level attributes
            $item_meta_data = $item->get_meta_data();
            $attribute_strings = [];
            foreach ($item_meta_data as $meta) {
                $key = $meta->key;
                $value = $meta->value;
                if (strpos($key, 'pa_') === 0 || strpos($key, 'attribute_') === 0) { // pa_ for taxonomy attributes, attribute_ for custom attributes
                    $attr_label = wc_attribute_label($key, $item->get_product());
                    // Remove 'pa_' or 'attribute_' prefix and replace dashes with spaces
                    $clean_label = str_replace(['pa_', 'attribute_'], '', $attr_label);
                    $clean_label = ucwords(str_replace('-', ' ', $clean_label)); // Capitalize words
                    $decoded_value = urldecode($value);
                    $attribute_strings[] = $clean_label . ': ' . $decoded_value;
                }
            }
            if (!empty($attribute_strings)) {
                echo "   Details: " . implode(', ', $attribute_strings) . "\n";
            }
        }
        echo "----------------------------------------\n";
        echo "Total: " . strip_tags($order->get_formatted_order_total()) . "\n";
        echo "========================================\n";
        echo sprintf(esc_html($thankyou_text_template), esc_html($company_name)) . "\n";
        echo "Visit us again: " . esc_url($website_url) . "\n";
        exit;
    }
});

// ৪. কাস্টমার এবং এডমিন ইমেইলে ইনভয়েস লিঙ্ক যোগ করা
add_action('woocommerce_email_before_order_table', function ($order, $sent_to_admin, $plain_text, $email) {
    // যদি ইনভয়েস জেনারেটর ফিচার চালু না থাকে, তাহলে ফিরে যান
    if ( ! get_option( 'epic_optimize_enable_invoice_generator' ) ) {
        return;
    }

    // কাস্টমার এবং এডমিন ইমেইলের জন্য লিঙ্ক যোগ করা
    if (in_array($email->id, ['new_order', 'customer_on_hold_order', 'customer_processing_order', 'customer_completed_order'])) {
        $order_id = $order->get_id();
        $download_url = esc_url(add_query_arg(['download_invoice' => $order_id], site_url()));
        $view_url = esc_url(add_query_arg(['view_invoice' => $order_id], site_url()));

        // ডায়াগনস্টিক লগিং
        wc_get_logger()->debug(
            'Invoice Email Triggered: Order #' . $order_id . ' | Email ID: ' . $email->id . ' | View URL: ' . $view_url,
            ['source' => 'custom-invoice']
        );

        // সেটিংস থেকে কালার নিন
        $primary_color = get_option('epic_optimize_invoice_primary_color', '#0073aa');
        $text_color = get_option('epic_optimize_invoice_text_color', '#000000');

        if ($plain_text) {
            echo "\nInvoice Details:\n";
            echo "View Invoice: $view_url\n";
            echo "Download Invoice: $download_url\n\n";
        } else {
            ?>
            <div style="margin: 20px 0; padding: 10px; background: #f9f9f9; border-radius: 5px;">
                <p style="margin-bottom: 10px; font-weight: bold; color: <?php echo esc_attr($text_color); ?>;">Invoice Details:</p>
                <a href="<?php echo $view_url; ?>" target="_blank" style="background:<?php echo esc_attr($primary_color); ?>; color:#fff; padding:10px 18px; border-radius:5px; text-decoration:none; display:inline-block;">
                    🧾 View Invoice
                </a>
                <a href="<?php echo $download_url; ?>" style="background:<?php echo esc_attr($primary_color); ?>; color:#fff; padding:10px 18px; border-radius:5px; text-decoration:none; display:inline-block; margin-left:10px;">
                    🧾 Download Invoice
                </a>
            </div>
            <?php
        }
    }
}, 10, 4);

// ৫. ইনভয়েস HTML জেনারেটর
function generate_custom_invoice_html($order, $show_print_instructions = false) {
    ob_start();

    // সেটিংস থেকে মানগুলো নিন
    $company_name = get_option('epic_optimize_invoice_company_name', 'Bulk USA Pharma Online');
    $company_logo_url = get_option('epic_optimize_invoice_logo_url', 'https://bulk.usapharmaonline.com/wp-content/uploads/2023/04/usapharma-footer-1.png');
    $company_address = get_option('epic_optimize_invoice_company_address', 'Holt Mi, 48842');
    $company_phone = get_option('epic_optimize_invoice_company_phone', '+1 (661) 643-7772');
    $company_email = get_option('epic_optimize_invoice_company_email', 'kevinpoulson27@proton.me');
    $primary_color = get_option('epic_optimize_invoice_primary_color', '#0073aa');
    $accent_color = get_option('epic_optimize_invoice_accent_color', '#f5f9ff');
    $text_color = get_option('epic_optimize_invoice_text_color', '#000000');
    $thankyou_text_template = get_option('epic_optimize_invoice_thankyou_text', 'Thank you for shopping with %s!');
    $website_url = get_option('epic_optimize_invoice_website_url', 'https://bulk.usapharmaonline.com');


    $billing = $order->get_formatted_billing_address();
    $date = $order->get_date_created()->date('Y-m-d');
    $order_id = $order->get_id();
    $phone = $order->get_billing_phone();
    $email = $order->get_billing_email();
    $items = $order->get_items();
    $custom_meta = $order->get_meta_data();
    $allowed_meta_keys = ['is_vat_exempt', 'Customer_Note'];

    // চেক করা যে কোনো আইটেমে attributes আছে কিনা
    $has_attributes = false;
    foreach ($items as $item) {
        $item_meta_data = $item->get_meta_data();
        foreach ($item_meta_data as $meta) {
            if (strpos($meta->key, 'pa_') === 0 || strpos($meta->key, 'attribute_') === 0) {
                $has_attributes = true;
                break 2;
            }
        }
    }
    ?>
    <!DOCTYPE html>
    <html>
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Invoice #<?php echo esc_html($order_id); ?></title>
        <style>
            body {
                font-family: 'Helvetica', 'Arial', sans-serif;
                max-width: 900px;
                margin: 20px auto;
                padding: 20px;
                background: #fff;
                color: <?php echo esc_attr($text_color); ?>;
                border: 1px solid #ddd;
                box-sizing: border-box;
            }
            .invoice-header {
                display: flex;
                justify-content: space-between;
                align-items: center;
                border-bottom: 2px solid <?php echo esc_attr($primary_color); ?>;
                padding-bottom: 10px;
                margin-bottom: 20px;
            }
            .logo img {
                max-width: 180px;
                height: auto;
            }
            .company-info {
                text-align: right;
                font-size: 13px;
                color: <?php echo esc_attr($text_color); ?>;
                line-height: 1.6;
            }
            h2 {
                text-align: center;
                color: <?php echo esc_attr($text_color); ?>;
                margin: 20px 0;
                font-size: 24px;
            }
            .customer-info {
                margin-bottom: 25px;
                font-size: 14px;
                line-height: 1.6;
                color: <?php echo esc_attr($text_color); ?>;
            }
            .customer-info p {
                margin: 4px 0;
            }
            table {
                width: 100%;
                border-collapse: collapse;
                margin-bottom: 20px;
                font-size: 13px;
            }
            table th, table td {
                border: 1px solid #ccc;
                padding: 10px;
                text-align: left;
                vertical-align: top;
                color: <?php echo esc_attr($text_color); ?>;
            }
            table th {
                background-color: <?php echo esc_attr($primary_color); ?>;
                color: #ffffff;
                font-weight: 600;
            }
            table tbody tr:nth-child(even) {
                background-color: <?php echo esc_attr($accent_color); ?>;
            }
            .total {
                text-align: right;
                font-size: 16px;
                font-weight: 700;
                color: <?php echo esc_attr($text_color); ?>;
                margin-top: 10px;
            }
            .footer {
                text-align: center;
                font-size: 13px;
                color: <?php echo esc_attr($text_color); ?>;
                border-top: 1px solid #ddd;
                padding-top: 15px;
                margin-top: 20px;
            }
            .btn-print {
                background-color: <?php echo esc_attr($primary_color); ?>;
                color: #fff;
                border: none;
                padding: 10px 20px;
                border-radius: 4px;
                font-size: 14px;
                cursor: pointer;
                display: block;
                margin: 20px auto 0;
                transition: background-color 0.2s;
            }
            .btn-print:hover {
                background-color: <?php echo esc_attr(adjustBrightness($primary_color, -20)); ?>; /* Slightly darker on hover */
            }
            .print-instruction {
                text-align: center;
                color: <?php echo esc_attr($text_color); ?>;
                font-size: 13px;
                margin-top: 10px;
                font-style: italic;
            }

            /* প্রিন্ট মিডিয়া স্টাইল */
            @media print {
                body {
                    margin: 0;
                    padding: 10px;
                    max-width: 100%;
                    border: none;
                    box-shadow: none;
                    font-size: 11pt;
                    line-height: 1.3;
                    color: #000000 !important; /* Force black for print */
                    background: #fff !important;
                    -webkit-print-color-adjust: exact !important;
                    print-color-adjust: exact !important;
                }
                .invoice-header {
                    border-bottom: 2px solid <?php echo esc_attr($primary_color); ?> !important;
                    padding-bottom: 8px;
                }
                .logo img {
                    max-width: 150px;
                }
                .company-info {
                    font-size: 10pt;
                    color: #000000 !important;
                }
                h2 {
                    color: #000000 !important;
                    font-size: 20pt;
                    margin: 15px 0;
                }
                .customer-info {
                    font-size: 11pt;
                    color: #000000 !important;
                }
                table {
                    font-size: 10pt;
                    border: 1px solid #ccc !important;
                }
                table th, table td {
                    border: 1px solid #ccc !important;
                    padding: 8px;
                    color: #000000 !important;
                }
                table th {
                    background-color: <?php echo esc_attr($primary_color); ?> !important;
                    color: #ffffff !important;
                    font-weight: 600 !important;
                    -webkit-print-color-adjust: exact !important;
                    print-color-adjust: exact !important;
                }
                table tbody tr:nth-child(even) {
                    background-color: <?php echo esc_attr($accent_color); ?> !important;
                    -webkit-print-color-adjust: exact !important;
                    print-color-adjust: exact !important;
                }
                .total {
                    font-size: 12pt;
                    color: #000000 !important;
                }
                .footer {
                    border-top: 1px solid #ddd !important;
                    font-size: 10pt;
                    color: #000000 !important;
                }
                .btn-print, .print-instruction {
                    display: none !important;
                }
            }

            /* মোবাইল রেসপন্সিভ */
            @media screen and (max-width: 600px) {
                body {
                    padding: 10px;
                    margin: 10px;
                }
                .invoice-header {
                    flex-direction: column;
                    text-align: center;
                }
                .logo img {
                    max-width: 150px;
                }
                .company-info {
                    text-align: center;
                    margin-top: 10px;
                }
                table th, table td {
                    padding: 8px;
                    font-size: 12px;
                }
            }
        </style>
    </head>
    <body>
        <div class="invoice-header">
            <div class="logo">
                <img src="<?php echo esc_url($company_logo_url); ?>" alt="<?php echo esc_attr($company_name); ?>">
            </div>
            <div class="company-info">
                <strong><?php echo esc_html($company_name); ?></strong><br>
                <?php echo nl2br(esc_html($company_address)); ?><br>
                📞 <?php echo esc_html($company_phone); ?><br>
                ✉️ <?php echo esc_html($company_email); ?>
            </div>
        </div>

        <h2>INVOICE</h2>

        <div class="customer-info">
            <p><strong>Order ID:</strong> <?php echo esc_html($order_id); ?></p>
            <p><strong>Date:</strong> <?php echo esc_html($date); ?></p>
            <p><strong>Customer Email:</strong> <?php echo esc_html($email); ?></p>
            <p><strong>Phone:</strong> <?php echo esc_html($phone); ?></p>
            <p><strong>Billing Address:</strong><br><?php echo wp_kses_post($billing); ?></p>
            <?php
            // Display additional meta data
            $meta_output = '';
            foreach ($custom_meta as $meta) {
                $key = $meta->key;
                $value = $meta->value;
                if (in_array($key, $allowed_meta_keys)) {
                    $meta_output .= '<li><strong>' . esc_html(str_replace('_', ' ', $key)) . ':</strong> ' . esc_html($value) . '</li>';
                }
            }
            if (!empty($meta_output)) {
                echo '<p><strong>Additional Information:</strong></p>';
                echo '<ul>' . $meta_output . '</ul>';
            }
            ?>
        </div>

        <table>
            <thead>
                <tr>
                    <th>Product</th>
                    <?php if ($has_attributes): ?>
                        <th>Details</th>
                    <?php endif; ?>
                    <th>Quantity</th>
                    <th>Total</th>
                </tr>
            </thead>
            <tbody>
            <?php foreach ($items as $item): ?>
                <?php
                $item_name = $item->get_name();
                $item_meta_data = $item->get_meta_data();
                $attribute_strings = [];
                foreach ($item_meta_data as $meta) {
                    $key = $meta->key;
                    $value = $meta->value;
                    if (strpos($key, 'pa_') === 0 || strpos($key, 'attribute_') === 0) {
                        $attr_label = wc_attribute_label($key, $item->get_product());
                        $clean_label = str_replace(['pa_', 'attribute_'], '', $attr_label);
                        $clean_label = ucwords(str_replace('-', ' ', $clean_label)); // Capitalize words and replace dashes
                        $decoded_value = urldecode($value);
                        $attribute_strings[] = $clean_label . ': ' . $decoded_value;
                    }
                }
                $attributes_display = !empty($attribute_strings) ? implode(', ', $attribute_strings) : '-';
                ?>
                <tr>
                    <td><?php echo esc_html($item_name); ?></td>
                    <?php if ($has_attributes): ?>
                        <td><?php echo esc_html($attributes_display); ?></td>
                    <?php endif; ?>
                    <td><?php echo esc_html($item->get_quantity()); ?></td>
                    <td><?php echo strip_tags(wc_price($item->get_total())); ?></td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
        <p class="total">Grand Total: <?php echo strip_tags($order->get_formatted_order_total()); ?></p>

        <div class="footer">
            <p><?php echo sprintf(esc_html($thankyou_text_template), '<strong>' . esc_html($company_name) . '</strong>'); ?>!</p>
            <p>Visit us again: <a href="<?php echo esc_url($website_url); ?>" target="_blank"><?php echo esc_html(str_replace(['http://', 'https://'], '', $website_url)); ?></a></p>
        </div>

        <?php if ($show_print_instructions): ?>
            <button class="btn-print" onclick="window.print()">🖨 Print Invoice</button>
            <p class="print-instruction">Use the print button to print or save this invoice as PDF.</p>
        <?php endif; ?>
    </body>
    </html>
    <?php
    return ob_get_clean();
}

// কালারের ব্রাইটনেস অ্যাডজাস্ট করার জন্য সহায়ক ফাংশন (প্রিন্ট হোভারের জন্য)
function adjustBrightness($hexCode, $adjustPercent) {
    $hexCode = ltrim($hexCode, '#');
    if (strlen($hexCode) === 3) {
        $hexCode = $hexCode[0] . $hexCode[0] . $hexCode[1] . $hexCode[1] . $hexCode[2] . $hexCode[2];
    }
    $rgb = array_map('hexdec', str_split($hexCode, 2));

    foreach ($rgb as &$color) {
        $color += $adjustPercent;
        if ($color > 255) $color = 255;
        if ($color < 0) $color = 0;
    }
    return '#' . implode('', array_map(function($val){ return str_pad(dechex($val), 2, '0', STR_PAD_LEFT); }, $rgb));
}