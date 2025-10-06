<style>
      .garage-about-info {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
        gap: 20px;
    }

    .garage-about-item {
        background-color: #295EFF; 
        border-radius: 8px;  
        padding: 15px;
    }

    .garage-about-item:first-child {
        background-color: #F3D104; 

    }

    .garage-about-item:nth-child(2) {
        background-color: #00A99D; 

    }

    .garage-about-item:nth-child(3) {
        background-color: #6826A6; 

    }

    .garage-about-item h3 {
        font-weight: 700;
        font-size: 16px;
        margin-top: 0;
        margin-bottom: 15px;
        text-transform: none;
        color: #fff;
        text-shadow: 1px 1px 3px rgba(0, 0, 0, 0.4)
    }

    .garage-about-item p {
        font-weight: 400;
        font-size: 16px;
        color: #fff;
        text-shadow: 1px 1px 3px rgba(0, 0, 0, 0.4)
    }
</style>

<ul class="garage-about-info">
    <li class="garage-about-item">
        <h3>История ремонта и обслуживания</h3>
        <p>
            Все чеки, акты и другие документы
            по вашему автомобилю в профиле.
        </p>
    </li>
    <li class="garage-about-item">
        <h3>Легкий контроль за ТО</h3>
        <p>
            Дата последнего обслуживания в личном кабинете, а так же напоминания о плановых проверках.
        </p>
    </li>
    <li class="garage-about-item">
        <h3>Все расходы на машину</h3>
        <p>
            Чтобы точно знать стоимость владения вашим авто и планировать свой бюджет.
        </p>
    </li>
    <li class="garage-about-item">
        <h3>Вся информация здесь</h3>
        <p>
            Полная сервисная история вашего авто в кармане.
        </p>
    </li>
</ul>