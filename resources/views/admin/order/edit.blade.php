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
@php
$user = $ticket->car?->user()->first();
@endphp
<div class="side-app">
	<!-- CONTAINER -->
	<div class="main-container container-fluid">

		<!-- PAGE-HEADER -->
		<div class="page-header">
			<div>
				<h1 class="page-title">Редактирование заказа</h1>
			</div>
			<div class="ms-auto pageheader-btn">
				<ol class="breadcrumb">
					<li class="breadcrumb-item"><a href="{{route('dashboard')}}">Главная</a></li>
					<li class="breadcrumb-item"><a href="/admin/orders">Заказы</a></li>
					<li class="breadcrumb-item active" aria-current="page">Редактирование заказа</li>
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
					<form action="/admin/orders/{{$ticket->id}}" method="POST">
					@csrf
					@method('PUT')
						<div class="card-body">
							<div class="table-responsive">
								<table class="table table-bordered">
									<thead>
										<tr>
											<th class="wd-15p border-bottom-0">Клиент</th>
                                            <th class="wd-15p border-bottom-0">Авто</th>
                                            <th class="wd-15p border-bottom-0">СТО</th>
											<th class="wd-15p border-bottom-0">Услуга</th>
											<th class="wd-15p border-bottom-0">Произведенные работы</th>
											<th class="wd-15p border-bottom-0">Статус заявки</th>
										</tr>
									</thead>
									<tbody>
											<tr data-slug="{{$ticket->id}}">
												<td>
													{{$user?->getFullName() ?? $ticket->name}}<br><br>
													Почта: {{$user?->email ?? $ticket->email}} <br>
													Телефон: {{$user?->phone ?? $ticket->phone}}
												</td>
												<td>
                                                    Название: {{$ticket->car?->getFullName()}} <br>
													Характеристики: {{$ticket->car?->getCharacteristics()}} <br>
												</td>
												<td>
                                                    Название: {{$ticket->service?->name}} <br>
                                                    Адерс: {{$ticket->service?->getAddress()}} <br>
                                                    Телефон: {{$ticket->service?->phone}}
												</td>
                                                <td>
                                                    {{$ticket->getType()}}
                                                </td>
                                                <td>
                                                    Нет
                                                </td>
												<td>
													<div class="form-group">
														<label class="form-label text-muted"></label>
														<select class="form-control select2-show-search form-select" name="status" id="status" data-placeholder="Выберите статус">
                                                            @foreach(\App\Enums\Tickets\TicketStatus::list() as $key => $value)
                                                                <option @if($ticket->status === $key) selected @endif value="{{$key}}">{{$value}}</option>
                                                            @endforeach
                                                        </select>
													</div>
												</td>
											</tr>
									</tbody>
								</table>
							</div>

							<div class="order_products__block">

							</div>

							<div class="row p-5">
								<div class="btn-list text-end">
									<a class="btn btn-outline-danger" href="/admin/orders"> <i class="fe fe-x-circle"></i> Отмена</a>
									<button class="btn btn-primary" type="submit" id="order_submit"> <i class="fe fe-check-circle"></i> Сохранить</button>
								</div>
							</div>
						</div>
					</form>
				</div>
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

			$(document).on('click','#deleteBtn',function(e){
				e.preventDefault();
				var slug = $(this).data('slug');
				var name = $(this).data('name');
				var html = `<div class="modal-dialog modal-dialog-centered" role="document">
				<div class="modal-content modal-content-demo">
					<div class="modal-header">
						<h6 class="modal-title">Удаление</h6><button aria-label="Close" class="btn-close" data-bs-dismiss="modal" ><span aria-hidden="true">&times;</span></button>
					</div>
					<div class="modal-body">
						<h6>Вы уверены, что хотите удалить заказ <strong>№${name}</strong></h6>
					</div>
					<div class="modal-footer">
						<button class="btn btn-primary" id="delete" data-slug="${slug}">Удалить</button> <button class="btn btn-light" data-bs-dismiss="modal" >Отмена</button>
					</div>
				</div>
			</div>`;


				$('#modaldemo1').html('').append(html);
				$('#modaldemo1').modal('show');

			});

			$(document).on('click','#delete',function(e){
				e.preventDefault();
				var slug = $(this).data('slug');

				$.ajax({
					type: 'DELETE',
					url: "/admin/product/"+slug,
					headers: {
						'X-CSRF-TOKEN': "{{ csrf_token() }}"
					},
					success: function (data) {
						if(data == 'true'){
							$("tr[data-slug=" + slug + "]").remove();
							$('#modaldemo1').modal('hide');
							not7("Заказ был успешно удален");
						}else{
							$('#modaldemo1').modal('hide');
						}
					},
					error: function (error) {
						console.log(error);
					}
				});
        	});
		});
	</script>

@endsection
