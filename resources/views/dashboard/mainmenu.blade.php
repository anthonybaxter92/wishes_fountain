@extends('layouts.dashboard')

@section('content')

<div class="content">
            <div class="container-fluid">
                <div class="row">
                    <div class="col-md-12">
                        <div class="card">
                            <div class="header">
                                <h4 class="title">Gesot Corp.</h4>
                                <p class="category">Monterrey, Nuevo León 2020</p>
                            </div>
                            <div class="content">

                                <div class="typo-line">
                                    <h3><p class="category">Aviso</p>Sitio en fase de desarrollo</h3>
                                </div>
                        
                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </div>
@endsection

@section('script')

    <script type="text/javascript">
    	$('#dashboard').addClass('active');
	</script>

@endsection