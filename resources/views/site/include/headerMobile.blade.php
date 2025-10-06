<!-- menu-mobile -->
<div class="off-canvas-nav">
        <div class="off-canvas-header">
            <span class="remove-menumobile pe-7s-close"></span>
            <img src="{{asset('assets/img/logo-black.png')}}" style="width: 130px;" class="custom-logo" alt="Logo">
        </div>
        <div class="noo-main-canvas">
            <ul id="menu-main-menu" class="nav-collapse navbar-nav">
                <li class="noo-menu">
                    <a href="{{route('home')}}">{{get_languages_from_cookie() == 'RUS' ? 'Главная' : 'Басты бет'}}</a>
                </li>
                <li class="noo-menu">
                    <a href="#">{{get_languages_from_cookie() == 'RUS' ? 'Каталог' : 'Каталог'}}</a>
                    <ul class="sub-menu">
                        @foreach($categories as $category)
                            <li><a href="{{route('catalog',['slug'=>$category->slug])}}">{{$category->name}}</a></li>
                        @endforeach
                    </ul>
                    <i class="fa fa-caret-down noo-sub-icon"></i>
                </li>
                <li class="noo-menu">
                    <a href="#">Сервис</a>
                </li>
                <li class="noo-menu">
                    <a href="/kuzovnoy-remont">Кузовной ремонт</a>
                </li>
                <li class="noo-menu">
                    <a href="/tehosmotr">Техосмотр</a>
                </li>
                <li class="noo-menu">
                    <a href="{{route('info')}}">Новости и акции</a>

                </li>

                <li class="noo-menu">
                    <a href="{{route('contact_us')}}">{{get_languages_from_cookie() == 'RUS' ? 'Контакты' : 'Байланыс'}}</a>
                </li>
                <li class="noo-menu">
                    <a href="{{route('about')}}">{{get_languages_from_cookie() == 'RUS' ? 'О нас' : 'Біз туралы'}}</a>
                </li>

            </ul>
        </div>
    </div>

     <!-- end/menu-mobile -->
