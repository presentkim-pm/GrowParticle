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

use kim\present\lib\command\BaseCommand;
use kim\present\lib\command\completion\CompletionRegistry;
use kim\present\lib\command\config\CommandConfigData;
use kim\present\lib\command\constraint\InGameConstraint;
use kim\present\lib\command\enum\Enum;
use kim\present\lib\command\overload\Overload;
use kim\present\lib\command\parameter\defaults\EnumParameter;
use kim\present\lib\command\translator\ClosureMessageTranslator;
use kim\present\libmultilingual\traits\MultilingualPluginTrait;
use kim\present\utils\playsound\FeedbackPreferences;
use kim\present\utils\playsound\FeedbackSounds;
use pocketmine\command\CommandSender;
use pocketmine\event\block\BlockGrowEvent;
use pocketmine\event\Listener;
use pocketmine\network\mcpe\protocol\SpawnParticleEffectPacket;
use pocketmine\network\mcpe\protocol\types\DimensionIds;
use pocketmine\player\Player;
use pocketmine\plugin\PluginBase;
use pocketmine\utils\SingletonTrait;

use function file_exists;
use function file_get_contents;
use function file_put_contents;
use function is_bool;
use function is_dir;
use function json_decode;
use function json_encode;
use function mkdir;

use const JSON_PRETTY_PRINT;
use const JSON_UNESCAPED_UNICODE;

final class Main extends PluginBase implements Listener{
    use MultilingualPluginTrait;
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
        $this->registerCommand();
        FeedbackPreferences::registerCommand($this);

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

    private function registerCommand() : void{
        CompletionRegistry::getInstance()->activate($this);

        $command = new BaseCommand(
            "growparticle",
            $this,
            new CommandConfigData("growparticle", ["name" => "growparticle", "permission" => true]),
            new ClosureMessageTranslator(function(string $id, array $params, ?CommandSender $sender) : ?string{
                $translated = $this->translate($id, $params, $sender);
                return $translated === $id ? null : $translated; //null falls back to the default message of libcommand
            })
        );
        $command->addConstraint(new InGameConstraint());

        // /growparticle [on|off] : toggles when the state is omitted
        $command->addOverload((new Overload($command))
            ->addParameter(new EnumParameter("state", true, new Enum("on|off", ["on" => true, "off" => false])))
            ->setHandler(function(CommandSender $sender, array $args) : bool{
                if($sender instanceof Player){
                    $state = $args["state"] ?? null;
                    $this->setViewer($sender, is_bool($state) ? $state : !$this->isViewer($sender));
                }
                return true;
            })
        );

        $this->getServer()->getCommandMap()->register($this->getName(), $command);
    }

    /** Sets whether the player sees the particle, and tells the player on the action bar */
    private function setViewer(Player $player, bool $enable) : void{
        if($enable){
            $this->enableParticle($player);
        }else{
            $this->disableParticle($player);
        }
        $player->sendActionBarMessage($this->translate($enable ? "growparticle.enabled" : "growparticle.disabled", [], $player));
        ($enable ? FeedbackSounds::toggleOn() : FeedbackSounds::toggleOff())->send($player);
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
