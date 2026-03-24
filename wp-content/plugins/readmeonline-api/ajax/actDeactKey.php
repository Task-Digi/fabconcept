<?php
if($_SERVER['REQUEST_METHOD'] === 'POST'):
			
	require_once '../../../../wp-load.php';
	include '../inc/autoload.php';
	
	$Api = new Api;
	
	$requiredFields = array_fill_keys(
		array(
			'key',
			'status',
			'auto'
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
	
	//header('Content-type: application/json');
	$res['error'] = true;
	
	if(
		is_user_logged_in() &&
		current_user_can('administrator')
	):
		
		$status = empty($status) ? "inactive":"active";
		
		$valid = $Api->validData(
			array(
				'key' => $key,
				'auto' => $auto
			)
		);
		
		if($valid == true):
			
			$res[] = $_POST;
			$res['st'] = $status;
			
			$update = $Api->updateStatus(
				array(
					'key' => $key,
					'status' => $status,
					'auto' => $auto
				)
			);
			
			$res[] = $update;
			
			$res['error'] = false;
		else:
			$res['message'] = 'invalid try';
		endif;
		
	endif;
	
	echo json_encode($res);
endif;
?>