<?php
/**
 * CSS minifier that does not read local files.
 *
 * @package Breeze
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Minify CSS text only. @import and url() stay in the CSS for the browser.
 */
class Breeze_Safe_CSS_Minifier extends MatthiasMullie\Minify\CSS {

	/**
	 * Skip filesystem imports. The parent treats a CSS string as a file path.
	 */
	public function __construct() {
		parent::__construct();
		$this->setImportExtensions( array() );
		$this->setMaxImportSize( 0 );
	}

	/**
	 * @param string   $source  Unused.
	 * @param string   $content CSS text.
	 * @param string[] $parents Unused.
	 * @return string
	 */
	protected function combineImports( $source, $content, $parents ) {
		unset( $source, $parents );

		return $content;
	}

	/**
	 * @param string $source  Unused.
	 * @param string $content CSS text.
	 * @return string
	 */
	protected function importFiles( $source, $content ) {
		unset( $source );

		return $content;
	}

	/**
	 * Keep the CSS string as text. The parent reads it when it is a file path.
	 *
	 * @param string $data CSS text.
	 * @return string
	 */
	protected function load( $data ) {
		return $data;
	}
}
