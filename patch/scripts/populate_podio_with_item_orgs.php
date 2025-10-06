<?php
include_once(dirname( __DIR__, 2)."/vendor/autoload.php");

// Database
$dbhost                 = 'vigie3development.cbjwno2hpxa5.eu-central-1.rds.amazonaws.com';
$dbport                 = '5432';
$dbuser                 = 'vsuser';
$dbpasswd               = 'vs#16PTaws';
$dbname                 = 'vigiesystem';
$conn_string            = "host=$dbhost port=$dbport dbname=$dbname user=$dbuser password=$dbpasswd";
$dbconn                 = pg_connect($conn_string) or die ("Não foi possível ligar ao servidor Postgres");

// Query to get all organizatins
$_query 		= "SELECT * FROM backbone.organizations WHERE active='t' ORDER BY id ASC";
$_result		= pg_query($dbconn, $_query);
$_organizations	= pg_fetch_all($_result);


// 1. Authetication to Podio
Podio::setup("podio-connector-31bcji", "TCpn4OBqH3ocQgK2xWorhWjaYU4gg1BNBsjAdqHoRmdB17G8pyhmSGeXvWmqV0PB");

// 2. Authetication to Podio_App
Podio::authenticate_with_app("30159184", "64c8191b01f28aee1ae8f10c24992fb6");


// Loop
foreach($_organizations AS $_key_org=>$_value_org)
{
	// Init variables Loop
	$_org_id 						= $_value_org["id"];
	$_org_name 						= $_value_org["name"];
	$_arguments_create_item_podio 	= [];


	if($_org_id > "2215" || $_org_id > 2215)
	{
		// Get sesors of org
		$_sensors_count = get_sensors_organization($_org_id);

		// Update Podio
		$_archived = $_sensors_count['archived'];
		$_arguments_create_item_podio = array("fields" =>array (

			"titulo" 					=> $_org_name,
			"country" 					=> "Portugal",
			"id-organizationlocation" 	=> $_org_id,
			"number-of-sensors-combo1-2" => $_sensors_count["combo1"],
			"number-of-sensors-combo2-2" => $_sensors_count["combo2"],
			"number-of-sensors-combo3-2" => $_sensors_count["combo3"],
			"number-of-sensors-combo9-2" => $_sensors_count["combo9"],
			"number-of-archived"		 => "$_archived"
		));

		// 3. Create the Item
		$_return_podio_create_item = PodioItem::create( "30159184",$_arguments_create_item_podio );

		var_dump($_return_podio_create_item);


		echo "\nORGID($_org_id) AND ORGNAME($_org_name)\n";

		print_r($_sensors_count);

		echo "\n\n";
	}



	//exit();
}

/**
 * @param $_org_id
 *
 * @return array
 */
function get_sensors_organization($_org_id)
{
	// Init variables
	GLOBAL $dbconn;
	$_combo_1 		= 0;
	$_combo_2 		= 0;
	$_combo_3 		= 0;
	$_combo_9 		= 0;
	$_archived 		= 0;
	$_array_return	= [];

	$_query = "SELECT sensor_config.sensor_id AS sensor_id, count(sensor_parameter.active), archived
					FROM vigiedb.sensor_config
					LEFT JOIN vigiedb.sensor_parameter ON sensor_config.sensor_id=sensor_parameter.sensor_id
					INNER JOIN backbone.locations ON sensor_config.location_id=locations.id
					INNER JOIN backbone.organizations ON organizations.id=locations.org_id
					WHERE sensor_config.archived = 'f'
					AND organizations.active = 't' AND locations.active='t'
					AND organizations.id = $_org_id
					GROUP BY sensor_config.sensor_id
					ORDER BY sensor_config.sensor_id ASC;";

	$_result	= pg_query($dbconn, $_query);
	$_sensors	= pg_fetch_all($_result);

	foreach($_sensors AS $_key_sensor=>$_value_sensor)
	{
		// Init lopp variables
		$_count 	= $_value_sensor["count"];
		$_achived 	= $_value_sensor["archived"];

		if($_achived != 'f')
		{
			$_archived 	= $_archived+$_count;

		}

		if($_count == 1)
		{
			$_combo_1 	= $_combo_1+$_count;
		}
		elseif ($_count == 2)
		{
			$_combo_2 	= $_combo_2+$_count;
		}
		elseif ($_count == 3)
		{
			$_combo_3 	= $_combo_3+$_count;
		}
		elseif ($_count > 3)
		{
			$_combo_9 	= $_combo_9+$_count;
		}

	}

	$_array_return["combo1"] 	= $_combo_1;
	$_array_return["combo2"] 	= $_combo_2;
	$_array_return["combo3"] 	= $_combo_3;
	$_array_return["combo9"] 	= $_combo_9;
	$_array_return["archived"] 	= $_archived;

	return $_array_return;

}