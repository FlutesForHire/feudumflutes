<?php

/**
 *------
 * BGA framework: Gregory Isabelli & Emmanuel Colin & BoardGameArena
 * FeudumFlutes implementation : © <Your name here> <Your email address here>
 *
 * This code has been produced on the BGA studio platform for use on http://boardgamearena.com.
 * See http://en.boardgamearena.com/#!doc/Studio for more information.
 * -----
 *
 * Game.php
 *
 * This is the main file for your game logic.
 *
 * In this PHP file, you are going to defines the rules of the game.
 */

declare(strict_types=1);

namespace Bga\Games\FeudumFlutes;

use Bga\Games\FeudumFlutes\States\PlayerTurn;
use Bga\GameFramework\Components\Counters\PlayerCounter;
use Override;

class Game extends \Bga\GameFramework\Table
{
    /* Make sure to update colors in feudumflutes.css and gameinfos.jsonc if changed here. */
    private const COLOR_RED = 'a03f3d';
    private const COLOR_GREEN = '636745';
    private const COLOR_BLUE = '586195';
    private const COLOR_YELLOW = 'c7b14b';
    private const COLOR_MAGENTA = 'a25c90';
    private const COLOR_PEWTER = '757164'; // sixth color (Windmills & Catapults). Also used for gray preference

    /* Color names used in CSS classes (e.g. pawn-red, --player-color-red). */
    private const COLOR_NAMES = [
        self::COLOR_RED => 'red',
        self::COLOR_GREEN => 'green',
        self::COLOR_BLUE => 'blue',
        self::COLOR_YELLOW => 'yellow',
        self::COLOR_MAGENTA => 'magenta',
        self::COLOR_PEWTER => 'pewter',
    ];

    public static array $CARD_TYPES;

    /** @var PlayerCounter[] one counter per resource, keyed by ResourceData::RESOURCE_ value */
    public array $resourceCounters = [];

    /**
     * Your global variables labels:
     *
     * Here, you can assign labels to global variables you are using for this game. You can use any number of global
     * variables with IDs between 10 and 99. If you want to store any type instead of int, use $this->globals instead.
     *
     * NOTE: afterward, you can get/set the global variables with `getGameStateValue`, `setGameStateInitialValue` or
     * `setGameStateValue` functions.
     */
    public function __construct()
    {
        parent::__construct();

        foreach (ResourceData::ALL_RESOURCES as $resource) {
            $this->resourceCounters[$resource] = $this->bga->counterFactory->createPlayerCounter($resource);
        }

        self::$CARD_TYPES = [
            1 => [
                "card_name" => clienttranslate('Troll'), // ...
            ],
            2 => [
                "card_name" => clienttranslate('Goblin'), // ...
            ],
            // ...
        ];

        /* example of notification decorator.
        // automatically complete notification args when needed
        $this->bga->notify->addDecorator(function(string $message, array $args) {
            if (isset($args['player_id']) && !isset($args['player_name']) && str_contains($message, '${player_name}')) {
                $args['player_name'] = $this->getPlayerNameById($args['player_id']);
            }

            if (isset($args['card_id']) && !isset($args['card_name']) && str_contains($message, '${card_name}')) {
                $args['card_name'] = self::$CARD_TYPES[$args['card_id']]['card_name'];
                $args['i18n'][] = ['card_name'];
            }

            return $args;
        });*/
    }

    /**
     * Compute and return the current game progression.
     *
     * The number returned must be an integer between 0 and 100.
     *
     * This method is called each time we are in a game state with the "updateGameProgression" property set to true.
     *
     * @return int
     */
    public function getGameProgression()
    {
        // TODO: compute and return the game progression

        return 0;
    }

    /**
     * Migrate database.
     *
     * You don't have to care about this until your game has been published on BGA. Once your game is on BGA, this
     * method is called everytime the system detects a game running with your old database scheme. In this case, if you
     * change your database scheme, you just have to apply the needed changes in order to update the game database and
     * allow the game to continue to run with your new version.
     *
     * @param int $from_version
     * @return void
     */
    public function upgradeTableDb($from_version)
    {
        //       if ($from_version <= 1404301345)
        //       {
        //            // ! important ! Use `DBPREFIX_<table_name>` for all tables
        //
        //            $sql = "ALTER TABLE `DBPREFIX_xxxxxxx` ....";
        //            $this->applyDbUpgradeToAllDB( $sql );
        //       }
        //
        //       if ($from_version <= 1405061421)
        //       {
        //            // ! important ! Use `DBPREFIX_<table_name>` for all tables
        //
        //            $sql = "CREATE TABLE `DBPREFIX_xxxxxxx` ....";
        //            $this->applyDbUpgradeToAllDB( $sql );
        //       }
    }

