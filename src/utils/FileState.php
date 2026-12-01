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

namespace kim\present\hpr\utils;

/**
 * The state of a file in a directory scan. The hash is only recomputed when the size or modification time changes.
 */
final readonly class FileState{

    public function __construct(
        public int $size,
        public int $modifiedTime,
        /** SHA-256 hash of the content, an empty string if the file could not be read */
        public string $hash
    ){}

    /**
     * Returns whether the file looks unchanged from this state without reading its content
     */
    public function isSameStat(int $size, int $modifiedTime) : bool{
        return $this->size === $size && $this->modifiedTime === $modifiedTime;
    }
}
