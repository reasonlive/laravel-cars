@extends('admin.master')
@section('style')
    <style>
        #test-block {
            padding:0;
        }
    </style>
@endsection
@section('content')
	<div class="side-app">
		<!-- CONTAINER -->
		<div class="main-container container-fluid">

			<!-- стили редактора текста -->
		<link href="https://cdn.quilljs.com/1.3.7/quill.snow.css" rel="stylesheet" />
		<link href="{{ asset('assets/css/quill.css') }}" rel="stylesheet" />
			<!-- стили редактора текста Конец-->

			<!-- PAGE-HEADER -->
			<div class="page-header">
				<div>
					<h1 class="page-title">Общие настройки сайта</h1>
				</div>
				<div class="ms-auto pageheader-btn">
					<ol class="breadcrumb">
						<li class="breadcrumb-item"><a href="/">Главная</a></li>
						<li class="breadcrumb-item"><a href="{{route('redactor.index')}}">Страницы</a></li>
						<li class="breadcrumb-item active" aria-current="page">Настройки сайта</li>
					</ol>
				</div>
			</div>
			<!-- PAGE-HEADER END -->
				<!--ROW OPENED-->
				<div class="row">
					<div class="col-lg-12 col-md-12">
                        <form action="{{route('redactor.update-site-settings')}}" method="POST" enctype="multipart/form-data">
                            @csrf
                            <input type="hidden" id="settings">
                            <div  class="card">
                                <div class="card-header border-bottom">
                                    <h4 class="mb-0">Общие настройки</h4>
                                </div>
                                <div class="card-body p-0 task-edit-main">
                                    <div class="row p-5 border-bottom">

                                        <div class="col-sm-12 col-md-12 col-xl-6">
                                            <div class="form-group">
                                                <label class="form-label text-muted">Название</label>
                                                <input type="text" class="form-control text-dark @error('name') is-invalid @enderror" aria-describedby="validationServer03Feedback" value="{{$settings?->name ?? old('name')}}" name="name" placeholder="Название сайта">
                                                <div id="validationServer03Feedback" class="invalid-feedback">@error('name') {{$message}} @enderror</div>
                                            </div>
                                        </div>

                                        <div class="col-sm-12 col-md-12 col-xl-6">
                                            <div class="form-group">
                                                <label class="form-label text-muted">Ссылка</label>
                                                <input type="url" class="form-control text-dark @error('link') is-invalid @enderror" aria-describedby="validationServer03Feedback" value="{{$settings?->link ?? old('link')}}" name="link" placeholder="Ссылка сайта">
                                                <div id="validationServer03Feedback" class="invalid-feedback">@error('link') {{$message}} @enderror</div>
                                            </div>
                                        </div>
                                        <div class="col-sm-12 col-md-12 col-xl-6">
                                            <div class="form-group">
                                                <label class="form-label text-muted">Лого</label>
                                                <input type="text" class="form-control text-dark @error('logo') is-invalid @enderror" aria-describedby="validationServer03Feedback" value="{{$settings?->logo ?? old('logo')}}" name="logo" placeholder="Ссылка на картинку логотипа">
                                                <div id="validationServer03Feedback" class="invalid-feedback">@error('logo') {{$message}} @enderror</div>
                                            </div>
                                        </div>
                                        <div class="col-sm-12 col-md-12 col-xl-6">
                                            <div class="form-group">
                                                <label class="form-label text-muted">Иконка</label>
                                                <input type="text" class="form-control text-dark @error('favicon') is-invalid @enderror" aria-describedby="validationServer03Feedback" value="{{$settings?->favicon ?? old('favicon')}}" name="favicon" placeholder="Ссылка на картинку иконки">
                                                <div id="validationServer03Feedback" class="invalid-feedback">@error('favicon') {{$message}} @enderror</div>
                                            </div>
                                        </div>
                                        <div class="col-sm-12 col-md-12 col-xl-6">
                                            <div class="form-group">
                                                <label class="form-label text-muted">Телефон</label>
                                                <input type="tel" class="form-control text-dark @error('phone') is-invalid @enderror" aria-describedby="validationServer03Feedback" value="{{$settings?->phone ?? old('phone')}}" name="phone" placeholder="Основной телефон">
                                                <div id="validationServer03Feedback" class="invalid-feedback">@error('phone') {{$message}} @enderror</div>
                                            </div>
                                        </div>
                                        <div class="col-sm-12 col-md-12 col-xl-6">
                                            <div class="form-group">
                                                <label class="form-label text-muted">Email</label>
                                                <input type="email" class="form-control text-dark @error('email') is-invalid @enderror" aria-describedby="validationServer03Feedback" value="{{$settings?->email ?? old('email')}}" name="email" placeholder="Электронная почта">
                                                <div id="validationServer03Feedback" class="invalid-feedback">@error('email') {{$message}} @enderror</div>
                                            </div>
                                        </div>
                                        <div class="col-sm-12 col-md-12 col-xl-6">
                                            <div class="form-group">
                                                <label class="form-label text-muted">Адрес</label>
                                                <input type="text" class="form-control text-dark @error('address') is-invalid @enderror" aria-describedby="validationServer03Feedback" value="{{$settings->address ?? old('address')}}" name="address" placeholder="Адрес компании">
                                                <div id="validationServer03Feedback" class="invalid-feedback">@error('address') {{$message}} @enderror</div>
                                            </div>
                                        </div>

                                        <div class="col-sm-12 col-md-12 col-xl-6">
                                            <div class="form-group">
                                                <label class="form-label text-muted">Ссылка на инстаграм</label>
                                                <input type="url" class="form-control text-dark @error('social_instagram') is-invalid @enderror" aria-describedby="validationServer03Feedback" value="{{$settings->social_networks['instagram']['link'] ?? old('social_instagram')}}" name="social_instagram" placeholder="Инстаграм">
                                                <div id="validationServer03Feedback" class="invalid-feedback">@error('social_instagram') {{$message}} @enderror</div>
                                            </div>
                                        </div>


                                        {{--<div class="col-sm-12 col-md-12 col-xl-12">
                                            <div class="form-group">
                                                <label class="form-label text-muted">Содержание на русском</label>
                                                <textarea id="content_ru" name="content_ru"></textarea>
                                            </div>
                                        </div>--}}
                                    </div>
                                    <div class="row p-5">
                                        <div class="btn-list text-end">
                                            <a class="btn btn-outline-danger" href="{{route('redactor.index')}}"> <i class="fe fe-x-circle"></i> Отмена</a>
                                            <button class="btn btn-primary" type="submit" onclick="document.getElementById('settings').name='settings'">
                                                <i class="fe fe-check-circle"></i>
                                                Сохранить
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </form>
                        <div  class="card">
                            <div class="card-header border-bottom">
                                <h4 class="mb-0">Кузовы автомобиля</h4>

                            </div>
                            @if(count($autoBodies))
                                @foreach($autoBodies as $body)
                                    <form action="{{route('redactor.update-site-settings')}}" method="POST" enctype="multipart/form-data">
                                        @csrf
                                        <a data-toggle="collapse" href="#auto-body-{{$body->id}}" aria-expanded="true" aria-controls="test-block"">
                                            <h5 class="m-5">{{$body->name ?? $body->type ? \App\Enums\UserAuto\BodyType::getName($body->type) : ''}}</h5>
                                        </a>
                                        <div id="auto-body-{{$body->id}}" class="collapse">
                                            <input type="hidden" value="{{$body->id}}" name="auto_body_id">
                                            <div class="card-body p-0 task-edit-main">
                                                <div class="row p-5 border-bottom">

                                                    <div class="col-sm-12 col-md-12 col-xl-6">
                                                        <div class="form-group">
                                                            <label class="form-label text-muted">Тип кузова</label>
                                                            <select class="form-control select2 form-select select2-hidden-accessible text-dark" name="auto_body_type" id="auto_body_type">
                                                                @foreach(\App\Enums\UserAuto\BodyType::list() as $key => $value)
                                                                    <option @if($body->type == $key) selected @endif value="{{$key}}">{{$value}}</option>
                                                                @endforeach
                                                            </select>
                                                        </div>
                                                    </div>

                                                    <div class="col-sm-12 col-md-12 col-xl-6">
                                                        <div class="form-group">
                                                            <label class="form-label text-muted">Название кузова</label>
                                                            <input type="text" class="form-control text-dark @error('auto_body_name') is-invalid @enderror" aria-describedby="validationServer03Feedback" value="{{$body->name}}" name="auto_body_name" placeholder="Название кузова (можно оставить пустым)">
                                                            <div id="validationServer03Feedback" class="invalid-feedback">@error('auto_body_name') {{$message}} @enderror</div>
                                                        </div>
                                                    </div>

                                                    <div class="col-sm-12 col-md-12 col-xl-6">
                                                        <div class="form-group">
                                                            <label class="form-label text-muted">Ссылка на картинку</label>
                                                            <input type="text" class="form-control text-dark @error('auto_body_image') is-invalid @enderror" aria-describedby="validationServer03Feedback" value="{{$body->image}}" name="auto_body_image" placeholder="ссылка на картинку">
                                                            <div id="validationServer03Feedback" class="invalid-feedback">@error('auto_body_image') {{$message}} @enderror</div>
                                                        </div>
                                                    </div>

                                                    <div class="col-sm-12 col-md-12 col-xl-6">
                                                        <div class="form-group">
                                                            <label class="form-label text-muted">Ссылка на страницу</label>
                                                            <input type="text" class="form-control text-dark @error('auto_body_link') is-invalid @enderror" aria-describedby="validationServer03Feedback" value="{{$body->link}}" name="auto_body_link" placeholder="Ссылка на страницу">
                                                            <div id="validationServer03Feedback" class="invalid-feedback">@error('auto_body_link') {{$message}} @enderror</div>
                                                        </div>
                                                    </div>

                                                    <div class="row p-5">
                                                        <div class="btn-list text-end">
                                                            <a class="btn btn-outline-danger" href="{{route('redactor.index')}}"> <i class="fe fe-x-circle"></i> Отмена</a>
                                                            <button class="btn btn-primary" type="submit" onclick="document.getElementById('data').name='auto_body'">
                                                                <i class="fe fe-check-circle"></i>
                                                                Сохранить
                                                            </button>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </form>
                                @endforeach
                            @endif
                            <form action="{{route('redactor.update-site-settings')}}" method="POST" enctype="multipart/form-data">
                                @csrf
                                <input type="hidden" id="auto_body">
                                <div>
                                    <div class="card-body p-0 task-edit-main">
                                        <div class="row p-5 border-bottom">

                                            <div class="col-sm-12 col-md-12 col-xl-6">
                                                <div class="form-group">
                                                    <label class="form-label text-muted">Тип кузова</label>
                                                    <select class="form-control select2 form-select select2-hidden-accessible text-dark" name="auto_body_type" id="auto_body_type">
                                                        @foreach(\App\Enums\UserAuto\BodyType::list() as $key => $value)
                                                            <option value="{{$key}}">{{$value}}</option>
                                                        @endforeach
                                                    </select>
                                                </div>
                                            </div>

                                            <div class="col-sm-12 col-md-12 col-xl-6">
                                                <div class="form-group">
                                                    <label class="form-label text-muted">Название кузова</label>
                                                    <input type="text" class="form-control text-dark @error('auto_body_name') is-invalid @enderror" aria-describedby="validationServer03Feedback" value="{{old('auto_body_name')}}" name="auto_body_name" placeholder="Название (можно оставить пустым)">
                                                    <div id="validationServer03Feedback" class="invalid-feedback">@error('auto_body_name') {{$message}} @enderror</div>
                                                </div>
                                            </div>

                                            <div class="col-sm-12 col-md-12 col-xl-6">
                                                <div class="form-group">
                                                    <label class="form-label text-muted">Ссылка на картинку</label>
                                                    <input type="text" class="form-control text-dark @error('auto_body_image') is-invalid @enderror" aria-describedby="validationServer03Feedback" value="{{old('auto_body_image')}}" name="auto_body_image" placeholder="ссылка на картинку">
                                                    <div id="validationServer03Feedback" class="invalid-feedback">@error('auto_body_image') {{$message}} @enderror</div>
                                                </div>
                                            </div>

                                            <div class="col-sm-12 col-md-12 col-xl-6">
                                                <div class="form-group">
                                                    <label class="form-label text-muted">Ссылка на страницу</label>
                                                    <input type="text" class="form-control text-dark @error('auto_body_link') is-invalid @enderror" aria-describedby="validationServer03Feedback" value="{{old('auto_body_link')}}" name="auto_body_link" placeholder="Ссылка на страницу">
                                                    <div id="validationServer03Feedback" class="invalid-feedback">@error('auto_body_link') {{$message}} @enderror</div>
                                                </div>
                                            </div>

                                            <div class="row p-5">
                                                <div class="btn-list text-end">
                                                    <a class="btn btn-outline-danger" href="{{route('redactor.index')}}"> <i class="fe fe-x-circle"></i> Отмена</a>
                                                    <button class="btn btn-primary" type="submit" onclick="document.getElementById('auto_body').name='auto_body'">
                                                        <i class="fe fe-check-circle"></i>
                                                        Добавить
                                                    </button>
                                                </div>
                                            </div>

                                        </div>
                                    </div>
                                </div>
                            </form>
                        </div>
					</div>
				</div>
				<!--ROW CLOSED-->
		</div>
	</div>
