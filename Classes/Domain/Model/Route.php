<?php

declare(strict_types=1);

namespace D3Werk\HikingRoutes\Domain\Model;

use TYPO3\CMS\Extbase\Domain\Model\Entity;
use TYPO3\CMS\Extbase\Domain\Model\FileReference;
use TYPO3\CMS\Extbase\Persistence\ObjectStorage;

final class Route extends Entity
{
    protected string $title = '';
    protected string $slug = '';
    protected string $subtitle = '';
    protected string $teaser = '';
    protected string $description = '';
    protected string $routeType = 'hiking';
    protected string $difficulty = 'easy';
    protected float $distanceKm = 0.0;
    protected int $durationMinutes = 0;
    protected int $ascentMeters = 0;
    protected int $descentMeters = 0;
    protected string $startLocation = '';
    protected string $endLocation = '';
    protected ?float $startLat = null;
    protected ?float $startLng = null;
    protected ?float $endLat = null;
    protected ?float $endLng = null;
    protected string $routeCoordinates = '';
    protected string $routeColor = '#5c6824';
    protected ?FileReference $startIcon = null;
    protected ?FileReference $endIcon = null;
    protected int $mapZoom = 13;
    protected string $tileLayer = '';
    protected string $tileAttribution = '';
    protected int $linkedNews = 0;

    /** @var ObjectStorage<FileReference> */
    protected ObjectStorage $images;

    /** @var ObjectStorage<FileReference> */
    protected ObjectStorage $downloads;

    /** @var ObjectStorage<Waypoint> */
    protected ObjectStorage $waypoints;

    public function __construct()
    {
        $this->initializeObject();
    }

    public function initializeObject(): void
    {
        $this->images = $this->images ?? new ObjectStorage();
        $this->downloads = $this->downloads ?? new ObjectStorage();
        $this->waypoints = $this->waypoints ?? new ObjectStorage();
    }

    public function getTitle(): string
    {
        return $this->title;
    }

    public function setTitle(string $title): void
    {
        $this->title = $title;
    }

    public function getSlug(): string
    {
        return $this->slug;
    }

    public function setSlug(string $slug): void
    {
        $this->slug = $slug;
    }

    public function getSubtitle(): string
    {
        return $this->subtitle;
    }

    public function setSubtitle(string $subtitle): void
    {
        $this->subtitle = $subtitle;
    }

    public function getTeaser(): string
    {
        return $this->teaser;
    }

    public function setTeaser(string $teaser): void
    {
        $this->teaser = $teaser;
    }

    public function getDescription(): string
    {
        return $this->description;
    }

    public function setDescription(string $description): void
    {
        $this->description = $description;
    }

    public function getRouteType(): string
    {
        return $this->routeType;
    }

    public function setRouteType(string $routeType): void
    {
        $this->routeType = $routeType;
    }

    public function getDifficulty(): string
    {
        return $this->difficulty;
    }

    public function setDifficulty(string $difficulty): void
    {
        $this->difficulty = $difficulty;
    }

    public function getDistanceKm(): float
    {
        return $this->distanceKm;
    }

    public function setDistanceKm(float $distanceKm): void
    {
        $this->distanceKm = $distanceKm;
    }

    public function getDurationMinutes(): int
    {
        return $this->durationMinutes;
    }

    public function setDurationMinutes(int $durationMinutes): void
    {
        $this->durationMinutes = $durationMinutes;
    }

    public function getAscentMeters(): int
    {
        return $this->ascentMeters;
    }

    public function setAscentMeters(int $ascentMeters): void
    {
        $this->ascentMeters = $ascentMeters;
    }

    public function getDescentMeters(): int
    {
        return $this->descentMeters;
    }

    public function setDescentMeters(int $descentMeters): void
    {
        $this->descentMeters = $descentMeters;
    }

    public function getStartLocation(): string
    {
        return $this->startLocation;
    }

    public function setStartLocation(string $startLocation): void
    {
        $this->startLocation = $startLocation;
    }

    public function getEndLocation(): string
    {
        return $this->endLocation;
    }

    public function setEndLocation(string $endLocation): void
    {
        $this->endLocation = $endLocation;
    }

    public function getStartLat(): ?float
    {
        return $this->startLat;
    }

    public function setStartLat(?float $startLat): void
    {
        $this->startLat = $startLat;
    }

    public function getStartLng(): ?float
    {
        return $this->startLng;
    }

