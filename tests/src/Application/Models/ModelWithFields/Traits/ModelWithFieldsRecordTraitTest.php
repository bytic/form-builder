<?php

namespace ByTIC\FormBuilder\Tests\Application\Models\ModelWithFields\Traits;

use ByTIC\FormBuilder\Tests\AbstractTest;
use ByTIC\FormBuilder\Tests\Fixtures\Application\Models\Fields\FormField;
use ByTIC\FormBuilder\Tests\Fixtures\Application\Models\Fields\FormFields;
use ByTIC\FormBuilder\Tests\Fixtures\Application\Models\ModelWithFields\ModelWithFieldsRecord;
use Mockery;
use Nip\Collections\Collection;
use Nip\Records\Relations\HasMany;

/**
 * Class ModelWithFieldsRecordTraitTest.
 */
class ModelWithFieldsRecordTraitTest extends AbstractTest
{
    public function testGetFormFieldsWithRecord()
    {
        $model = Mockery::mock(ModelWithFieldsRecord::class)->makePartial();
        $model->shouldAllowMockingProtectedMethods();

        $relation = new HasMany();
        $relation->setItem($model);
        $relation->setResults(new Collection([1]));
        $relation->setWith(FormFields::instance());

        $model->shouldReceive('getFormFieldsRelation')->andReturn($relation);

        $fields = $model->getFormFields();

        self::assertCount(1, $fields);
    }

    public function testInitDefaultFormFields()
    {
        $model = Mockery::mock(ModelWithFieldsRecord::class)->makePartial();
        $model->shouldAllowMockingProtectedMethods();
        $model->shouldReceive('isInDB')->andReturn(true);

        $field = Mockery::mock(FormField::class);
        $field->shouldReceive('setType')->with('checkbox')->once();
        $field->shouldReceive('setType')->with('select')->once();
        $field->shouldReceive('populateFromParent')->with($model)->twice();
        $field->shouldReceive('populateFromType')->twice();
        $field->shouldReceive('insert')->twice();

        $fieldsManager = Mockery::mock(FormFields::class);
        $fieldsManager->shouldReceive('getNew')->andReturn($field);

        $relation = Mockery::mock(HasMany::class);
        $relation->shouldReceive('getResults')->andReturn(new Collection());
        $relation->shouldReceive('getWith')->andReturn($fieldsManager);
        $model->shouldReceive('getFormFieldsRelation')->andReturn($relation);

        self::assertCount(2, $model->getFormFields());
    }
}
