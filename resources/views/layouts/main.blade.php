<!DOCTYPE html>
<html lang="en">
<head>

    <title>Wishes Fountain</title>

    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="_token" content="{!! csrf_token() !!}"/>

    <link rel="icon" href="img/favicon.ico'">

    <link rel="stylesheet" href="{{ URL::to('css/bootstrap-theme.css') }}">
    <link rel="stylesheet" href="{{ URL::to('css/bootstrap-theme.min.css') }}">
    <link rel="stylesheet" href="{{ URL::to('css/bootstrap.css') }}">
    <link rel="stylesheet" href="{{ URL::to('css/bootstrap.min.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ URL::to('css/dashboard/mainmenu.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ URL::to('css/dashboard/menuposts.css') }}">
    {{-- WishesFountain::css() --}}

    <link href="http://fonts.googleapis.com/css?family=Oswald:700|Droid+Serif:400,700italic" rel="stylesheet" type="text/css" />
    <link href="http://netdna.bootstrapcdn.com/font-awesome/4.7.0/css/font-awesome.css" rel="stylesheet"/>

    <!--<script type="text/javascript" src="js/TweenLite.min.js"></script>
	<script type="text/javascript" src="js/TweenMax.min.js"></script>-->
    <script type="text/javascript" src="{{ URL::to('js/jquery-1.8.3.min.js') }}"></script>
    
    @yield('script_source')

</head>
<body>

<!--header-->
<div class="cabecera container" width="100%">
    <div>
        <div id="caption"> </div>
        <div id="backbutton">
            <a href="{{ URL::to('/') }}">
            <img src="{{ URL::to('img/fountain.png') }}" width="20%" />
            {{-- WishesFountain::logo() --}}
            </a>
        </div>
        <div id="search">
            <a href="#">
                <i class="fa fa-search fa-6" aria-hidden="true"></i>
            </a>
        </div>
        <div id="pagecaption" align="center"> <h2>Wishes Fountain</h2> </div>
        <div id="current-user"><h5><i>{{ WishesFountain::getCurrentUser()['name']." ".WishesFountain::getCurrentUser()['last_name'] }}</i></h5></div>
        <div id="profile_picture">
            <img src="{{ WishesFountain::getCurrentUser()['picture'] }}" class="image--cover">
        </div>
    </div>
    
    <header id="header">
        <nav class="dc-menu">
            <a href="#" class="dc-menu-trigger"><span>Menu</span></a>
            <div class="menu-overlay">
                <ul>
                    <li>Perfil</li> 
                    <li>Ajustes</li>  
                    <li><a href="{{ URL::to('/dashboard/mainmenu') }}" target="_blank">Administrar</a></li>
                    <!--<li><a href="{{ URL::to('/logout') }}">Cerrar Sesi&oacute;n</a></li>-->                    
                    <li>
                        <a href="{{ route('logout') }}" class="signout" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                            <i class="fa fa-power-off"></i>Cerrar Sesión
                        </a>

                        <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
                            {{ csrf_field() }}
                        </form>      
                    </li>
                </ul>
            </div>
        </nav>
    </header>
    
</div>
<div class="">
    <br>
    <br>
    <br>
</div>
<!-- Maint Container-->
@yield('content')

<div class="box">
    <span class="close"></span>
    <p></p>
</div>

<div id="search-dialog" class="dialog">
            <div class="dialog-overlay"></div>
            <div class="dialog-content">
                <h2> </h2>
                <!--<div>
                    <a href="{{ URL::to('advanzer/projects')  }}" class="nav open">Proyectos</a><br><br><br>
                    <a href="#" class="alert alert-success">Empaquetamiento</a>
                </div>-->
                <div class="row">
                    <!--<div class="col-md-3 col-sm-3 col-xs-6"> <a href="#" class="btn btn-sm animated-button sandy-one">Sign up</a> </div>-->
                    
                    <!--<div class="col-md-12 col-sm-12 col-xs-12"> <a id="rute" href="#" class="animated-button victoria-one">Proyectos</a> </div>-->
                    <!--<div class="col-md-12 col-sm-12 col-xs-12"> <a id="rute2" href="#" class="animated-button victoria-one">Administraci&oacute;n del Conocimiento</a> </div>-->
                    
                    <div class="" align="center">
                        <form class="form-wrapper cf">
                            <input type="text" placeholder="Busca aqui..." required>
                              <button type="submit">Buscar</button>
                        </form>
                    </div>
                    
                    <div id="attributesWindow"></div>
                    
                </div>
            </div>
        </div>
    
    
<!--footer-->
<footer>
    <!--<div class="pie">
        <div>
            <p style="">Advanzer de M&eacute;xico</p>
        </div>
    </div>-->
</footer>
    
<script src='http://cdnjs.cloudflare.com/ajax/libs/jquery/2.1.3/jquery.min.js'>
</script>
<script type="text/javascript">
    $(document).ready(function(){

        $('.dc-menu-trigger').click(function(){
            $('nav').toggleClass( "dc-menu-open" );
            $('.menu-overlay').toggleClass( "open" );
            $('#header').toggleClass( "shownav" );
         }); 
        
        $('.dc-menu-trigger').click(function(event){
            event.stopPropagation();
        });
        
        $(window).click(function(){
            if($('nav').hasClass("dc-menu-open")){
                $('nav').toggleClass( "dc-menu-open" );
                $('.menu-overlay').toggleClass( "open" );
                $('#header').toggleClass( "shownav" );
            }
        });
        
        $(window).scroll(function(e) {
            var x = (e.pageX * -1 / 25), y = (e.pageY * -1 / 25);
            $(this).css('background-position', x + 'px ' + y + 'px');
        });
        
        var d = $('#search-dialog');
        
        $('#search').click(function(e){
                
                //alert($(this).children("attributes"));
                
                /*$('#attributesWindow').html("");
                
                $(this).find(".attributes").each( function() {
                    
                    //ruta = $(this).val();
                    
                    ruta = $(this).attr('wf-route');
                    
                    $('#attributesWindow').html(""+$('#attributesWindow').html()+'<div class="col-md-12 col-sm-12 col-xs-12"> <a href="'+ruta+'" class="animated-button victoria-one">'+$(this).attr('wf-name-submodule')+'</a> </div>');
                });*/
                
                //$("#rute").attr("href", $("#project"+this.id).val());
                //$("#rute2").attr("href", $("#2r"+this.id).val());
                
                d.removeClass('dialog-close');
                d.addClass('dialog-open');
                
                //alert($("#1r"+this.id).val()+" "+$("#2r"+this.id).val());
            });
            
            $('.close, .dialog-overlay').click(function(e){
                d.removeClass('dialog-open');
                d.addClass('dialog-close');
            });

    });
</script>

@yield('script')

</body>
</html>