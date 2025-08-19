function setUtmInputs($) {
    const urlParams = new URLSearchParams(window.location.search)

    urlParams.forEach((value, key) => {
        if (key.startsWith('utm_')) {
            const hiddenInput = $('<input>')
                .attr('type', 'hidden')
                .attr('name', key)
                .val(value)

            $('form').prepend(hiddenInput)
        }
    })
}

jQuery(document).ready(function ($) {
    const phoneInput = $("#phone")
    const emailRegExpr = /^(([^<>()[\]\\.,:\s@\"]+(\.[^<>()[\]\\.,:\s@\"]+)*)|(\".+\"))@((\[[0-9]{1,3}\.[0-9]{1,3}\.[0-9]{1,3}\.[0-9]{1,3}\])|(([a-zA-Z\-0-9]+\.)+[a-zA-Z]{2,}))$/

    const errorsMessages = {
        emptyPhone: "Вкажіть Ваш телефон",
        failedPhone: "Вкажіть коректний номер телефону"
    }

    setUtmInputs($)

    $('.js-close-popup').on('click', function () {
        $(this).closest('.popup').addClass('hidden')
    })

    $('input[name="name"]').on('input', function () {
        let value = $(this).val()

        value = value.replace(/^\s+/, '').replace(/\s+/g, ' ')
        $(this).val(value)
    })

    const iti = window.intlTelInput(phoneInput[0], {
        initialCountry: 'ua',
        formatOnDisplay: false,
        separateDialCode: true,
        excludeCountries: ["ax", "as", "ag", "ai", "bs", "bb", "bm"],
        loadUtilsOnInit: "https://cdn.jsdelivr.net/npm/intl-tel-input@24.7.0/build/js/utils.js",
    })

    phoneInput.on('input', function (e) {
        this.value = this.value.replace(/[^0-9\s]/g, '');
    });

    $('form').on('submit', function (e) {
        e.preventDefault()
        let invalidForm = false

        const formData = new FormData($(this)[0])
        formData.append('utc_date', new Date().toISOString());

        if (formData.get('phone').length) {
            const phoneWithDialCode = '+' + iti.getSelectedCountryData().dialCode + formData.get('phone')
            formData.set('phone', phoneWithDialCode)
        }

        $("[data-input]").each(function () {
            if ($(this).data('input') === 'name') {
                if (!$(this).val()) {
                    $(this).next('.error-message').removeClass('hidden')
                    $(this).addClass('form-input-error')

                    invalidForm = true
                } else {
                    $(this).next('.error-message').addClass('hidden')
                    $(this).removeClass('form-input-error')
                }
            }

            if ($(this).data('input') === 'phone') {
                const errorField = $(this).closest('.input-group').find('.error-message')

                if (!$(this).val().length) {
                    errorField.text(errorsMessages.emptyPhone)
                    errorField.removeClass('hidden')
                    $(this).addClass('form-input-error')

                    invalidForm = true
                } else if (!iti.isValidNumber()) {
                    errorField.text(errorsMessages.failedPhone)
                    errorField.removeClass('hidden')
                    $(this).addClass('form-input-error')

                    invalidForm = true
                } else {
                    errorField.addClass('hidden')
                    $(this).removeClass('form-input-error')
                }
            }

            if ($(this).data('input') === 'email') {
                if ($(this).val().length && !$(this).val().match(emailRegExpr)) {
                    $(this).next('.error-message').removeClass('hidden')
                    $(this).addClass('form-input-error')

                    invalidForm = true
                } else {
                    $(this).next('.error-message').addClass('hidden')
                    $(this).removeClass('form-input-error')
                }
            }
        })

        if (invalidForm) {
            return
        }

        $(this).find('.error-message').addClass('hidden')
        $(this).find('input').removeClass('form-input-error')

        request()

        async function request() {
            const button = $('button')
            button.addClass('active')
            button.attr("disabled", true)

            try {
                const resp = await fetch(jsData.root_url + "/wp-json/api/v1/submitForm", {
                    method: "POST",
                    body: formData,
                    headers: {
                        "X-WP-Nonce": jsData.nonce,
                    }
                })

                const json = await resp.json()

                if (json.status === 'success') {
                    $('.popup').removeClass('hidden')
                }

                if (json.status === 'error') {
                    if (json.errors.name) {
                        $('input[data-input="name"]').addClass('form-input-error').next('.error-message').removeClass('hidden')
                    }

                    if (json.errors.phone) {
                        $('input[data-input="phone"]')
                            .addClass('form-input-error')
                            .closest('.input-group')
                            .find('.error-message')
                            .text(errorsMessages[json.errors.phone])
                            .removeClass('hidden')
                    }
                }
            } catch (error) {
                console.error('Ошибка при запросе:', error)
            } finally {
                button.removeClass('active')
                button.attr("disabled", false)
                $('form')[0].reset()
            }
        }
    })
})


