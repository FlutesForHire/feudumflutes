<?php

/**
 * ResourceData.php
 *
 * The resources a player counts in their personal supply, and how many of each they start with.
 * Each resource value is also the name of its PlayerCounter, so the client finds it as
 * players[id].<value> (e.g. players[id].food). Use camelCase with no spaces.
 */

declare(strict_types=1);

namespace Bga\Games\FeudumFlutes;

class ResourceData
{
    public const RESOURCE_INFLUENCE = 'influence';
    public const RESOURCE_SHILLING = 'shilling';
    public const RESOURCE_FOOD = 'food';
    // Wine is the sulfur that's placed on wine barrels. It doesn't count as sulfur for tie-breakers.
    public const RESOURCE_WINE = 'wine';
    public const RESOURCE_SALTPETER = 'saltpeter';
    public const RESOURCE_SULFUR = 'sulfur';
    public const RESOURCE_IRON = 'iron';
    public const RESOURCE_WOOD = 'wood';

    public const ALL_RESOURCES = [
        self::RESOURCE_INFLUENCE,
        self::RESOURCE_SHILLING,
        self::RESOURCE_FOOD,
        self::RESOURCE_WINE,
        self::RESOURCE_SALTPETER,
        self::RESOURCE_SULFUR,
        self::RESOURCE_IRON,
        self::RESOURCE_WOOD,
    ];

    // Food, shillings and influence markers start at 7; everything else starts at 0.
    public const STARTING_AMOUNTS = [
        self::RESOURCE_INFLUENCE => 7,
        self::RESOURCE_SHILLING => 7,
        self::RESOURCE_FOOD => 7,
        self::RESOURCE_WINE => 0,
        self::RESOURCE_SALTPETER => 0,
        self::RESOURCE_SULFUR => 0,
        self::RESOURCE_IRON => 0,
        self::RESOURCE_WOOD => 0,
    ];
}
