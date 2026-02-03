<?php

// This is the database connection configuration.
return array(
	'connectionString' => 'mysql:host='.getenv('DB_HOST').';dbname='.getenv('MYSQL_DATABASE'),
	'emulatePrepare' => true,
	'username' => getenv('MYSQL_USER'),
	'password' => getenv('MYSQL_PASSWORD'),
	'charset' => 'utf8',
);
