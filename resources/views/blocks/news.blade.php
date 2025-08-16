<div class="news">
    <div class="container">
        <div class="news-top">
            <div class="col-md-8 news-left">
                <div class="news-heading">
                    <h3>{{ $news["leftMainTitle"] }}</h3>
                </div>
                <div class="news-bottom">
                    <h4>{{ $news["leftNews_1"] }}</h4>
                    <p>{{ $news["leftDescription_1"] }}</p>
                    <div class="news-one">
                        <div class="news-one-left">
                            <img src="{{ Storage::disk('images')->url($news["leftNewsImage_2"]) }}" alt="">
                        </div>
                        <div class="news-one-right">
                            <h4>{{ $news["leftNews_2"] }}</h4>
                            <p>{{ $news["leftDescription_2"] }}</p>
                        </div>
                        <div class="clearfix"></div>
                    </div>
                    <div class="news-one">
                        <h4>{{ $news["leftNews_3"] }}</h4>
                        <p>{{ $news["leftDescription_3"] }}</p>
                    </div>
                </div>
            </div>
            <div class="col-md-4 news-right">
                <div class="news-heading">
                    <h3>{{ $news["rightMainTitle"] }}</h3>
                </div>
                <div class="news-btm">
                    <div class="news-1">
                        <img src="{{ Storage::disk('images')->url($news["rightImageBanner_1"]) }}" alt="">
                        <div class="n-1">
                            <h5>{{ $news["rightBannerTitle_1"] }}</h5>
                            <p>{{ $news["rightSubTitleBanner_1"] }}</p>
                        </div>
                    </div>
                    <div class="news-1 agileinfo">
                        <img src="{{ Storage::disk('images')->url($news["rightImageBanner_2"]) }}" alt="">
                        <div class="n-1">
                            <h5>{{ $news["rightBannerTitle_2"] }}</h5>
                            <p>{{ $news["rightSubTitleBanner_2"] }}</p>
                        </div>
                    </div>
                </div>
            </div>
            <div class="clearfix"></div>
        </div>
    </div>
</div>
