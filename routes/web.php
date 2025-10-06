<?php
// -------------------------------------------------- //
// CONTROLLERS
// -------------------------------------------------- //



// -------------------------------------------------- //
// ROUTES
// -------------------------------------------------- //

// Login Routes
route('GET', '/', 'Users', 'login');
route('GET', '/logout', 'Users', 'logout');

// Pages Product Routes
// Dashboard
route('GET', '/dashboard', 'Dashboard', 'read');

// Historic
route('GET', '/historic', 'Users', 'historic');

// Report
route('GET', '/report', 'Users', 'report');

// Configurations
route('GET', '/configurations', 'ConfigurationsController', 'read');
route('POST', '/configurations', 'ConfigurationsController', 'update');

// System Status
route('GET', '/system_status', 'Users', 'system_status');



