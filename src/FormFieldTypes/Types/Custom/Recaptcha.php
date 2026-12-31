<?php

namespace ByTIC\FormBuilder\FormFieldTypes\Types\Custom;

use ByTIC\FormBuilder\FormFieldTypes\Icons\FieldIcons;
use ByTIC\FormBuilder\FormFieldTypes\Types\Behaviours\AbstractTypeInterfaceTrait;
use ByTIC\FormBuilder\FormFieldTypes\Types\Behaviours\IsUnique\IsUniqueTrait;
use ByTIC\FormBuilder\FormFieldTypes\Types\Behaviours\Mandatory\IsDefaultMandatoryTrait;
use ByTIC\GoogleRecaptcha\Utility\GoogleRecaptcha;
use ByTIC\OmniCaptcha\Forms\Elements\OmniCaptcha;
use ByTIC\OmniCaptcha\Utility\Captcha;

class Recaptcha extends AbstractType
{
    use AbstractTypeInterfaceTrait;
    use IsUniqueTrait;
    use IsDefaultMandatoryTrait;

    public function __construct()
    {
        parent::__construct();
        $this->setInputType('recaptcha');
    }

    /**
     * @return string
     */
    protected function getDefaultIcon(): string
    {
        return FieldIcons::SHIELD;
    }

    public function addFormInput($form)
    {
        if (!$this->usesOmniCaptcha()) {
            return parent::addFormInput($form);
        }

        $input = new OmniCaptcha($form, Captcha::getManager());
        $form->addElement($input);

        return $input;
    }

    public function generateFormName(): string
    {
        if ($this->usesOmniCaptcha()) {
            return OmniCaptcha::NAME;
        }

        return \Nip_Form_Element_Recaptcha::FORM_NAME;
    }

    public function saveToModel($form)
    {
        return;
    }

    /**
     * bytic/google-recaptcha moved its classes to ByTIC\OmniCaptcha in 1.0.2, and the package bytic/omni-captcha
     * replaces it. The element of bytic/form only works with the older classes.
     */
    protected function usesOmniCaptcha(): bool
    {
        return !class_exists(GoogleRecaptcha::class) && class_exists(OmniCaptcha::class);
    }
}
