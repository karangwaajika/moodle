<?php
$functions = [
    'local_singlepage_get_page' => [
        'classname'   => 'local_singlepage_external',
        'methodname'  => 'get_page',
        'classpath'   => 'local/singlepage/externallib.php',
        'description' => 'Fetch a single Page activity by instance ID.',
        'type'        => 'read',
        'capabilities'=> 'mod/page:view'
    ],
];

$services = [
    'Single Page Service' => [
        'functions' => ['local_singlepage_get_page'],
        'restrictedusers' => 0,
        'enabled' => 1,
    ]
];
