<style>
    .requests-service-top {
        margin-bottom: 10px;
    }

    .request-service-ticket-name {
        font-weight: 700;
        font-size: 16px;
        color: #000;
        margin-bottom: 0;
    }

    .request-service-date {
        font-weight: 400;
        font-size: 16px;
        color: #000;
        margin: 0;
    }

    .request-service-date span {
        font-weight: 700;
    }

    .requests-service-middle {
        display: flex;
        align-items: center;
        margin-bottom: 10px;
        flex-wrap: wrap;
        gap: 10px;

        @media (min-width: 1573px) {
            gap: 0;
        }
    }

    .request-service-img {
        width: 100px;
        height: 50px;
        object-fit: cover;

        @media (min-width: 1573px) {
            margin-right: 10px;
        }
    }

    .request-service-title {
        display: flex;
        flex-direction: column;
        justify-content: center;
        @media (min-width: 1573px) {
            margin-right: 30px;
        }
    }

    .request-service-title h3 {
        font-weight: 700;
        font-size: 20px;
        color: #000;
        margin: 0;
    }

    .request-service-title p {
        font-weight: 400;
        font-size: 14px;
        line-height: 144%;
        color: #000;
        margin-bottom: 0;
    }

    .request-service-reserved p {
        color: #1e1e1e;
        margin: 0;
        font-size: 12px;
        font-weight: 400;
    }

    .request-service-reserved p:first-child {
        font-weight: 700;
        font-size: 16px;
        line-height: 100%;
        color: #1e1e1e;
    }

    .request-service-status {
        @media (min-width: 1200px) {
            margin-left: auto;
        }
    }

    .request-service-status .button {
        min-width: 225px;
    }

    .requests-service-bottom {
        display: flex;
        flex-direction: column;

        @media (min-width: 1573px) {
            flex-direction: row;
            justify-content: space-between;
        }
    }

    .requests-service-bottom .button {
        width: 100%;
        font-weight: 400;
        font-size: 16px;
        color: #656565;
        border-color: #656565;

        margin-top: 25px;
    }
</style>
<div class="requests-item requests-service-item">
    <div class="requests-service-top">
        <p class="request-service-ticket-name">{{$ticket->getName()}}</p>
        <p class="request-service-date">{{$ticket->getNumber()}} от <span>{{$ticket->getDate()}}</span></p>
    </div>
    <div class="requests-service-middle">
        <img class="request-service-img" src="https://avatars.mds.yandex.net/i?id=522e308c08d2529d610118e8a1baa135_l-5350544-images-thumbs&n=13" width="100" height="50" alt="">
        <div class="request-service-title">
            <h3>{{$ticket->car?->getFullName()}}</h3>
            <p>{{$ticket->car?->getCharacteristics()}}</p>
        </div>
        <div class="request-service-reserved">
            <p>{{$ticket->service->name}}</p>
            <p>
                <svg width="10" height="12" viewBox="0 0 10 12" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path d="M5.00027 0.0209961C3.67724 0.0224516 2.4088 0.548634 1.47323 1.48411C0.537663 2.41959 0.0113537 3.68797 0.00976562 5.011C0.00976562 6.296 1.00477 8.307 2.96727 10.988C3.2009 11.3081 3.50679 11.5684 3.86007 11.7479C4.21334 11.9275 4.604 12.021 5.00027 12.021C5.39653 12.021 5.78719 11.9275 6.14046 11.7479C6.49374 11.5684 6.79964 11.3081 7.03327 10.988C8.99577 8.307 9.99077 6.296 9.99077 5.011C9.98918 3.68797 9.46287 2.41959 8.5273 1.48411C7.59173 0.548634 6.3233 0.0224516 5.00027 0.0209961ZM5.00027 7C4.6047 7 4.21802 6.8827 3.88913 6.66294C3.56023 6.44317 3.30388 6.13082 3.15251 5.76536C3.00113 5.39991 2.96152 4.99778 3.03869 4.60982C3.11587 4.22185 3.30635 3.86549 3.58605 3.58578C3.86576 3.30608 4.22212 3.1156 4.61009 3.03843C4.99805 2.96126 5.40018 3.00086 5.76563 3.15224C6.13108 3.30361 6.44344 3.55996 6.6632 3.88886C6.88297 4.21775 7.00027 4.60443 7.00027 5C7.00027 5.53043 6.78955 6.03914 6.41448 6.41421C6.03941 6.78928 5.5307 7 5.00027 7Z" fill="#295EFF" />
                </svg>
                {{$ticket->service?->getAddress()}}
            </p>
            <p>{{$ticket->service?->phone}}</p>
        </div>
        <div class="request-service-status">
            <div class="button button--black">{{$ticket->getStatus()}}</div>
        </div>
    </div>
    <div class="requests-service-bottom">
        <a href="/profile/requests/{{$ticket->id}}" class="button button--white">
            Подробнее
        </a>
    </div>

</div>

