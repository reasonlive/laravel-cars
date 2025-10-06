<style>
    .support-form .button {
        width: 355px;
        margin-top: 20px;

        @media (max-width: 420px) {
            display: block;
            width: 100%;
        }
    }

    .support-edit-top {
        display: flex;
        gap: 10px;
        margin-bottom: 20px;
        flex-wrap: wrap;

        @media (max-width: 420px) {
            display: block;
            width: 100%;
        }
    }

    .support-reason-select {
        @media (max-width: 420px) {
            margin-bottom: 10px;
        }
    }

    .support-reason-select,
    .support-address-select {
        position: relative;
        cursor: pointer;
    }

    .support-form-current-select {
        width: 340px;
        height: 40px;
        border-radius: 8px;
        border: 1px solid #989aab;
        color: #000;
        font-size: 16px;
        padding: 8px 30px;

        @media (max-width: 420px) {
            width: 100%;
        }
    }

    .support-form-current-select::after {
        position: absolute;
        content: '';
        width: 11px;
        height: 6px;
        right: 25px;
        top: 17px;
        background-image: url('/assetsSite/images/down-arrow.png');

        @media (max-width: 420px) {
            right: 10px;
        }
    }


    .support-reason-select.active .support-form-current-select::after,
    .support-address-select.active .support-form-current-select::after {
        transform: rotate(180deg);
    }

    .support-form-select {
        display: flex;
        flex-direction: column;
        width: 360px;
        background-color: #f4f4f4;
        border-radius: 8px;
        position: absolute;
        top: 100%;
        z-index: 10;

        height: 0;
        border: none;
        overflow: hidden;

        @media (max-width: 420px) {
            width: 100%;
        }
    }

    .support-reason-select.active .support-form-select,
    .support-address-select.active .support-form-select {
        height: auto;
        border: 1px solid #989aab;
    }

    .support-form-select-item {
        padding: 8px 30px;
        color: #000;
        font-size: 16px;
    }

    .support-form-select-item:hover {
        color: #fff;
        background-color: #1e1e1e;
    }

    .support-form-select-item-null {
        padding-left: 20px;
    }

    .support-edit-footer {
        display: flex;
        flex-direction: column;
        justify-content: space-between;
        gap: 20px;

        @media (min-width: 1687px) {
            flex-direction: row;
        }
    }

    .support-edit-photo-wrapper {
        padding: 20px;
        border-radius: 8px;
        background-color: #f4f4f4;

        flex-grow: 2;
        width: 100%;

        @media (min-width: 1687px) {
            max-width: 700px;
        }
    }

    .support-edit-photo {
        display: grid;
        grid-template-columns: repeat(auto-fit, 140px);
        gap: 20px;
        padding-bottom: 20px;

        @media (min-width: 740px) {
            grid-template-columns: repeat(auto-fit, 150px);
        }
    }

    .support-edit-photo .support-edit-input {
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

    .support-edit-input input {
        display: none;
    }

    .support-edit-photo-item {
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

    .support-edit-photo-item img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }

    .support-edit-photo-delete {
        display: none;
        position: absolute;
        width: 100%;
        height: 100%;
        top: 0;
        left: 0;
        background-color: rgba(30, 30, 30, 0.6);
    }

    .support-edit-photo-delete span {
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

    .support-edit-photo-item:hover > .support-edit-photo-delete {
        display: block;
    }

    .support-edit-photo-text {
        font-weight: 400;
        font-size: 16px;
        color: #000;
    }

    .support-edit-desc {
        width: 100%;
        flex-grow: 1;

        display: flex;
        flex-direction: column;

        @media (min-width: 1687px) {
            width: auto;
            max-width: 590px;
        }
    }

    .support-edit-desc label {
        display: flex;
        flex-direction: column;
        flex-wrap: wrap;

        min-height: 100px;

        border: 1px solid #989aab;
        border-radius: 8px;
        padding: 15px;
        margin-bottom: 0;
    }

    .support-edit-desc span,
    .support-edit-desc textarea {
        font-weight: 400;
        font-size: 20px;
        color: #000;
    }

    .support-edit-desc span {
        position: relative;
        padding-bottom: 20px;
        margin-bottom: 20px;
    }

    .support-edit-desc span:after {
        content: '';
        width: 100px;
        height: 1px;
        background-color: #989aab;

        position: absolute;
        bottom: 0;
        left: 0;
    }

    .support-edit-desc textarea {
        width: 100%;

        max-height: 132px;
        min-height: 132px;

        border: none;
        resize: none;

        @media (min-width: 1687px) {
            max-width: 555px;
        }
    }
</style>

<div class="support-form">
    <form action="" method="POST" enctype="multipart/form-data" id="freaky-form">
        <h2 class="tabs-page-title" style="font-size: 20px">Новая заявка</h2>
        <div class="support-edit-top">
            <div class="support-reason-select">
                <div class="support-form-current-select">Выберите причину обращения</div>
                <ul class="support-form-select">
                    <li class="support-form-select-item support-form-select-item-null active">Выберите причину обращения</li>
                    @foreach(\App\Enums\Tickets\TicketType::list() as $key => $reason)
                        <li class="support-form-select-item ticket-type" data-id="{{$key}}" data-value="{{$key}}">{{$reason}}</li>
                    @endforeach
                </ul>
            </div>
            <div class="support-address-select d-none">
                <div class="support-form-current-select">Выберите СТО</div>
                <ul class="support-form-select">
                    <li class="support-form-select-item support-form-select-item-null active">Выберите СТО</li>
                    @foreach(\App\Models\Shop::all() as $shop)
                        <li class="support-form-select-item shop" data-id="{{$shop->id}}" data-value="{{$shop->id}}">{{$shop->name}}</li>
                    @endforeach
                </ul>
            </div>
        </div>
        <div class="support-edit-footer">
            <div class="support-edit-desc">
                <label>
                    <span>Описание:</span>
                    <textarea id="ticket-description" name="description" placeholder="Добавьте описание обращения."></textarea>
                </label>
            </div>
            <div class="support-edit-photo-wrapper">
                <div class="support-edit-photo">
                    <label class="support-edit-input" title="Добавить фото">
                        <input type="file" id="add-media" name="media[]" multiple accept="image/*,video/*" />
                    </label>
                </div>
                <div class="support-edit-photo-text">
                    Добавьте фото и/или видео для более точного описания обращения.
                </div>
            </div>
        </div>
        <button class="button button--black" id="ticket-submit-button">
            Отправить обращение
        </button>
    </form>

</div>

<script>
    const mediaLoader = new window.MediaLoader(
        document.getElementById('add-media'),
        document.getElementsByClassName('support-edit-photo')[0]
    );

    document.getElementById('add-media').addEventListener('change', () => mediaLoader.loadFiles())

    document.addEventListener('DOMContentLoaded', () => {
        const reasonSelect = document.querySelector('.support-reason-select')
        const reasonItems = reasonSelect.querySelectorAll('.support-form-select-item')
        const reasonCurrent = reasonSelect.querySelector('.support-form-current-select')

        const addressSelect = document.querySelector('.support-address-select')
        const addressItems = addressSelect.querySelectorAll('.support-form-select-item')
        const addressCurrent = addressSelect.querySelector('.support-form-current-select')
        const addressItemNull = addressSelect.querySelector('.support-form-select-item-null')

        reasonSelect.addEventListener('click', () => {
            reasonSelect.classList.toggle('active')
        })

        addressSelect.addEventListener('click', () => {
            addressSelect.classList.toggle('active')
        })

        reasonItems.forEach((item) => {
            item.addEventListener('click', () => {
                reasonItems.forEach(el => el.classList.remove('active'));

                // данные для бэка, чтобы получить второй список с адресом СТО или Салона
                // или не показывать вообще
                const id = item.dataset.id
                const value = item.dataset.value

                item.classList.add('active')
                reasonCurrent.textContent = item.textContent
                reasonCurrent.dataset.id = id
                reasonCurrent.dataset.value = value

                if (id && value) {
                    addressSelect.classList.remove('d-none')
                } else {
                    addressSelect.classList.add('d-none')
                    addressCurrent.textContent = addressItemNull.textContent
                    addressCurrent.dataset.id = addressItemNull.dataset.id
                    addressCurrent.dataset.value = addressItemNull.dataset.value
                }
            })
        })

        addressItems.forEach((item) => {
            item.addEventListener('click', () => {
                addressItems.forEach(el => el.classList.remove('active'));

                // данные для бэка
                const id = item.dataset.id
                const value = item.dataset.value

                item.classList.add('active')
                addressCurrent.textContent = item.textContent
                addressCurrent.dataset.id = id
                addressCurrent.dataset.value = value
            })
        })
    })
</script>
<script>
    let shopId = null;
    let type = null;

    for (let elem of document.getElementsByClassName('ticket-type')) {
        elem.addEventListener('click', (e) => {
            type = e.target.dataset.id;
        })
    }

    for (let elem of document.getElementsByClassName('shop')) {
        elem.addEventListener('click', (e) => {
            shopId = e.target.dataset.id;
        })
    }

    document.getElementById('ticket-submit-button').onclick = async (e) => {
        e.preventDefault();

        const formData = new FormData(document.getElementById('freaky-form'));
        formData.append('shopId', shopId);
        formData.append('type', type);

        const res = await fetch('{{route('tickets.store')}}', {
            method: 'POST',
            headers: {
                //'Content-Type': 'multipart/form-data',
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            },
            body: formData
            /*body: JSON.stringify({
                description: document.getElementById('ticket-description').value,
                shopId,
                type,
                media: ,
            })*/
        });

        try {
            const data = await res.json();
            //console.log(data);return;
            if (data.success) {
                alert('Обращение было успешно отправлено!');
                location.reload()
            }
            else {
                alert('Ошибка: ' + data.error)
            }
        }
        catch (e) {
            alert(e.message)
        }
    }


</script>
