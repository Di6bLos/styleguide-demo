<?php

class Walker_Nav_Primary extends Walker_Nav_Menu {

	function start_lvl( &$output, $depth = 1, $args = null ) {
		$indent = str_repeat("\t", $depth);
		$output .= $indent . '<button class="sub-menu-btn"></button><ul class="sub-menu">';
	}

}
