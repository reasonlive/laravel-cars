@extends('site.master')

@section('styles')
<style>
    .form-details {
        max-width: 900px !important;
    }

    .error-border {
        border: 1px solid red;
    }

    .error-text {
        display: block;
        position: absolute;
        top: 100%;
        margin-top: 3px;
        font-size: 10px;
        color: #fa0909;
        z-index: 1001;
    }

    .product label {
        flex-shrink: 5;
    }
</style>
@endsection

@section('content')

<section class="form-checkout">
    <div class="container">
        <div class="row d-flex">
            <div class="col-md-12 form-details m-auto" id="registrationElement" style="display:flex; justify-content: center;">
                <form id="registrationForm">
                @csrf
                    <div class="">
                        <h2 style="text-align: center;">Регистрация</h2>
                        <div class="col-md-6 col-sm-12 item-ip">
                            <label for="name">Ваше имя *</label>
                            <input type="text" id="name" name="name" placeholder="Введите имя">
                            <span class=""></span>
                        </div>
                        <div class="col-md-6 col-sm-12 item-ip">
                            <label for="first_name">Ваше отчество</label>
                            <input type="text" id="otchestvo" name="otchestvo" placeholder="Введите отчество">
                        </div>
                        <div class="col-md-6 col-sm-12 item-ip">
                            <label for="first_name">Ваша фамилия *</label>
                            <input type="text" id="first_name" name="first_name" placeholder="Введите фамилию">
                        </div>
                        <div class="col-md-6 col-sm-12 item-ip">
                            <label for="phone">Ваш номер телефона *</label>
                            <input type="text" id="phone" name="phone" placeholder="Введите номер телефона">
                        </div>
                        <div class="col-md-6 col-sm-12 item-ip">
                            <label for="birth_date">Дата рождения *</label>
                            <input type="date" id="birth_date" name="birth_date">
                        </div>
                        <div class="col-md-6 col-sm-12 item-ip">
                            <label for="email">Ваш email</label>
                            <input type="email" id="email" name="email" placeholder="Введите Email">
                        </div>
                        <div class="product">
                        <div class="col-12 item-ip d-flex align-items-center">
                            <input type="checkbox" name="consent_1" id="consent_1" style="height: 15px;width: 15px;margin: 0;">
                            <label for="consent_1" style="margin: 0;margin-left: 10px;">
                                Получать рассылку о важных изменениях на сайте.
                            </label>
                        </div>

                        <div class="col-12 item-ip d-flex align-items-center">
                            <input type="checkbox" name="consent_2" id="consent_2" style="height: 15px;width: 15px;margin: 0;">
                            <label for="consent_2" style="margin: 0;margin-left: 10px;">
                                Я даю свое согласие <span style="font-weight: 700;">ООО «ГродноАвтоСервис»</span> на обработку моих персональных данных для создания, администрирования аккаунта и формирования базы с предоставлением.
                            </label>
                        </div>

                        <div class="col-12 item-ip d-flex align-items-center">
                            <input type="checkbox" name="consent_3" id="consent_3" style="height: 15px;width: 15px;margin: 0;">
                            <label for="consent_3" style="margin: 0;margin-left: 10px;">
                                Мне разъяснены <a href="#" style="font-weight: 700; color: inherit; text-decoration: underline;">Порядок обработки персональных данных</a> посредством <span style="font-weight: 700;">ООО «ГродноАвтоСервис»</span>, права, связанные с обработкой персональных данных, механизм их реализации, а также последствия дачи мной согласия или отказа в даче такого.
                            </label>
                        </div>
                    </div>

                    </div>
                    <div class="btn-pay">
                        <button  type="button" id="registerButton" class="btn-cart" style="margin-right: 15px; float: right; width: 240px;">Зарегистрироваться</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</section>

@endsection

