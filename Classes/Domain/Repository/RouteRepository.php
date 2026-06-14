<?php

declare(strict_types=1);

namespace D3Werk\HikingRoutes\Domain\Repository;

use TYPO3\CMS\Extbase\Persistence\QueryInterface;
use TYPO3\CMS\Extbase\Persistence\Repository;

final class RouteRepository extends Repository
{
    protected $defaultOrderings = [
        'sorting' => QueryInterface::ORDER_ASCENDING,
        'title' => QueryInterface::ORDER_ASCENDING,
    ];

    /**
     * @param array<string,mixed> $settings
     */
    public function findDemanded(array $settings): mixed
    {
        $query = $this->createQuery();
        $constraints = [];

        $difficulty = trim((string)($settings['difficulty'] ?? ''));
        if ($difficulty !== '') {
            $constraints[] = $query->equals('difficulty', $difficulty);
        }

        if ($constraints !== []) {
            $query->matching($query->logicalAnd(...$constraints));
        }

        $orderBy = (string)($settings['orderBy'] ?? 'sorting');
        $allowedOrderFields = ['sorting', 'title', 'distanceKm', 'durationMinutes'];
        if (!in_array($orderBy, $allowedOrderFields, true)) {
            $orderBy = 'sorting';
        }
        $direction = strtolower((string)($settings['orderDirection'] ?? 'asc')) === 'desc'
            ? QueryInterface::ORDER_DESCENDING
            : QueryInterface::ORDER_ASCENDING;
        $query->setOrderings([$orderBy => $direction]);

        $maxItems = (int)($settings['maxItems'] ?? 0);
        if ($maxItems > 0) {
            $query->setLimit($maxItems);
        }

        return $query->execute();
    }

    public function findOneByLinkedNews(int $newsUid): mixed
    {
        $query = $this->createQuery();
        $query->matching($query->equals('linkedNews', $newsUid));
        $query->setLimit(1);
        return $query->execute()->getFirst();
    }
}
