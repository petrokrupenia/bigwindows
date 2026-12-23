<?php
/**
 * Title: Archive Projects
 * Slug: bigwindows/hidden-archive-project
 * Template Types: archive-project
 * Viewport width: 1440
 * Inserter: no
 * Description: The Project's Archive template.
 *
 * @package WordPress
 * @subpackage Big_Windows
 * @since Big Windows 2.0
 */
?>
<!-- wp:template-part {"slug":"header","theme":"bigwindows","tagName":"header"} /-->

<!-- wp:group {"tagName":"main","style":{"spacing":{"margin":{"top":"0","bottom":"0"}}},"layout":{"type":"default"}} -->
<main class="wp-block-group" style="margin-top:0;margin-bottom:0"><!-- wp:group {"style":{"spacing":{"padding":{"top":"var:preset|spacing|50","bottom":"var:preset|spacing|40"}}},"layout":{"type":"constrained"}} -->
    <div class="wp-block-group" style="padding-top:var(--wp--preset--spacing--50);padding-bottom:var(--wp--preset--spacing--40)"><!-- wp:post-title {"level":1,"align":"wide"} /-->
        <!-- wp:post-excerpt /--></div>
    <!-- /wp:group -->

    <!-- wp:post-featured-image {"aspectRatio":"21/9","align":"full"} /-->

    <!-- wp:post-content {"layout":{"type":"constrained"}} /-->

    <!-- wp:group {"style":{"spacing":{"padding":{"top":"var:preset|spacing|50","bottom":"var:preset|spacing|50"}}},"layout":{"type":"constrained"}} -->
    <div class="wp-block-group" style="padding-top:var(--wp--preset--spacing--50);padding-bottom:var(--wp--preset--spacing--50)"><!-- wp:group {"align":"wide","layout":{"type":"flex","justifyContent":"space-between"}} -->
        <div class="wp-block-group alignwide"><!-- wp:post-navigation-link {"type":"previous","label":"Предыдущий проект"} /-->

            <!-- wp:post-navigation-link {"label":"Следующий проект"} /--></div>
        <!-- /wp:group --></div>
    <!-- /wp:group --></main>
<!-- /wp:group -->

<!-- wp:template-part {"slug":"footer","theme":"bigwindows","tagName":"footer"} /-->
