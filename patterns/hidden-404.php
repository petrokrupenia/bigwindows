<?php
/**
 * Title: 404
 * Slug: bigwindows/hidden-404
 * Template Types: 404
 * Inserter: no
 * Description: The 404 template.
 *
 * @package WordPress
 * @subpackage Big_Windows
 * @since Big Windows 2.0
 */

?>
<!-- wp:template-part {"slug":"header","theme":"bigwindows","tagName":"header"} /-->

<!-- wp:group {"tagName":"main","style":{"spacing":{"padding":{"top":"var:preset|spacing|70","bottom":"var:preset|spacing|70"},"margin":{"top":"0","bottom":"0"}}},"layout":{"type":"constrained"}} -->
<main class="wp-block-group" style="margin-top:0;margin-bottom:0;padding-top:var(--wp--preset--spacing--70);padding-bottom:var(--wp--preset--spacing--70)"><!-- wp:heading {"level":1,"style":{"typography":{"textAlign":"center"}}} -->
    <h1 class="wp-block-heading has-text-align-center">404 — Страница не найдена</h1>
    <!-- /wp:heading -->

    <!-- wp:paragraph {"style":{"typography":{"textAlign":"center"}}} -->
    <p class="has-text-align-center">Возможно, она была удалена или вы перешли по устаревшей ссылке. Попробуйте
        воспользоваться поиском или вернитесь на главную.</p>
    <!-- /wp:paragraph -->

    <!-- wp:search {"label":"Поиск","showLabel":false,"placeholder":"Найти на сайте...","width":100,"widthUnit":"%","buttonText":"Найти","align":"center"} /-->

    <!-- wp:buttons {"layout":{"type":"flex","justifyContent":"center"}} -->
    <div class="wp-block-buttons"><!-- wp:button {"className":"wp-block-block-button"} -->
        <div class="wp-block-button wp-block-block-button"><a class="wp-block-button__link wp-element-button" href="/">На главную</a></div>
        <!-- /wp:button --></div>
    <!-- /wp:buttons --></main>
<!-- /wp:group -->

<!-- wp:template-part {"slug":"footer","theme":"bigwindows","tagName":"footer"} /-->

