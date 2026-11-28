<?php

/**
 * ResourceData.php
 *
 * The resources a player counts in their personal supply, and how many of each they start with.
 * Each resource value is also the token type and the key the client reads in
 * players[id] (e.g. players[id].food). The exception is wine, which is sulfur in a
 * wine barrel and not a token type. Use camelCase with no spaces.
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
        self::RESOURCE_SALTPETER => 0,
        self::RESOURCE_SULFUR => 0,
        self::RESOURCE_IRON => 0,
        self::RESOURCE_WOOD => 0,
    ];

    // Pieces in the box (rulebook p.2). Assumed to be hard limits.
    // Influence markers are counted per player color
    public const INFLUENCE_PER_COLOR = 20;
    public const BOX_COUNTS = [
        self::RESOURCE_SHILLING => 78, // Total value of the coins, not number of coins
        self::RESOURCE_FOOD => 50,
        self::RESOURCE_SALTPETER => 30,
        self::RESOURCE_SULFUR => 30,
        self::RESOURCE_IRON => 30,
        self::RESOURCE_WOOD => 30,
    ];

    /** Creates every token in the box, in the general supply. */


    /*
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
     *      2 random vessels (from all 9: 3 ships, 3 submersibles, 3 flying machines);
     *        the other 7 stay in the general supply near the Alchemist's Guild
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
     *      Disc counts placed at setup (22, one per map space):
     *          Starting (circle-marked, 6): 2 outposts, 2 farms, 2 towns
     *          Others (16):                 8 outposts, 5 farms, 3 towns
     *          The other 22 of the box's 44 (12 feudums + 10 more, double-sided) start
     *          in the general supply. TODO: list those 10 and what's on each side.
     *      Shuffle the starting location discs.
     *          Six marked locations get shuffled to the six starting locations
     *          The unmarked starting locations get shuffled to the other locations
     *          Remaining go to the supply
     *      One random good from the haversack goes to each location tagged 'N'
     *
     * Randomly select start player
     *      In turn order, players can select 3 goods from the haversack out of the remaining goods.
     *
     * Remaining Influence, shillings, and beads go to the general supply
     * All 12 archery targets start in the general supply
     *
     * NOTE: When players receive Sulfur, they can assign to wine or supply. Sulfur can not be assigned to wine later.
     *
     * Decided:
     *   - Influence markers (and other player-colored pieces) record their color in
     *     Token::$playerColor, e.g. 'red'. Color rather than player id, because the Knight
     *     Guild's dummy rows use colors no player owns. NULL for neutral pieces.
     */

    /**
     * Farmer's Guild:
     * - Farmyard (max 10 resources)
     * - Chicken 1 (bead only)
     * - Chicken 2 (bead only)
     * - Chicken 3 (bead only)
     * - Chicken 4 (bead only)
     *
     * Merchant's Guild
     * - Saltpeter 1 (saltpeter only; cost: 4 shillings)
     * - Saltpeter 2 (saltpeter only; cost: 3 shillings)
     * - Saltpeter 3 (saltpeter only; cost: 2 shillings)
     * - Saltpeter 4 (saltpeter only; cost: 2 shillings)
     * - Sulfur 1 (sulfur only; cost 3s)
     * - Sulfur 2 (sulfur only; cost 3s)
     * - Sulfur 3 (sulfur only; cost 2s)
     * - Sulfur 4 (sulfur only; cost 1s)
     * - Iron 1 (iron only; cost 3s)
     * - Iron 2 (iron only; cost 2s)
     * - Iron 3 (iron only; cost 1s)
     * - Iron 4 (iron only; cost 1s)
     * - Wood 1 (wood only; cost 2s)
     * - Wood 2 (wood only; cost 2s)
     * - Wood 3 (wood only; cost 1s)
     * - Wood 4 (wood only; cost 1s)
     * - Food 1 (food only; cost 2s)
     * - Food 2 (food only; cost 1s)
     * - Food 3 (food only; cost 1s)
     * - Food 4 (food only; cost 1s)
     *
     * Alchemist's Guild
     * Each resource (Saltpeter, Sulfur, Iron, Wood, Food) each have 3 slots
     *
     * Knight's Guild
     * 6 rows, each with three sections, each row supports one color of influence tokens
     * section 1 has 1 spot
     * section 2 has 2 spots
     * section 3 has 3 spots
     *
     * Noble's Guild
     * 6 slots, each of which take 1 bead (seal side up)
     *
     * Monk's Guild
     * 7 slots, each of which take 1 bead, bead side up
     *
     * Player resources
     * - Main resource pool
     * - Wine barrel (sulfur turns to wine), maximum 3
     *
     * Farms
     * - Can have more than 10 goods, but if the total of goods at a farm is >= 10, a harvest action cannot be performed there.
     */
}
