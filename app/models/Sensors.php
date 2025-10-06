<?php

/*
 * NAMESPACE
 */
namespace App\Models;

/*
 * USE
 */
use App\Controllers\PodioController;

/**
 *
 */
class Sensors
{
	/**
	 * @return mixed
	 * @throws \Dibi\Exception
	 */
	public static function get_total_sensors_database()
	{
		// Init variables
		$_database_connection 	= database_connection();
		$_array_return 			= array();

		// Query to get all sensors from Database
		$_query = "SELECT sensor_config.sensor_id AS sensor_id, count(sensor_parameter.active), archived
					FROM vigiedb.sensor_config
					LEFT JOIN vigiedb.sensor_parameter ON sensor_config.sensor_id=sensor_parameter.sensor_id
					INNER JOIN backbone.locations ON sensor_config.location_id=locations.id
					INNER JOIN backbone.organizations ON organizations.id=locations.org_id
					WHERE  organizations.active = 't' 
					AND locations.active='t' AND organizations.id <= 2215
					GROUP BY sensor_config.sensor_id
					ORDER BY sensor_config.sensor_id ASC";

		// Execute query
		$_result = $_database_connection->query($_query)->fetchAll();

		if(!empty($_result))
		{
			// Local varaibles
			$_combo1 			= 0;
			$_combo2 			= 0;
			$_combo3 			= 0;
			$_combo9 			= 0;
			$_combo_archived 	= 0;

			foreach($_result AS $_key_result=>$_value_result)
			{
				if(!empty($_value_result["archived"]))
				{
					$_combo_archived++;

					continue;
				}
				if($_value_result["count"] == 1)
				{
					$_combo1++;

					continue;
				}
				if($_value_result["count"] == 2)
				{
					$_combo2++;

					continue;
				}
				if($_value_result["count"] == 3)
				{
					$_combo3++;

					continue;
				}
				if($_value_result["count"] > 3)
				{
					$_combo9++;

					continue;
				}
			}
			$_array_return["total"] 	= $_combo1+$_combo2+$_combo3+$_combo9;
			$_array_return["combo1"] 	= $_combo1;
			$_array_return["combo2"] 	= $_combo2;
			$_array_return["combo3"] 	= $_combo3;
			$_array_return["combo9"] 	= $_combo9;
			$_array_return["archived"] 	= $_combo_archived;
		}

		// Return count total sensors from database
		return $_array_return;
	}


	/**
	 * @return int|mixed|string
	 */
	public static function get_total_sensors_podio()
	{
		// Init variables
		$_organizations_items = PodioController::get_items_count();

		// Return count total sensors from Podio
		return !empty($_organizations_items) ? $_organizations_items : 'NA';
	}
}