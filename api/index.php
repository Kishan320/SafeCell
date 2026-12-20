<?php

// Prevent Symfony/Laravel from treating "/api" (this script's directory on Vercel)
// as the base URL and stripping it from incoming "/api/v1/*" requests.
$_SERVER['SCRIPT_NAME'] = '/index.php';
$_SERVER['SCRIPT_FILENAME'] = __DIR__.'/../public/index.php';
$_SERVER['PHP_SELF'] = '/index.php';

// Forward Vercel serverless requests to Laravel's front controller
require __DIR__.'/../public/index.php';
