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
use Bga\GameFramework\Components\ItemManager\ItemLocation;
use Bga\GameFramework\Components\ItemManager\ItemManager;
use Bga\GameFramework\UserException;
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

    /** Every physical piece except cards. */
    public ItemManager $tokens;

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

        $this->tokens = $this->bga->itemManagerFactory->createItemManager(Token::class, locations: [
            // General Supply and Draw Locations
            new ItemLocation(Token::LOCATION_SUPPLY),
            new ItemLocation(Token::LOCATION_HAVERSACK, randomPick: true),
            new ItemLocation(Token::LOCATION_BEAD_SUPPLY, randomPick: true),
            // Player Locations
            new ItemLocation(Token::LOCATION_PLAYER),
            new ItemLocation(Token::LOCATION_BARREL),
            // Map Locations
            new ItemLocation(Token::LOCATION_MAP),
            // Guild Locations
            new ItemLocation(Token::LOCATION_ALCHEMIST_GUILD),
            new ItemLocation(Token::LOCATION_CHICKENS),
            new ItemLocation(Token::LOCATION_FARMYARD),
            new ItemLocation(Token::LOCATION_KNIGHT_GUILD),
            new ItemLocation(Token::LOCATION_MERCHANT_GUILD),
            new ItemLocation(Token::LOCATION_MONK_GUILD),
            new ItemLocation(Token::LOCATION_NOBLE_GUILD),
            // Debug only
            new ItemLocation(Token::LOCATION_DEBUG_TEST),
        ]);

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

        foreach ($result['players'] as $playerId => $player) {
            $playerIdString = (string) $playerId;

            foreach (ResourceData::ALL_RESOURCES as $resource) {
                if ($resource === ResourceData::RESOURCE_WINE) {
                    $count = $this->countIn(ResourceData::RESOURCE_SULFUR, Token::LOCATION_BARREL, $playerIdString);
                } else {
                    $count = $this->countIn($resource, Token::LOCATION_PLAYER, $playerIdString);
                }
                $result['players'][$playerId][$resource] = $count;
            }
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
        $this->tokens->initDb();
        $this->createBoxContents();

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
        $this->giveStartingSupplies();

        // Activate first player once everything has been initialized and ready.
        $this->activeNextPlayer();

        return PlayerTurn::class;
    }

    /** Creates every token in the box, in the general supply. */
    private function createBoxContents(): void
    {
        $newTokens = [];

        // Goods and shillings
        foreach (ResourceData::BOX_COUNTS as $type => $count) {
            for ($i = 0; $i < $count; $i++) {
                $newTokens[] = [
                    'location' => Token::LOCATION_SUPPLY,
                    'type' => $type,
                ];
            }
        }

        // Influence markers
        foreach (self::COLOR_NAMES as $colorName) {
            for ($i = 0; $i < ResourceData::INFLUENCE_PER_COLOR; $i++) {
                $newTokens[] = [
                    'location' => Token::LOCATION_SUPPLY,
                    'type' => ResourceData::RESOURCE_INFLUENCE,
                    'playerColor' => $colorName,
                ];
            }
        }

        $this->tokens->createItems($newTokens);
    }

    /**
     * Moves each player's starting food, shillings, and influence from
     * the general supply to their personal supply
     */
    private function giveStartingSupplies(): void
    {
        $players = $this->loadPlayersBasicInfos();

        foreach ($players as $playerId => $player) {
            $colorName = self::COLOR_NAMES[$player['player_color']];
            $playerSupply = [Token::LOCATION_PLAYER, (string) $playerId];

            foreach (ResourceData::STARTING_AMOUNTS as $type => $amount) {
                if ($amount === 0) {
                    continue; // This resource starts empty
                }

                $filters = ['location' => Token::LOCATION_SUPPLY, 'type' => $type];
                if ($type === ResourceData::RESOURCE_INFLUENCE) {
                    $filters['playerColor'] = $colorName;
                }

                $startingTokens = $this->tokens->getItemsByFieldNames($filters, limit: $amount);
                $this->tokens->moveItems($startingTokens, $playerSupply);
            }
        }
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

    /** Returns how many of $type are in $location (and $locationArg, if provided). */
    public function countIn(string $type, string $location, ?string $locationArg = null): int
    {
        // TODO: Add filter for playerColor (used for influence tokens)
        $filters = ['type' => $type, 'location' => $location];
        if ($locationArg !== null) {
            $filters['locationArg'] = $locationArg;
        }

        return count($this->tokens->getItemsByFieldNames($filters)->values());
    }

    /**
     * Moves $tokens to $toLocation (and $toLocationArg, if provided) and notifies players' clients what has been moved.
     *
     * @param Token[] $tokens
     */
    public function moveTokensAndNotify(array $tokens, string $toLocation, ?string $toLocationArg = null): void
    {
        $movedTokens = [];
        foreach ($tokens as $token) {
            $movedTokens[] = [
                'id' => $token->id,
                'type' => $token->type,
                'playerColor' => $token->playerColor,
                'fromLocation' => $token->location,
                'fromLocationArg' => $token->locationArg,
            ];
        }

        if ($toLocationArg !== null) {
            $to = [$toLocation, $toLocationArg];
        } else {
            $to = $toLocation;
        }

        $this->tokens->moveItems($tokens, $to);

        $this->bga->notify->all("tokensMoved", '', [
            'tokens' => $movedTokens,
            'toLocation' => $toLocation,
            'toLocationArg' => $toLocationArg,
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
        $this->tokens->createItems([
            ['location' => Token::LOCATION_SUPPLY, 'type' => ResourceData::RESOURCE_FOOD],
        ]);

        $token = $this->tokens->getItemOnTop(Token::LOCATION_SUPPLY);

        $this->moveTokensAndNotify([$token], Token::LOCATION_DEBUG_TEST);
    }

    /** Moves $amount food from the supply to the current player. */
    public function debug_giveFood(int $amount = 1): void
    {
        if ($amount <= 0) {
            throw new UserException('Amount must be at least one');
        }

        $playerId = (int) $this->getCurrentPlayerId();
        $filters = [
            'location' => Token::LOCATION_SUPPLY,
            'type' => ResourceData::RESOURCE_FOOD,
        ];
        $food = $this->tokens->getItemsByFieldNames($filters, limit: $amount)->values();

        $this->moveTokensAndNotify($food, Token::LOCATION_PLAYER, (string) $playerId);
    }

    /** Moves $amount food from the current player back to the supply. */
    public function debug_returnFood(int $amount = 1): void
    {
        if ($amount <= 0) {
            throw new UserException('Amount must be at least one');
        }

        $playerId = (int) $this->getCurrentPlayerId();
        $filters = [
            'location' => Token::LOCATION_PLAYER,
            'locationArg' => (string) $playerId,
            'type' => ResourceData::RESOURCE_FOOD,
        ];
        $food = $this->tokens->getItemsByFieldNames($filters, limit: $amount)->values();

        $this->moveTokensAndNotify($food, Token::LOCATION_SUPPLY);
    }

    /** Gives the player $amount Sulfur, then immediately moves it to their barrel for wine. */
    public function debug_makeWine(int $amount = 1): void
    {
        if ($amount <= 0) {
            throw new UserException('Amount must be at least one');
        }

        $playerId = (int) $this->getCurrentPlayerId();

        // First, give the player $amount of Sulfur
        $filters = ['location' => Token::LOCATION_SUPPLY, 'type' => ResourceData::RESOURCE_SULFUR];
        $sulfur = $this->tokens->getItemsByFieldNames($filters, limit: $amount)->values();

        $this->moveTokensAndNotify($sulfur, Token::LOCATION_PLAYER, (string) $playerId);

        // Then, turn it into Wine by moving it to their barrel
        $filters = [
            'location' => Token::LOCATION_PLAYER,
            'locationArg' => (string) $playerId,
            'type' => ResourceData::RESOURCE_SULFUR,
        ];
        $sulfurToStore = $this->tokens->getItemsByFieldNames($filters, limit: $amount)->values();

        $this->moveTokensAndNotify($sulfurToStore, Token::LOCATION_BARREL, (string) $playerId);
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
