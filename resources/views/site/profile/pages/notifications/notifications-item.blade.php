<style>
    .notification-full {
        min-height: 450px;
        flex-grow: 1;
        padding-left: 20px;
        display: flex;
        flex-direction: column;
    }

    .notification-full-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 10px;
    }

    .notification-full-header .notifications-back {
        display: block;

        @media (min-width: 1550px) {
            display: none;
        }
    }

    .notification-full-header .notification-date {
        width: 100%;
        text-align: right;
        font-weight: 700;
        font-size: 16px;
        color: #000;
        margin-bottom: 0;
    }

    .notification-full .notification-full-text {
        font-weight: 400;
        font-size: 16px;
        line-height: 119%;
        color: #000;
    }

    .notification-full .notification-full-img {
        width: 100%;
        height: 150px;
        object-fit: cover;
        border-radius: 8px;
        margin: 20px 0;
    }

    .notification-controls {
        margin-top: auto;
        margin-right: 20px;
        display: flex;
        flex-wrap: wrap;
        gap: 20px;
        justify-content: space-between;

        @media (max-width: 599px) {
            justify-content: center;
        }

        @media (min-width: 993px) and (max-width: 1199px) {
            justify-content: center;
        }

        @media (min-width: 1550px) and (max-width: 1572px) {
            justify-content: center;
        }
    }

    .notification-controls .button {
        width: 240px;
    }

    .notification-controls .button--white {
        font-weight: 400;
        font-size: 16px;
    }
</style>

<div class="notification-full">
    <div class="notification-full-header">
        <a href="#" class="notifications-back">
            <svg width="45" height="18" viewBox="0 0 45 18" fill="none" xmlns="http://www.w3.org/2000/svg">
                <path d="M1 9H45M1 9L9.61856 1M1 9L9.61856 17" stroke="black" />
            </svg>
        </a>
        <p class="notification-date">00.00.0000 г.</p>
    </div>
    <div class="notification-full-body">
        <p class="notification-full-text">
            Красный тип уведомлений относится к важному. Это может быть какое-нибудь системное уведомление.
            <br/><br/>
            Синий тип уведомлений подойдет для уведомления об акциях и босунах и т.д. 
            <br/><br/>
            Оранжевый - средний приоритет (важные, но не срочные задачи). Пример: "Не забудьте записаться на следующую проверку ТО."
            <br/><br/>
            <b>Что касается принципа работы:</b>
            <br/>
            1. Объявление новое - кружок с жирным текстом.
            <br/>
            2. Объявление просмотрено - кружок исчезает, текст не жирный (как тут).
            <br/>
            3. Ниже есть кнопка «Удалить уведомление» - удаляет это уведомление, с лева «Очистить» - удаляет всё. 
            <br/>
            4. Если объявлений много, в блоке названий появляется прокрутка. 
        </p>
        <img class="notification-full-img" src="https://avatars.mds.yandex.net/i?id=249cfedf04bb98edd0f22a7e3017bd2c_l-12714255-images-thumbs&n=13" alt="">
        <p class="notification-full-text">
            Красный тип уведомлений относится к важному. Это может быть какое-нибудь системное уведомление.
            <br/><br/>
            Синий тип уведомлений подойдет для уведомления об акциях и босунах и т.д. 
            <br/><br/>
            Оранжевый - средний приоритет (важные, но не срочные задачи). Пример: "Не забудьте записаться на следующую проверку ТО."
            <br/><br/>
            <b>Что касается принципа работы:</b>
            <br/>
            1. Объявление новое - кружок с жирным текстом.
            <br/>
            2. Объявление просмотрено - кружок исчезает, текст не жирный (как тут).
            <br/>
            3. Ниже есть кнопка «Удалить уведомление» - удаляет это уведомление, с лева «Очистить» - удаляет всё. 
            <br/>
            4. Если объявлений много, в блоке названий появляется прокрутка. 
        </p>
    </div>
    <div class="notification-controls">
        <button class="button button--black">Кнопка</button>
        <button class="button button--white">Удалить уведомление</button>
    </div>
</div>