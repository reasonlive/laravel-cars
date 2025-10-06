@extends('site.master')

@section('content')
@if (get_languages_from_cookie() == 'RUS')

    {!! $pageconstruct->content_ru !!}

@else

    
   {!! $pageconstruct->content_kz !!}

@endif
  


@endsection