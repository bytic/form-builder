<?php

namespace ByTIC\FormBuilder\Tests\Base\Models\AbstractModels;

use ByTIC\FormBuilder\Tests\AbstractTest;
use Nip\Records\AbstractModels\Record;

/**
 * Class RecordTest
 * @package KM42\Register\Tests\Unit\Models\AbstractModel
 */
abstract class RecordTest extends AbstractTest
{
//    use MockeryPHPUnitIntegration;

    /**
     * @var Record
     */
    protected $object;

    protected function registerDatabase()
    {
//        app();
    }
}
