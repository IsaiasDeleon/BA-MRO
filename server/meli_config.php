<?php

require_once __DIR__ . '/config/Environment.php';

define('MELI_CLIENT_ID', env('MELI_CLIENT_ID', '') ?? '');
define('MELI_CLIENT_SECRET', env('MELI_CLIENT_SECRET', '') ?? '');
