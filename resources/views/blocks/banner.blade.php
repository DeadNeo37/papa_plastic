<!--banner-->
<div class="banner" style="background-image: url({{ Storage::disk('images')->url($banner["bannerImage"]) }})"> <!-- 1600 * 1067 -->
    <div class="container">
        <div class="banner-text">
{{--            <h3>Пластик <b>-</b> наша работа с <b>2008</b> года</h3>--}}
{{--            <h2>Оргстекло и изделия на <span>заказ</span></h2>--}}
{{--            <p>Резка, гибка, изготовление — быстро и точно</p>--}}
            <h3>{{ $banner["firstLine"] }}</h3>
            <h2>{{ $banner["secondLine"] }}</h2>
            <p>{{ $banner["thirdLine"] }}</p>
            <a href="#about" class="scroll hvr-sweep-to-bottom">О нас</a>
        </div>
    </div>
</div>

{{--{{ $banner }}--}}

<!--//banner-->
