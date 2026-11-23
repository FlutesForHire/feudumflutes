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

    /*
     * BOX COUNTS AND STARTING LOCATIONS (notes for card 1.1; not used by code yet)
     *
     * Box counts (rulebook p.2). We assume these are hard limits; confirm with Mark.
     *   food       50
     *   saltpeter  30
     *   sulfur     30   (wine is sulfur in a wine barrel, not a separate piece)
     *   iron       30
     *   wood       30
     *   shillings  78
     *   influence  120 markers: 20 in each of 6 player colors
     *
     * Each Player receives:
     *      7 food
     *      7 shillings
     *      7 influence in their color
     *
     * Merchant's Guild:
     *      3 Saltpeter
     *      3 Sulfur
     *      4 Iron
     *      4 Wood
     *      4 Food
     *
     * Alchemist's Guild:
     *      3 Wood
     *      3 Iron
     *      1 Food
     *      3 Saltpeter
     *      1 Sulfur
     *
     * Remaining goods go in the Haversack
     *
     * Knight's Guild:
     *      2 Influence Tokens per player
     *      (+ 2 additional colors in 2-player game)
     *      (+ 1 additional color in 3-player game)
     *
     * Noble's Guild:
     *      4 random beads, flipped to Seal side, in slots 1, 3, 5, 6
     *      Slots organized as:   1 2 3
     *                            4 5
     *                            6
     *
     * Monk's Guild:
     *      4 random beads, flipped to Bead side, in slots 1-4
     *
     * Farmer's Guild:
     *      1 random bead, flipped to Bead side in slot 1
     *      10 random goods from Haversack
     *
     * Locations:
     *      Shuffle the starting location discs (need defined).
     *          Six marked locations get shuffled to the six starting locations
     *          The unmarked starting locations get shuffled to the other locations
     *          Remaining go to the supply
     *      One random good from the haversack goes to each location tagged 'N'
     *
     * Randomly select start player
     *      In turn order, players can select 3 goods from the haversack out of the remaining goods.
     *
     * Remaining Influence, shillings, and beads go to the general supply
     *
     * NOTE: When players receive Sulfur, they can assign to wine or supply. Sulfur can not be assigned to wine later.
     *
     *
     * Decided:
     *   - Influence markers (and other player-colored pieces) record their color in
     *     token_player_color, e.g. 'red'. Color rather than player id, because the Knight
     *     Guild's dummy rows use colors no player owns. NULL for neutral pieces.
     */
}
