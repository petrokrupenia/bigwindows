<?php
/**
 * Title: Header Default
 * Slug: bigwindows/header-default
 * Categories: header
 * Block Types: core/template-part/header
 * Viewport width: 1440
 * Description: The theme’s default header, with the logo on the left, navigation in the middle and the social links on the right.
 *
 * @package WordPress
 * @subpackage Big_Windows
 * @since Big Windows 2.0
 */
?>
<!-- wp:group {"tagName":"header", "className":"site-header", "metadata":{"name":"<?php echo esc_html_x( 'Header Wrapper', 'Name of the group wrapping the header', 'bigwindows' ); ?>"},"style":{"spacing":{"padding":{"top":"var:preset|spacing|40","bottom":"var:preset|spacing|40"},"margin":{"top":"0","bottom":"0"}}},"layout":{"type":"default"}} -->
<header class="wp-block-group site-header"
        style="margin-top:0;margin-bottom:0;padding-top:var(--wp--preset--spacing--40);padding-bottom:var(--wp--preset--spacing--40);">

    <!-- wp:group {"metadata":{"name":"<?php echo esc_html_x( 'Header Row', 'Name of the header row group', 'bigwindows' ); ?>"},"align":"full","layout":{"type":"constrained"}} -->
    <div class="wp-block-group alignfull">

        <!-- wp:group {"metadata":{"name":"<?php echo esc_html_x( 'Header Inner Row', 'Name of the header inner row group', 'bigwindows' ); ?>"},"align":"wide","layout":{"type":"flex","flexWrap":"nowrap","justifyContent":"space-between","verticalAlignment":"center"}} -->
        <div class="wp-block-group alignwide">
            <!-- wp:site-logo {"width":180,"shouldSyncIcon":true,"className":"site-header__logo"} /-->

            <!-- wp:navigation {"overlay":"navigation-overlay","icon":"menu","overlayBackgroundColor":"base","overlayTextColor":"contrast","fontSize":"small","layout":{"type":"flex","justifyContent":"right"},"ariaLabel":"<?php echo esc_attr_x( 'Primary', 'Accessible name of the main site navigation', 'bigwindows' ); ?>"} /-->

            <!-- wp:social-links {"openInNewTab":true,"className":"is-style-logos-only desktop-only","layout":{"type":"flex","justifyContent":"right"}} -->
            <ul class="wp-block-social-links is-style-logos-only desktop-only">
                <!-- wp:social-link {"url":"#","service":"facebook"} /-->
                <!-- wp:social-link {"url":"#","service":"instagram"} /-->
                <!-- wp:social-link {"url":"#","service":"pinterest"} /-->
            </ul>
            <!-- /wp:social-links -->

        </div>
        <!-- /wp:group -->

    </div>
    <!-- /wp:group -->

</header>
<!-- /wp:group -->

