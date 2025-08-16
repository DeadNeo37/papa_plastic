<div class="about" id="about">
    <div class="container">
        <div class="about-w3l">
            <h3>О нас</h3>
            <div class="about-t">
                <b></b>
                <b class="line"></b>
            </div>
        </div>
        <div class="about-head">
            <div class="col-md-3 ab-head">
                <h5>{{ $aboutUs["leftTitle"] }}</h5>
                <p>{{ $aboutUs["leftTextArea"] }}</p>
                <ul>
                    <li><i class="glyphicon glyphicon-edit"></i>{{ $aboutUs["firstLeftItem"] }}</li>
                    <li><i class="glyphicon glyphicon-edit"></i>{{ $aboutUs["secondLeftItem"] }}</li>
                </ul>
            </div>
            <div class="col-md-3 ab-head1">
                <div class="item item-type-move">
                    <div class=" item-hover" >
                        <div class="item-info">
                            <div class="headline">
                                Transport
                                <div class="line"></div>
                            </div>
                            <div class="date-month">May 20, 2016</div>
                        </div>
                        <div class="mask"></div>
                    </div>
                    <div class="item-img">
                        <img src="{{ Storage::disk('images')->url($aboutUs["leftImage"]) }}" alt=" " class="img-responsive" />
                    </div>
                </div>

            </div>
            <div class="col-md-3 ab-head1">
                <div class="item item-type-move">
                    <div class=" item-hover" >
                        <div class="item-info">
                            <div class="headline">
                                Transport
                                <div class="line"></div>
                            </div>
                            <p class="date-month">May 20, 2016</p>
                        </div>
                        <div class="mask"></div>
                    </div>
                    <div class="item-img">
                        <img src="{{ Storage::disk('images')->url($aboutUs["rightImage"]) }}" alt=" " class="img-responsive" />
                    </div>
                </div>
            </div>
            <div class="col-md-3 ab-head ab-head2">
                <h5>{{ $aboutUs["rightTitle"] }}</h5>
                <p>{{ $aboutUs["rightTextArea"] }}</p>
                <ul>
                    <li><i class="glyphicon glyphicon-edit"></i>{{ $aboutUs["firstRightItem"] }}</li>
                    <li><i class="glyphicon glyphicon-edit"></i>{{ $aboutUs["secondRightItem"] }}</li>
                </ul>
            </div>
            <div class="clearfix"> </div>
        </div>
    </div>
</div>
