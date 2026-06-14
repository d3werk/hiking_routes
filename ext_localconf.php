<?php

declare(strict_types=1);

use D3Werk\HikingRoutes\Controller\RouteController;
use TYPO3\CMS\Extbase\Utility\ExtensionUtility;

if (!defined('TYPO3')) {
    die('Access denied.');
}

(static function (): void {
    ExtensionUtility::configurePlugin(
        'HikingRoutes',
        'RouteCards',
        [
            RouteController::class => 'index, show',
        ],
        [],
        ExtensionUtility::PLUGIN_TYPE_CONTENT_ELEMENT,
    );
})();
