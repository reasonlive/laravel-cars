@extends('admin.master')

@section('content')
	<div class="side-app">
		<!-- CONTAINER -->
		<div class="main-container container-fluid">

			<!-- PAGE-HEADER -->
			<div class="page-header">
				<div>
					<h1 class="page-title">Добавление заказа</h1>
				</div>
				<div class="ms-auto pageheader-btn">
					<ol class="breadcrumb">
						<li class="breadcrumb-item"><a href="/">Главная</a></li>
						<li class="breadcrumb-item"><a href="{{route('order.index')}}">Заказы</a></li>
						<li class="breadcrumb-item active" aria-current="page">Добавление заказа</li>
					</ol>
				</div>
			</div>
			<!-- PAGE-HEADER END -->
			<form action="{{route('order.store')}}" method="POST" enctype="multipart/form-data">
				@csrf
				<input type="text" name="img_type" value="img" hidden>
				<!--ROW OPENED-->
				<div class="row">
					<div class="col-lg-12 col-md-12">
						<div  class="card">
							<div class="card-header border-bottom">
								<h4 class="mb-0">Информация о заказе</h4>
							</div>
							<div class="card-body p-0 task-edit-main">
								<div class="row p-5 border-bottom">
									<!-- ФИО и контактные данные покупателя -->
									<div class="col-sm-12 col-md-12 col-xl-4">
										<div class="form-group">
											<label class="form-label text-muted">Фамилия</label>
											<input type="text" class="form-control text-dark @error('last_name') is-invalid @enderror" aria-describedby="validationServer03Feedback" value="{{old('last_name')}}" name="last_name" placeholder="Введите фамилию покупателя">
											<div id="validationServer03Feedback" class="invalid-feedback">@error('last_name') {{$message}} @enderror</div>
										</div>
									</div>
									<div class="col-sm-12 col-md-12 col-xl-4">
										<div class="form-group">
											<label class="form-label text-muted">Имя</label>
											<input type="text" class="form-control text-dark @error('first_name') is-invalid @enderror" aria-describedby="validationServer03Feedback" value="{{old('first_name')}}" name="first_name" placeholder="Введите имя покупателя">
											<div id="validationServer03Feedback" class="invalid-feedback">@error('first_name') {{$message}} @enderror</div>
										</div>
									</div>
									<div class="col-sm-12 col-md-12 col-xl-4">
										<div class="form-group">
											<label class="form-label text-muted">Отчество</label>
											<input type="text" class="form-control text-dark @error('fath_name') is-invalid @enderror" aria-describedby="validationServer03Feedback" value="{{old('fath_name')}}" name="fath_name" placeholder="Введите отчество покупателя">
											<div id="validationServer03Feedback" class="invalid-feedback">@error('fath_name') {{$message}} @enderror</div>
										</div>
									</div>
									<div class="col-sm-12 col-md-12 col-xl-6">
										<div class="form-group">
											<label class="form-label text-muted">Email</label>
											<input type="text" class="form-control text-dark" value="{{old('email')}}" name="email" placeholder="Введите Email покупателя">
										</div>
									</div>
									<div class="col-sm-12 col-md-12 col-xl-6">
										<div class="form-group">
											<label class="form-label text-muted">Телефон</label>
											<input type="text" class="form-control text-dark" value="{{old('phone')}}" name="phone" placeholder="Введите телефон покупателя">
										</div>
									</div>									

									<!-- Доставка -->
									<div class="col-sm-12 col-md-12 col-xl-6">
										<div class="form-group">
											<label class="form-label text-muted">Выберите тип доставки:</label>
											<select class="form-control select2 form-select select2-hidden-accessible text-dark" name="category_id" data-placeholder="Выберите категорию" tabindex="-1" aria-hidden="true">
													<option value="Самовывоз">Самовывоз</option>
													<option value="Доставка курьером">Доставка курьером</option>
											</select>
										</div>
									</div>
									<div class="col-sm-12 col-md-12 col-xl-6">
										<div class="form-group">
											<label class="form-label text-muted">Стоимость доставки</label>
											<input type="text" class="form-control text-dark" value="{{old('delivery_price')}}" name="delivery_price" placeholder="Введите телефон покупателя">
										</div>
									</div>
									<div class="col-12">
										<div class="form-group">
											<label class="form-label text-muted">Адрес доставки</label>
											<input type="text" class="form-control text-dark" value="{{old('full_delivery_address')}}" name="full_delivery_address" placeholder="г. Минск, пр-т Независимости 133/1">
										</div>
									</div>
									
									<!-- написать логику добавления продукта -->
								</div>
								<div class="row p-5">
									<div class="btn-list text-end">
										<a class="btn btn-outline-danger" href="{{route('order.index')}}"> <i class="fe fe-x-circle"></i> Отмена</a>
										<button class="btn btn-primary" type="submit"> <i class="fe fe-check-circle"></i> Сохранить</button>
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

	<!--Internal Fancy uploader js-->
	<script src="{{asset('assets/plugins/fancyuploder/jquery.ui.widget.js')}}"></script>
	<script src="{{asset('assets/plugins/fancyuploder/jquery.fileupload.js')}}"></script>
	<script src="{{asset('assets/plugins/fancyuploder/jquery.iframe-transport.js')}}"></script>
	<script src="{{asset('assets/plugins/fancyuploder/jquery.fancy-fileupload.js')}}"></script>
	<script src="{{asset('assets/plugins/fancyuploder/fancy-uploader.js')}}"></script>

	<!-- картинка при редактировании -->
	<!-- data-default-file="../assets/images/photos/1.jpg" -->

	<script>
	</script>
@endsection
			