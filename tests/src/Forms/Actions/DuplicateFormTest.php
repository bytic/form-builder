<?php

namespace ByTIC\FormBuilder\Tests\Forms\Actions;

use ByTIC\FormBuilder\Forms\Actions\DuplicateForm;
use ByTIC\FormBuilder\Forms\Models\Form;
use ByTIC\FormBuilder\Tests\AbstractTest;
use Nip\Records\Collections\Collection;

class DuplicateFormTest extends AbstractTest
{
    public function testWithTenantSetsTheColumnsOfTheForm()
    {
        $copy = \Mockery::mock(Form::class)->makePartial();
        $copy->shouldReceive('save')->once();

        $form = \Mockery::mock(Form::class)->makePartial();
        $form->shouldReceive('duplicate')->andReturn($copy);
        $form->shouldReceive('getFormFields')->andReturn(new Collection());

        $tenant = \Mockery::mock();
        $tenant->id = 7;
        $tenant->shouldReceive('getManager->getMorphName')->andReturn('organizers');

        $result = DuplicateForm::for($form)->withTenant($tenant)->handle();

        self::assertSame($copy, $result);
        self::assertSame(7, $result->tenant_id);
        self::assertSame('organizers', $result->tenant);
    }
}
