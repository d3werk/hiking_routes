<?php

declare(strict_types=1);

namespace D3Werk\HikingRoutes\Controller;

use D3Werk\HikingRoutes\Domain\Model\Route;
use D3Werk\HikingRoutes\Domain\Repository\RouteRepository;
use Psr\Http\Message\ResponseInterface;
use TYPO3\CMS\Extbase\Mvc\Controller\ActionController;

final class RouteController extends ActionController
{
    public function __construct(
        private readonly RouteRepository $routeRepository,
    ) {}

    public function indexAction(): ResponseInterface
    {
        $settings = $this->settings;
        $routeFromSettings = $this->getRouteFromSettings($settings);

        if (($settings['displayMode'] ?? 'list') === 'single' && $routeFromSettings instanceof Route) {
            $this->view->assignMultiple([
                'route' => $routeFromSettings,
                'settings' => $settings,
            ]);
            return $this->htmlResponse($this->view->render('Show'));
        }

        $this->view->assignMultiple([
            'routes' => $this->routeRepository->findDemanded($settings),
            'settings' => $settings,
        ]);
        return $this->htmlResponse();
    }

    public function showAction(?Route $route = null): ResponseInterface
    {
        if (!$route instanceof Route) {
            $route = $this->getRouteFromSettings($this->settings);
        }

        if (!$route instanceof Route) {
            $this->view->assign('missingRoute', true);
            return $this->htmlResponse();
        }

        $this->view->assignMultiple([
            'route' => $route,
            'settings' => $this->settings,
        ]);
        return $this->htmlResponse();
    }

    /**
     * @param array<string,mixed> $settings
     */
    private function getRouteFromSettings(array $settings): ?Route
    {
        $routeUid = (int)($settings['route'] ?? 0);
        if ($routeUid <= 0) {
            return null;
        }

        $route = $this->routeRepository->findByUid($routeUid);
        return $route instanceof Route ? $route : null;
    }
}
