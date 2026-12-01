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

use kim\present\hpr\thread\DirectoryWatchThread;
use kim\present\hpr\utils\FileUpdate;
use pocketmine\plugin\PluginBase;

final class Main extends PluginBase{

    private DirectoryWatchThread $thread;

    private int $notifierId = -1;

    private PluginConfig $pluginConfig;

    protected function onLoad() : void{
        $this->saveDefaultConfig();
        $this->pluginConfig = PluginConfig::fromConfig($this->getConfig());
    }

    protected function onEnable() : void{
        $server = $this->getServer();
        if($server->getPluginManager()->getPlugin("AutoRejoin") === null){
            $this->getLogger()->notice("Install AutoRejoin to bring the players back after the server restarts");
        }

        $sleeperHandlerEntry = $server->getTickSleeper()->addNotifier(function() use ($server) : void{
            if(!isset($this->thread)){
                return; // Already handled
            }

            $updatedFiles = igbinary_unserialize($this->thread->getSerializedFiles());

            $this->thread->shutdown();
            unset($this->thread);

            $logger = $this->getLogger();
            $logger->notice("Plugin file changes have been detected...");

            /**
             * @var string     $pathname updated file path
             * @var FileUpdate $update   file update type
             */
            foreach($updatedFiles as $pathname => $update){
                $logger->debug($update->describe($pathname));
            }
            $server->shutdown();
            // AutoRejoin transfers the players back while the server shuts down
        });

        $this->notifierId = $sleeperHandlerEntry->getNotifierId();
        $this->thread = new DirectoryWatchThread(
            path: $server->getPluginPath(),
            sleeperHandlerEntry: $sleeperHandlerEntry,
            checkInterval: $this->pluginConfig->checkInterval,
            quietPeriod: $this->pluginConfig->quietPeriod
        );
        $this->thread->start();
    }

    protected function onDisable() : void{
        if(isset($this->thread)){
            $this->thread->shutdown();
        }
        if($this->notifierId !== -1){
            $this->getServer()->getTickSleeper()->removeNotifier($this->notifierId);
        }
    }
}
