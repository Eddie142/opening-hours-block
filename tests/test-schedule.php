<?php
/**
 * Tests for the schedule logic. Run with: php tests/test-schedule.php
 *
 * @package OpeningHoursBlock
 */

require_once dirname( __DIR__ ) . '/includes/schedule.php';

$shut  = array( 'closed' => true, 'opens' => '09:00', 'closes' => '17:00' );
$nine  = array( 'closed' => false, 'opens' => '09:00', 'closes' => '17:00' );
$late  = array( 'closed' => false, 'opens' => '18:00', 'closes' => '02:00' );
$week  = array( $nine, $nine, $nine, $nine, $late, $shut, $shut ); // Friday runs past midnight.
$sun   = array( $shut, $shut, $shut, $shut, $shut, $shut, $late );
$bad   = array_fill( 0, 7, array( 'closed' => false, 'opens' => '<b>', 'closes' => '99:99' ) );

// 21 December 2026 is a Monday.
$cases = array(
	array( 'before opening', $week, '2026-12-21 08:59', false ),
	array( 'exactly at opening', $week, '2026-12-21 09:00', true ),
	array( 'last open minute', $week, '2026-12-21 16:59', true ),
	array( 'exactly at closing', $week, '2026-12-21 17:00', false ),
	array( 'Friday before late shift', $week, '2026-12-25 12:00', false ),
	array( 'Friday late shift', $week, '2026-12-25 23:30', true ),
	array( 'Saturday 1am, still Friday shift', $week, '2026-12-26 01:59', true ),
	array( 'Saturday 2am, shift over', $week, '2026-12-26 02:00', false ),
	array( 'closed day', $week, '2026-12-27 12:00', false ),
	array( 'Sunday shift into Monday', $sun, '2026-12-28 01:00', true ),
	array( 'invalid times count as closed', $bad, '2026-12-21 12:00', false ),
	array( 'missing days count as closed', array(), '2026-12-21 12:00', false ),
);

$failed = 0;
foreach ( $cases as list( $name, $hours, $when, $expected ) ) {
	$ok      = ohb_is_open( $hours, new DateTimeImmutable( $when ) ) === $expected;
	$failed += $ok ? 0 : 1;
	echo ( $ok ? 'PASS ' : 'FAIL ' ) . $name . "\n";
}
echo count( $cases ) - $failed . ' of ' . count( $cases ) . " passed\n";
if ( 'cli' === PHP_SAPI && ! defined( 'ABSPATH' ) ) {
	exit( $failed ? 1 : 0 );
}