@endsection

@section('scripts')
	<!--Internal Fileuploads js-->
	<script src="{{asset('assets/plugins/fileuploads/js/fileupload.js')}}"></script>
	<script src="{{asset('assets/plugins/fileuploads/js/file-upload.js')}}"></script>


	<!-- SELECT2 JS -->
	<script src="{{asset('assets/plugins/select2/select2.full.min.js')}}"></script>

	<!--Internal Fancy uploader js-->
	<script src="{{asset('assets/plugins/fancyuploder/jquery.ui.widget.js')}}"></script>
	<script src="{{asset('assets/plugins/fancyuploder/jquery.fileupload.js')}}"></script>
	<script src="{{asset('assets/plugins/fancyuploder/jquery.iframe-transport.js')}}"></script>
	<script src="{{asset('assets/plugins/fancyuploder/jquery.fancy-fileupload.js')}}"></script>
	<!-- <script src="{{asset('assets/plugins/fancyuploder/fancy-uploader.js')}}"></script> -->

	<script src="{{asset('assets/js/formelementadvnced.js')}}"></script>


	<!-- картинка при редактировании -->
	<!-- data-default-file="../assets/images/photos/1.jpg" -->

	<script src="{{asset('assets/plugins/summernote-editor/summernote1.js')}}"></script>
	<script src="{{asset('assets/js/summernote.js')}}"></script>

    <!-- bootstrap js -->
    <script src="https://maxcdn.bootstrapcdn.com/bootstrap/4.1.0/js/bootstrap.min.js"></script>

@endsection
