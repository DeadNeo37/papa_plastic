<!DOCTYPE html>
<html>
<head>
    <title>Transport a Industrial Category Flat Bootstrap Responsive Website Template | Home</title>
    <link href="css/bootstrap.css" rel="stylesheet" type="text/css" media="all" />
    <!-- Custom Theme files -->
    <script src="js/jquery.min.js"></script>
    <!--theme-style-->
    <link href="css/style.css" rel="stylesheet" type="text/css" media="all" />
    <!--//theme-style-->
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
    <script type="text/javascript" src="js/move-top.js"></script>
    <script type="text/javascript" src="js/easing.js"></script>
    <script type="text/javascript">
        jQuery(document).ready(function($) {
            $(".scroll").click(function(event){
                event.preventDefault();
                $('html,body').animate({scrollTop:$(this.hash).offset().top},1000);
            });
        });
    </script>

    <link href='//fonts.googleapis.com/css?family=Lato:400,100,300,700,900' rel='stylesheet' type='text/css'>
    <link href='//fonts.googleapis.com/css?family=Muli:400,300' rel='stylesheet' type='text/css'>
</head>
<body>

@include("blocks.header")
@include("blocks.banner")
@include("blocks.about")
{{--@include("blocks.stuff")--}}
@include("blocks.services")
{{--@include("blocks.news")--}}
@include("blocks.gallery")
{{--@include("blocks.clients")--}}
{{--@include("blocks.contacts")--}}
{{--@include("blocks.map")--}}
@include("blocks.footer")

</body>
</html>
