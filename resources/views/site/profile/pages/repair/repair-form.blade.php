<style>
    .repair-form .button {
        width: 355px;
        margin-top: 20px;
    }

    .repair-form-auto {
        display: flex;
        align-items: center;
        flex-wrap: wrap;
        gap: 20px;

        margin-bottom: 20px;
    }

    .repair-form-auto a {
        font-weight: 400;
        font-size: 20px;
        text-decoration: underline;
        color: #000;
    }

    .repair-edit-footer {
        display: flex;
        flex-direction: column;
        justify-content: space-between;
        gap: 20px;

        @media (min-width: 1687px) {
            flex-direction: row;
        }
    }

    .repair-edit-photo-wrapper {
        padding: 20px;
        border-radius: 8px;
        background-color: #f4f4f4;

        flex-grow: 2;
        width: 100%;

        @media (min-width: 1687px) {
            max-width: 700px;
        }
    }

    .repair-edit-photo {
        display: grid;
        grid-template-columns: repeat(auto-fit, 140px);
        gap: 20px;
        padding-bottom: 20px;

        @media (min-width: 740px) {
            grid-template-columns: repeat(auto-fit, 150px);
        }
    }

    .repair-edit-photo .repair-edit-input {
        cursor: pointer;
        width: 140px;
        height: 140px;
        border-radius: 8px;
        border: 1px dashed #989aab;
        background-color: transparent;
        background-image: url('/assets/images/profile/add-image-bg.svg');
        background-repeat: no-repeat;
        background-position: center;
        margin: 0;

        @media (min-width: 740px) {
            width: 150px;
            height: 150px;
        }
    }

    .repair-edit-input input {
        display: none;
    }

    .repair-edit-photo-item {
        position: relative;
        width: 140px;
        height: 140px;
        border-radius: 8px;
        overflow: hidden;
        cursor: pointer;

        @media (min-width: 740px) {
            width: 150px;
            height: 150px;
        }
    }

    .repair-edit-photo-item img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }

    .repair-edit-photo-delete {
        display: none;
        position: absolute;
        width: 100%;
        height: 100%;
        top: 0;
        left: 0;
        background-color: rgba(30, 30, 30, 0.6);
    }

    .repair-edit-photo-delete span {
        position: absolute;
        bottom: 8px;
        right: 8px;
        border-radius: 8px;
        width: 76px;
        height: 19px;
        display: flex;
        justify-content: center;
        align-items: center;
        gap: 5px;
        background-color: #fff;
        font-weight: 400;
        font-size: 12px;
        line-height: 100%;
    }

    .repair-edit-photo-item:hover > .repair-edit-photo-delete {
        display: block;
    }

    .repair-edit-photo-text {
        font-weight: 400;
        font-size: 16px;
        color: #000;
    }

    .repair-edit-desc {
        width: 100%;
        flex-grow: 1;

        display: flex;
        flex-direction: column;

        @media (min-width: 1687px) {
            width: auto;
            max-width: 590px;
        }
    }

    .repair-edit-desc label {
        display: flex;
        flex-direction: column;
        flex-wrap: wrap;

        min-height: 100px;

        border: 1px solid #989aab;
        border-radius: 8px;
        padding: 15px;
        margin-bottom: 0;
    }

    .repair-edit-desc span,
    .repair-edit-desc textarea {
        font-weight: 400;
        font-size: 20px;
        color: #000;
    }

    .repair-edit-desc span {
        position: relative;
        padding-bottom: 20px;
        margin-bottom: 20px;
    }

    .repair-edit-desc span:after {
        content: '';
        width: 100px;
        height: 1px;
        background-color: #989aab;

        position: absolute;
        bottom: 0;
        left: 0;
    }

    .repair-edit-desc textarea {
        width: 100%;

        max-height: 132px;
        min-height: 132px;

        border: none;
        resize: none;

        @media (min-width: 1687px) {
            max-width: 555px;
        }
    }

    .repair-edit-desc .button {
        width: 260px;
        align-self: flex-end;
        margin-top: auto;
    }
</style>

<form class="repair-form">
    <input type="text" placeholder="Марка" />
    <input type="text" placeholder="Модель"/>
    <input type="text" placeholder="Год выпуска"/>
    <input type="text" placeholder="Пробег" />
    <input type="text" placeholder="Привод" />
    <input type="text" placeholder="Тип двигателя"/>
    <input type="text" placeholder="Объём двигателя"/>
    <input type="text" placeholder="КПП"/>
    <div class="repair-edit-footer">
        <div class="repair-edit-desc">
            <label>
                <span>Описание:</span>
                <textarea id="" placeholder="Описание автомобиля."></textarea>
            </label>
        </div>
        <div class="repair-edit-photo-wrapper">
            <div class="repair-edit-photo">
                <label class="repair-edit-input" title="Добавить фото">
                    <input type="file" id="add-media" name="media[]" multiple accept="image/*,video/*" />
                </label>

                @if (false)
                    <div class="repair-edit-photo-item">
                        <img src="https://avatars.mds.yandex.net/i?id=5c7100276494c2c8f51e83ca04a1ba7450c41c51-5146789-images-thumbs&n=13" width="150" height="150" alt="">
                        <div class="repair-edit-photo-delete">
                            <span>
                                Удалить
                                <svg width="9" height="9" viewBox="0 0 9 9" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M0.353516 0.646484L7.64379 7.93676M7.93742 0.646484L0.647153 7.93676" stroke="black" />
                                </svg>
                            </span>
                        </div>
                    </div>
                @endif
            </div>
            <div class="repair-edit-photo-text">
                Добавьте фото и/или видео автомобиля.
            </div>
        </div>
    </div>
    <button class="button button--black">
        Добавить автомобиль
    </button>
</form>

<script>
    document.addEventListener('DOMContentLoaded', () => {
        // Блок с данными пользователя
        const modalNoEditContacts = document.querySelector('.repair-form-contacts-no-edit')
        const currentName = modalNoEditContacts.querySelector('.repair-form-contacts-name')
        const currentPhone = modalNoEditContacts.querySelector('.repair-form-contacts-phone')
        const openEdit = modalNoEditContacts.querySelector('.repair-edit-button')

        // Блок для изменения данных пользователя
        const modalEditContacts = document.querySelector('.repair-form-contacts-edit')
        const confirmEdit = modalEditContacts.querySelector('.repair-edit-confirm')
        const inputName = modalEditContacts.querySelector('#repair-form-name')
        const inputPhone = modalEditContacts.querySelector('#repair-form-phone')
        const editError = modalEditContacts.querySelector('.repair-edit-error')

        inputName.value = currentName.textContent
        inputPhone.value = currentPhone.textContent

        const removeError = () => {
            editError.classList.add('d-none')
        }

        inputName.addEventListener('input', removeError)
        inputPhone.addEventListener('input', removeError)

        // Изменение контактных данных в модальном окне
        openEdit.addEventListener('click', () => {
            modalNoEditContacts.classList.add('d-none')
            modalEditContacts.classList.remove('d-none')
            serviceSubmit.disabled = true
        })

        // Подтверждение контактных данных
        confirmEdit.addEventListener('click', () => {
            const newName = inputName.value
            const newPhone = inputPhone.value

            if(!newName || !newPhone) {
                editError.textContent = 'Заполните пустые поля'
                editError.classList.remove('d-none')
            } else {
                removeError()
                currentName.textContent = newName
                currentPhone.textContent = newPhone
                modalEditContacts.classList.add('d-none')
                modalNoEditContacts.classList.remove('d-none')
                serviceSubmit.disabled = false
            }
        })
    })
</script>
