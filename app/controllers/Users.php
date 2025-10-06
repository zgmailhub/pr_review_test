<?php

namespace App\Controllers;

use Flight;

class Users
{
	/**
	 * @return void
	 * @throws \Exception
	 */
	public function login()
	{
		$_arguments = [
			'title' => 'Podio Sync Login',
		];

		Flight::view()->render('login/index.latte', $_arguments);
	}

	public function logout()
	{
		$_arguments = [
			'title' => 'Podio Sync Login',
		];

		Flight::view()->render('login/index.latte', $_arguments);
	}







	/**
	 * @return void
	 * @throws \Exception
	 */
	public function historic()
	{
		$_arguments = [
			'section' => 'Historic'
		];

		Flight::view()->render('historic/index.latte', $_arguments);
	}


	/**
	 * @return void
	 * @throws \Exception
	 */
	public function report()
	{
		$_arguments = [
			'section' => 'Report'
		];

		Flight::view()->render('report/index.latte', $_arguments);
	}
	

	/**
	 * @return void
	 * @throws \Exception
	 */
	public function system_status()
	{
		$_arguments = [
			'section' => 'System Status'
		];

		Flight::view()->render('system_status/index.latte', $_arguments);
	}


}