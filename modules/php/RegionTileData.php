<?php

/**
 * RegionTileData.php
 *
 * Fixed facts about the 24 region/landscape tiles in the box. This never changes during a game.
 *
 * A tile has an epoch side (I-IV) and a landscape side. Tiles do NOT carry a region:
 * the region icons are printed on the board at the base of each stack (rulebook p.10).
 * Which stack a tile is dealt to is decided at setup, so it is game state and belongs
 * in the database, not here.
 *
 * Setup: for each epoch, shuffle its 6 tiles and deal one to each of the 6 region stacks.
 * Each stack then holds one tile per epoch, sorted with epoch I on top and IV at the bottom.
 */

declare(strict_types=1);

namespace Bga\Games\FeudumFlutes;

class RegionTileData
{
    public const LANDSCAPE_ORCHARD = 'orchard';
    public const LANDSCAPE_SILVER_MINE = 'silverMine';
    public const LANDSCAPE_ARCHERY_BUTT = 'archeryButt';
    public const LANDSCAPE_SULFUR_MINE = 'sulfurMine';

    /* How many of each resource a landscape will produce when placed or tended at the dawn of each epoch (rulebook p.11, p.21). */
    public const RESOURCES_PER_REPLENISH = 3;

    /* Mapping to define which resource each landscape type will produce */
    public const LANDSCAPE_RESOURCES = [
        self::LANDSCAPE_ORCHARD => ResourceData::RESOURCE_FOOD,
        self::LANDSCAPE_SILVER_MINE => ResourceData::RESOURCE_SHILLING,
        /* TODO: replace 'target' with a constant once map goods have their own data class */
        self::LANDSCAPE_ARCHERY_BUTT => 'target',
        self::LANDSCAPE_SULFUR_MINE => ResourceData::RESOURCE_SULFUR,
    ];

    /* Each epoch has six landscape tiles. This table defines how many of which per epoch. */
    public const TILE_COUNTS = [
        1 => [self::LANDSCAPE_ORCHARD => 2, self::LANDSCAPE_SILVER_MINE => 2, self::LANDSCAPE_ARCHERY_BUTT => 1, self::LANDSCAPE_SULFUR_MINE => 1],
        2 => [self::LANDSCAPE_ORCHARD => 1, self::LANDSCAPE_SILVER_MINE => 1, self::LANDSCAPE_ARCHERY_BUTT => 2, self::LANDSCAPE_SULFUR_MINE => 2],
        3 => [self::LANDSCAPE_ORCHARD => 2, self::LANDSCAPE_SILVER_MINE => 2, self::LANDSCAPE_ARCHERY_BUTT => 1, self::LANDSCAPE_SULFUR_MINE => 1],
        4 => [self::LANDSCAPE_ORCHARD => 1, self::LANDSCAPE_SILVER_MINE => 1, self::LANDSCAPE_ARCHERY_BUTT => 2, self::LANDSCAPE_SULFUR_MINE => 2],
    ];
}
