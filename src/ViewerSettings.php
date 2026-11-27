<?php /**  */
/**  */

/**
 *  ____                           _   _  ___
 * |  _ \ _ __ ___  ___  ___ _ __ | |_| |/ (_)_ __ ___
 * | |_) | '__/ _ \/ __|/ _ \ '_ \| __| ' /| | '_ ` _ \
 * |  __/| | |  __/\__ \  __/ | | | |_| . \| | | | | | |
 * |_|   |_|  \___||___/\___|_| |_|\__|_|\_\_|_| |_| |_|
 *
 * This program is free software: you can redistribute it and/or modify
 * it under the terms of the GNU Lesser General Public License as published by
 * the Free Software Foundation, either version 3 of the License, or
 * (at your option) any later version.
 *
 * @author  PresentKim (debe3721@gmail.com)
 * @link    https://github.com/PresentKim
 * @license https://www.gnu.org/licenses/lgpl-3.0 LGPL-3.0 License
 *
 *   (\ /)
 *  ( . .) ♥
 *  c(")(")
 *
 * @noinspection PhpUnused
 */

declare(strict_types=1);

namespace kim\present\growparticle;

use function array_fill_keys;
use function array_keys;
use function array_map;
use function is_array;
use function is_int;
use function is_string;
use function strtolower;

/**
 * The set of players who disabled the grow particle.
 * Players are identified by their XUID, or by their lowercase name when they have none (offline mode).
 */
final class ViewerSettings{

    /**
     * @var array<string, true>
     * @phpstan-var array<string, true>
     */
    private array $disabled = [];

    /** Returns the key that identifies a player: the XUID, or the lowercase name when the XUID is empty. */
    public static function keyOf(string $xuid, string $name) : string{
        return $xuid !== "" ? $xuid : "name:" . strtolower($name);
    }

    /**
     * Restores the settings from decoded JSON data (a list of keys), or returns null if it is not valid.
     */
    public static function fromJson(mixed $json) : ?self{
        if(!is_array($json)){
            return null;
        }
        $keys = [];
        foreach($json as $key){
            if(!is_string($key) && !is_int($key)){
                return null;
            }
            $keys[] = (string) $key;
        }

        $settings = new self();
        $settings->disabled = array_fill_keys($keys, true);
        return $settings;
    }

    /**
     * @return string[]
     * @phpstan-return list<string>
     */
    public function toList() : array{
        //PHP converts numeric string keys (such as XUIDs) to int, so convert them back
        return array_map('strval', array_keys($this->disabled));
    }

    public function isDisabled(string $key) : bool{
        return isset($this->disabled[$key]);
    }

    public function disable(string $key) : void{
        $this->disabled[$key] = true;
    }

    public function enable(string $key) : void{
        unset($this->disabled[$key]);
    }
}
