<?php

declare(strict_types=1);

use TYPO3\CMS\Core\Utility\ExtensionManagementUtility;
use TYPO3\CMS\Extbase\Utility\ExtensionUtility;

if (!defined('TYPO3')) {
    die('Access denied.');
}

$languageFile = 'LLL:EXT:hiking_routes/Resources/Private/Language/locallang_db.xlf:';

ExtensionUtility::registerPlugin(
    'hiking_routes',
    'RouteCards',
    $languageFile . 'plugin.routecards.title',
    'tx-hikingroutes-plugin-routecards',
    'plugins',
    $languageFile . 'plugin.routecards.description',
);

ExtensionManagementUtility::addToAllTCAtypes(
    'tt_content',
    '--div--;Configuration,pi_flexform,pages;LLL:EXT:frontend/Resources/Private/Language/locallang_ttc.xlf:pages.ALT.list_formlabel,recursive',
    'hikingroutes_routecards',
    'after:subheader',
);

ExtensionManagementUtility::addPiFlexFormValue(
    '*',
    'FILE:EXT:hiking_routes/Configuration/FlexForms/RouteCards.xml',
    'hikingroutes_routecards',
);
