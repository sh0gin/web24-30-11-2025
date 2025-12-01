$(() => {
    const clear = () => {
        $(".field-passport-passport_another")
            .find("invalid-feedback")
            .html("");

        $("#invalid-feedback").removeClass('is-valid');
        $("#invalid-feedback").removeClass('is-invalid');
    }

    $("#passport-passport_type_id").on('change', function () {
        $('#register-form').yiiActiveForm(
            "validateAttribute",
            'passport-passport_expire'
        );

        if ($(this).val() == 4) {
            $('#register-form').yiiActiveForm(
                "remove",
                'passport-passport_another'
            );

            clear();

            $('#register-form').yiiActiveForm(
                "add",
                {
                    "id": "passport-passport_another",
                    "name": "passport_another",
                    "container": ".field-passport-passport_another",
                    "input": "#passport-passport_another",
                    "error": ".invalid-feedback",
                    "validate": function (attribute, value, messages, deferred, $form) { yii.validation.required(value, messages, { "message": "Заполните поле Тип документа", "max": 255, "tooLong": "Значение «Тип документа» должно содержать максимум 255 символов." }); }
                },
            );
            $('#register-form').yiiActiveForm(
                "validateAttribute",
                'passport-passport_another'
            );

            $(".field-passport-passport_another").removeClass("d-none");
        } else {
            $('#register-form').yiiActiveForm(
                "remove",
                'passport-passport_another'
            );
            clear();
            $("#passport-passport_another").val("");
            $(".field-passport-passport_another").addClass("d-none");

        }
    })
})