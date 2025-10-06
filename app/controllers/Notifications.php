<?php

namespace App\Controllers;



/**
 * Class _Listener
 */
class _Listener
{
	/**
	 * @var pusher
	 */
	protected $pusher;
	/**
	 * @var $options
	 */
	protected $options;
	/**
	 * @var $options
	 */
	protected $app_keys;
	/**
	 * @var $settings
	 */
	protected $settings;
	/**
	 * @var $pdo
	 */
	protected $connector;

	/**
	 * @param $_database
	 */
	function __construct($_database = null)
	{
		// Getting ettings
		//$this->settings = parse_ini_file(dirname(__DIR__) . "/Settings/Notifications/settings.ini");

		// Verify if request Pusher or Database
		if($_database)
		{
			//$this->_instance_database($this->settings["postgresql"]);
			$this->instance_database($this->settings["postgresql"]);
		}
	}

	/**
	 * @param $settings
	 */
	private function instance_database()
	{
		if ($this->connector == null)
		{
			//$this->connector = pg_connect("host=".$settings['host']." port=".$settings['port']." dbname=".$settings['dbname']." user=".$settings['user']." password=".$settings['passwd']) or die ("NO CONNECTION TO SERVER POSTGRESQL!!");
			$this->connector = pg_connect("host=vigie3development.cbjwno2hpxa5.eu-central-1.rds.amazonaws.com port=5432 dbname=vigiesystem user=vsuser password=vs#16PTaws") or die ("NO CONNECTION TO SERVER POSTGRESQL!!");
		}
	}

	/**
	 * @param $_channel
	 * @return string
	 */
	public function listener_channel($_channel)
	{
		$_query     = "LISTEN $_channel ";
		echo "$_query\n";
		$_result    = pg_query($this->connector, $_query);

		return (!empty($_result)) ? $this->connector : "error - fail listening trigger!!";
	}

	/**
	 * @param $_db_connector
	 * @return array|false
	 */
	public function get_notify($_db_connector)
	{
		return pg_get_notify($_db_connector);
	}

	/**
	 * @param $_app_name
	 * @param $_app_path
	 * @return array|false|null
	 */
	public function register_in_fenix($_app_name, $_app_path)
	{

		$_query     = "INSERT INTO fenixdb.wd_apps_checker (app_name, app_path, max_time_to_restart, hostname) VALUES ('$_app_name', '$_app_path', 120, '".gethostname()."') RETURNING id";
		$_result_pg = pg_query($this->connector, $_query);
		$_result    = pg_fetch_assoc($_result_pg);

		// return the result
		return ((!empty($_result) || $_result != 490) ? $_result : null);
	}

	/**
	 * @param $_app_name
	 * @return array|false|null
	 */
	public function check_if_in_fenix($_app_name)
	{
		$_query     = "SELECT * FROM fenixdb.wd_apps_checker WHERE app_name = '$_app_name'";
		$_result_pg = pg_query($this->connector, $_query);
		$_result    = pg_fetch_assoc($_result_pg);

		// return the result
		return ((!empty($_result) || $_result != 490) ? $_result : null);
	}

	/**
	 * @param $_app_name
	 * @return array|false|null
	 */
	public function heartbeat($_app_name)
	{
		$_query     = "UPDATE fenixdb.wd_apps_checker SET last_heartbeat = now() where app_name = '$_app_name' RETURNING id";
		$_result_pg = pg_query($this->connector, $_query);
		$_result    = pg_fetch_assoc($_result_pg);

		// return the result
		return ((!empty($_result) || $_result != 490) ? $_result : null);
	}
}

/**
 *
 */
class Notifications
{
	/**
	 * @var
	 */
	private static $instance_listener;


	public function test()
	{

	}

	/**
	 * @param $_database
	 * @return _Listener
	 */
	public static function Listener ($_database = null)
	{
		if (self::$instance_listener === NULL)
		{
			self::$instance_listener = new _Listener($_database);
		}
		return self::$instance_listener;
	}
}