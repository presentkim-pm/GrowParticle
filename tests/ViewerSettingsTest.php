<?php

declare(strict_types=1);

namespace kim\present\growparticle\tests;

use kim\present\growparticle\ViewerSettings;
use PHPUnit\Framework\TestCase;

final class ViewerSettingsTest extends TestCase{

    public function testKeyOfUsesXuidOrLowercaseName() : void{
        self::assertSame("2535412345678901", ViewerSettings::keyOf("2535412345678901", "Steve"));
        self::assertSame("name:steve", ViewerSettings::keyOf("", "Steve"));
        self::assertNotSame(ViewerSettings::keyOf("", "Alex"), ViewerSettings::keyOf("", "Steve"));
    }

    public function testDisableAndEnable() : void{
        $settings = new ViewerSettings();
        self::assertFalse($settings->isDisabled("a"));

        $settings->disable("a");
        self::assertTrue($settings->isDisabled("a"));
        self::assertFalse($settings->isDisabled("b"));

        $settings->enable("a");
        self::assertFalse($settings->isDisabled("a"));
    }

    public function testToListKeepsNumericKeysAsStrings() : void{
        $settings = new ViewerSettings();
        $settings->disable("2535412345678901");
        $settings->disable("name:steve");

        self::assertSame(["2535412345678901", "name:steve"], $settings->toList());
        self::assertSame('["2535412345678901","name:steve"]', json_encode($settings->toList()));
    }

    public function testRoundTripThroughJson() : void{
        $settings = new ViewerSettings();
        $settings->disable("2535412345678901");
        $settings->disable("name:steve");

        $restored = ViewerSettings::fromJson(json_decode(json_encode($settings->toList()), true));
        self::assertNotNull($restored);
        self::assertTrue($restored->isDisabled("2535412345678901"));
        self::assertTrue($restored->isDisabled("name:steve"));
        self::assertFalse($restored->isDisabled("other"));
    }

    public function testReadsLegacyDataFileWithIntegerXuids() : void{
        //Older versions wrote the numeric XUIDs as JSON numbers
        $restored = ViewerSettings::fromJson(json_decode("[\n    2535412345678901,\n    2535412345678902\n]", true));
        self::assertNotNull($restored);
        self::assertTrue($restored->isDisabled("2535412345678901"));
        self::assertTrue($restored->isDisabled("2535412345678902"));
    }

    public function testInvalidDataIsRejected() : void{
        self::assertNull(ViewerSettings::fromJson(null));
        self::assertNull(ViewerSettings::fromJson("text"));
        self::assertNull(ViewerSettings::fromJson([["nested"]]));
        self::assertNotNull(ViewerSettings::fromJson([]));
    }
}