    /*
     * Gather all information about current game situation (visible by the current player).
     *
     * The method is called each time the game interface is displayed to a player, i.e.:
     *
     * - when the game starts
     * - when a player refreshes the game page (F5)
     */
    protected function getAllDatas(int $currentPlayerId): array
    {
        $result = [];
        // WARNING: We must only return information visible by the current player (using $currentPlayerId).

        // Get information about players.
        // NOTE: you can retrieve some extra field you added for "player" table in `dbmodel.sql` if you need it.
        $result["players"] = $this->getCollectionFromDb(
            "SELECT `player_id` AS `id`, `player_score` AS `score`, `player_color` AS `color` FROM `player`"
        );

        foreach ($result['players'] as $playerId => $player) {
            $result['players'][$playerId]['colorName'] = self::COLOR_NAMES[$player['color']];
        }

        foreach ($this->resourceCounters as $counter) {
            $counter->fillResult($result);
        }

        // Resource names in panel order, so the client doesn't keep its own copy of the list.
        $result['resources'] = ResourceData::ALL_RESOURCES;

        return $result;
    }

    /**
     * This method is called only once, when a new game is launched. In this method, you must setup the game
     *  according to the game rules, so that the game is ready to be played.
     */
    protected function setupNewGame($players, $options = [])
    {
        foreach ($this->resourceCounters as $resource => $counter) {
            $counter->initDb(array_keys($players), initialValue: ResourceData::STARTING_AMOUNTS[$resource]);
        }

        // Set the colors of the players with HTML color code. The default below is red/green/blue/orange/brown. The
        // number of colors defined here must correspond to the maximum number of players allowed for the gams.
        $gameinfos = $this->getGameinfos();
        $default_colors = $gameinfos['player_colors'];

        foreach ($players as $player_id => $player) {
            // Now you can access both $player_id and $player array
            $query_values[] = vsprintf("(%s, '%s', '%s')", [
                $player_id,
                array_shift($default_colors),
                addslashes($player["player_name"]),
            ]);
        }

        // Create players based on generic information.
        //
        // NOTE: You can add extra field on player table in the database (see dbmodel.sql) and initialize
        // additional fields directly here.
        static::DbQuery(
            sprintf(
                "INSERT INTO `player` (`player_id`, `player_color`, `player_name`) VALUES %s",
                implode(",", $query_values)
            )
        );

        $this->reattributeColorsBasedOnPreferences($players, $gameinfos["player_colors"]);
        $this->reloadPlayersBasicInfos();

        // Init global values with their initial values.

        // Init game statistics.
        //
        // NOTE: statistics used in this file must be defined in your `stats.inc.php` file.

        // Dummy content.
        // $this->tableStats->init('table_teststat1', 0);
        // $this->playerStats->init('player_teststat1', 0);

        // TODO: Setup the initial game situation here.

        // Activate first player once everything has been initialized and ready.
        $this->activeNextPlayer();

        return PlayerTurn::class;
    }

    /**
     * Maps BGA favorite colors to the game's player colors.
     * Called from reattributeColorsBasedOnPreferences() in setupNewGame()
     */
    #[Override]
    public function getSpecificColorPairings(): array
    {
        return [
            'ff0000' /* Red */          => self::COLOR_RED,
            'f07f16' /* Orange */       => self::COLOR_RED,
            '008000' /* Green */        => self::COLOR_GREEN,
            'bdd002' /* Khaki green */  => self::COLOR_GREEN,
            '0000ff' /* Blue */         => self::COLOR_BLUE,
            '72c3b1' /* Cyan */         => self::COLOR_BLUE,
            'ffa500' /* Yellow */       => self::COLOR_YELLOW,
            '982fff' /* Purple */       => self::COLOR_MAGENTA,
            'e94190' /* Pink */         => self::COLOR_MAGENTA,
            '7b7b7b' /* Gray */         => self::COLOR_PEWTER,
        ];
    }

