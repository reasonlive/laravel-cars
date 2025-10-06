@extends('admin.master')

@section('content')
	<div class="side-app">
		<!-- CONTAINER -->
		<div class="main-container container-fluid">

			<!-- PAGE-HEADER -->
			<div class="page-header">
				<div>
					<h1 class="page-title">Изменение новости</h1>
				</div>
				<div class="ms-auto pageheader-btn">
					<ol class="breadcrumb">
						<li class="breadcrumb-item"><a href="/">Главная</a></li>
						<li class="breadcrumb-item"><a href="{{route('blog.index')}}">Новости</a></li>
						<li class="breadcrumb-item active" aria-current="page">Изменение новости</li>
					</ol>
				</div>
			</div>
			<!-- PAGE-HEADER END -->
			<form action="{{route('blog.update',['blog'=>$blog->slug])}}" method="POST" enctype="multipart/form-data">
				@csrf
				@method('PUT')
				<!--ROW OPENED-->
				<div class="row">
					<div class="col-lg-12 col-md-12">
						<div  class="card">
							<div class="card-header border-bottom">
								<h4 class="mb-0">Информация о новости</h4>
							</div>
							<div class="card-body p-0 task-edit-main">
								<div class="row p-5 border-bottom">
									<div class="col-sm-12 col-md-12 col-xl-12">
										<label class="form-label text-muted">Добавить картинку новости</label>
										<input type="file" name="file" class="dropify" data-height="200" @if($blog->image !== null) data-default-file="{{ asset($blog->image) }}" @endif/>
									</div>
									<div class="col-sm-12 col-md-12 col-xl-6">
										<div class="form-group">
											<label class="form-label text-muted">Название</label>
											<input type="text" class="form-control text-dark @error('name') is-invalid @enderror" aria-describedby="validationServer03Feedback" value="{{$blog->name}}" name="name" placeholder="Введите название новости">
											<div id="validationServer03Feedback" class="invalid-feedback">@error('name') {{$message}} @enderror</div>
										</div>
									</div>
									<div class="col-sm-12 col-md-12 col-xl-12">
										<label class="form-label text-muted">Содержание</label>

										<div class="form-group">
											<select class="form-control select2 form-select text-dark mb-5" name="select_page_type" id="select_page_type">
												<option value="self_create">Создать вручную</option>
												<option value="use_constructor" {{$blog->use_constructor == 1 ? 'selected' : ''}}>Использовать уже созданную страницу</option>
											</select>
										</div>

										<div class="self_create_block {{$blog->use_constructor == 1 ? 'd-none' : ''}}">
											<textarea id="summernote" name="description">{{$blog->description}}</textarea>	
										</div>
										<div class="use_constructor_block {{$blog->use_constructor == 1 ? '' : 'd-none'}}">
											<div class="form-group">
												<select class="form-control select2 form-select select2-show-search text-dark" name="use_template" id="use_template">
													@foreach ($templates as $template)
														<option value="{{$template->slug}}">{{$template->name}}</option>
													@endforeach
												</select>	
											</div>
										</div>
									</div>
									<div class="col-sm-12 col-md-12 col-xl-6">
										<div class="form-group">
											<label class="form-label text-muted">Краткое описание:</label>
											<textarea class="form-control @error('short_description') is-invalid @enderror" name="short_description" id="company-address" cols="30" rows="4" placeholder="Введите краткое описание">{{$blog->short_description}}</textarea>
											<div id="validationServer03Feedback" class="invalid-feedback">@error('short_description') {{$message}} @enderror</div>
										</div>
									</div>
								</div>
								<div class="row p-5 border-bottom"></div>
								<div class="row p-5">
									<div class="btn-list text-end">
										<a class="btn btn-outline-danger" href="{{route('blog.index')}}"> <i class="fe fe-x-circle"></i> Отмена</a>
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
		})();

		$(document).ready(function () {
			$('.select2').select2();

			$(document).on('change', '#select_page_type', function() {
				let value = $(this).find(':selected').val();
				if (value == 'use_constructor') {
					$('.self_create_block').addClass('d-none');
					$('.use_constructor_block').removeClass('d-none');
				} else if (value == 'self_create'){
					$('.use_constructor_block').addClass('d-none');
					$('.self_create_block').removeClass('d-none');
				}

			});
		});
	</script>
@endsection
			