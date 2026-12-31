<?php

namespace ByTIC\FormBuilder\Tests\FormFields\Dto;

use ByTIC\FormBuilder\FormFields\Dto\FormFieldsDesigner;
use ByTIC\FormBuilder\FormFieldTypes\Types\Custom\Checkbox;
use PHPUnit\Framework\TestCase;

class FormFieldsDesignerTest extends TestCase
{
    public function testConsumerWithoutRoles()
    {
        $designer = new FormFieldsDesigner();
        $designer->setRoles(null);
        self::assertSame([FormFieldsDesigner::ROLE_DEFAULT], $designer->getRoles());

        $designer->addAvailable(new Checkbox(), FormFieldsDesigner::ROLE_DEFAULT);
        self::assertSame([FormFieldsDesigner::ROLE_DEFAULT], $designer->getRoles());
        self::assertCount(1, $designer->getAvailable(FormFieldsDesigner::ROLE_DEFAULT)->all());
    }
}