    public function setStartLng(?float $startLng): void
    {
        $this->startLng = $startLng;
    }

    public function getEndLat(): ?float
    {
        return $this->endLat;
    }

    public function setEndLat(?float $endLat): void
    {
        $this->endLat = $endLat;
    }

    public function getEndLng(): ?float
    {
        return $this->endLng;
    }

    public function setEndLng(?float $endLng): void
    {
        $this->endLng = $endLng;
    }

    public function getRouteCoordinates(): string
    {
        return $this->routeCoordinates;
    }

    public function setRouteCoordinates(string $routeCoordinates): void
    {
        $this->routeCoordinates = $routeCoordinates;
    }


    public function getRouteColor(): string
    {
        return $this->normalizeHexColor($this->routeColor) ?: '#5c6824';
    }

    public function setRouteColor(string $routeColor): void
    {
        $this->routeColor = $this->normalizeHexColor($routeColor) ?: '#5c6824';
    }

    public function getStartIcon(): ?FileReference
    {
        return $this->startIcon;
    }

    public function setStartIcon(?FileReference $startIcon): void
    {
        $this->startIcon = $startIcon;
    }

    public function getEndIcon(): ?FileReference
    {
        return $this->endIcon;
    }

    public function setEndIcon(?FileReference $endIcon): void
    {
        $this->endIcon = $endIcon;
    }

    public function getMapZoom(): int
    {
        return $this->mapZoom;
    }

    public function setMapZoom(int $mapZoom): void
    {
        $this->mapZoom = $mapZoom;
    }

    public function getTileLayer(): string
    {
        return $this->tileLayer;
    }

    public function setTileLayer(string $tileLayer): void
    {
        $this->tileLayer = $tileLayer;
    }

    public function getTileAttribution(): string
    {
        return $this->tileAttribution;
    }

    public function setTileAttribution(string $tileAttribution): void
    {
        $this->tileAttribution = $tileAttribution;
    }

    public function getLinkedNews(): int
    {
        return $this->linkedNews;
    }

    public function setLinkedNews(int $linkedNews): void
    {
        $this->linkedNews = $linkedNews;
    }

    /** @return ObjectStorage<FileReference> */
    public function getImages(): ObjectStorage
    {
        return $this->images;
    }

    /** @param ObjectStorage<FileReference> $images */
    public function setImages(ObjectStorage $images): void
    {
        $this->images = $images;
    }

    /** @return ObjectStorage<FileReference> */
    public function getDownloads(): ObjectStorage
    {
        return $this->downloads;
    }

    /** @param ObjectStorage<FileReference> $downloads */
    public function setDownloads(ObjectStorage $downloads): void
    {
        $this->downloads = $downloads;
    }

    /** @return ObjectStorage<Waypoint> */
    public function getWaypoints(): ObjectStorage
    {
        return $this->waypoints;
    }

    /** @param ObjectStorage<Waypoint> $waypoints */
    public function setWaypoints(ObjectStorage $waypoints): void
    {
        $this->waypoints = $waypoints;
    }

    public function getDurationLabel(): string
    {
        if ($this->durationMinutes <= 0) {
            return '';
        }
        $hours = intdiv($this->durationMinutes, 60);
        $minutes = $this->durationMinutes % 60;
        if ($hours <= 0) {
            return sprintf('%d Min.', $minutes);
        }
        if ($minutes === 0) {
            return sprintf('%d Std.', $hours);
        }
        return sprintf('%d Std. %02d Min.', $hours, $minutes);
    }

    /**
     * @return list<array{0:float,1:float}>
     */
    public function getParsedRouteCoordinates(): array
    {
        $raw = trim($this->routeCoordinates);
        if ($raw === '') {
            return $this->getFallbackRouteCoordinates();
        }

        $json = json_decode($raw, true);
        if (is_array($json)) {
            $coordinates = $this->extractCoordinatesFromJson($json);
            if ($coordinates !== []) {
                return $coordinates;
            }
        }

        $coordinates = [];
        foreach (preg_split('/\r\n|\r|\n/', $raw) ?: [] as $line) {
            $line = trim($line);
            if ($line === '' || str_starts_with($line, '#')) {
                continue;
            }
            $parts = preg_split('/[;,\t ]+/', $line);
            if (!is_array($parts) || count($parts) < 2) {
                continue;
            }
            $lat = (float)str_replace(',', '.', (string)$parts[0]);
            $lng = (float)str_replace(',', '.', (string)$parts[1]);
            if ($this->isValidCoordinate($lat, $lng)) {
                $coordinates[] = [$lat, $lng];
            }
        }

        return $coordinates !== [] ? $coordinates : $this->getFallbackRouteCoordinates();
    }

