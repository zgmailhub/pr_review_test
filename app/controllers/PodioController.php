<?php

namespace App\Controllers;

//include_once(dirname(__DIR__,2)."/vendor/autoload.php");

use Podio;
use PodioError;
use PodioItem;

class PodioController
{


	/**
	* @param $_client_id
	* @param $_client_secret
	* @return bool|string
	*/
	private static function setup($_client_id, $_client_secret)
	{
		try
		{
			Podio::setup($_client_id, $_client_secret);
			return true;
		}
		catch(PodioError $e)
		{
			// Logger
			// Something went wrong. Examine $e->body['error_description'] for a description of the error.
			echo "ERROR: ".$e->body['error_description'];
			return false;
		}
	}


	/**
	 * @param $_app_id
	 * @param $_app_token
	 * @return bool|string
	 */
	private static function authenticate_with_app($_app_id, $_app_token)
	{
		try
		{
			Podio::authenticate_with_app($_app_id, $_app_token);
			return true;
		}
		catch (PodioError $e)
		{
			// Something went wrong. Examine $e->body['error_description'] for a description of the error.
			echo "ERROR: ".$e->body['error_description'];

			return false;
		}
	}


	/**
	 * @return array
	 */
	public static function get_items_count()
	{
		// Init variables
		$_organizations_sensors_array 	= [];
		$_organizations_items 			= self::get_items();
		$_podio_sensor_combo_1			= 0;
		$_podio_sensor_combo_2 			= 0;
		$_podio_sensor_combo_3 			= 0;
		$_podio_sensor_combo_9 			= 0;
		$_podio_sensor_archived 		= 0;
		$_podio_sensor_total_sensors 	= 0;

		if(!empty($_organizations_items))
		{
			foreach ($_organizations_items as $_item_key => $_item_value)
			{
				$_podio_sensor_total_sensors 	= (!empty($_item_value->fields['total-number-of-sensors-3']->values))	? $_item_value->fields['total-number-of-sensors-3']->values+$_podio_sensor_total_sensors	: $_podio_sensor_total_sensors;
				$_podio_sensor_combo_1   		= (!empty($_item_value->fields['number-of-sensors-combo1-2']->values))	? $_item_value->fields['number-of-sensors-combo1-2']->values+ $_podio_sensor_combo_1		: $_podio_sensor_combo_1;
				$_podio_sensor_combo_2  		= (!empty($_item_value->fields['number-of-sensors-combo2-2']->values)) 	? $_item_value->fields['number-of-sensors-combo2-2']->values+$_podio_sensor_combo_2			: $_podio_sensor_combo_2;
				$_podio_sensor_combo_3  		= (!empty($_item_value->fields['number-of-sensors-combo3-2']->values)) 	? $_item_value->fields['number-of-sensors-combo3-2']->values+$_podio_sensor_combo_3			: $_podio_sensor_combo_3;
				$_podio_sensor_combo_9  		= (!empty($_item_value->fields['number-of-sensors-combo9-2']->values)) 	? $_item_value->fields['number-of-sensors-combo9-2']->values+$_podio_sensor_combo_9			: $_podio_sensor_combo_9;
				$_podio_sensor_archived 		= (!empty($_item_value->fields['number-of-archived']->values)) 			? $_item_value->fields['number-of-archived']->values+$_podio_sensor_archived     			: $_podio_sensor_archived;
			}

			$_organizations_sensors_array["total"] 		= $_podio_sensor_total_sensors;
			$_organizations_sensors_array["combo1"] 	= $_podio_sensor_combo_1;
			$_organizations_sensors_array["combo2"] 	= $_podio_sensor_combo_2;
			$_organizations_sensors_array["combo3"] 	= $_podio_sensor_combo_3;
			$_organizations_sensors_array["combo9"] 	= $_podio_sensor_combo_9;
			$_organizations_sensors_array["archived"] 	= $_podio_sensor_archived;
		}

		// Return result the sensors of organizations
		return $_organizations_sensors_array;
	}

	/**
	 * @return mixed
	 */
	public static function get_items()
	{
		$_setup_result = self::setup("podio-connector-31bcji", "TCpn4OBqH3ocQgK2xWorhWjaYU4gg1BNBsjAdqHoRmdB17G8pyhmSGeXvWmqV0PB");

		if (!$_setup_result)
		{
			return false;
		}

		$_auth_result = self::authenticate_with_app("30159184", "64c8191b01f28aee1ae8f10c24992fb6");

		if (!$_auth_result)
		{
			return false;
		}

		try
		{
			$_array_items   = array();

			$_organizations_items = PodioItem::filter("30159184", array('limit' => 500, 'offset' => 0));

			foreach ($_organizations_items as $_item_key => $_item_value)
			{
				array_push($_array_items, $_item_value);
			}

			return $_array_items;
		}
		catch (PodioError $e)
		{
			return false;
		}

	}







	public function update_flow_listener($_sensor_id)
	{

		// 1. Authetication to Podio
		Podio::setup("podio-connector-31bcji", "TCpn4OBqH3ocQgK2xWorhWjaYU4gg1BNBsjAdqHoRmdB17G8pyhmSGeXvWmqV0PB");
		// 2. Authetication to Podio_App
		Podio::authenticate_with_app("30159184", "64c8191b01f28aee1ae8f10c24992fb6");
		// 3. Obter o tiem_id para depois autalizar no Podio, quando obternho o org_id, atraves do sensor_id otdio do listener evento payload
		$_items = PodioItem::filter("30159184", array("id-organizationlocation" => "3448"));
		// 4. Update
		PodioItemField::update($_items[0]->item_id, 270426300, array("44")); // , array('silent'=>true, 'hook'=>true)


		return true;

		echo "1";
		// Autheticate
		$this->setup("podio-connector-31bcji", "TCpn4OBqH3ocQgK2xWorhWjaYU4gg1BNBsjAdqHoRmdB17G8pyhmSGeXvWmqV0PB");
		echo "2";
		$_return_authentication = $this->authenticate_with_app("30159184", "64c8191b01f28aee1ae8f10c24992fb6");
		echo "10";
		return $_return_authentication;

	}

	/**
	 * @param $_app_id
	 * @param $_options
	 * @return bool|integer|string
	 */
	public function get_item_count($_app_id, $_options)
	{
		$_number_of_items = -1;

		try
		{
			$_number_of_items = PodioItem::get_count($_app_id, $_options);

		}
		catch (PodioError $e)
		{
			// Something went wrong. Examine $e->body['error_description'] for a description of the error.
			echo "ERROR: ".$e->body['error_description'];

			return $e->body['error_description'];
		}

		return $_number_of_items;
	}
}