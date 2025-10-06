<?php
/**
 * Looger Helper functions for Podio Sync Updater
 */

/**
 * IMPORTS/USES
 */
use Monolog\Logger;
use Monolog\Handler\StreamHandler;

/**
 *
 */
if (!function_exists('logger'))
{
	/**
	 * @return Logger|null
	 */
	function logger()
	{
		// Init variable
		static $_logger = null;

		// If logger not exists, lets create the Logger
		if ($_logger === null)
		{
			// Instance Logger
			$_logger = new Logger('app');

			// Path for insert logs
			$_logs_path = __DIR__ . '/../../storage/logs/app.log';

			// Verify if directory exists
			$_log_directory = dirname($_logs_path);

			// If not exists, lets create, and add permisisons
			if (!is_dir($_log_directory))
			{
				mkdir($_log_directory, 0755, true);
			}

			// Define at logger the path and Level of logger
			$_logger->pushHandler(new StreamHandler($_logs_path, Logger::DEBUG));
		}

		// Return object logger
		return $_logger;
	}
}