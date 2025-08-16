<div class="team" id="team">
    <div class="container">
        <div class="about-w3l w3agile">
            <h3>Команда</h3>
            <div class="about-t wthree">
                <b></b>
                <b class="line"></b>
            </div>

            <p>{{ $team["description"] }}</p>
        </div>
        <div class="col-md-3 bottom-grid ">
            <div class="btm-right">
                <img src="{{ Storage::disk('images')->url($team["photo_1"]) }}" class="img-responsive" alt=" ">
                <div class="captn">
                    <h4>{{ $team["name_1"] }}</h4>
                    <p>{{ $team["position_1"] }}</p>
{{--                    <ul class="captn2">--}}
{{--                        <li><a href="#" ><i></i></a></li>--}}
{{--                        <li><a href="#" ><i class="icon1"></i></a></li>--}}
{{--                        <li><a href="#" ><i class="icon2"></i></a></li>--}}
{{--                    </ul>--}}
                </div>
            </div>
        </div>
        <div class="col-md-3 bottom-grid ">
            <div class="btm-right">
                <img src="{{ Storage::disk('images')->url($team["photo_2"]) }}" class="img-responsive" alt=" ">
                <div class="captn">
                    <h4>{{ $team["name_2"] }}</h4>
                    <p>{{ $team["position_2"] }}</p>
{{--                    <ul class="captn2">--}}
{{--                        <li><a href="#" ><i></i></a></li>--}}
{{--                        <li><a href="#" ><i class="icon1"></i></a></li>--}}
{{--                        <li><a href="#" ><i class="icon2"></i></a></li>--}}
{{--                    </ul>--}}
                </div>
            </div>
        </div>
        <div class="col-md-3 bottom-grid ">
            <div class="btm-right">
                <img src="{{ Storage::disk('images')->url($team["photo_3"]) }}" class="img-responsive" alt=" ">
                <div class="captn">
                    <h4>{{ $team["name_3"] }}</h4>
                    <p>{{ $team["position_3"] }}</p>
{{--                    <ul class="captn2">--}}
{{--                        <li><a href="#" ><i></i></a></li>--}}
{{--                        <li><a href="#" ><i class="icon1"></i></a></li>--}}
{{--                        <li><a href="#" ><i class="icon2"></i></a></li>--}}
{{--                    </ul>--}}
                </div>
            </div>
        </div>
        <div class="col-md-3 bottom-grid ">
            <div class="btm-right">
                <img src="{{ Storage::disk('images')->url($team["photo_4"]) }}" class="img-responsive" alt=" ">
                <div class="captn">
                    <h4>{{ $team["name_4"] }}</h4>
                    <p>{{ $team["position_4"] }}</p>
{{--                    <ul class="captn2">--}}
{{--                        <li><a href="#" ><i></i></a></li>--}}
{{--                        <li><a href="#" ><i class="icon1"></i></a></li>--}}
{{--                        <li><a href="#" ><i class="icon2"></i></a></li>--}}
{{--                    </ul>--}}
                </div>
            </div>
        </div>
        <div class="clearfix"></div>
    </div>
</div>
