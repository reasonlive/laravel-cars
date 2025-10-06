@extends('admin.master')

@section('style')
<style>
	.order_image {
		width: 60px;
		height: 60px;
	}

	.order_image img{
		height: 100%;
		object-fit: contain;
	}

	.f12l16 {
		font-size: 12px;
		line-height: 16px;
		font-weight: 400;
  		color: #93999e;
	}
	.prim-clr {
		color: #000;
	}
</style>
@endsection

@section('content')
<div class="side-app">
	<!-- CONTAINER -->
	<div class="main-container container-fluid">

		<!-- PAGE-HEADER -->
		<div class="page-header">
			<div>
				<h1 class="page-title">Просмотр заказа</h1>
			</div>
			<div class="ms-auto pageheader-btn">
				<ol class="breadcrumb">
					<li class="breadcrumb-item"><a href="{{route('dashboard')}}">Главная</a></li>
					<li class="breadcrumb-item"><a href="/admin/orders">Заказы</a></li>
						<li class="breadcrumb-item active" aria-current="page">Просмотр заказа</li>
				</ol>
			</div>
		</div>
		<!-- PAGE-HEADER END -->

		<!-- Row -->
		<div class="row row-sm">
			<div class="col-lg-12">
				<div class="card">
					<div class="card-header border-bottom">
						<h3 class="card-title">Заказ №{{$ticket->id}} от {{$ticket->getDate()}}</h3>
					</div>
					<div class="card-body">
						<div class="table-responsive">
							<table class="table table-bordered">
								<thead>
									<tr>
										<th class="wd-15p border-bottom-0">Покупатель</th>
										<th class="wd-15p border-bottom-0">Доставка</th>
										<th class="wd-15p border-bottom-0">Стоимость услуг</th>
										<th class="wd-15p border-bottom-0">Оплачено</th>
										<th class="wd-15p border-bottom-0">Статус заказа</th>
									</tr>
								</thead>
								<tbody>
										<tr data-slug="{{$ticket->id}}">
											<td>
												{{$ticket->name}}<br><br>
												Почта: {{$ticket->email}} <br>
												Телефон: {{$ticket->phone}}
											</td>
											<td>
												Адрес: {{$ticket->service->getAddress()}} <br>
											</td>
											<td>
												Тип оплаты: {{$ticket->payment_type}} <br>
												Стоимость доставки: {{$ticket->delivery_price}} <br>
												Стоимость всех товаров: {{$ticket->products_price}} <br>
												Итого: {{$ticket->total_price}}
											</td>
											<td>
												{{$ticket->is_paid}}
											</td>
											<td>
												{{$ticket->is_complete}}
											</td>
										</tr>
								</tbody>
							</table>
						</div>

						<div class="order_products__block">

					</div>

				</div>
				<a href="/admin/orders" class="btn btn-warning">Назад</a>
			</div>
		</div>
		<!-- End Row -->

		<div class="modal fade"  id="modaldemo1">

		</div>
	</div>
</div>
@endsection


@section('scripts')

	<!-- DATA TABLE JS-->
	<script src="{{asset('assets/plugins/datatable/js/jquery.dataTables.min.js')}}"></script>
	<script src="{{asset('assets/plugins/datatable/js/dataTables.bootstrap5.js')}}"></script>
	<script src="{{asset('assets/plugins/datatable/js/dataTables.buttons.min.js')}}"></script>
	<script src="{{asset('assets/plugins/datatable/js/buttons.bootstrap5.min.js')}}"></script>
	<script src="{{asset('assets/plugins/datatable/js/jszip.min.js')}}"></script>
	<script src="{{asset('assets/plugins/datatable/pdfmake/pdfmake.min.js')}}"></script>
	<script src="{{asset('assets/plugins/datatable/pdfmake/vfs_fonts.js')}}"></script>
	<script src="{{asset('assets/plugins/datatable/js/buttons.html5.min.js')}}"></script>
	<script src="{{asset('assets/plugins/datatable/js/buttons.print.min.js')}}"></script>
	<script src="{{asset('assets/plugins/datatable/js/buttons.colVis.min.js')}}"></script>
	<script src="{{asset('assets/plugins/datatable/dataTables.responsive.min.js')}}"></script>
	<script src="{{asset('assets/plugins/datatable/responsive.bootstrap5.min.js')}}"></script>
	<script src="{{asset('assets/js/table-data.js')}}"></script>

	<!-- NOTIFICATION -->

		<script src="{{asset('assets/plugins/notify/js/rainbow.js')}}"></script>
		<script src="{{asset('assets/plugins/notify/js/sample.js')}}"></script>
		<!-- <script src="{{asset('assets/plugins/notify/js/jquery.growl.js')}}"></script> -->
		<script src="{{asset('assets/plugins/notify/js/notifIt.js')}}"></script>

	<script>
		$(document).ready(function(){
		});
	</script>

@endsection
