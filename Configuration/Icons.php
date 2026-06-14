<?php

declare(strict_types=1);

use TYPO3\CMS\Core\Imaging\IconProvider\SvgIconProvider;

return [
    'tx-hikingroutes-extension' => [
        'provider' => SvgIconProvider::class,
        'source' => 'EXT:hiking_routes/Resources/Public/Icons/Extension.svg',
    ],
    'tx-hikingroutes-route' => [
        'provider' => SvgIconProvider::class,
        'source' => 'EXT:hiking_routes/Resources/Public/Icons/Route.svg',
    ],
    'tx-hikingroutes-waypoint' => [
        'provider' => SvgIconProvider::class,
        'source' => 'EXT:hiking_routes/Resources/Public/Icons/Waypoint.svg',
    ],
    'tx-hikingroutes-plugin-routecards' => [
        'provider' => SvgIconProvider::class,
        'source' => 'EXT:hiking_routes/Resources/Public/Icons/PluginRouteCards.svg',
    ],
];
