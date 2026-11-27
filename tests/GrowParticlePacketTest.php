<?php

declare(strict_types=1);

namespace kim\present\growparticle\tests;

use kim\present\growparticle\Main;
use pmmp\encoding\ByteBufferReader;
use pmmp\encoding\ByteBufferWriter;
use PHPUnit\Framework\TestCase;
use pocketmine\math\Vector3;
use pocketmine\network\mcpe\protocol\SpawnParticleEffectPacket;
use pocketmine\network\mcpe\protocol\types\DimensionIds;

final class GrowParticlePacketTest extends TestCase{

    public function testParticlePacketSurvivesEncodeAndDecode() : void{
        $packet = SpawnParticleEffectPacket::create(DimensionIds::OVERWORLD, -1, new Vector3(10.5, 64, -19.5), Main::PARTICLE_NAME, null);

        $out = new ByteBufferWriter();
        $packet->encode($out);

        $copy = new SpawnParticleEffectPacket();
        $in = new ByteBufferReader($out->getData());
        $copy->decode($in);

        self::assertSame(0, $in->getUnreadLength());
        self::assertSame(Main::PARTICLE_NAME, $copy->particleName);
        self::assertSame(DimensionIds::OVERWORLD, $copy->dimensionId);
        self::assertSame(-1, $copy->actorUniqueId);
        self::assertSame(10.5, $copy->position->x);
        self::assertSame(64.0, $copy->position->y);
        self::assertSame(-19.5, $copy->position->z);
        self::assertNull($copy->molangVariablesJson);
    }
}
