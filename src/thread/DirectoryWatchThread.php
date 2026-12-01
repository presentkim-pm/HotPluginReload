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

namespace kim\present\hpr\thread;

use kim\present\hpr\utils\FileHash;
use pocketmine\snooze\SleeperHandlerEntry;
use pocketmine\thread\Thread;

final class DirectoryWatchThread extends Thread{

    private string $serializedFiles = "";
    private bool $isRunning = true;

    public function __construct(
        private readonly string $path,
        private readonly SleeperHandlerEntry $sleeperHandlerEntry,
    ){}

    protected function onRun() : void{
        $originHashes = FileHash::dir($this->path);

        while($this->isRunning){
            $currentHashes = FileHash::dir($this->path, $originHashes);
            $updatedFiles = FileHash::diff($originHashes, $currentHashes);
            if(count($updatedFiles) > 0){
                $this->serializedFiles = igbinary_serialize($updatedFiles);

                $notifier = $this->sleeperHandlerEntry->createNotifier();
                $notifier->wakeupSleeper();
                break;
            }
            time_sleep_until(microtime(true) + 0.5);
        }
    }

    public function shutdown() : void{
        $this->synchronized(function() : void{
            $this->isRunning = false;
        });
    }

    public function getSerializedFiles() : string{
        return $this->serializedFiles;
    }
}
