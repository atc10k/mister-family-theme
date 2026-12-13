<?php
/**
 * Title: Card hero (Merriest Christmas)
 * Slug: mister-family/hero
 * Categories: mister-family, header
 * Description: The top of a year page, laid out like our 2026 card. Swap the photo by clicking it; change the vertical signature text directly.
 * Keywords: hero, card, merriest, christmas
 */
$merriest  = esc_url( get_theme_file_uri( 'assets/lettering/merriest.svg' ) );
$christmas = esc_url( get_theme_file_uri( 'assets/lettering/christmas.svg' ) );
?>
<!-- wp:group {"align":"full","className":"mf-hero","layout":{"type":"constrained","contentSize":"860px"}} -->
<div class="wp-block-group alignfull mf-hero"><!-- wp:image {"className":"mf-word mf-w1","lightbox":{"enabled":false}} -->
<figure class="wp-block-image mf-word mf-w1"><img src="<?php echo $merriest; ?>" alt="Merriest Christmas"/></figure>
<!-- /wp:image -->

<!-- wp:group {"className":"mf-pic","layout":{"type":"default"}} -->
<div class="wp-block-group mf-pic"><!-- wp:image {"sizeSlug":"large","className":"mf-photo","lightbox":{"enabled":false}} -->
<figure class="wp-block-image size-large mf-photo"><img alt="Our family"/></figure>
<!-- /wp:image -->

<!-- wp:paragraph {"className":"mf-sig"} -->
<p class="mf-sig">The Misters</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:image {"className":"mf-word mf-w2","lightbox":{"enabled":false}} -->
<figure class="wp-block-image mf-word mf-w2"><img src="<?php echo $christmas; ?>" alt=""/></figure>
<!-- /wp:image --></div>
<!-- /wp:group -->
