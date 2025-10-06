<?php
/**
 * Assets Helper functions for Podio Sync Updater
 */

/**
 * Generate asset URL
 */
if (!function_exists('asset'))
{
	/**
	 * @param $path
	 *
	 * @return string
	 */
	function asset($_path)
	{
		// Return path
		return '/' . ltrim($_path, '/');  // Retorna caminho correto
	}
}
