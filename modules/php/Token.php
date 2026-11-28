<?php

/**
 * Token.php
 *
 * One physical game piece (good, shilling, etc)
 * ItemManager stores each Token as a row in the `token` table.
 */

declare(strict_types=1);

namespace Bga\Games\FeudumFlutes;

use Bga\GameFramework\Components\ItemManager\Item;
use Bga\GameFramework\Components\ItemManager\ItemField;
use Bga\GameFramework\Components\ItemManager\ItemFieldKind;

#[Item('token')]
class Token
{
    // General Supply and Draw locations
    public const LOCATION_SUPPLY = 'supply';
    public const LOCATION_HAVERSACK = 'haversack'; // Random draw
    public const LOCATION_BEAD_SUPPLY = 'beadSupply'; // Random draw

    // Player locations
    public const LOCATION_PLAYER = 'player'; // locationArg = player id
    public const LOCATION_BARREL = 'barrel'; // locationArg = player id

    // Map
    public const LOCATION_MAP = 'map'; // locationArg = space id (e.g. 'sea-n')

    // Guilds
    public const LOCATION_ALCHEMIST_GUILD = 'alchemistGuild';
    public const LOCATION_CHICKENS = 'chickens'; // locationArg = slot number (1-4)
    public const LOCATION_FARMYARD = 'farmyard';
    public const LOCATION_KNIGHT_GUILD = 'knightGuild';
    public const LOCATION_MERCHANT_GUILD = 'merchantGuild';
    public const LOCATION_MONK_GUILD = 'monkGuild'; // locationArg = slot number (1-7)
    public const LOCATION_NOBLE_GUILD = 'nobleGuild'; // locationArg = slot number (1-6)

    // Debug only
    public const LOCATION_DEBUG_TEST = 'debugTest';

    #[ItemField(kind: ItemFieldKind::ID)]
    public int $id;

    #[ItemField(kind: ItemFieldKind::LOCATION, locationIndex: 0)]
    public string $location;

    #[ItemField(kind: ItemFieldKind::LOCATION, locationIndex: 1)]
    public int|string|null $locationArg;

    #[ItemField(kind: ItemFieldKind::ORDER)]
    public int $order;

    #[ItemField]
    public string $type;

    // Which side is up (seals/beads)
    #[ItemField]
    public int $state = 0;

    // Player color name, e.g. 'red'; null for neutral pieces
    #[ItemField]
    public ?string $playerColor = null;
}
