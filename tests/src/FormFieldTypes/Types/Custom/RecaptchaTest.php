<?php

namespace ByTIC\FormBuilder\Tests\FormFieldTypes\Types\Custom;

use ByTIC\FormBuilder\FormFieldTypes\Types\Custom\Recaptcha;
use ByTIC\OmniCaptcha\Adapters\AdapterInterface;
use ByTIC\OmniCaptcha\CaptchaManager;
use ByTIC\OmniCaptcha\Forms\Elements\OmniCaptcha;
use ByTIC\OmniCaptcha\Utility\Captcha;
use PHPUnit\Framework\TestCase;

class RecaptchaTest extends TestCase
{
    protected function tearDown(): void
    {
        Captcha::setManager(null);
        \Mockery::close();
        parent::tearDown();
    }

    public function testAddFormInputUsesOmniCaptcha()
    {
        $adapter = \Mockery::mock(AdapterInterface::class);
        $adapter->shouldReceive('render')->andReturn('<div class="captcha"></div>');
        Captcha::setManager(new CaptchaManager([], $adapter));

        $form = new \Nip_Form();
        $type = new Recaptcha();
        $input = $type->addFormInput($form);

        self::assertInstanceOf(OmniCaptcha::class, $input);
        self::assertSame($input, $form->getElement($type->getFormName()));
        self::assertStringContainsString('<div class="captcha"></div>', $input->renderElement());
    }
}
