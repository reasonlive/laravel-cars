<style>
    .profile-tabs {
        display: none;
        width: 360px;
        background-color: #f4f4f4;
        padding: 20px 0;

        @media (min-width: 993px) {
            display: block;
        }
    }

    .tabs {
        display: flex;
        flex-direction: column;
        margin: 0;
    }

    .profile-tabs .tabs-item-name p {
        margin: 0;
    }

    .profile-tabs div {
        max-width: 300px;
    }

    .tabs-item-name {
        padding: 0 20px 20px;
        display: flex;
        align-items: center;
        gap: 16px;
    }

    .tabs-item {
        font-weight: 700;
        font-size: 20px;
        color: #1e1e1e;
        padding: 10px 20px;
    }

    .tabs-item.active {
        background-color: #1e1e1e;
        color: #fff;
    }

    .tabs-item a {
        display: block;
        height: 100%;
        width: 100%;
        color: inherit;
        position: relative;
    }

    .tabs-item a[data-count]:not([data-count='0'])::after {
        content: attr(data-count);
        position: absolute;
        top: 50%;
        transform: translateY(-50%);
        right: 0px;
        width: 19px;
        height: 19px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: 700;
        font-size: 10px;
    }

    .tabs-item a[data-status="new"]::after {
        background-color: #D3335A;
        color: #fff;
    }

    .tabs-item a[data-status="old"]::after {
        background-color: #fff;
        color: #1e1e1e;
    }
</style>

<section class="profile-tabs">
    <ul class="tabs">
        <li class="tabs-item-name">
            @if(Auth::guard('web')->user()->image)
                <img src="/storage/{{Auth::guard('web')->user()->image}}" alt="" loading="lazy" style="width: 43px; height: 43px; border-radius: 50%">
            @else
                <svg width="43" height="43" viewBox="0 0 43 43" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path fill-rule="evenodd" clip-rule="evenodd" d="M21.5377 43C9.64278 43 0 33.4326 0 21.5377C0 9.64278 9.64278 0 21.5377 0C33.4326 0 43 9.64278 43 21.5377C43 33.4326 33.4326 43 21.5377 43ZM21.6425 6.62054C17.7893 6.62054 14.6658 9.7441 14.6658 13.5973C14.6658 17.4504 17.7893 20.574 21.6425 20.574C25.4956 20.574 28.6192 17.4504 28.6192 13.5973C28.6192 9.7441 25.4956 6.62054 21.6425 6.62054ZM32.9351 30.8484C32.9351 27.3599 30.046 24.3954 26.4067 24.3954H16.3418C12.778 24.3954 9.88891 27.3599 9.88891 30.8484V31.0076C9.88891 34.5715 17.1358 37.4605 20.6242 37.4605H22.4596C26.0234 37.4605 32.9351 34.5715 32.9351 31.0076V30.8484Z" fill="#1E1E1E" />
                </svg>
            @endif

        <div>
            <p class="nav__auth-name">{{Auth::guard('web')->user()->name}} {{Auth::guard('web')->user()->first_name}}</p>
            <p class="nav__auth-bonus">Бонусных баллов:
                <span class="nav__auth-bonus-count">34</span>
            </p>
        </div>
        </li>
        <li class="tabs-item {{ $current == 'profile' ? 'active' : '' }}">
            <a href="{{ route('profile') }}" data-count="0" data-status="">Профиль</a>
        </li>
        <li class="tabs-item {{ $current == 'notifications' ? 'active' : '' }}">
            <a data-count="0" data-status="new"  href="{{ route('profile.notifications') }}">Уведомления</a>
        </li>
        <!-- <li class="tabs-item {{ $current == 'points' ? 'active' : '' }}">
            <a href="{{ route('profile.points') }}" data-count="0" data-status="" >Мои баллы</a>
        </li> -->
        <li class="tabs-item {{ $current == 'garage' ? 'active' : '' }}">
            <a href="{{ route('profile.garage') }}" data-count="0" data-status="old">Гараж автомобилей</a>
        </li>
        <li class="tabs-item {{ $current == 'requests' ? 'active' : '' }}">
            <a href="{{route('profile.requests')}}" data-count="0" data-status="old" >Мои заявки</a>
        </li>
        <!-- <li class="tabs-item {{ $current == 'repair' ? 'active' : '' }}">
            <a href="{{route('profile.repair')}}" data-count="0" data-status="">Запросить оценку ремонта</a>
        </li>
        <li class="tabs-item {{ $current == 'support' ? 'active' : '' }}">
            <a href="{{route('profile.support')}}" data-count="0" data-status="">Чат с технической поддержкой</a>
        </li> -->
        <li class="tabs-item">
            <a href="{{route('logout')}}">Выйти</a>
        </li>
    </ul>
</section>
