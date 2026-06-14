<?php

declare(strict_types=1);

$languageFile = 'LLL:EXT:hiking_routes/Resources/Private/Language/locallang_db.xlf:';

return [
    'ctrl' => [
        'title' => $languageFile . 'tx_hikingroutes_domain_model_waypoint',
        'label' => 'title',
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
        'searchFields' => 'title,description',
        'iconfile' => 'EXT:hiking_routes/Resources/Public/Icons/Waypoint.svg',
        'hideTable' => true,
    ],
    'types' => [
        '1' => [
            'showitem' => '
                title,
                --palette--;;coordinates,
                stop_type,
                icon_type,
                description,
                link,
                image,
                --div--;' . $languageFile . 'tab.access,
                    --palette--;;visibility,
                    --palette--;;access,
                    --palette--;;language',
        ],
    ],
    'palettes' => [
        'coordinates' => [
            'showitem' => 'latitude,longitude',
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
                'foreign_table' => 'tx_hikingroutes_domain_model_waypoint',
                'foreign_table_where' => 'AND {#tx_hikingroutes_domain_model_waypoint}.{#pid}=###CURRENT_PID### AND {#tx_hikingroutes_domain_model_waypoint}.{#sys_language_uid} IN (-1,0)',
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
        'route' => [
            'config' => [
                'type' => 'passthrough',
            ],
        ],
        'title' => [
            'exclude' => false,
            'label' => $languageFile . 'waypoint.title',
            'config' => [
                'type' => 'input',
                'size' => 40,
                'required' => true,
                'eval' => 'trim',
                'max' => 255,
            ],
        ],
        'description' => [
            'exclude' => true,
            'label' => $languageFile . 'waypoint.description',
            'config' => [
                'type' => 'text',
                'rows' => 5,
                'enableRichtext' => true,
            ],
        ],
        'latitude' => [
            'exclude' => false,
            'label' => $languageFile . 'waypoint.latitude',
            'config' => [
                'type' => 'number',
                'format' => 'decimal',
                'size' => 20,
                'required' => true,
                'range' => [
                    'lower' => -90,
                    'upper' => 90,
                ],
            ],
        ],
        'longitude' => [
            'exclude' => false,
            'label' => $languageFile . 'waypoint.longitude',
            'config' => [
                'type' => 'number',
                'format' => 'decimal',
                'size' => 20,
                'required' => true,
                'range' => [
                    'lower' => -180,
                    'upper' => 180,
                ],
            ],
        ],
        'stop_type' => [
            'exclude' => true,
            'label' => $languageFile . 'waypoint.stop_type',
            'config' => [
                'type' => 'select',
                'renderType' => 'selectSingle',
                'items' => [
                    [$languageFile . 'stop_type.info', 'info'],
                    [$languageFile . 'stop_type.viewpoint', 'viewpoint'],
                    [$languageFile . 'stop_type.rest', 'rest'],
                    [$languageFile . 'stop_type.food', 'food'],
                    [$languageFile . 'stop_type.transport', 'transport'],
                ],
                'default' => 'info',
            ],
        ],
        'icon_type' => [
            'exclude' => true,
            'label' => $languageFile . 'waypoint.icon_type',
            'config' => [
                'type' => 'select',
                'renderType' => 'selectSingle',
                'items' => [
                    [$languageFile . 'icon_type.marker', 'marker'],
                    [$languageFile . 'icon_type.flag', 'flag'],
                    [$languageFile . 'icon_type.camera', 'camera'],
                    [$languageFile . 'icon_type.cup', 'cup'],
                ],
                'default' => 'marker',
            ],
        ],
        'link' => [
            'exclude' => true,
            'label' => $languageFile . 'waypoint.link',
            'config' => [
                'type' => 'link',
                'size' => 40,
                'allowedTypes' => ['page', 'url', 'file'],
            ],
        ],
        'image' => [
            'exclude' => true,
            'label' => $languageFile . 'waypoint.image',
            'config' => [
                'type' => 'file',
                'allowed' => 'common-image-types',
                'maxitems' => 1,
            ],
        ],
        'sorting' => [
            'config' => [
                'type' => 'passthrough',
            ],
        ],
    ],
];
