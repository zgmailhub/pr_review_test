<?php
/**
 *  NAMESPACE
 */
namespace App\Models;

/**
 *
 */
class Configurations
{
	/**
	 * @param $_key
	 *
	 * @return mixed|void
	 */
	public static function read($_key = null)
	{
		// Try catch, with more accuracy performance
		try
		{
			// Init variables
			$_filename 		= dirname(__DIR__,2) . '/configurations/configurations.json';
			$_json_contents = file_get_contents($_filename);

			// Verify content if exists of json configurations
			if ($_json_contents === false)
			{
				// Logger
				echo "Error reading the JSON file!!!";
			}

			// Json decode
			$_decoded_data = json_decode($_json_contents, true);

			// Verify content of decode data json configurations
			if ($_decoded_data === null)
			{
				// Logger
				echo "Error decoding the JSON data!!!";
			}

			// Return all configurations or only respective key
			return $_key ? $_decoded_data[$_key] : $_decoded_data;

		}
		catch (Exception $e)
		{
			// Logger
			echo "An error occurred: " . $e->getMessage();
		}
	}


	/**
	 * @param $_data
	 *
	 * @return bool
	 */
	public static function update($_data)
	{
		// Init variables
		$_configuration_file 	= dirname(__DIR__,2) . '/configurations/configurations.json';
		$_data_post_to_save		= Configurations::read();

		// Loop to save each value requested
		foreach($_data AS $_key_data=>$_value_data)
		{
			// Get the respective keys
			$_key_configuration 	= explode("_", $_key_data)[0];
			$_key_sub_configuration	= implode("_", array_slice(explode("_", $_key_data), 1));// Get all other strings of explode positions, but not 0 position

			// Update the value for the respective key
			$_data_post_to_save[$_key_configuration][$_key_sub_configuration] = $_value_data;
		}

		// Update the configurations file and return
		return  file_put_contents($_configuration_file, json_encode($_data_post_to_save, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE)) ? true : false;
	}
}