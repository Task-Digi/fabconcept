<?php
if($_SERVER['REQUEST_METHOD'] === 'POST'):
			
	require_once '../../../../wp-load.php';
	include '../inc/autoload.php';
	
	$Api = new Api;
	
	$requiredFields = array_fill_keys(
		array(
			'api',
			'login',
			'poe',
			'por',
			'pge',
			'pgr',
			'users',
			'cuser',
			'cuserHash'
		),null
	);
	
	extract(
		array_intersect_key(
			array_merge(
				$requiredFields,
				$_POST
			),
			$requiredFields
		)
	);
	
	header('Content-type: application/json');
	$res['error'] = true;
	
	$keyUser = get_current_user_id();
	
	if(
		current_user_can('administrator') &&
		$keyUser &&
		$keyUser == $cuser &&
		md5($keyUser.'1254') == $cuserHash
	):
		
		global $wpdb;
		
		$wpdb->show_errors();
		
		$key = 'wp_key_'.hash('sha256',uniqid());
		
		$newKeys = $wpdb->get_results('
			INSERT INTO '.$wpdb->prefix.'rmoapi
			(
				rmoapi_key,
				rmoapi_user,
				rmoapi_permission
			)
			VALUES(
				"'.$key.'",
				'.$keyUser.',
				""
			)
		');
		
		$res['key'] = $key;
		$res['post'] = $_POST;
						
	else:
		echo ' awefawe';
	endif;	
	
	echo json_encode($res);
	
endif;
?>