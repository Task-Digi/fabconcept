<?php
class Activate {
		
	public function __construct() {		
	}
	
	public function createTable() {
		
		global $wpdb;
		
		$sql = "
			CREATE TABLE IF NOT EXISTS ".$wpdb->prefix."rmoapi (
				rmoapi_auto int(11) NOT NULL AUTO_INCREMENT,
				rmoapi_key varchar(80) DEFAULT NULL,
				rmoapi_user int(11) DEFAULT NULL,
				rmoapi_permission text CHARACTER SET utf8,
				rmoapi_created timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
				rmoapi_status varchar(16) CHARACTER SET utf8 DEFAULT 'active',
				PRIMARY KEY (rmoapi_auto),
				UNIQUE KEY rmoapi_key (rmoapi_key)
			) ENGINE=InnoDB DEFAULT CHARSET=utf8;
			COMMIT;
		";
		
		require_once(
			ABSPATH.'wp-admin/includes/upgrade.php'
		);
		
		$addess = dbDelta($sql);
		
	}
	
	public function add_option() {		
		global $wpdb;		
		
	}
}
?>