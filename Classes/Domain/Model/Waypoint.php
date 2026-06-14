<?php

declare(strict_types=1);

namespace D3Werk\HikingRoutes\Domain\Model;

use TYPO3\CMS\Extbase\Domain\Model\Entity;
use TYPO3\CMS\Extbase\Domain\Model\FileReference;

final class Waypoint extends Entity
{
    protected string $title = '';
    protected string $description = '';
    protected float $latitude = 0.0;
    protected float $longitude = 0.0;
    protected string $stopType = 'info';
    protected string $iconType = 'marker';
    protected string $link = '';
    protected ?FileReference $image = null;

    public function getTitle(): string
    {
        return $this->title;
    }

    public function setTitle(string $title): void
    {
        $this->title = $title;
    }

    public function getDescription(): string
    {
        return $this->description;
    }

    public function setDescription(string $description): void
    {
        $this->description = $description;
    }

    public function getLatitude(): float
    {
        return $this->latitude;
    }

    public function setLatitude(float $latitude): void
    {
        $this->latitude = $latitude;
    }

    public function getLongitude(): float
    {
        return $this->longitude;
    }

    public function setLongitude(float $longitude): void
    {
        $this->longitude = $longitude;
    }

    public function getStopType(): string
    {
        return $this->stopType;
    }

    public function setStopType(string $stopType): void
    {
        $this->stopType = $stopType;
    }

    public function getIconType(): string
    {
        return $this->iconType;
    }

    public function setIconType(string $iconType): void
    {
        $this->iconType = $iconType;
    }

    public function getLink(): string
    {
        return $this->link;
    }

    public function setLink(string $link): void
    {
        $this->link = $link;
    }

    public function getImage(): ?FileReference
    {
        return $this->image;
    }

    public function setImage(?FileReference $image): void
    {
        $this->image = $image;
    }

    /**
     * @return array{title:string,description:string,lat:float,lng:float,stopType:string,iconType:string}
     */
    public function toMapArray(): array
    {
        return [
            'title' => $this->title,
            'description' => strip_tags($this->description),
            'lat' => $this->latitude,
            'lng' => $this->longitude,
            'stopType' => $this->stopType,
            'iconType' => $this->iconType,
        ];
    }
}
