@extends('site.master')

@section('content')

  @if (get_languages_from_cookie() == 'RUS')

    {!! $pageconstruct->content !!}
    @else
    {!! $pageconstruct->content !!}
    @endif



@endsection
