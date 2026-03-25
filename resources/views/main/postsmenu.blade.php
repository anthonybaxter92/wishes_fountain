@extends('layouts.main')

@section('script_source')

@endsection

@section('content')
    <!-- desktop-->
    <div class="container" align="center">
        <!--<h1 class="titleMenu">Unidades de Negocio</h1>-->
    </div>

    <div class="banner" style="--banner: url('{{ $module['banner'] }}');">

		<div class="banner-text">
			
			<h2>{{ $module['name'] }}</h2>
            <h3>{{ $module['code'] }}</h3>

		</div> <!-- end banner-text -->
		
	</div> <!-- end banner -->

    @if($posts->count() == 0)
    <div class="no-results" align="center">
        <h3 class="">Sin resultados para mostrar</h3>
    </div>
    @else
    <div id="desktop" class="container" >
        <br><br>
        <div class="">

            <!--<span class="toggler active" data-toggle="grid"><span class="glyphicon glyphicon-th"></span></span>
            <span class="toggler" data-toggle="list"><span class="glyphicon glyphicon-th-list"></span></span>-->

            <ul class="surveys grid">

                @foreach($posts as $p)
                
                <li id="{{$p['id']}}" name="{{'ub'.$p['id']}}"  class="survey-item">
                    
                    <input id="{{'project'.$p['id']}}" type="hidden" value="{{ $p['route'] }}">
                    
                    {{--@foreach($p->getChapters as $atts => $at)
                    <input id="{{ $atts }}" type="hidden" value="{{ $at }}" class="attributes">
                    @endforeach --}}
                    
                    <input id="post_route" type="hidden" value="{{-- $at --}}" wf-route="{{ WishesFountain::wf_makeRoutePost($id_module, $p['id_submodule'], $p['id']) }}" class="attributes">
                    
                    <!--<span class="survey-country list-only">-->
                    <span class="survey-country">
                        {{ $p->getUserAssociated()->first()->name}}
                    </span>

                    <span class="survey-name">
                        {{ $p['title'] }}
                    </span>

                    <span class="survey-country grid-only">
                        Articulos: {{  count($p->getChapters()->get())}}
                    </span>
                    <br>
                    <span class="survey-country grid-only">
                        Publicaci&oacute;n: {{ WishesFountain::wf_setDateFormat($p['created_at']) }}
                    </span>
                    <br>
                    <span class="survey-country grid-only">
                        {{ $p->getSubmoduleAssociated->get()[0]['code']." ".$p->getSubmoduleAssociated->get()[0]['name'] }}
                    </span>
                    
                    <div class="pull-right">

                    <span class="survey-progress">
                    <span class="survey-progress-bg">
                    <span class="survey-progress-fg" style="width: {{-- $p['progress'] --}} 50%;"></span>
                    </span>

                    <span class="survey-progress-labels">
                    <span class="survey-progress-label">
                    {{-- $p['progress'] --}} 50%
                    </span>

                    <span class="survey-completes">
                    490 / 500
                    </span>
                    </span>
                    </span>

                    <!--<span class="survey-end-date ended">
                    2020 - Enero 10
                    
                    </span>-->
                    <span class="survey-stage">
                    <span class="stage draft">Draft</span>
                    <span class="stage awarded">Awarded</span>
                    <span class="stage live">Live</span>
                    <span class="stage ended active">Ended</span>
                    </span>
                    </div>
                </li>
                
                @endforeach
                
            </ul>

        </div>
        
        <div id="somedialog" class="dialog">
            <div class="dialog-overlay"></div>
            <div class="dialog-content">
                <h2></h2>
                
                <div class="row">
                    
                    <div class="col-md-12 col-sm-12 col-xs-12"> <a id="menu_route_post" href="#" class="animated-button victoria-one">Abrir</a> </div>
                    <div class="col-md-12 col-sm-12 col-xs-12"> <a id="route_calificar" href="#" class="animated-button victoria-one">Calificar</a> </div>
                    <div class="col-md-12 col-sm-12 col-xs-12"> <a id="route_" href="#" class="animated-button victoria-one">Reportar</a> </div>
                    
                    <!--<div id="attributesWindow"></div>-->
                    
                </div>
            </div>
        </div>

    </div>
    @endif

@endsection

@section('script')
    <script type="text/javascript">
        $(document).ready(function(){
            
            var d = $('#somedialog');
            
            (function () {
                $(function () {
                    return $('[data-toggle]').on('click', function () {
                        var toggle;
                        toggle = $(this).addClass('active').attr('data-toggle');
                        $(this).siblings('[data-toggle]').removeClass('active');
                        return $('.surveys').removeClass('grid list').addClass(toggle);
                    });
                });
            }.call(this));
            
            $('.survey-item').click(function (){
                //location.href = $(this).find(".route").val();
                
                /*$('#attributesWindow').html("");
                
                /*$(this).find(".attributes").each( function() {
                    
                    ruta = $(this).val();
                    
                    $('#attributesWindow').html(""+$('#attributesWindow').html()+'<div class="col-md-12 col-sm-12 col-xs-12"> <a href="'+ruta+'" class="animated-button victoria-one">'+$(this).attr('id')+'</a> </div>');
                });*
                
                //$("#rute").attr("href", $("#project"+this.id).val());
                
                $("#menu_route_post").attr("href", $(this).find("#post_route").attr('wf-route'));
                //console.log($("#route_post").attr('wf-route'));
                d.removeClass('dialog-close');
                d.addClass('dialog-open');*/
            });
            
            /*$('.close, .dialog-overlay').click(function(e){
                d.removeClass('dialog-open');
                d.addClass('dialog-close');
            });*/
            
        });
    </script>
@endsection