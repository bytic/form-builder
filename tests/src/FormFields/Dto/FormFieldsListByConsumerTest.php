<?php

namespace ByTIC\FormBuilder\Tests\FormFields\Dto;

use ByTIC\FormBuilder\FormFieldTypes\Dto\FormFieldsList;
use ByTIC\FormBuilder\FormFieldTypes\Dto\FormFieldsListByConsumer;
use ByTIC\FormBuilder\FormFieldTypes\Types\Custom\Checkbox;
use PHPUnit\Framework\TestCase;

class FormFieldsListByConsumerTest extends TestCase
{
    public function testKeepsOneListForEachConsumer()
    {
        $list = new FormFieldsListByConsumer();
        $list->addForConsumer(new Checkbox(), 'consumer');

        self::assertInstanceOf(FormFieldsList::class, $list->forConsumer('consumer'));
        self::assertCount(1, $list->forConsumer('consumer')->all());
        self::assertCount(0, $list->forConsumer('other')->all());
    }

    /**
     * A list from the cache would hide changes of the field types in the configuration.
     */
    public function testNewInstanceStartsEmpty()
    {
        $list = new FormFieldsListByConsumer();
        $list->addForConsumer(new Checkbox(), 'consumer');
        unset($list);

        $list = new FormFieldsListByConsumer();
        self::assertCount(0, $list->forConsumer('consumer')->all());
    }
}
