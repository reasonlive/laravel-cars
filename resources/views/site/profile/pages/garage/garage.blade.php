<style>
    .garage-item-images {
        display: flex;
        gap: 7px;
        margin-left: auto;
        cursor: pointer;
    }

    .garage-item-images div {
        position: relative;
        border-radius: 8px;
        overflow: hidden;
        min-width: 96px;
        max-width: 96px;
        height: 96px;
    }

    .garage-item-images div.last-visible::after {
        content: attr(data-value);
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background-color: rgba(30, 30, 30, 0.6);

        display: flex;
        justify-content: center;
        align-items: center;
        font-weight: 400;
        font-size: 16px;
        color: #fff;
    }

    .garage-item-images img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }

    .garage-item-bottom {
        display: flex;
        gap: 30px;
    }

    .garage-item-bottom li:last-child {
        display: none;
        @media (min-width: 480px) {
            display: block;
        }
    }

    .garage-item-bottom h4 {
        font-weight: 700;
        font-size: 16px;
        margin-top: 0;
        margin-bottom: 5px;
    }

    .garage-item-bottom p {
        font-weight: 400;
        font-size: 16px;
        margin: 0;
        color: #000;
    }

    .title-card {
        padding-right: 40px;

        @media (min-width: 1200px) {
            padding-right: 220px;
        }
    }


    .garage-modal {
        position: fixed;
        z-index: 1000;
        top: 0;
        left: 0;
        width: 100dvw;
        height: 100dvh;
        background-color: rgba(30, 30, 30, 0.6);
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .garage-header-wrapper {
        display: flex;
        flex-wrap: wrap;
        justify-content: space-between;
        align-items: center;
    }

    .garage-header-wrapper .button {
        height: 40px;
        width: 200px;
        font-size: 16px;
    }
</style>

<div>
    @if(false)
        <div class="garage-header-wrapper">
            <h1 class="tabs-page-title">Ваш гараж</h1>
            <button class="button button--black add-to-garage">Поставить в гараж</button>
        </div>
        @include('site.profile.pages.garage.garage-empty')
    @elseif(true)
        <div class="garage-header-wrapper">
            <h1 class="tabs-page-title">Ваш гараж</h1>
            <button class="button button--black add-to-garage">Поставить в гараж</button>
        </div>
        @include('site.profile.pages.garage.garage-list')
    @elseif(false)
        <h1 class="tabs-page-title title-card">HAVAL JOLION 1.5T 4WD</h1>
        @include('site.profile.pages.garage.garage-card')
    @else
        <h1 class="tabs-page-title">Редактировать информацию о HAVAL JOLION 1.5T 4WD</h1>
        @include('site.profile.pages.garage.garage-edit')
    @endif
</div>
