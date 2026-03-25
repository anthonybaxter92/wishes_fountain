@extends('layouts.dashboard')

@section('content')

<div class="content">
            <div class="container-fluid">
                <div class="row">
                    <div class="col-md-12">
                        <div class="card">
                            <div class="header">
                                <h4 class="title">Nuevo Tema</h4>
                            </div>
                            <div class="content">
                                <form action="{{ URL::to('/dashboard/save_post') }}" method="post" enctype="multipart/form-data">
                                    <!--<div class="row">
                                        <div class="col-md-5">
                                            <div class="form-group">
                                                <label>Company (disabled)</label>
                                                <input type="text" class="form-control" disabled placeholder="Company" value="Creative Code Inc.">
                                            </div>
                                        </div>
                                        <div class="col-md-3">
                                            <div class="form-group">
                                                <label>Username</label>
                                                <input type="text" class="form-control" placeholder="Username" value="michael23">
                                            </div>
                                        </div>
                                        <div class="col-md-4">
                                            <div class="form-group">
                                                <label for="exampleInputEmail1">Email address</label>
                                                <input type="email" class="form-control" placeholder="Email">
                                            </div>
                                        </div>
                                    </div>-->
                                    {!! csrf_field() !!}
                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label>Titulo</label>
                                                <input id="np_title" name="np_title" type="text" class="form-control" placeholder="" value="" required>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label>Componente</label>
                                                <input id="np_component" name="np_component" type="text" class="form-control" placeholder="" value="" disabled="disabled">
                                            </div>
                                        </div>
                                        <!--<div class="col-md-6">
                                            <div class="form-group">
                                                <label>Last Name</label>
                                                <input type="text" class="form-control" placeholder="Last Name" value="Andrew">
                                            </div>
                                        </div>-->
                                    </div>
                                        
                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label>Módulo</label>
                                                <select id="np_module" name="np_module" class="form-control" >
                                                    <option selected="true" disabled="disabled">Seleccione</option>
                                                    @foreach($modules as $m)
                                                    <option np-component="{{ $m->getTypeOfComponentAssociated->name }}" value="{{ $m['id'] }}">{{$m['code'].' '.$m['name']}}</option>
                                                    @endforeach
                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label>Submódulo</label>
                                                <select id="np_submodule" name="np_submodule" class="form-control" disabled>
                                                    <option selected="true" disabled="disabled">Seleccione</option>
                                                </select>
                                            </div>
                                        </div>
                                    </div>
                                    
                                    <div class="row">
                                        <div class="col-md-12">
                                            <div class="form-group">
                                                <label>Documento</label> <small>(Recuerde respetar el formato PDF establecido)</small>
                                                <input id="np_doc" name="np_doc" type="file" class="form-control" placeholder="" value="Documento PDF" required>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="row">
                                        <div class="col-md-12">
                                            <div class="form-group">
                                                <label>Descripción</label>
                                                <textarea id="np_description" name="np_description" rows="5" class="form-control" placeholder="" value=""></textarea>
                                            </div>
                                        </div>
                                    </div>
                                    
                                    <div class="col-md-2">
                                        <button type="submit" class="btn btn-info btn-fill pull-left">Guardar</button>
                                    </div>
                                    <div class="col-md-2">
                                        <a class="btn btn-danger btn-fill pull-left"href="{{ URL::to('/dashboard/list_post') }}">Cancelar</a>
                                    </div>
                                    
                                    
                                    <div class="clearfix"></div>
                                </form>
                            </div>
                        </div>
                    </div>
                    

                </div>
            </div>
        </div>

@endsection

@section('script')

    <script type="text/javascript">
    	$('#posts').addClass('active');
        
        $("#np_module" ).change(function() {
            $("#np_submodule").prop('disabled', false);
            
            $("#np_component").val($("#np_module" ).attr('np-component'));
        alert($("#np_module" ).attr('np-component'));
            //alert($("#np_module" ).val());
            
             /*var formData = new FormData();

            formData.append("_token", document.querySelector('meta[name="csrf-token"]').getAttribute('content'));
            formData.append("np_module", $("#np_module").val());

            $.ajax({

                    url: "{{ URL::to('dashboard/') }}",
                    type: "POST",
                    data: formData,
                    dataType: "json"

                }).done(function(data) {

                }).fail(function(data) {
                    console.log(data);
                    $("#").append("<div class='alert alert-danger'>Falla al cargar los archivos</div>");
            });*/
            
            $.get("{{ URL::to('dashboard/get_submodules') }}/"+$("#np_module" ).val(), function( data ) {
              datos = JSON.parse(data);
                $("#np_submodule").html("");
                $("#np_submodule").append("<option selected='true' disabled='disabled'>Seleccione</option>");
                for(i = 0; i < datos.length; i++){
                    $("#np_submodule").append("<option value='"+datos[i]['id']+"' selected='false'>"+datos[i]['code']+"  "+datos[i]['name']+"</option>");
                }
            });
        });
        
	</script>

@endsection