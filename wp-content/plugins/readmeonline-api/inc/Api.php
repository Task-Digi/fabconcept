<?php
class Api {
		
	public function __construct() {
	}
	
	public function allKeys() {
		global $wpdb;
		$wpdb->show_errors();
		
		return $wpdb->get_results('
			SELECT *
			FROM '.$wpdb->prefix.'rmoapi
			WHERE 1
		');		
	}	
	
	public function validData($data = null) {
		global $wpdb;		
		
		$wp = $wpdb->get_results('
			SELECT *
			FROM '.$wpdb->prefix.'rmoapi
			WHERE 1 AND
			rmoapi_key = "'.$data['key'].'" AND
			rmoapi_auto = "'.$data['auto'].'"
			LIMIT 1
		');
		
		if($wpdb->last_error):
			return $wpdb->last_error;
		else:
			return empty($wp) ? false:true;
		endif;
	}
	
	public function updateStatus() {
		global $wpdb;		
		
		$wp = $wpdb->get_results('
			UPDATE '.$wpdb->prefix.'rmoapi
			SET rmoapi_status = "'.$data['status'].'"
			WHERE 1 AND
			rmoapi_key = "'.$data['key'].'" AND
			rmoapi_auto = "'.$data['auto'].'"
		');
		
		if($wpdb->last_error):
			return $wpdb->last_error;
		else:
			return $wp;
		endif;
	}
}
?>