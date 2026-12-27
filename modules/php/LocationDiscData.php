<?php

/**
 * LocationDiscData.php
 *
 * Fixed facts about the location discs that will be randomly seeded to the spaces on the map.
 *
 *      22 discs are dealt at setup, one per map space (counts in the constants below).
 *          The other 22 of the box's 44 (12 feudums + 10 more, double-sided) start
 *          in the general supply. Double sided are 8x Farm/Town, 1x Farm/Outpost, 1x Town/Outpost
 *      Shuffle the 22 location discs and place them randomly on each space, ensuring the six
 *          spaces marked with a pink ring are given one of the circle-marked discs.
 *
 *      Note: Feudum discs are not handled yet, awaiting decision about how to handle tracking their guild link
 *            Double-sided discs are deferred, awaiting an answer on whether each location type is truly limited
 *            (or theoretically unlimited, with the expectation that there would never be a need to go above the
 *             number of provided tokens.)
 */

declare(strict_types=1);

namespace Bga\Games\FeudumFlutes;

class LocationDiscData
{
    public const DISC_OUTPOST = 'outpost';
    public const DISC_FARM = 'farm';
    public const DISC_TOWN = 'town';

    // Dealt onto the six starting spaces (pink ring)
    public const CIRCLE_MARKED_DISC_COUNTS = [
        self::DISC_OUTPOST => 2,
        self::DISC_FARM => 2,
        self::DISC_TOWN => 2,
    ];

    // Dealt onto the 16 unmarked spaces
    public const UNMARKED_DISC_COUNTS = [
        self::DISC_OUTPOST => 8,
        self::DISC_FARM => 5,
        self::DISC_TOWN => 3,
    ];
}
