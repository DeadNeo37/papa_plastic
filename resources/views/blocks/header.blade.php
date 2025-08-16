<!--header-->
<div class="header" id="header">
    <div class="container" >
        <div class="nav-top">
            <!-- Brand and toggle get grouped for better mobile display -->
            <div class="navbar-header">
                <button type="button" class="navbar-toggle collapsed" data-toggle="collapse" data-target="#bs-example-navbar-collapse-1">
                    <span class="sr-only">Toggle navigation</span>
                    <span class="icon-bar"></span>
                    <span class="icon-bar"></span>
                    <span class="icon-bar"></span>
                </button>
                <div class="navbar-brand logo">
                    <img src="{{ Storage::disk('images')->url($header["logo"]) }}" alt="Фото">
{{--                    <h1><a href="index.html">Transport </a></h1>--}}
                </div>
            </div>
            @include("blocks.menu")
        </div>
    </div>
</div>
