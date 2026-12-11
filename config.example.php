<?php
// Shared hosting: copy to config.php and fill in your database details.
// Railway: set the environment variables listed in README.md.
return [
    'db_host' => getenv('DB_HOST') ?: '127.0.0.1',
    'db_port' => getenv('DB_PORT') ?: '3306',
    'db_name' => getenv('DB_NAME') ?: 'btx_topup',
    'db_user' => getenv('DB_USER') ?: 'root',
    'db_pass' => getenv('DB_PASS') ?: '',
    'app_key' => getenv('APP_KEY') ?: 'CHANGE-TO-A-LONG-RANDOM-SECRET',
];
