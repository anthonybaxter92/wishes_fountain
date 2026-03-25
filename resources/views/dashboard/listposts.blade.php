@extends('layouts.dashboard')

@section('content')

<div class="content">
            <div class="container-fluid">
                <div class="row">
                    
                    <div class="col-md-8">
                        <div class="card">
                            <div class="header">
                                <h4 class="title"></h4>
                            </div>
                            <div class="content">
                                <form>
                                    
                                    <a class="btn btn-info btn-fill pull-left"href="{{ URL::to('/dashboard/new_post') }}">Nuevo Tema</a>
                                    <div class="clearfix"></div>
                                </form>
                            </div>
                        </div>
                    </div>
                    
                    <div class="col-md-12">
                        <div class="card">
                            <div class="header">
                                <h4 class="title">Temas y contenidos</h4>
                                <p class="category">Relacion de aportaciones realizadas</p>
                            </div>
                            <div class="content table-responsive table-full-width">
                                <table class="table table-hover table-striped">
                                    <thead>
                                    	<th>Titulo</th>
                                    	<th>Modulo</th>
                                    	<th>Submodulo</th>
                                    	<th>Documentos</th>
                                        <th></th>
                                    </thead>
                                    <tbody>
                                        @foreach($posts as $p)
                                        <tr>
                                        	<td>{{ $p->title }}</td>
                                        	<td>{{ $p->getModuleAssociated()->get()[0]['name'] }}</td>
                                        	<td>{{ $p->getSubmoduleAssociated()->get()[0]['name'] }}</td>
                                        	<td>{{ count($p->getChapters()->get()) }}</td>
                                            <td><a class="btn btn-info btn-fill pull-left"href="{{ URL::to('/dashboard/showPost').'/'.$p->id }}">Detalle</a></td>
                                        </tr>
                                        @endforeach
                                    </tbody>
                                </table>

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
	</script>

@endsection