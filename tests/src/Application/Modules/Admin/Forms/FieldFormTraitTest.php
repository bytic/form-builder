<?php

namespace ByTIC\FormBuilder\Tests\Application\Modules\Admin\Forms;

use ByTIC\FormBuilder\Application\Modules\Admin\Forms\FormFields\FormFieldsAdminForm;
use ByTIC\FormBuilder\FormFieldTypes\Types\Custom\Text;
use ByTIC\FormBuilder\Tests\AbstractTest;
use Mockery;

class FieldFormTraitTest extends AbstractTest
{
    public function test_saves_listing_without_filter()
    {
        $model = Mockery::mock();
        $model->shouldReceive('getType')->andReturn(new Text());

        $form = Mockery::mock(FormFieldsAdminForm::class)->makePartial()->shouldAllowMockingProtectedMethods();
        $form->shouldReceive('getModel')->andReturn($model);
        $form->shouldReceive('getElements')->andReturn([]);
        $form->shouldReceive('getFilterFlags')->andReturn([]);
        $form->shouldReceive('getElement')->with('listing')
            ->andReturn(Mockery::mock(['getValue' => ['public', 'admin']]));

        $form->saveToModel();

        self::assertSame('public,admin', $model->listing);
    }
}
