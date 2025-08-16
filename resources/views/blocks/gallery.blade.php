<!--gallery-->
<div class="gallery" id="gallery">
    <div class="container">
        <div class="about-w3l w3agile">
            <h3>Галерея</h3>
            <div class="about-t wthree">
                <b></b>
                <b class="line"></b>
            </div>
            <p>There are many variations of passages of Lorem Ipsum available, but the majority have suffered alteration in some form, by injected humour.</p>
        </div>
    </div>
    <div class="ga-top">
        <div class="col-md-3 gallery-top">

            @if(isset($gallery['list']['firstColumnImages']) && is_array($gallery['list']['firstColumnImages']))
                @foreach($gallery['list']['firstColumnImages'] as $key => $item)
                    <div class="grid-ga">
                        <a href="{{ Storage::disk('images')->url($item['image']) }}" rel="title" class="b-link-stripe b-animate-go  thickbox">
                            <figure class="effect-img">
                                <img src="{{ Storage::disk('images')->url($item['image']) }}" alt="" />
                                <figcaption >
                                    <h4 class="w3-gallery">{{ $item['title'] }}</h4>
                                    <p>{{ $item['description'] }}</p>
                                </figcaption>
                            </figure>
                        </a>
                    </div>
                @endforeach
            @endif
        </div>
        <div class="col-md-3 gallery-top">
            @if(isset($gallery['list']['secondColumnImages']) && is_array($gallery['list']['secondColumnImages']))
                @foreach($gallery['list']['secondColumnImages'] as $key => $item)
                    <div class="grid-ga">
                        <a href="{{ Storage::disk('images')->url($item['image']) }}" rel="title" class="b-link-stripe b-animate-go  thickbox">
                            <figure class="effect-img">
                                <img src="{{ Storage::disk('images')->url($item['image']) }}" alt=""/>
                                <figcaption>
                                    <h4>{{ $item['title'] }}</h4>
                                    <p>{{ $item['description'] }}</p>
                                </figcaption>
                            </figure>
                        </a>
                    </div>
                @endforeach
            @endif
        </div>
        <div class="col-md-3 gallery-top">
            @if(isset($gallery['list']['thirdColumnImages']) && is_array($gallery['list']['thirdColumnImages']))
                @foreach($gallery['list']['thirdColumnImages'] as $key => $item)
                    <div class="grid-ga">
                        <a href="{{ Storage::disk('images')->url($item['image']) }}" rel="title" class="b-link-stripe b-animate-go  thickbox">
                            <figure class="effect-img">
                                <img src="{{ Storage::disk('images')->url($item['image']) }}" alt=""/>
                                <figcaption>
                                    <h4 class="w3-gallery1">{{ $item['title'] }}</h4>
                                    <p>{{ $item['description'] }}</p>
                                </figcaption>
                            </figure>
                        </a>
                    </div>
                @endforeach
            @endif
        </div>
        <div class="col-md-3 gallery-top">
            @if(isset($gallery['list']['fourthColumnImages']) && is_array($gallery['list']['fourthColumnImages']))
                @foreach($gallery['list']['fourthColumnImages'] as $key => $item)
                    <div class="grid-ga">
                        <a href="{{ Storage::disk('images')->url($item['image']) }}" rel="title" class="b-link-stripe b-animate-go  thickbox">
                            <figure class="effect-img">
                                <img src="{{ Storage::disk('images')->url($item['image']) }}" alt=""/>
                                <figcaption>
                                    <h4>{{ $item['title'] }}</h4>
                                    <p>{{ $item['description'] }}</p>
                                </figcaption>
                            </figure>
                        </a>
                    </div>
                @endforeach
            @endif
        </div>
        <div class="clearfix"> </div>
    </div>
</div>
<script src="js/jquery.chocolat.js"></script>
<link rel="stylesheet" href="css/chocolat.css" type="text/css" media="screen" charset="utf-8">
<!--light-box-files -->
<script type="text/javascript" charset="utf-8">
    $(function() {
        $('.grid-ga a').Chocolat();
    });
</script>
<!--//gallery-->
<link href="css/owl.carousel.css" rel="stylesheet">
<script src="js/owl.carousel.js"></script>
<!-- requried-jsfiles-for owl -->
<script>
    $(document).ready(function() {
        $("#owl-demo2").owlCarousel({
            items : 1,
            lazyLoad : false,
            autoPlay : true,
            navigation : false,
            navigationText :  false,
            pagination : true,
        });
    });
</script>
<!-- //requried-jsfiles-for owl -->
