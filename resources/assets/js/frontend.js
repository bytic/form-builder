import intlTelInput from 'intl-tel-input';

class FrontendPhoneInputs
{
    init()
    {
        const inputTels = document.querySelectorAll('input[type="tel"]');
        inputTels.forEach((input) => this.initializeInput(input));
    }

    initializeInput(input)
    {
        const iti = intlTelInput(input, this.options());

        const form = input.closest('form');
        if (form) {
            form.addEventListener('submit', () => {
                input.value = iti.getNumber(this.e164Format());
            });
        }
    }

    /**
     * Some options have another name in newer versions of intl-tel-input. An application may have any version from 24.
     */
    options()
    {
        const defaults = intlTelInput.defaults;
        const options = {separateDialCode: true};

        const loadUtils = "loadUtils" in defaults ? "loadUtils" : "loadUtilsOnInit";
        options[loadUtils] = () => import("intl-tel-input/utils");

        if ("initialCountryLookup" in defaults) {
            options.initialCountryLookup = () => new Promise((resolve, reject) => this.geoIpLookup(resolve, reject));
        } else {
            options.initialCountry = "auto";
            options.geoIpLookup = (success, failure) => this.geoIpLookup(success, failure);
        }

        return options;
    }

    e164Format()
    {
        const formats = intlTelInput.NUMBER_FORMAT || intlTelInput.utils.numberFormat;

        return formats.E164;
    }

    geoIpLookup(success, failure)
    {
        fetch("https://ipapi.co/json")
            .then((res) => res.json())
            .then((data) => success(data.country_code))
            .catch(() => failure());
    }
}

document.addEventListener("DOMContentLoaded", () => {
    const phoneInputs = new FrontendPhoneInputs();
    phoneInputs.init();
});