    // Token helpers
    /** Returns every token at $location, keyed by token id. */
    public function getTokens(string $location): array
    {
        $sql = "SELECT `token_id` AS `id`, "
            . "`token_type` AS `type`, "
            . "`token_player_color` AS `playerColor`, "
            . "`token_location` AS `location`, "
            . "`token_location_arg` AS `locationArg`, "
            . "`token_state` AS `state` "
            . "FROM `token` "
            . "WHERE `token_location` = '" . $this->escapeStringForDB($location) . "'";

        return $this->getCollectionFromDb($sql);
    }

    /** Moves $tokenId to $location, optionally setting $locationArg. */
    public function moveToken(int $tokenId, string $location, int $locationArg = 0): void
    {
        $sql = "UPDATE `token` "
            . "SET `token_location` = '" . $this->escapeStringForDB($location) . "', "
            . "`token_location_arg` = " . $locationArg . " "
            . "WHERE `token_id` = " . $tokenId;

        $this->DbQuery($sql);
    }

    /** Returns how many of $type are in $location. */
    public function countIn(string $location, string $type): int
    {
        // TODO: Add filter for playerColor (used for influence tokens)
        $sql = "SELECT COUNT(*) FROM `token` "
            . "WHERE `token_location` = '" . $this->escapeStringForDB($location) . "' "
            . "AND `token_type` = '" . $this->escapeStringForDB($type) . "'";

        return (int) $this->getUniqueValueFromDB($sql);
    }

    /** Moves $quantity of $type from $fromLocation to $toLocation. */
    public function moveTokensOfType(string $type, string $fromLocation, string $toLocation, int $quantity): void
    {
        // TODO: Add filter for playerColor (used for influence tokens)
        if ($quantity < 0) {
            throw new \Bga\GameFramework\SystemException("moveTokensOfType trying to move invalid quantity (" . $quantity . ")");
        }
        $available = $this->countIn($fromLocation, $type);
        if ($available < $quantity) {
            throw new \Bga\GameFramework\SystemException("moveTokensOfType: wanted " . $quantity . " " . $type . " from " . $fromLocation . ", only " . $available . " there");
        }

        $sql = "UPDATE `token` "
            . "SET `token_location` = '" . $this->escapeStringForDB($toLocation) . "', "
            . "`token_location_arg` = 0 "
            . "WHERE `token_location` = '" . $this->escapeStringForDB($fromLocation) . "' "
            . "AND `token_type` = '" . $this->escapeStringForDB($type) . "' "
            . "LIMIT " . $quantity;

        $this->DbQuery($sql);
    }

    /** Tells every player's client that token $tokenId moved to $location. */
    public function notifyTokenMoved(int $tokenId, string $location, int $locationArg = 0): void
    {
        $this->bga->notify->all("tokenMoved", '', [
            'id' => $tokenId,
            'location' => $location,
            'locationArg' => $locationArg,
        ]);
    }

    /**
     * Example of debug function.
     * Here, jump to a state you want to test (by default, jump to next player state)
     * You can trigger it on Studio using the Debug button on the right of the top bar.
     */
    public function debug_goToState(int $state = 3)
    {
        $this->gamestate->jumpToState($state);
    }

    /** Creates one food token in the supply, moves it to 'debugTest' and notifies the clients. */
    public function debug_moveTestToken(): void
    {
        $sql = "INSERT INTO `token` (`token_type`, `token_location`) "
            . "VALUES ('" . $this->escapeStringForDB(ResourceData::RESOURCE_FOOD) . "', "
            . "'" . $this->escapeStringForDB('supply') . "')";
        $this->DbQuery($sql);

        $tokenId = (int) $this->DbGetLastId();

        $this->moveToken($tokenId, 'debugTest');
        $this->notifyTokenMoved($tokenId, 'debugTest');
    }

    /*
    Another example of debug function, to easily create situations you want to test.
    Here, put a card you want to test in your hand (assuming you use the Deck component).

    public function debug_setCardInHand(int $cardType, int $playerId) {
        $card = array_values($this->cards->getCardsOfType($cardType))[0];
        $this->cards->moveCard($card['id'], 'hand', $playerId);
    }
    */
}
