<?php
/**
 * Block: Google Map
 */

// Create class attribute allowing for custom className.
$className = 'google-map';
if ( ! empty( $block['className'] ) ) {
    $className .= ' ' . $block['className'];
}

$marker_data = array();

if ( have_rows( 'google_map_markers' ) ):
	while ( have_rows( 'google_map_markers' ) ) : the_row();
		$google_map_marker_latitude = get_sub_field( 'google_map_marker_latitude' );
		$google_map_marker_longitude = get_sub_field( 'google_map_marker_longitude' );
		$google_map_marker_lat_coordinate = floatval($google_map_marker_latitude['google_map_marker_lat_coordinate']);
		$google_map_marker_lat_direction = $google_map_marker_latitude['google_map_marker_lat_direction'];
		$google_map_marker_long_coordinate = floatval($google_map_marker_longitude['google_map_marker_long_coordinate']);
		$google_map_marker_long_direction = $google_map_marker_longitude['google_map_marker_long_direction'];
		$google_map_marker_title = get_sub_field( 'google_map_marker_title' );
		$google_map_marker_description = get_sub_field( 'google_map_marker_description' );

		if ( $google_map_marker_lat_direction === false ) {
			$google_map_marker_lat_coordinate = -$google_map_marker_lat_coordinate;
		}
		if ( $google_map_marker_long_direction === true ) {
			$google_map_marker_long_coordinate = -$google_map_marker_long_coordinate;
		}
		$marker_data[] = array(
			'lat' => $google_map_marker_lat_coordinate,
			'lng' => $google_map_marker_long_coordinate,
			'title' => $google_map_marker_title,
			'description' => $google_map_marker_description,
		);
	endwhile;
endif;
?>
	
	<div class="<?php echo esc_attr( $className ); ?>">

		<h2>Google Map</h2>
		<div id="googleMap"></div>
		<?php echo var_dump($marker_data) ?>
		</div>
	
	</div> <!-- end className -->

<?php
