@extends('layouts.dashboard')

@section('content')

<div class="content">
            <div class="container-fluid">
                <div class="row">
                    <div class="col-md-12">
                        <div class="card">
                            <div class="header">
                                <h4 class="title">Detalle Tema</h4>
                            </div>
                            <div class="content">
                                
                                    <div class="typo-line">
                                        <h4><p class="category">Titulo</p>{{ $post['title'] }}</h4>
                                    </div>
                                
                                    <div class="typo-line">
                                        <h4><p class="category">M&oacute;dulo</p>{{ $post->getModuleAssociated()->get()[0]['name'] }}</h4>
                                    </div>
                                
                                    <div class="typo-line">
                                        <h4><p class="category">Subm&oacute;dulo</p>{{ $post->getSubmoduleAssociated()->get()[0]['name'] }}</h4>
                                    </div>
                                
                                    <div class="typo-line">
                                        <p><span class="category">Descripci&oacute;n</span>{{ $post['description'] }}</p>
                                    </div>
                                
                                    <div class="col-md-2">
                                        <a class="btn btn-info btn-fill pull-left"href="{{ URL::to('/dashboard/list_post') }}">Regresar</a>
                                    </div>
                                    
                                    
                                    <div class="clearfix"></div>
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
        
        });
        
	</script>

@endsection