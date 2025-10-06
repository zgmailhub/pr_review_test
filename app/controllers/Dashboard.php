<?php

/**
 * NAMESPACE
 */
namespace App\Controllers;

/**
 * USE
 */
use Flight;
use App\Models\Sensors;


/**
 *
 */
class Dashboard
{
	/**
	 * @return void
	 * @throws \Exception
	 */
	public function read()
	{
		// Init variables
		$_number_sensors_database 	= Sensors::get_total_sensors_database();
		$_number_sensors_podio		= Sensors::get_total_sensors_podio();

		// Get arguments to sent to page
		$_arguments	= [
						'section' 							=> 'Dashboard',
						'number_sensors_database'			=> $_number_sensors_database["total"] ?? 'NA',
						'number_sensors_combo1_database'	=> $_number_sensors_database["combo1"] ?? 'NA',
						'number_sensors_combo2_database'	=> $_number_sensors_database["combo2"] ?? 'NA',
						'number_sensors_combo3_database'	=> $_number_sensors_database["combo3"] ?? 'NA',
						'number_sensors_combo9_database'	=> $_number_sensors_database["combo9"] ?? 'NA',
						'number_sensors_archived_database'	=> $_number_sensors_database["archived"] ?? 'NA',
						'number_sensors_podio'				=> $_number_sensors_podio["total"] ?? 'NA',
						'number_sensors_combo1_podio'		=> $_number_sensors_podio["combo1"] ?? 'NA',
						'number_sensors_combo2_podio'		=> $_number_sensors_podio["combo2"] ?? 'NA',
						'number_sensors_combo3_podio'		=> $_number_sensors_podio["combo3"] ?? 'NA',
						'number_sensors_combo9_podio'		=> $_number_sensors_podio["combo9"] ?? 'NA',
						'number_sensors_archived_podio'		=> $_number_sensors_podio["archived"] ?? 'NA',
					];

		//
		Flight::view()->render('dashboard/index.latte', $_arguments);
	}
}