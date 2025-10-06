<style>
    .garage-empty-wrapper {
        margin-bottom: 60px;

        @media (min-width: 1573px) {
            display: grid;
            grid-template-columns: 510px auto;
        }
    }

    .garage-empty-desc {
        display: flex;
        flex-direction: column;
        gap: 20px;

        margin-bottom: 40px;
    }

    .garage-empty-desc p {
        margin: 0;
        font-weight: 400;
        font-size: 18px;
        color: #000;
    }

    .garage-empty-desc .button {
        padding: 0 30px;
        align-self: flex-start;
    }
</style>

<div>
    <div class="garage-empty-wrapper">
        <div class="garage-empty-desc">
            <p>
                Гараж от ГродноАвтоСервис — возможность владельцам авто
                вести сервисную книгу, отслеживать помещения на СТО и
                получать эксклюзивные скидки!
            </p>
            <p>
                Ваш автомобиль появится здесь после первого посещения.
            </p>
            <button class="button button--black order-for-service">Записаться на СТО</button>
        </div>
        <img src="{{asset('assets/images/profile/garage-empty-bg.png')}}" alt="">
    </div>
    @include('site.profile.pages.garage.garage-about-list')
</div>
