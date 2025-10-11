<?php
/**
 * App Facade
 *
 * Provides static access to the Application container.
 *
 * @package Figarts_Skeleton
 */

namespace Figarts\Skeleton\Facades;

/**
 * Application Facade
 */
class App extends Facade {

	/**
	 * Get the registered name of the component
	 */
	protected static function get_facade_accessor() {
		return 'app';
	}
}
