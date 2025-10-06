<style>
     .support-item {
        padding: 20px;
        border: 1px solid #989aab;
        border-radius: 8px;
        background: #f4f4f4;
        
        display: flex;
        flex-direction: column;
        gap: 10px;
    }

    .support-item-done {
        opacity: 0.5;
    }

    .support-item-top {
        display: flex;
        flex-wrap: wrap;
        gap: 20px;

        flex-direction: column;

        @media (min-width: 1200px) {
            flex-direction: row;
            align-items: flex-start;
        }

        @media (min-width: 1573px) {
            flex-wrap: nowrap;
            gap: 0;
        }
    }

    .support-item-data {
        display: flex;
        gap: 10px;
        flex-direction: column;
    }

    .support-item-date {
        font-weight: 400;
        font-size: 16px;
        color: #000;
        margin: 0;
        display: flex;
        flex-wrap: wrap;
    }

    .support-item-date span {
        font-weight: 700;
        margin-left: 2px;
    }    

    .support-item-control {
        order: -1;

        @media (max-width: 510px) {
            width: 100%;
        }

        @media (min-width: 1200px) {
            margin-left: auto;  
            order: 2;      
        }
    }

    .support-item-control .button {
        width: 200px;
        font-weight: 700;
        font-size: 16px;

        @media (max-width: 510px) {
            width: 100%;
        }

        @media (min-width: 1200px) {
            width: 270px;
            font-size: 20px;
        }
    }

    .support-item-bottom {
        width: 100%;
    }

    .support-item-bottom .reason {
        display: block;
        max-width: none;
    }

    .support-item-chat {
        transition: max-height 0.5s ease;
        width: 100%;
        overflow: hidden;

        display: flex;
        flex-direction: column;
        gap: 10px;

        @media (min-width: 1573px) {
            width: 80%;
        }
    }

    .support-item-chat-wrapper {
        max-height: 400px;
        background-color: #fff;  
        border-radius: 8px; 
        margin-top: 10px;

        border: 1px solid #989aab;
        overflow: hidden;
    }


    .support-item-chat-content {
        overflow: auto;
        max-height: 400px;
        padding: 20px;
    }

    .support-chat-form {
        display: flex;
        gap: 10px;
        align-items: center;
    }

    .support-chat-message {
        border-radius: 8px;
        font-family: inherit;
    }

    .support-chat-file {
        width: 20px;
        height: 20px;
        margin: 0;
        cursor: pointer;
    }

    .support-chat-file input {
        display: none
    }

    .support-chat-send {
        width: 20px;
        height: 20px;
        background-color: transparent;
    }

    .support-message-wrapper {
        display: flex;
        flex-direction: column;
        gap: 10px;

        background-color: #f4f4f4;
        padding: 10px;
        margin-bottom: 20px;
        border-radius: 8px;
    }

    .support-message-wrapper:last-child {
        margin-bottom: 0;
    }

    .support-message-user {
        display: flex;
        flex-direction: column-reverse;
        justify-content: space-between;
        align-items: flex-start;
        padding-bottom: 10px;
        border-bottom: 1px solid #989aab;
        gap: 5px;

        @media (min-width: 700px) {
            flex-direction: row;
        }
    }

    .support-message-user p {
        margin: 0;
    }

    .support-message-user-name {
        font-weight: 700 !important;
        font-size: 16px;
    }

    .support-message-user-role {
        font-size: 14px;
    }

    .support-message-date {
        font-weight: 700;
        font-size: 16px;

        display: flex;
        gap: 2px;
        flex-direction: column;

        @media (min-width: 440px) {
            flex-direction: row;
        }
    }
</style>

