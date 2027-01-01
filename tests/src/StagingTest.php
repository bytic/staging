<?php

namespace Nip\Staging\Tests;

use Nip\Config\Config;
use Nip\Staging\Stage\Stage;
use Nip\Staging\Staging;

/**
 * Class StagingTest
 * @package Nip\Tests
 */
class StagingTest extends AbstractTest
{
    /**
     * @var Staging
     */
    protected $object;

    public function testIsInPublicStages()
    {
        foreach (['production', 'staging', 'demo'] as $stage) {
            static::assertTrue($this->object->isInPublicStages($stage));
        }
        static::assertFalse($this->object->isInPublicStages('local'));
        static::assertFalse($this->object->isInPublicStages('localhost'));
    }

    public function testIsInTestingStages()
    {
        foreach (['local', 'test'] as $stage) {
            static::assertTrue($this->object->isInTestingStages($stage));
            static::assertFalse($this->object->isInPublicStages($stage));
        }
        static::assertFalse($this->object->isInTestingStages('production'));
    }

    public function testNewStageProduction()
    {
        $stageName = 'production';
        $newStage = $this->object->newStage($stageName);

        $config = new Config(['STAGE' => ['type' => 'production']]);
        $newStage->setConfig($config);

        static::assertInstanceOf(Stage::class, $newStage);
        static::assertEquals($stageName, $newStage->getName());
        static::assertTrue($newStage->inProduction());
        static::assertTrue($newStage->isPublic());
    }

    // tests

    public function testNewStageLocal()
    {
        $stageName = 'local';
        $newStage = $this->object->newStage($stageName);

        static::assertInstanceOf(Stage::class, $newStage);
        static::assertEquals($stageName, $newStage->getName());
        static::assertFalse($newStage->inProduction());
        static::assertFalse($newStage->isPublic());
    }

    protected function setUp(): void
    {
        parent::setUp();
        $this->object = new Staging();
    }
}
