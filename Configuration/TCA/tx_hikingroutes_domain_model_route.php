<?php

declare(strict_types=1);

use TYPO3\CMS\Core\Utility\ExtensionManagementUtility;

$languageFile = 'LLL:EXT:hiking_routes/Resources/Private/Language/locallang_db.xlf:';

$linkedNewsConfig = ExtensionManagementUtility::isLoaded('news')
    ? [
        'type' => 'group',
        'allowed' => 'tx_news_domain_model_news',
        'size' => 1,
        'maxitems' => 1,
        'minitems' => 0,
        'suggestOptions' => [
            'default' => [
                'searchWholePhrase' => true,
            ],
        ],
    ]
    : [
        'type' => 'passthrough',
    ];

return [
    'ctrl' => [
        'title' => $languageFile . 'tx_hikingroutes_domain_model_route',
        'label' => 'title',
        'label_alt' => 'distance_km,start_location',
        'label_alt_force' => true,
        'tstamp' => 'tstamp',
        'crdate' => 'crdate',
        'cruser_id' => 'cruser_id',
        'sortby' => 'sorting',
        'versioningWS' => true,
        'languageField' => 'sys_language_uid',
        'transOrigPointerField' => 'l10n_parent',
        'transOrigDiffSourceField' => 'l10n_diffsource',
        'delete' => 'deleted',
        'enablecolumns' => [
            'disabled' => 'hidden',
            'starttime' => 'starttime',
            'endtime' => 'endtime',
        ],
        'searchFields' => 'title,subtitle,teaser,description,start_location,end_location',
        'iconfile' => 'EXT:hiking_routes/Resources/Public/Icons/Route.svg',
    ],
    'types' => [
        '1' => [
            'showitem' => '
                --div--;' . $languageFile . 'tab.general,
                    --palette--;;title,
                    subtitle,
                    slug,
                    teaser,
                    description,
                    images,
                --div--;' . $languageFile . 'tab.route,
                    --palette--;;routeMeta,
                    --palette--;;duration,
                    --palette--;;locations,
                    route_coordinates,
                    waypoints,
                    downloads,
                --div--;' . $languageFile . 'tab.map,
                    --palette--;;mapStart,
                    --palette--;;mapEnd,
                    --palette--;;routeStyle,
                    map_zoom,
                    tile_layer,
                    tile_attribution,
                --div--;' . $languageFile . 'tab.article,
                    linked_news,
                    categories,
                --div--;' . $languageFile . 'tab.access,
                    --palette--;;visibility,
                    --palette--;;access,
                    --palette--;;language',
        ],
    ],
    'palettes' => [
        'title' => [
            'showitem' => 'title,--linebreak--,route_type,difficulty',
        ],
        'routeMeta' => [
            'showitem' => 'distance_km,duration_minutes,--linebreak--,ascent_meters,descent_meters',
        ],
        'duration' => [
            'showitem' => '',
        ],
        'locations' => [
            'showitem' => 'start_location,end_location',
        ],
        'mapStart' => [
            'showitem' => 'start_lat,start_lng',
        ],
        'mapEnd' => [
            'showitem' => 'end_lat,end_lng',
        ],
        'routeStyle' => [
            'label' => $languageFile . 'palette.route_style',
            'showitem' => 'route_color,--linebreak--,start_icon,end_icon',
        ],
        'visibility' => [
            'showitem' => 'hidden',
        ],
        'access' => [
            'showitem' => 'starttime,endtime',
        ],
        'language' => [
            'showitem' => 'sys_language_uid,l10n_parent,l10n_diffsource',
        ],
    ],
    'columns' => [
        'sys_language_uid' => [
            'exclude' => true,
            'label' => 'LLL:EXT:core/Resources/Private/Language/locallang_general.xlf:LGL.language',
            'config' => [
                'type' => 'language',
            ],
        ],
        'l10n_parent' => [
            'displayCond' => 'FIELD:sys_language_uid:>:0',
            'label' => 'LLL:EXT:core/Resources/Private/Language/locallang_general.xlf:LGL.l18n_parent',
            'config' => [
                'type' => 'select',
                'renderType' => 'selectSingle',
                'foreign_table' => 'tx_hikingroutes_domain_model_route',
                'foreign_table_where' => 'AND {#tx_hikingroutes_domain_model_route}.{#pid}=###CURRENT_PID### AND {#tx_hikingroutes_domain_model_route}.{#sys_language_uid} IN (-1,0)',
                'default' => 0,
            ],
        ],
        'l10n_diffsource' => [
            'config' => [
                'type' => 'passthrough',
            ],
        ],
        'hidden' => [
            'exclude' => true,
            'label' => 'LLL:EXT:core/Resources/Private/Language/locallang_general.xlf:LGL.visible',
            'config' => [
                'type' => 'check',
                'renderType' => 'checkboxToggle',
                'items' => [
                    [
                        'label' => '',
                        'invertStateDisplay' => true,
                    ],
                ],
            ],
        ],
        'starttime' => [
            'exclude' => true,
            'label' => 'LLL:EXT:core/Resources/Private/Language/locallang_general.xlf:LGL.starttime',
            'config' => [
                'type' => 'datetime',
                'default' => 0,
            ],
        ],
        'endtime' => [
            'exclude' => true,
            'label' => 'LLL:EXT:core/Resources/Private/Language/locallang_general.xlf:LGL.endtime',
            'config' => [
                'type' => 'datetime',
                'default' => 0,
            ],
        ],
        'title' => [
            'exclude' => false,
            'label' => $languageFile . 'route.title',
            'config' => [
                'type' => 'input',
                'size' => 40,
                'required' => true,
                'eval' => 'trim',
                'max' => 255,
            ],
        ],
        'slug' => [
            'exclude' => true,
            'label' => $languageFile . 'route.slug',
            'config' => [
                'type' => 'slug',
                'size' => 50,
                'generatorOptions' => [
                    'fields' => ['title'],
                    'fieldSeparator' => '-',
                    'replacements' => [
                        '/' => '-',
                    ],
                ],
                'fallbackCharacter' => '-',
                'eval' => 'uniqueInSite',
                'default' => '',
            ],
        ],
        'subtitle' => [
            'exclude' => true,
            'label' => $languageFile . 'route.subtitle',
            'config' => [
                'type' => 'input',
                'size' => 40,
                'eval' => 'trim',
                'max' => 255,
            ],
        ],
        'teaser' => [
            'exclude' => true,
            'label' => $languageFile . 'route.teaser',
            'config' => [
                'type' => 'text',
                'rows' => 4,
                'cols' => 40,
                'enableRichtext' => true,
            ],
        ],
        'description' => [
            'exclude' => true,
            'label' => $languageFile . 'route.description',
            'config' => [
                'type' => 'text',
                'rows' => 10,
                'cols' => 40,
                'enableRichtext' => true,
            ],
        ],
        'route_type' => [
            'exclude' => true,
            'label' => $languageFile . 'route.route_type',
            'config' => [
                'type' => 'select',
                'renderType' => 'selectSingle',
                'items' => [
                    [$languageFile . 'route_type.hiking', 'hiking'],
                    [$languageFile . 'route_type.nordic_walking', 'nordic_walking'],
                    [$languageFile . 'route_type.cycling', 'cycling'],
                    [$languageFile . 'route_type.horse', 'horse'],
                ],
                'default' => 'hiking',
            ],
        ],
        'difficulty' => [
            'exclude' => true,
            'label' => $languageFile . 'route.difficulty',
            'config' => [
                'type' => 'select',
                'renderType' => 'selectSingle',
                'items' => [
                    [$languageFile . 'difficulty.easy', 'easy'],
                    [$languageFile . 'difficulty.medium', 'medium'],
                    [$languageFile . 'difficulty.hard', 'hard'],
                ],
                'default' => 'easy',
            ],
        ],
        'distance_km' => [
            'exclude' => true,
            'label' => $languageFile . 'route.distance_km',
            'config' => [
                'type' => 'number',
                'format' => 'decimal',
                'size' => 10,
                'default' => 0,
                'range' => [
                    'lower' => 0,
                ],
            ],
        ],
        'duration_minutes' => [
            'exclude' => true,
            'label' => $languageFile . 'route.duration_minutes',
            'config' => [
                'type' => 'number',
                'size' => 10,
                'default' => 0,
                'range' => [
                    'lower' => 0,
                ],
            ],
        ],
        'ascent_meters' => [
            'exclude' => true,
            'label' => $languageFile . 'route.ascent_meters',
            'config' => [
                'type' => 'number',
                'size' => 10,
                'default' => 0,
                'range' => [
                    'lower' => 0,
                ],
            ],
        ],
        'descent_meters' => [
            'exclude' => true,
            'label' => $languageFile . 'route.descent_meters',
            'config' => [
                'type' => 'number',
                'size' => 10,
                'default' => 0,
                'range' => [
                    'lower' => 0,
                ],
            ],
        ],
        'start_location' => [
            'exclude' => true,
            'label' => $languageFile . 'route.start_location',
            'config' => [
                'type' => 'input',
                'size' => 40,
                'eval' => 'trim',
                'max' => 255,
            ],
        ],
        'end_location' => [
            'exclude' => true,
            'label' => $languageFile . 'route.end_location',
            'config' => [
                'type' => 'input',
                'size' => 40,
                'eval' => 'trim',
                'max' => 255,
            ],
        ],
        'start_lat' => [
            'exclude' => true,
            'label' => $languageFile . 'route.start_lat',
            'config' => [
                'type' => 'number',
                'format' => 'decimal',
                'size' => 20,
                'default' => null,
                'range' => [
                    'lower' => -90,
                    'upper' => 90,
                ],
            ],
        ],
        'start_lng' => [
            'exclude' => true,
            'label' => $languageFile . 'route.start_lng',
            'config' => [
                'type' => 'number',
                'format' => 'decimal',
                'size' => 20,
                'default' => null,
                'range' => [
                    'lower' => -180,
                    'upper' => 180,
                ],
            ],
        ],
        'end_lat' => [
            'exclude' => true,
            'label' => $languageFile . 'route.end_lat',
            'config' => [
                'type' => 'number',
                'format' => 'decimal',
                'size' => 20,
                'default' => null,
                'range' => [
                    'lower' => -90,
                    'upper' => 90,
                ],
            ],
        ],
        'end_lng' => [
            'exclude' => true,
            'label' => $languageFile . 'route.end_lng',
            'config' => [
                'type' => 'number',
                'format' => 'decimal',
                'size' => 20,
                'default' => null,
                'range' => [
                    'lower' => -180,
                    'upper' => 180,
                ],
            ],
        ],
        'route_coordinates' => [
            'exclude' => true,
            'label' => $languageFile . 'route.route_coordinates',
            'description' => $languageFile . 'route.route_coordinates.description',
            'config' => [
                'type' => 'text',
                'rows' => 12,
                'cols' => 80,
                'eval' => 'trim',
            ],
        ],
        'route_color' => [
            'exclude' => true,
            'label' => $languageFile . 'route.route_color',
            'description' => $languageFile . 'route.route_color.description',
            'config' => [
                'type' => 'color',
                'default' => '#5c6824',
                'required' => true,
            ],
        ],
        'start_icon' => [
            'exclude' => true,
            'label' => $languageFile . 'route.start_icon',
            'description' => $languageFile . 'route.start_icon.description',
            'config' => [
                'type' => 'file',
                'allowed' => 'svg,png,jpg,jpeg,webp',
                'maxitems' => 1,
                'appearance' => [
                    'createNewRelationLinkTitle' => 'LLL:EXT:frontend/Resources/Private/Language/locallang_ttc.xlf:images.addFileReference',
                ],
            ],
        ],
        'end_icon' => [
            'exclude' => true,
            'label' => $languageFile . 'route.end_icon',
            'description' => $languageFile . 'route.end_icon.description',
            'config' => [
                'type' => 'file',
                'allowed' => 'svg,png,jpg,jpeg,webp',
                'maxitems' => 1,
                'appearance' => [
                    'createNewRelationLinkTitle' => 'LLL:EXT:frontend/Resources/Private/Language/locallang_ttc.xlf:images.addFileReference',
                ],
            ],
        ],
        'map_zoom' => [
            'exclude' => true,
            'label' => $languageFile . 'route.map_zoom',
            'config' => [
                'type' => 'number',
                'size' => 5,
                'default' => 13,
                'range' => [
                    'lower' => 1,
                    'upper' => 19,
                ],
            ],
        ],
        'tile_layer' => [
            'exclude' => true,
            'label' => $languageFile . 'route.tile_layer',
            'description' => $languageFile . 'route.tile_layer.description',
            'config' => [
                'type' => 'input',
                'size' => 60,
                'eval' => 'trim',
                'max' => 512,
            ],
        ],
        'tile_attribution' => [
            'exclude' => true,
            'label' => $languageFile . 'route.tile_attribution',
            'config' => [
                'type' => 'input',
                'size' => 60,
                'eval' => 'trim',
                'max' => 512,
            ],
        ],
        'linked_news' => [
            'exclude' => true,
            'label' => $languageFile . 'route.linked_news',
            'config' => $linkedNewsConfig,
        ],
        'images' => [
            'exclude' => true,
            'label' => $languageFile . 'route.images',
            'config' => [
                'type' => 'file',
                'allowed' => 'common-image-types',
                'maxitems' => 10,
                'appearance' => [
                    'createNewRelationLinkTitle' => 'LLL:EXT:frontend/Resources/Private/Language/locallang_ttc.xlf:images.addFileReference',
                ],
            ],
        ],
        'downloads' => [
            'exclude' => true,
            'label' => $languageFile . 'route.downloads',
            'config' => [
                'type' => 'file',
                'allowed' => 'gpx,kml,geojson,pdf',
                'maxitems' => 5,
            ],
        ],
        'categories' => [
            'exclude' => true,
            'label' => $languageFile . 'route.categories',
            'config' => [
                'type' => 'category',
            ],
        ],
        'waypoints' => [
            'exclude' => true,
            'label' => $languageFile . 'route.waypoints',
            'config' => [
                'type' => 'inline',
                'foreign_table' => 'tx_hikingroutes_domain_model_waypoint',
                'foreign_field' => 'route',
                'foreign_sortby' => 'sorting',
                'appearance' => [
                    'collapseAll' => true,
                    'expandSingle' => true,
                    'newRecordLinkAddTitle' => true,
                    'useSortable' => true,
                ],
            ],
        ],
    ],
];
