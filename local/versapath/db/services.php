<?php
$functions = [
    'local_versapath_create_page' => [
        'classname'   => 'local_versapath_external',
        'methodname'  => 'create_page',
        'classpath'   => 'local/versapath/externallib.php',
        'description' => 'Create a Page activity in a course (Capsule).',
        'type'        => 'write',
        'capabilities'=> 'moodle/course:manageactivities'
    ],
];

$services = [
    'VersaPath Service' => [
        'functions' => ['local_versapath_create_page'],
        'restrictedusers' => 0,
        'enabled' => 1,
        'shortname' => 'versapath_service'
    ]
];