@push('scripts')
<script>
    $(document).ready(function() {
        function showError(fieldId, errorMessage) {
            $(fieldId).addClass('error-border');
            var errorText = '<span class="error-text">' + errorMessage + '</span>';
            if ($(fieldId).next('.error-text').length === 0) {
                $(fieldId).after(errorText);
            }
        }

        function removeError(fieldId) {
            $(fieldId).removeClass('error-border');
            $(fieldId).next('.error-text').remove();
        }

        function validateEmail(email) {
            var emailPattern = /^[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}$/;
            return emailPattern.test(email);
        }

        function validatePhone() {
            return $('#phone').inputmask("isComplete");
        }

        function validateFields() {
    var fields = [
        { id: '#name', name: 'Имя' },
        { id: '#first_name', name: 'Фамилия' },
        // { id: '#otchestvo', name: 'Отчество' },
        { id: '#email', name: 'E-mail' },
        { id: '#birth_date', name: 'Дата рождения' },
        { id: '#phone', name: 'Телефон' }
    ];

    var isValid = true;

    fields.forEach(function(field) {
        var value = $(field.id).val();
        if (!value) {
            isValid = false;
            showError(field.id, 'Пожалуйста, заполните поле ' + field.name);
        } else {
            removeError(field.id);

            if (field.id === '#email' && !validateEmail(value)) {
                isValid = false;
                showError(field.id, 'Пожалуйста, введите корректный E-mail');
            }

            if (field.id === '#phone' && !validatePhone()) {
                isValid = false;
                showError(field.id, 'Пожалуйста, введите корректный номер телефона');
            }
        }
    });

    // Уберите проверку на polit_conf
    // if (!$('#polit_conf').is(':checked')) {
    //     isValid = false;
    //     toastAlert(false, 'Пожалуйста, подтвердите согласие с политикой конфиденциальности.');
    // }

    return isValid;
}

        function setPhoneMask() {
            var country = $('#select_country').val();
            var mask = '';
            switch(country) {
                case 'Беларусь':
                    mask = '+375999999999';
                    // mask = '+375 (99) 999-9999';
                    break;
                case 'Россия':
                    mask = '+79999999999';
                    // mask = '+7 (999) 999-99-99';
                    break;
                case 'Казахстан':
                    mask = '+79999999999';
                    // mask = '+7 (999) 999-99-99';
                    break;
            }
            $('#phone').inputmask(mask);
            $('#phone').val('');
        }

        $('#registerButton').on('click', function() {
    var isValid = validateFields(); // Ваша функция валидации полей
    var consent1 = $('#consent_1').is(':checked');
    var consent2 = $('#consent_2').is(':checked');
    var consent3 = $('#consent_3').is(':checked');

    // Проверка, установлены ли все чекбоксы (без politConf)
    if (!consent1 || !consent2 || !consent3) {
        toastAlert(false, 'Пожалуйста, подтвердите все согласия перед продолжением.');
        return; // Прерываем выполнение, если не все согласия даны
    }

    if (isValid) {
        var formData = {
            name: $('#name').val(),
            first_name: $('#first_name').val(),
            otchestvo: $('#otchestvo').val(),
            email: $('#email').val(),
            phone: $('#phone').val(),
            birth_date: $('#birth_date').val(),
            select_country: $('#select_country').val(),
            // polit_conf: politConf // Убрано, так как politConf больше не используется
        };

        $('.show_after_success').removeClass('d-none');
        $('#registrationElement').hide();

        $.ajax({
            url: '{{ route("registrationUser") }}',
            type: 'POST',
            data: formData,
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content'),
            },
            success: function(response) {
                console.log(response);
                if (response.success) {
                    toastAlert(true, 'Регистрация прошла успешно');
                    $('.show_after_success').removeClass('d-none');
                    $('#registrationElement').hide();
                } else {
                    toastAlert(false, response.message);
                }
            },
            error: function(xhr, status, error) {
                toastAlert(false, 'Произошла ошибка при регистрации. Пожалуйста, попробуйте снова.');
            }
        });
    } else {
        toastAlert(false, 'Пожалуйста, заполните все поля.');
    }

});

$('input').on('input change', function() {
    if ($(this).val()) {
        removeError($(this));
    }
});

$('#select_country').on('change', function() {
    setPhoneMask();
});

setPhoneMask();
    });
</script>

@endpush
