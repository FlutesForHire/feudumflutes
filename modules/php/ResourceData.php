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
     * Where they go at setup (rulebook p.3, in setup order):
     *   Each player's personal supply: 7 food, 7 shillings, 7 influence markers (own color).
     *   Shillings: the rest stay in the general supply near the board.
     *   Influence markers: the rest (13 per color) stay in the general supply near the Knight Guild.
     *   Merchant Guild: goods "as shown" on the setup picture, with the last space of the
     *     saltpeter and sulfur rows left empty. TODO: count the spaces per row on the board.
     *   Alchemist Guild: goods "as shown", with 2 spaces in the food cart and 2 in the
     *     sulfur bowl left empty. TODO: count from the board.
     *   Haversack: all remaining goods go in the bag (drawn at random from here on).
     *   Knight Guild: 2 influence markers per player, from the general supply (plus "dummy"
     *     rows so at least 4 colors are in play).
     *   Farmer Guild barn: 10 goods drawn at random from the haversack.
     *   Regions: 6 goods drawn at random from the haversack, 1 beside each "N" location.
     *   Each player, in turn order: picks 3 different goods from the haversack
     *     (sulfur goes either to the wine barrel or to the personal supply).
     *
     * Open questions:
     *   - Shillings: is the limit 50 coins or 78 in value? Tokens are simplest as 1-shilling units.
     *
     * Decided:
     *   - Influence markers (and other player-colored pieces) record their color in
     *     token_player_color, e.g. 'red'. Color rather than player id, because the Knight
     *     Guild's dummy rows use colors no player owns. NULL for neutral pieces.
     */
}
