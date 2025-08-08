<?php
/**
 * Template for Bento Box block
 *
 * @link https://developer.wordpress.org/reference/functions/get_block_wrapper_attributes/
 */

$items = get_field('bento_items');

if ( empty($items) || ! is_array($items) ) {
	return;
}

// WP block wrapper classes (includes alignwide, alignfull, etc.)
$wrapper_attributes = get_block_wrapper_attributes([
	'class' => 'bento-box',
]);
?>

<div <?php echo $wrapper_attributes; ?> role="list" aria-label="Key statistics">
	<?php foreach ( $items as $item ) :

		$number = esc_html( $item['number'] ?? '' );
        $subheadline = esc_html( $item['subheadline'] ?? '' );
		$label  = wp_kses_post( $item['label'] ?? '' );
		$size   = sanitize_html_class( $item['size'] ?? '' );

		$classes = ['bento-box__item'];
		if ( $size ) {
			$classes[] = "bento-box__item--{$size}";
		}
	?>
		<div class="<?php echo esc_attr( implode( ' ', $classes ) ); ?>" role="listitem">
			<div class="bento-box__number"><?php echo $number; ?></div>
            <?php if ( $subheadline ) : ?><div class="bento-box__subheadline"><?php echo $subheadline; ?></div><?php endif; ?>
			<div class="bento-box__label"><?php echo $label; ?></div>
		</div>
	<?php endforeach; ?>
</div>
