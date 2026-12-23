<?php
/**
 * Title: Single Posts
 * Slug: bigwindows/hidden-single
 * Template Types: single
 * Viewport width: 1440
 * Inserter: no
 * Description: The Single Posts template.
 *
 * @package WordPress
 * @subpackage Big_Windows
 * @since Big Windows 2.0
 */
?>
<!-- wp:template-part {"slug":"header","theme":"bigwindows","tagName":"header"} /-->

<!-- wp:group {"tagName":"main","style":{"spacing":{"padding":{"top":"var:preset|spacing|50","bottom":"var:preset|spacing|50"}}},"layout":{"type":"default"}} -->
<main class="wp-block-group" style="padding-top:var(--wp--preset--spacing--50);padding-bottom:var(--wp--preset--spacing--50)"><!-- wp:group {"layout":{"type":"constrained"}} -->
    <div class="wp-block-group"><!-- wp:post-title {"level":1} /-->

        <!-- wp:group {"layout":{"type":"flex","flexWrap":"nowrap"}} -->
        <div class="wp-block-group"><!-- wp:post-date {"metadata":{"bindings":{"datetime":{"source":"core/post-data","args":{"field":"date"}}}}} /-->

            <!-- wp:post-terms {"term":"category"} /--></div>
        <!-- /wp:group -->

        <!-- wp:post-featured-image {"align":"wide"} /--></div>
    <!-- /wp:group -->

    <!-- wp:post-content {"layout":{"type":"constrained"}} /-->

    <!-- wp:group {"layout":{"type":"constrained"}} -->
    <div class="wp-block-group"><!-- wp:group {"layout":{"type":"flex","justifyContent":"space-between"}} -->
        <div class="wp-block-group"><!-- wp:post-navigation-link {"type":"previous"} /-->

            <!-- wp:post-navigation-link /--></div>
        <!-- /wp:group --></div>
    <!-- /wp:group --></main>
<!-- /wp:group -->

<!-- wp:template-part {"slug":"footer","theme":"bigwindows","tagName":"footer"} /-->

