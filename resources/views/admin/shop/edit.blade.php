@extends('admin.master')

@section('content')
	<div class="side-app">
		<!-- CONTAINER -->
		<div class="main-container container-fluid">

			<!-- PAGE-HEADER -->
			<div class="page-header">
				<div>
					<h1 class="page-title">Измененить СТО</h1>
				</div>
				<div class="ms-auto pageheader-btn">
					<ol class="breadcrumb">
						<li class="breadcrumb-item"><a href="/">Главная</a></li>
						<li class="breadcrumb-item"><a href="{{route('shop.index')}}">Список СТО</a></li>
						<li class="breadcrumb-item active" aria-current="page">Изменить СТО</li>
					</ol>
				</div>
			</div>
			<!-- PAGE-HEADER END -->
			<form action="{{route('shop.update',['shop'=>$shop->id])}}" method="POST" enctype="multipart/form-data">
				@csrf
				<!--ROW OPENED-->
				<div class="row">
					<div class="col-lg-12 col-md-12">
						<div  class="card">
							<div class="card-header border-bottom">
								<h4 class="mb-0">Информация об СТО</h4>
							</div>
							<div class="card-body p-0 task-edit-main">
								<div class="row p-5 border-bottom">
									<div class="col-sm-12 col-md-12 col-xl-6">
										<div class="form-group">
											<label class="form-label text-muted">Название СТО</label>
											<input type="text" class="form-control text-dark @error('name') is-invalid @enderror" aria-describedby="validationServer03Feedback" value="{{$shop->name}}" name="name" placeholder="Введите  название магазина">
											<div id="validationServer03Feedback" class="invalid-feedback">@error('name') {{$message}} @enderror</div>
										</div>
									</div>

									<div class="col-sm-12 col-md-12 col-xl-6">
										<div class="form-group">
											<label class="form-label text-muted">Название город </label>
											<input type="text" class="form-control text-dark @error('city') is-invalid @enderror" aria-describedby="validationServer03Feedback" value="{{$shop->city}}" name="city" placeholder="Введите  название города">
											<div id="validationServer03Feedback" class="invalid-feedback">@error('city') {{$message}} @enderror</div>
										</div>
									</div>

									<div class="col-sm-12 col-md-12 col-xl-12">
										<label class="form-label text-muted">Описание</label>
										<textarea name="description" style="width: 100%;height: 200px;border: 1px solid #eee;border-radius: 3px;padding: 15px;">{{$shop->description}}</textarea>
									</div>

									<div class="col-sm-12 col-md-12 col-xl-6">
										<div class="form-group">
											<label class="form-label text-muted">Адрес</label>
											<input type="text" class="form-control text-dark @error('address') is-invalid @enderror" aria-describedby="validationServer03Feedback" value="{{$shop->address}}" name="address" placeholder="Введите адрес">
											<div id="validationServer03Feedback" class="invalid-feedback">@error('address') {{$message}} @enderror</div>
										</div>
									</div>

									<div class="col-sm-12 col-md-12 col-xl-6">
										<div class="form-group">
											<label class="form-label text-muted">Телефон СТО</label>
											<input type="text" class="form-control text-dark @error('phone') is-invalid @enderror" aria-describedby="validationServer03Feedback" value="{{$shop->phone}}" name="phone" placeholder="Введите номер телефона">
											<div id="validationServer03Feedback" class="invalid-feedback">@error('phone') {{$message}} @enderror</div>
										</div>
									</div>
                                    <div class="col-sm-12 col-md-12 col-xl-6">
                                        <div class="form-group">
                                            <label class="form-label text-muted">Email СТО</label>
                                            <input type="text" class="form-control text-dark @error('email') is-invalid @enderror" aria-describedby="validationServer03Feedback" value="{{$shop->email}}" name="email" placeholder="Введите Email">
                                            <div id="validationServer03Feedback" class="invalid-feedback">@error('email') {{$message}} @enderror</div>
                                        </div>
                                    </div>
									<div class="col-sm-12 col-md-12 col-xl-6">
										<div class="form-group">
											<label class="form-label text-muted">Страна в которой находится СТО:</label>
											<select class="form-control select2 form-select select2-hidden-accessible text-dark" name="country" data-placeholder="Выберите категорию" tabindex="-1" aria-hidden="true">
													<option value="Беларусь" {{$shop->country=='Беларусь' ? 'selected' : ''}}>Беларусь</option>
													<option value="Россия" {{$shop->country=='Россия' ? 'selected' : ''}}>Россия</option>
													<option value="Казахстан" {{$shop->country=='Казахстан' ? 'selected' : ''}}>Казахстан</option>
											</select>
										</div>
									</div>
									<div class="col-sm-12 col-md-12 col-xl-6">
										<div class="form-group">
											<label class="form-label text-muted">Время работы</label>
											<input type="text" class="form-control text-dark @error('oclock') is-invalid @enderror" aria-describedby="validationServer03Feedback" value="{{$shop->oclock}}" name="oclock" placeholder="Введите время работы">
											<div id="validationServer03Feedback" class="invalid-feedback">@error('oclock') {{$message}} @enderror</div>
										</div>
									</div>

                                    <div class="col-sm-12 col-md-12 col-xl-12">
                                        <label class="form-label text-muted">Изменить изображение</label>
                                        <input type="file" name="file" class="dropify" data-height="200" @if($shop->image !== null) data-default-file="{{ $shop->image }}" @endif />
                                    </div>

								</div>
								<div class="row p-5">
									<div class="btn-list text-end">
										<a class="btn btn-outline-danger" href="{{route('shop.index')}}"> <i class="fe fe-x-circle"></i> Отмена</a>
										<button class="btn btn-primary" type="submit"> <i class="fe fe-check-circle"></i> Изменить</button>
									</div>
								</div>
							</div>
						</div>
					</div>
				</div>
				<!--ROW CLOSED-->
			</form>
		</div>
	</div>
@endsection

@section('scripts')
	<!--Internal Fileuploads js-->
	<script src="{{asset('assets/plugins/fileuploads/js/fileupload.js')}}"></script>
	<script src="{{asset('assets/plugins/fileuploads/js/file-upload.js')}}"></script>

	<!--Internal Fancy uploader js-->
	<script src="{{asset('assets/plugins/fancyuploder/jquery.ui.widget.js')}}"></script>
	<script src="{{asset('assets/plugins/fancyuploder/jquery.fileupload.js')}}"></script>
	<script src="{{asset('assets/plugins/fancyuploder/jquery.iframe-transport.js')}}"></script>
	<script src="{{asset('assets/plugins/fancyuploder/jquery.fancy-fileupload.js')}}"></script>
	<script src="{{asset('assets/plugins/fancyuploder/fancy-uploader.js')}}"></script>

	<!-- картинка при редактировании -->
	<!-- data-default-file="../assets/images/photos/1.jpg" -->

	<script src="{{asset('assets/plugins/summernote-editor/summernote1.js')}}"></script>
	<script>
		(function (e) {
			'use strict';
			$('#summernote').summernote({
				height:120,
			});
			$('#summernote2').summernote({
				height:120,
			});
		})();
	</script>
@endsection
