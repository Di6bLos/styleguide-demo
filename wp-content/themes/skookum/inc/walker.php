<?php

class Walker_Nav_Primary extends Walker_Nav_Menu {

	function start_lvl( &$output, $depth = 1, $args = null ) {
		$indent = str_repeat("\t", $depth);
		$output .= $indent . '<span class="sub-menu-icon"></span><ul class="sub-menu">';
	}

}
