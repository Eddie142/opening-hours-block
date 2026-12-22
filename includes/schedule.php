<?php
/**
 * Schedule logic. No WordPress functions here, so it can be tested on its own.
 *
 * @package OpeningHoursBlock
 */

/**
 * Clean one day's data. Anything invalid is treated as closed.
 *
 * @param mixed $day Raw day data from the block attributes.
 * @return array{closed: bool, opens: string, closes: string}
 */
function ohb_clean_day( $day ) {
	$pattern = '/^([01]\d|2[0-3]):[0-5]\d$/';
	$day     = is_array( $day ) ? $day : array();
	$opens   = isset( $day['opens'] ) && is_string( $day['opens'] ) ? $day['opens'] : '';
	$closes  = isset( $day['closes'] ) && is_string( $day['closes'] ) ? $day['closes'] : '';
	$valid   = preg_match( $pattern, $opens ) && preg_match( $pattern, $closes ) && $opens !== $closes;

	return array(
		'closed' => ! empty( $day['closed'] ) || ! $valid,
		'opens'  => $valid ? $opens : '',
		'closes' => $valid ? $closes : '',
	);
}

/**
 * Is the business open at the given moment?
 *
 * Handles hours that run past midnight, such as 18:00 to 02:00.
 *
 * @param array             $hours Seven days, Monday first.
 * @param DateTimeInterface $now   The moment to check, in the site's timezone.
 * @return bool
 */
function ohb_is_open( array $hours, DateTimeInterface $now ) {
	$today     = (int) $now->format( 'N' ) - 1; // Monday is 0.
	$yesterday = ( $today + 6 ) % 7;
	$time      = $now->format( 'H:i' );

	$day = ohb_clean_day( $hours[ $today ] ?? null );
	if ( ! $day['closed'] ) {
		$overnight = $day['closes'] < $day['opens'];
		if ( $time >= $day['opens'] && ( $overnight || $time < $day['closes'] ) ) {
			return true;
		}
	}

	// Yesterday's late shift may still be running.
	$day = ohb_clean_day( $hours[ $yesterday ] ?? null );
	return ! $day['closed'] && $day['closes'] < $day['opens'] && $time < $day['closes'];
}