<div class="support-item {{ $status === 'done' ? 'support-item-done' : '' }}">
    <div class="support-item-top">
        <div class="support-item-data">
            <p class="support-item-date">Дата обращения: <span>00.00.0000 г.</span></p>
            <p class="support-item-date">Причина обращения: <span>Работа СТО</span></p>
            @if (true)
                <p class="support-item-date">Адрес СТО: <span>Гродно, пр-т Космонавтов, 68</span></p>
            @endif
        </div>
        <div class="support-item-control">
            @if ($status === 'await')
                <button class="button button--black">
                    На рассмотрении
                </button>
                @elseif($status === 'answer')
                <button class="button button--blue">
                    Пришел ответ
                </button>
                @elseif($status === 'done')
                <button class="button button--black">
                    Заявка закрыта
                </button>
            @endif
        </div>
    </div>
    <div class="support-item-bottom">
        <div class="reason">
            <p class="reason-control-chat">
                <span class="open-chat" style="width: 121px;">Показать чат</span>
                <span class="close-chat d-none" style="width: 121px;">Скрыть чат</span>
                <svg width="9" height="16" viewBox="0 0 9 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path d="M8.70711 8.70711C9.09763 8.31658 9.09763 7.68342 8.70711 7.29289L2.34315 0.928932C1.95262 0.538408 1.31946 0.538408 0.928932 0.928932C0.538408 1.31946 0.538408 1.95262 0.928932 2.34315L6.58579 8L0.928932 13.6569C0.538408 14.0474 0.538408 14.6805 0.928932 15.0711C1.31946 15.4616 1.95262 15.4616 2.34315 15.0711L8.70711 8.70711ZM7 9H8V7H7V9Z" fill="black" />
                </svg>
            </p>
            <div class="support-item-chat" style="max-height: 0px;">
                <div class="support-item-chat-wrapper">
                    <div class="support-item-chat-content">
                        <div class="support-message-wrapper">
                            <div class="support-message-user">
                                <div>
                                    <p class="support-message-user-name">Сергей Сергеев</p>
                                    <p class="support-message-user-role">Пользователь</p>
                                </div>
                                <div class="support-message-date">Отправлено: <span>17 августа 2025, 12.20</span></div>
                            </div>
                            <p class="support-message-text">В последнее время, когда я торможу, слышится неприятный скрипящий звук. Кроме того, я заметил, что тормоза стали работать хуже – нужно больше времени и усилий, чтобы остановить машину. Педаль тормоза стала мягче, и приходится нажимать на нее глубже, чем обычно. Хотел бы проверить тормозную систему, чтобы понять, в чем дело. Также хотелось бы проверить уровень тормозной жидкости и при необходимости заменить ее. Очень хочется быть уверенным, что тормоза работают как следует.</p>
                        </div>
                        <div class="support-message-wrapper">
                            <div class="support-message-user">
                                <div>
                                    <p class="support-message-user-name">Иван Иванов</p>
                                    <p class="support-message-user-role">Сотрудник</p>
                                </div>
                                <div class="support-message-date">Отправлено: <span>17 августа 2025, 12.20</span></div>
                            </div>
                            <p class="support-message-text">Здравствуйте! Разберемся!</p>
                        </div>
                        <div class="support-message-wrapper">
                            <div class="support-message-user">
                                <div>
                                    <p class="support-message-user-name">Сергей Сергеев</p>
                                    <p class="support-message-user-role">Пользователь</p>
                                </div>
                                <div class="support-message-date">Отправлено: <span>17 августа 2025, 12.20</span></div>
                            </div>
                            <p class="support-message-text">В последнее время, когда я торможу, слышится неприятный скрипящий звук. Кроме того, я заметил, что тормоза стали работать хуже – нужно больше времени и усилий, чтобы остановить машину. Педаль тормоза стала мягче, и приходится нажимать на нее глубже, чем обычно. Хотел бы проверить тормозную систему, чтобы понять, в чем дело. Также хотелось бы проверить уровень тормозной жидкости и при необходимости заменить ее. Очень хочется быть уверенным, что тормоза работают как следует.</p>
                        </div>
                        <div class="support-message-wrapper">
                            <div class="support-message-user">
                                <div>
                                    <p class="support-message-user-name">Иван Иванов</p>
                                    <p class="support-message-user-role">Сотрудник</p>
                                </div>
                                <div class="support-message-date">Отправлено: <span>17 августа 2025, 12.20</span></div>
                            </div>
                            <p class="support-message-text">Здравствуйте! Разберемся!</p>
                        </div>
                        <div class="support-message-wrapper">
                            <div class="support-message-user">
                                <div>
                                    <p class="support-message-user-name">Сергей Сергеев</p>
                                    <p class="support-message-user-role">Пользователь</p>
                                </div>
                                <div class="support-message-date">Отправлено: <span>17 августа 2025, 12.20</span></div>
                            </div>
                            <p class="support-message-text">В последнее время, когда я торможу, слышится неприятный скрипящий звук. Кроме того, я заметил, что тормоза стали работать хуже – нужно больше времени и усилий, чтобы остановить машину. Педаль тормоза стала мягче, и приходится нажимать на нее глубже, чем обычно. Хотел бы проверить тормозную систему, чтобы понять, в чем дело. Также хотелось бы проверить уровень тормозной жидкости и при необходимости заменить ее. Очень хочется быть уверенным, что тормоза работают как следует.</p>
                        </div>
                        <div class="support-message-wrapper">
                            <div class="support-message-user">
                                <div>
                                    <p class="support-message-user-name">Иван Иванов</p>
                                    <p class="support-message-user-role">Сотрудник</p>
                                </div>
                                <div class="support-message-date">Отправлено: <span>17 августа 2025, 12.20</span></div>
                            </div>
                            <p class="support-message-text">Здравствуйте! Разберемся!</p>
                        </div>
                    </div>
                </div>

            @if ($status === 'answer')
                <form class="support-chat-form">
                    <input class="support-chat-message" type="text" placeholder="Введите сообщение" />
                    <label class="support-chat-file">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 448 512"><path d="M364.2 83.8c-24.4-24.4-64-24.4-88.4 0l-184 184c-42.1 42.1-42.1 110.3 0 152.4s110.3 42.1 152.4 0l152-152c10.9-10.9 28.7-10.9 39.6 0s10.9 28.7 0 39.6l-152 152c-64 64-167.6 64-231.6 0s-64-167.6 0-231.6l184-184c46.3-46.3 121.3-46.3 167.6 0s46.3 121.3 0 167.6l-176 176c-28.6 28.6-75 28.6-103.6 0s-28.6-75 0-103.6l144-144c10.9-10.9 28.7-10.9 39.6 0s10.9 28.7 0 39.6l-144 144c-6.7 6.7-6.7 17.7 0 24.4s17.7 6.7 24.4 0l176-176c24.4-24.4 24.4-64 0-88.4z"/></svg>
                        <input type="file" name="" id=""><input type="file" id="add-media" name="media[]" multiple="" accept="image/*,video/*">
                    </label>
                    <button class="support-chat-send" type="submit">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 512"><path d="M498.1 5.6c10.1 7 15.4 19.1 13.5 31.2l-64 416c-1.5 9.7-7.4 18.2-16 23s-18.9 5.4-28 1.6L284 427.7l-68.5 74.1c-8.9 9.7-22.9 12.9-35.2 8.1S160 493.2 160 480l0-83.6c0-4 1.5-7.8 4.2-10.8L331.8 202.8c5.8-6.3 5.6-16-.4-22s-15.7-6.4-22-.7L106 360.8 17.7 316.6C7.1 311.3 .3 300.7 0 288.9s5.9-22.8 16.1-28.7l448-256c10.7-6.1 23.9-5.5 34 1.4z"/></svg>
                    </button>
                </form>
            @endif
            </div>
        </div>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', () => {
        const chatControls = document.querySelectorAll('.reason-control-chat')

        chatControls.forEach((control) => {
            control.addEventListener('click', () => {
                const openChat = control.querySelector('.open-chat')
                const closeChat = control.querySelector('.close-chat')
                const chatBlock = control.nextElementSibling

                if (control.classList.contains('open')) {
                    openChat.classList.remove('d-none')
                    closeChat.classList.add('d-none')
                    control.classList.remove('open')
                    chatBlock.style.maxHeight = '0px'
                } else {
                    openChat.classList.add('d-none')
                    closeChat.classList.remove('d-none')
                    control.classList.add('open')
                    chatBlock.style.maxHeight = '500px'
                }
            })
        })
    })
</script>