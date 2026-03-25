@extends('layouts.main')

@section('content')
    <!-- desktop-->
    <!--<div class="container" align="center">
        <h1 class="titleMenu">Modulos</h1>
    </div>-->

    <div id="desktop" class="container" >

        <nav id="mm" class='menu'>
            
            @foreach($modules as $m)
            
            <a id="{{$m['id']}}" name="{{'md'.$m['id']}}" class="nav open" href="{{ WishesFountain::wf_makeRouteModule($m->id) }}" target="">
                <div class="icon">
                </div>
                <i class="fa {{$m['icon']}} fa-6" aria-hidden="true"></i>
                <div class="icon">{{$m['code'].' '.$m['name']}}</div>
                
                <!--<input id="{{'project'.$m['id']}}" type="hidden" value="{{ $m['rute'] }}">-->
                
                {{-- @foreach($m->getSubmodules as $atts => $at) --}}
                
                   <!--<input id="{{-- $atts --}}" type="hidden" value="{{-- $at --}}" wf-name-submodule='{{-- $at->name --}}' wf-route='{{-- WishesFountain::wf_makeRouteModule($m->id, $at->id) --}}' class="attributes">-->
                
                {{-- @endforeach --}}
            </a>
            
            @endforeach
            
        </nav>

    </div>
@endsection

@section('script')
    <script type="text/javascript">
        $(document).ready(function(){

            var d = $('#somedialog');
            
            /*$('.open').click(function(e){
                
                //alert($(this).children("attributes"));
                
                $('#attributesWindow').html("");
                
                $(this).find(".attributes").each( function() {
                    
                    //ruta = $(this).val();
                    
                    ruta = $(this).attr('wf-route');
                    
                    $('#attributesWindow').html(""+$('#attributesWindow').html()+'<div class="col-md-12 col-sm-12 col-xs-12"> <a href="'+ruta+'" class="animated-button victoria-one">'+$(this).attr('wf-name-submodule')+'</a> </div>');
                });
                
                $("#rute").attr("href", $("#project"+this.id).val());
                //$("#rute2").attr("href", $("#2r"+this.id).val());
                
                d.removeClass('dialog-close');
                d.addClass('dialog-open');
                
                //alert($("#1r"+this.id).val()+" "+$("#2r"+this.id).val());
            });*/
            
            /*$('.close, .dialog-overlay').click(function(e){
                d.removeClass('dialog-open');
                d.addClass('dialog-close');
            });*/

        });
    </script>
@endsection