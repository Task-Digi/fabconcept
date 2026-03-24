<?php
/*
	*Plugin Name:Readmeonline API
	*Plugin URL:digifront
	*Author: DigiFront
	*Version: 2.0
	*License:digifront
	*Description: 
	*/

if (!defined('ABSPATH')) {
	exit; // Exit if accessed directly.
}

define('RMOPATH',plugin_dir_path(__FILE__));
define('RMODIR',str_replace(ABSPATH,"",plugins_url().'/readmeonline-api'));

require_once RMOPATH.'inc/autoload.php';

add_action(
	'init',
	function() {		
		isset($_SESSION) ? :session_start();
		$readmeonline = new Readmeonline_API();		
				
	},0
);

register_deactivation_hook(
	__FILE__,
	function() {
	//	$Deactivate = new Deactivate;
	//	$Deactivate->delete_option();
	}
);

register_activation_hook(
	__FILE__,
	function() {
		$Activate = new Activate;
		$Activate->createTable();					
	}
);

?>