<div class="test" id="clients">
    <div class="container">
        <div class="about-w3l">
            <h3>Наши клиенты</h3>
            <div class="about-t">
                <b></b>
                <b class="line"></b>
            </div>
        </div>
        <div class=" test-gr">
            <div class=" test-gri1">
                <div id="owl-demo2" class="owl-carousel">
                    @foreach($reviews as $reviewChunk)
                        <div class="agile">
                            @foreach($reviewChunk as $review)
                                <div class="col-md-6 test-grid">
                                    <div class="test-grid1">
                                        <img src="{{ Storage::disk('images')->url($review['image']) }}" alt=""
                                             class="img-r">
                                        <p>{{ $review["text"] }}</p>
                                        <h4>{{ $review["name"] }}</h4>
                                        <span>{{ $review["position"] }}</span>
                                    </div>
                                </div>
                            @endforeach
                            <div class="clearfix"></div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</div>
