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
    public const LOCATION_SUPPLY = 'supply';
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
