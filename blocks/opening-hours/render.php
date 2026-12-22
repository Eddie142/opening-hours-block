<?php
/**
 * Front-end output. WordPress provides $attributes.
 *
 * @package OpeningHoursBlock
 */

defined( 'ABSPATH' ) || exit;

$ohb_days = array(
	__( 'Monday', 'opening-hours-block' ),
	__( 'Tuesday', 'opening-hours-block' ),
	__( 'Wednesday', 'opening-hours-block' ),
	__( 'Thursday', 'opening-hours-block' ),
	__( 'Friday', 'opening-hours-block' ),
	__( 'Saturday', 'opening-hours-block' ),
	__( 'Sunday', 'opening-hours-block' ),
);
$ohb_hours = is_array( $attributes['hours'] ) ? $attributes['hours'] : array();
$ohb_open  = ohb_is_open( $ohb_hours, current_datetime() );
?>
<div <?php echo get_block_wrapper_attributes(); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped by WordPress. ?>>
	<?php if ( '' !== $attributes['heading'] ) : ?>
		<h3 class="ohb-heading"><?php echo esc_html( wp_strip_all_tags( $attributes['heading'] ) ); ?></h3>
	<?php endif; ?>

	<?php if ( $attributes['showStatus'] ) : ?>
		<p class="ohb-status <?php echo $ohb_open ? 'is-open' : 'is-closed'; ?>">
			<?php echo $ohb_open ? esc_html__( 'Open now', 'opening-hours-block' ) : esc_html__( 'Closed now', 'opening-hours-block' ); ?>
		</p>
	<?php endif; ?>

	<dl class="ohb-list">
		<?php foreach ( $ohb_days as $ohb_index => $ohb_name ) : ?>
			<?php $ohb_day = ohb_clean_day( $ohb_hours[ $ohb_index ] ?? null ); ?>
			<div class="ohb-row">
				<dt><?php echo esc_html( $ohb_name ); ?></dt>
				<dd><?php echo $ohb_day['closed'] ? esc_html__( 'Closed', 'opening-hours-block' ) : esc_html( $ohb_day['opens'] . ' – ' . $ohb_day['closes'] ); ?></dd>
			</div>
		<?php endforeach; ?>
	</dl>
</div>
