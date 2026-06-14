<?php

$EM_CONF[$_EXTKEY] = [
    'title' => 'Hiking Routes',
    'description' => 'Route cards for hiking articles with OpenStreetMap/Leaflet maps, route geometry and waypoints.',
    'category' => 'plugin',
    'author' => 'd3-werk',
    'author_email' => 'info@d3-werk.de',
    'state' => 'stable',
    'version' => '1.1.0',
    'constraints' => [
        'depends' => [
            'php' => '8.2.0-8.5.99',
            'typo3' => '13.4.0-13.4.99',
            'backend' => '13.4.0-13.4.99',
            'extbase' => '13.4.0-13.4.99',
            'fluid' => '13.4.0-13.4.99',
            'frontend' => '13.4.0-13.4.99',
        ],
        'conflicts' => [],
        'suggests' => [
            'news' => '13.4.0-14.99.99',
            'bootstrap_package' => '15.0.0-16.99.99',
        ],
    ],
];
