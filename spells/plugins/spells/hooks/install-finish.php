<?php
defined('MYAAC') or die('Direct access not allowed!');

if(
	!$db->hasTable(TABLE_PREFIX . 'spells')
) {
	// import schema
	try {
		$db->query(file_get_contents(PLUGINS . 'spells/schema.sql'));
		success('Importing spells database schema.');
	}
	catch(PDOException $error_) {
		error($error_);
		return;
	}
}
