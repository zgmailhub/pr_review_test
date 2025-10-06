<?php
// -------------------------------------------------- //
// INIT AUTOLOAD
// -------------------------------------------------- //
require_once(__DIR__ . "/../vendor/autoload.php");


// -------------------------------------------------- //
// IMPORT/USES
// -------------------------------------------------- //
use Latte\Engine;


// -------------------------------------------------- //
// INIT LATTE/VIEWS | CACHE | ASSETS | LOGGER
// -------------------------------------------------- //
$_cache = __DIR__ . '/../storage/cache/';
$_views = __DIR__ . '/../app/views';

// Verify if folder cache exists, if not lets create
if (!is_dir($_cache))
{
	mkdir($_cache, 0755, true);
}

// Views | Cache | Assets
Flight::register('view', Engine::class, [], function ($_instance_latte) use ($_cache, $_views)
{
	// Set cache
	$_instance_latte->setTempDirectory($_cache);

	// Set Views
	$_instance_latte->setLoader(new \Latte\Loaders\FileLoader($_views));

	// Register the helper asset in Latte for the assets
	$_instance_latte->addFunction('asset', 'asset');
});



// -------------------------------------------------- //
// ADD ROUTES
// -------------------------------------------------- //
require_once(__DIR__ . "/../routes/web.php");


// -------------------------------------------------- //
// START FRAMEWORK FLIGHT
// -------------------------------------------------- //
Flight::start();