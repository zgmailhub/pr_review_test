<?php
/**
 * Routes Helper functions for Podio Sync Updater
 */


/**
 * Get controller instance
 * Easy create all controllers for routes
 */
if (!function_exists('controller'))
{
	/**
	 * @param $_controller_name
	 *
	 * @return mixed
	 * @throws Exception
	 */
	function controller($_controller_name)
	{
		// Verify if already have namespace
		if (strpos($_controller_name, '\\') === false)
		{
			// Add namespace
			$_class_name = '\\App\\Controllers\\' . $_controller_name;
		}
		else
		{
			$className = $_controller_name;
		}

		// Verify if Class exist
		if (!class_exists($_class_name))
		{
			throw new \Exception("Controller {$_class_name} not found");
		}

		// Create only one Instance (Pattern: singleton) foreach controller
		static $_instances = [];

		if (!isset($_instances[$_class_name]))
		{
			$_instances[$_class_name] = new $_class_name();
		}

		return $_instances[$_class_name];
	}
}


/**
 * Register a route with controller
 *
 * This heps on route file, to implement easily new routes
 *
 */
if (!function_exists('route'))
{
	/**
	 * @param $_method
	 * @param $_path
	 * @param $_controller_name
	 * @param $_action
	 *
	 * @return void
	 * @throws Exception
	 */
	function route($_method, $_path, $_controller_name, $_action)
	{
		// Call Function controller at this Helper
		$_controller = controller($_controller_name);

		// Create routes with Flight
		Flight::route("{$_method} {$_path}", [$_controller, $_action]);
	}
}

