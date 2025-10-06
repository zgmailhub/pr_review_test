<?php
/**
 *  NAMESPACE
 */
namespace App\Controllers;

/**
 *  USE
 */
use Flight;
use App\Models\Configurations;

/**
 *
 */
class ConfigurationsController
{

	/**
	 * @var
	 */
	private $validation_fields;

	/**
	 *
	 */
	function __construct()
	{
		$this->validation_fields = array("podio_client_id","podio_client_secret","podio_app_id","podio_app_token","database_host","database_user","database_password","database_port","database_name_vigie","database_name_podio");
	}

	/**
	 * @return void
	 * @throws \Exception
	 */
	public function read($_message = null)
	{
		// Init variables
		$_configurations = Configurations::read();

		// Set the arguments to sent to view
		$_arguments = [
			'section' 				=> 'Configurations',
			'database_host' 		=> $_configurations['database']['host'],
			'database_name_vigie'	=> $_configurations['database']['name_vigie'],
			'database_name_podio'	=> $_configurations['database']['name_podio'],
			'database_user'			=> $_configurations['database']['user'],
			'database_port'			=> $_configurations['database']['port'],
			'database_password'		=> $_configurations['database']['password'],
			'podio_client_id' 		=> $_configurations['podio']['client_id'],
			'podio_client_secret'	=> $_configurations['podio']['client_secret'],
			'podio_app_id'			=> $_configurations['podio']['app_id'],
			'podio_app_token'		=> $_configurations['podio']['app_token'],
			'update_message'		=> $_message
		];

		// Show view with Flight
		Flight::view()->render('configurations/index.latte', $_arguments);

		// Force this to not repeat, when call this method on others methods
		exit;
	}


	/**
	 * @return void
	 * @throws \Exception
	 */
	public function update()
	{
		// Init variables
		$_data_post = $_POST;

		// Validate Post Data
		foreach($_data_post AS $_key_post=>$_value_post)
		{
			// Verify if key exists on server side
			if (!in_array($_key_post, $this->validation_fields,true) || empty($_value_post))
			{
				// Show view with Flight
				$this->read("Error Update configurations!");
			}
		}

		// Update Data
		$_return_save = Configurations::update($_data_post);

		// Show view with Flight
		$this->read($_return_save ? "Update configurations with Success!!" : "Error Update configurations!!");
	}
}