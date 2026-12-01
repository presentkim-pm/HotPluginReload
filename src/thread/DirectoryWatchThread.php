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
        /** Seconds between two checks of the directory */
        private readonly float $checkInterval = 1.0,
        /** Seconds the files must stay unchanged after a change before the server is notified */
        private readonly float $quietPeriod = 3.0
    ){}

    protected function onRun() : void{
        $originHashes = FileHash::dir($this->path);
        $lastHashes = $originHashes;
        $lastChangedAt = null;
        while($this->sleep($this->checkInterval)){
            $currentHashes = FileHash::dir($this->path, $lastHashes);
            if(count(FileHash::diff($lastHashes, $currentHashes)) > 0){
                // A file is still being written (an upload or a build), wait until it settles
                $lastChangedAt = microtime(true);
            }
            $lastHashes = $currentHashes;
            if($lastChangedAt === null || microtime(true) - $lastChangedAt < $this->quietPeriod){
                continue;
            }

            $updatedFiles = FileHash::diff($originHashes, $currentHashes);
            if(count($updatedFiles) === 0){
                $lastChangedAt = null; // The changes were reverted
                continue;
            }

            $this->serializedFiles = igbinary_serialize($updatedFiles);
            $this->sleeperHandlerEntry->createNotifier()->wakeupSleeper();
            break;
        }
    }

    /**
     * Waits for the given seconds or until the thread is shut down
     *
     * @return bool whether the thread is still running
     */
    private function sleep(float $seconds) : bool{
        return $this->synchronized(function() use ($seconds) : bool{
            if($this->isRunning){
                $this->wait((int) ($seconds * 1_000_000));
            }
            return $this->isRunning;
        });
    }

    public function shutdown() : void{
        $this->synchronized(function() : void{
            $this->isRunning = false;
            $this->notify();
        });
    }

    public function getSerializedFiles() : string{
        return $this->serializedFiles;
    }
}
