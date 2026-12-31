<?php
// Hide PHP errors from the user and write them in logs/app.log
error_reporting(E_ALL);
ini_set('display_errors', '0');
ini_set('log_errors', '1');
ini_set('error_log', __DIR__ . '/../logs/app.log');

// PHP calls this function when an error stops the page
function showErrorPage($exception)
{
    error_log($exception->getMessage() . ' in ' . $exception->getFile() . ' line ' . $exception->getLine());
    http_response_code(500);

    $title = 'Error';
    $page = '';
    require __DIR__ . '/header.php';
    require __DIR__ . '/error-page.php';
    require __DIR__ . '/footer.php';
}

set_exception_handler('showErrorPage');