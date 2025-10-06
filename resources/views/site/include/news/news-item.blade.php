<li class="news-item news-item-{{$item instanceof \App\Models\Discount ? 'discount' : 'news'}}">
    <a href="{{route('info.action',['slug'=> $item->slug])}}">
        <img src="{{asset($item->image)}}" alt="">
        <div>
            <h3>{{$item->name_ru ?? $item->name}}</h3>
            <p class="news-short-desc" style="margin-top: 10px;">{!! $item->short_description !!}</p>
        </div>
    </a>
</li>
