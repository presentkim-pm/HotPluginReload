<?php

/**            __   _____
 *  _ __ ___ / _| |_   _|__  __ _ _ __ ___
 * | '__/ _ \ |_    | |/ _ \/ _` | '_ ` _ \
 * | | |  __/  _|   | |  __/ (_| | | | | | |
 * |_|  \___|_|     |_|\___|\__,_|_| |_| |_|
 *
 * This program is free software: you can redistribute it and/or modify
 * it under the terms of the GNU Lesser General Public License as published by
 * the Free Software Foundation, either version 3 of the License, or
 * (at your option) any later version.
 *
 * @author       ref-team
 * @link         https://github.com/refteams
 *
 *  &   ／l、
 *    （ﾟ､ ｡ ７
 *   　\、ﾞ ~ヽ   *
 *   　じしf_, )ノ
 *
 * @noinspection PhpUnused
 */

declare(strict_types=1);

namespace kim\present\hpr;

use pocketmine\utils\Config;

final readonly class PluginConfig{

    private function __construct(
        /** Seconds between two checks of the plugins directory */
        public float $checkInterval,
        /** Seconds the files must stay unchanged after a change before the server restarts */
        public float $quietPeriod
    ){}

    public static function fromConfig(Config $config) : self{
        $checkInterval = (float) $config->get("check-interval", 1.0);
        $quietPeriod = (float) $config->get("quiet-period", 3.0);
        if($checkInterval <= 0){
            throw new \InvalidArgumentException("check-interval must be greater than 0, got $checkInterval");
        }
        if($quietPeriod < 0){
            throw new \InvalidArgumentException("quiet-period must not be negative, got $quietPeriod");
        }
        return new self($checkInterval, $quietPeriod);
    }
}
