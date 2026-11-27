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

use pocketmine\command\Command;
use pocketmine\command\CommandSender;
use pocketmine\event\block\BlockGrowEvent;
use pocketmine\event\Listener;
use pocketmine\network\mcpe\protocol\SpawnParticleEffectPacket;
use pocketmine\network\mcpe\protocol\types\DimensionIds;
use pocketmine\player\Player;
use pocketmine\plugin\PluginBase;
use pocketmine\utils\SingletonTrait;
use pocketmine\utils\TextFormat;

use function file_exists;
use function file_get_contents;
use function file_put_contents;
use function is_dir;
use function json_decode;
use function json_encode;
use function mkdir;

use const JSON_PRETTY_PRINT;
use const JSON_UNESCAPED_UNICODE;

final class Main extends PluginBase implements Listener{
    use SingletonTrait;

    public const PARTICLE_NAME = "minecraft:crop_growth_emitter";

    private ViewerSettings $settings;

    /** Whether the data file exists but could not be read, so the saved data must not be overwritten */
    private bool $loadFailed = false;

    protected function onLoad() : void{
        self::$instance = $this;
    }

    protected function onEnable() : void{
        $this->settings = new ViewerSettings();
        $this->getServer()->getPluginManager()->registerEvents($this, $this);

        $dataFolder = $this->getDataFolder();
        if(!is_dir($dataFolder)){
            @mkdir($dataFolder);
        }

        $dataFile = $dataFolder . "disable_players.json";
        if(!file_exists($dataFile)){
            return;
        }

        $contents = file_get_contents($dataFile);
        $json = $contents === false ? null : json_decode($contents, true);
        $settings = ViewerSettings::fromJson($json);
        if($settings === null){
            $this->loadFailed = true;
            $this->getLogger()->error("Failed to read data file ($dataFile)");
            return;
        }
        $this->settings = $settings;
    }

    protected function onDisable() : void{
        if($this->loadFailed){
            return; //To avoid overwriting the data file that could not be read
        }
        $dataFolder = $this->getDataFolder();
        if(!is_dir($dataFolder)){
            @mkdir($dataFolder);
        }

        $dataFile = $dataFolder . "disable_players.json";
        $ret = file_put_contents($dataFile, json_encode($this->settings->toList(), JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
        if($ret === false){
            $this->getLogger()->error("Failed to save data file ($dataFile)");
        }
    }

    /** @priority MONITOR */
    public function onBlockGrow(BlockGrowEvent $event) : void{
        $pos = $event->getBlock()->getPosition();

        $pk = SpawnParticleEffectPacket::create(
            DimensionIds::OVERWORLD,
            -1,
            $pos->add(0.5, 0, 0.5),
            self::PARTICLE_NAME,
            null
        );

        foreach($pos->getWorld()->getViewersForPosition($pos) as $player){
            if($this->isViewer($player)){
                $player->getNetworkSession()->sendDataPacket($pk);
            }
        }
    }

    /** @param string[] $args */
    public function onCommand(CommandSender $sender, Command $command, string $label, array $args) : bool{
        if(!$sender instanceof Player){
            $sender->sendMessage(TextFormat::RED . "It can only be used in-game");
            return true;
        }

        if($this->isViewer($sender)){
            $this->disableParticle($sender);
            $sender->sendMessage(TextFormat::AQUA . "[GrowParticle] Disable grow particle");
        }else{
            $this->enableParticle($sender);
            $sender->sendMessage(TextFormat::AQUA . "[GrowParticle] Enable grow particle");
        }
        return true;
    }

    public function isViewer(Player $player) : bool{
        return !$this->settings->isDisabled(ViewerSettings::keyOf($player->getXuid(), $player->getName()));
    }

    public function disableParticle(Player $player) : void{
        $this->settings->disable(ViewerSettings::keyOf($player->getXuid(), $player->getName()));
    }

    public function enableParticle(Player $player) : void{
        $this->settings->enable(ViewerSettings::keyOf($player->getXuid(), $player->getName()));
    }
}
