<?php
/**
 * JS minifier that does not read local files.
 *
 * @package Breeze
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Minify JavaScript text only. A script string is never opened as a file.
 */
class Breeze_Safe_JS_Minifier extends MatthiasMullie\Minify\JS {

	/**
	 * Keep the JavaScript string as text. The parent reads it when it is a file path.
	 *
	 * @param string $data JavaScript text.
	 * @return string
	 */
	protected function load( $data ) {
		return $data;
	}
}