    public function getRouteCoordinatesJson(): string
    {
        return json_encode($this->getParsedRouteCoordinates(), JSON_THROW_ON_ERROR | JSON_UNESCAPED_UNICODE);
    }

    public function getWaypointsJson(): string
    {
        $waypoints = [];
        foreach ($this->waypoints as $waypoint) {
            if ($waypoint instanceof Waypoint && $this->isValidCoordinate($waypoint->getLatitude(), $waypoint->getLongitude())) {
                $waypoints[] = $waypoint->toMapArray();
            }
        }

        return json_encode($waypoints, JSON_THROW_ON_ERROR | JSON_UNESCAPED_UNICODE);
    }

    /**
     * @return list<array{0:float,1:float}>
     */
    private function getFallbackRouteCoordinates(): array
    {
        $coordinates = [];
        if ($this->startLat !== null && $this->startLng !== null && $this->isValidCoordinate($this->startLat, $this->startLng)) {
            $coordinates[] = [$this->startLat, $this->startLng];
        }
        if ($this->endLat !== null && $this->endLng !== null && $this->isValidCoordinate($this->endLat, $this->endLng)) {
            $coordinates[] = [$this->endLat, $this->endLng];
        }
        return $coordinates;
    }

    /**
     * @param array<mixed> $json
     * @return list<array{0:float,1:float}>
     */
    private function extractCoordinatesFromJson(array $json): array
    {
        if (($json['type'] ?? '') === 'FeatureCollection' && isset($json['features']) && is_array($json['features'])) {
            foreach ($json['features'] as $feature) {
                if (is_array($feature) && isset($feature['geometry']) && is_array($feature['geometry'])) {
                    $coordinates = $this->extractCoordinatesFromJson($feature['geometry']);
                    if ($coordinates !== []) {
                        return $coordinates;
                    }
                }
            }
        }

        if (($json['type'] ?? '') === 'Feature' && isset($json['geometry']) && is_array($json['geometry'])) {
            return $this->extractCoordinatesFromJson($json['geometry']);
        }

        if (($json['type'] ?? '') === 'LineString' && isset($json['coordinates']) && is_array($json['coordinates'])) {
            return $this->coordinatesFromLngLatPairs($json['coordinates']);
        }

        if (isset($json[0]) && is_array($json[0])) {
            if (isset($json[0][0], $json[0][1]) && is_numeric($json[0][0]) && is_numeric($json[0][1])) {
                return $this->coordinatesFromLatLngPairs($json);
            }
        }

        return [];
    }

    /**
     * @param array<mixed> $pairs
     * @return list<array{0:float,1:float}>
     */
    private function coordinatesFromLngLatPairs(array $pairs): array
    {
        $coordinates = [];
        foreach ($pairs as $pair) {
            if (!is_array($pair) || !isset($pair[0], $pair[1])) {
                continue;
            }
            $lng = (float)$pair[0];
            $lat = (float)$pair[1];
            if ($this->isValidCoordinate($lat, $lng)) {
                $coordinates[] = [$lat, $lng];
            }
        }
        return $coordinates;
    }

    /**
     * @param array<mixed> $pairs
     * @return list<array{0:float,1:float}>
     */
    private function coordinatesFromLatLngPairs(array $pairs): array
    {
        $coordinates = [];
        foreach ($pairs as $pair) {
            if (!is_array($pair) || !isset($pair[0], $pair[1])) {
                continue;
            }
            $lat = (float)$pair[0];
            $lng = (float)$pair[1];
            if ($this->isValidCoordinate($lat, $lng)) {
                $coordinates[] = [$lat, $lng];
            }
        }
        return $coordinates;
    }


    private function normalizeHexColor(string $color): string
    {
        $color = trim($color);
        if (preg_match('/^#[0-9a-fA-F]{6}$/', $color) === 1) {
            return strtolower($color);
        }
        return '';
    }

    private function isValidCoordinate(float $lat, float $lng): bool
    {
        return $lat >= -90.0 && $lat <= 90.0 && $lng >= -180.0 && $lng <= 180.0;
    }
}
