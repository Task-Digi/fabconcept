<?php
class unstall {
	public function __construct() {
		global $wpdb;
		$wpdb->query("DROP TABLE IF EXISTS ".$wpdb->prefix."rmoapi");
	}
}

new unstall;

?>