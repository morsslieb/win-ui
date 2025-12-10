<!DOCTYPE html>
<html lang="en" >
<head>
  <meta charset="UTF-8">
  <title>SmartPro OS</title>
  <link rel='stylesheet' href='https://cdnjs.cloudflare.com/ajax/libs/twitter-bootstrap/3.3.7/css/bootstrap.min.css'>
  <link rel='stylesheet' href='https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css'><link rel="stylesheet" href="style/style.css">

</head>
<body>
<!-- partial:index.partial.html -->
<div id="window" class="window">
    <div class="icon-computer text-center" id="icon-computer" ondblclick="opencom()">
        <img src="https://mohamedelghandour.github.io/windows-10/img/thumb_14339670430This_PC.png" class="img-responsive">
        <p>This PC</p>
    </div>

    <div class="overlay-computer" id="overlay-computer">
        <div class="fluid-container">
            <div class="first-row-win" id="first-row-win">
                <div class="left">
                    <i class="fa fa-hdd-o"></i>
                    <i class="fa fa-file-o"></i>
                    <i class="fa fa-folder"></i>
                    <span>File explorer</span>
                </div>
                <div class="right">
                    <i class="fa fa-window-minimize" onclick="closeopencom()"></i>
                    <i class="fa fa-window-restore" onclick="returncom()" id="returncam" style="display:none;"></i>
                    <i class="fa fa-window-maximize" onclick="upercom()" id="upercam"></i>
                    <i class="fa fa-times" onclick="closecom()"></i>
                </div>
                <div class="clearfix"></div>
            </div>
            <div class="second-row-win">
                <div>
                    <!-- Nav tabs -->
                    <ul class="nav nav-tabs" role="tablist">
                        <li role="presentation" class="active"><a class="home-a" href="#home" aria-controls="home" role="tab" data-toggle="tab">File</a></li>
                        <li role="presentation"><a href="#profile" aria-controls="profile" role="tab" data-toggle="tab">Home</a></li>
                        <li role="presentation"><a href="#messages" aria-controls="messages" role="tab" data-toggle="tab">Share</a></li>
                        <li role="presentation"><a href="#settings" aria-controls="settings" role="tab" data-toggle="tab">View</a></li>
                    </ul>
                    
                </div>
            </div>

            <div class="third-row-win">
                <div class="col-xs-2">
                    <i class="fa fa-long-arrow-left"></i>
                    <i class="fa fa-long-arrow-right"></i>
                    <i class="fa fa-chevron-down"></i>
                    <i class="fa fa-arrow-up"></i>
                </div>
                <div class="col-xs-7">
                    <div class="path-input">
                        <span class="path-icon-input">This pc</span>
                        <span class="path-icon-input">programming</span>
                    </div>
                    <i class="fa fa-hdd-o path-icon"></i>
                    <i class="fa fa-repeat path-icon-1"></i>
                    <i class="path-icon-2">|</i>
                </div>
                <div class="col-xs-3">
                    <input class="search-input" type="text" placeholder="Search">
                    <i class="fa fa-search path-icon-1"></i>
                </div>
                <div class="clearfix"></div>
            </div>

            <div class="fourd-row-win">
                <div class="col-xs-3" style="border-right: 1px solid #808080;">
                    <div class="panel-group" id="accordion" role="tablist" aria-multiselectable="true">
                        <div class="panel panel-default">
                            <div class="panel-heading" role="tab" id="headingOne">
                                <h4 class="panel-title">
                                    <a role="button" data-toggle="collapse" data-parent="#accordion" href="#collapseOne" aria-expanded="true" aria-controls="collapseOne">
                                        <span class="fa fa-star">Quick access</span>
                                    </a>
                                </h4>
                            </div>
                            <div id="collapseOne" class="panel-collapse collapse in" role="tabpanel" aria-labelledby="headingOne">
                                <div class="panel-body">
                                    <p><span class="fa fa-desktop">Desktop</span></p>
                                    <p><span class="fa fa-download">Downloads</span></p>
                                    <p><span class="fa fa-file-text">documents</span></p>
                                    <p><span class="fa fa-picture-o ">Picture</span></p>
                                    <p><span class="fa fa-folder ">Folder</span></p>
                                </div>
                            </div>
                        </div>
                        <div class="panel panel-default">
                            <div class="panel-heading" role="tab" id="headingTwo">
                                <h4 class="panel-title">
                                    <a class="collapsed" role="button" data-toggle="collapse" data-parent="#accordion" href="#collapseTwo" aria-expanded="false" aria-controls="collapseTwo">
                                        <span class="fa fa-folder-open">Creative Cloud</span>
                                    </a>
                                </h4>
                            </div>
                            <div id="collapseTwo" class="panel-collapse collapse" role="tabpanel" aria-labelledby="headingTwo">
                                <div class="panel-body">
                                    <p><span class="fa fa-desktop">Desktop</span></p>
                                    <p><span class="fa fa-download">Downloads</span></p>
                                    <p><span class="fa fa-file-text">documents</span></p>
                                    <p><span class="fa fa-picture-o ">Picture</span></p>
                                    <p><span class="fa fa-folder ">Folder</span></p>
                                </div>
                            </div>
                        </div>
                        <div class="panel panel-default">
                            <div class="panel-heading" role="tab" id="headingThree">
                                <h4 class="panel-title">
                                    <a class="collapsed" role="button" data-toggle="collapse" data-parent="#accordion" href="#collapseThree" aria-expanded="false" aria-controls="collapseThree">
                                        <span class="fa fa-desktop">This PC</span>
                                    </a>
                                </h4>
                            </div>
                            <div id="collapseThree" class="panel-collapse collapse" role="tabpanel" aria-labelledby="headingThree">
                                <div class="panel-body">
                                    <p><span class="fa fa-desktop">Desktop</span></p>
                                    <p><span class="fa fa-download">Downloads</span></p>
                                    <p><span class="fa fa-file-text">documents</span></p>
                                    <p><span class="fa fa-picture-o ">Picture</span></p>
                                    <p><span class="fa fa-folder ">Folder</span></p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-xs-9 ">
                    <div class="row main-folders">
                        <div class="col-xs-2 folders text-center">
                            <p class="contain"><img src="https://mohamedelghandour.github.io/windows-10/img/if_folder-blue_285658.svg" class="img-responsive  center-block" style="height: 64px;" alt=""></p>
                            <span>Folder</span>
                        </div>
                        <div class="col-xs-2 folders text-center">
                            <p class="contain"><img src="https://mohamedelghandour.github.io/windows-10/img/if_folder-blue_285658.svg" class="img-responsive  center-block" style="height: 64px;" alt=""></p>
                            <span>Folder</span>
                        </div>
                        <div class="col-xs-2 folders text-center">
                            <p class="contain"><img src="https://mohamedelghandour.github.io/windows-10/img/if_folder-blue_285658.svg" class="img-responsive  center-block" style="height: 64px;" alt=""></p>
                            <span>Folder</span>
                        </div>
                        <div class="clearfix"></div>
                    </div>
                </div>

            </div>
            <div class="fived-row-win"></div>
        </div>
        <div class="resizer"></div>
    </div>

    <div class="start-window-fade hidden-start" id="start-window-fade"></div>
    <div class="start-window hidden-start" id="start-window">
        <div class="fluid-container" id="container-start">
            <div class="row">
                <div class="col-xs-1 first-column">
                    <div class="icon-bottom" id="power" onclick="powerOff()">
                        <i class="fa fa-power-off fa-1x"></i>
                    </div>
                    <div class="icon-bottom">
                        <i class="fa fa-cog fa-1x"></i>
                    </div>
                    <div class="icon-bottom">
                        <i class="fa fa-folder-open-o fa-1x"></i>
                    </div>
                    <div class="icon-bottom">
                        <i class="fa fa-user fa-1x"></i>
                    </div>
                    <div class="icon-bottom open-icon-list">
                        <i class="fa fa-bars fa-1x"></i>
                    </div>
                </div>
                <div class="col-xs-3 second-column">
                    <div class="wrap-scroll">
                        <div class="head-med">
                            <small>Start</small>
                        </div>
                    <div class="media">
                        <div class="media-left">
                            <a href="#">
                                <img class="media-object" src="https://mohamedelghandour.github.io/windows-10/img/HTML_Logo.png" width="35" height="35" alt="...">
                            </a>
                        </div>
                        <div class="media-body">
                            <small class="media-heading">Html, Html 5</small>
                        </div>
                    </div>
                    <div class="media">
                        <div class="media-left">
                            <a href="#">
                                <img class="media-object" src="https://mohamedelghandour.github.io/windows-10/img/8b61de4c84033266e15317a6eb9fda2d-css3.png" width="35" height="35" alt="...">
                            </a>
                        </div>
                        <div class="media-body">
                            <small class="media-heading">Css, Css 3</small>
                        </div>
                    </div>
                    <div class="media">
                        <div class="media-left">
                            <a href="#">
                                <img class="media-object" src="https://mohamedelghandour.github.io/windows-10/img/Javascript-shield.png" width="35" height="35" alt="...">
                            </a>
                        </div>
                        <div class="media-body">
                            <small class="media-heading">Pure JavaScript</small>
                        </div>
                    </div>
                    <div class="media">
                        <div class="media-left">
                            <a href="#">
                                <img class="media-object" src="https://mohamedelghandour.github.io/windows-10/img/bootstrap-4.svg" width="35" height="35" alt="...">
                            </a>
                        </div>
                        <div class="media-body">
                            <small class="media-heading">Bootstrap</small>
                        </div>
                    </div>
                    <div class="head-med mouse-prient">
                        <small>Expand <i class="fa fa-chevron-down fa-1x"></i></small>
                    </div>
                    <div class="head-med">
                        <small>Tools used</small>
                    </div>
                    <div class="media">
                        <div class="media-left">
                            <a href="#">
                                <img class="media-object" src="https://mohamedelghandour.github.io/windows-10/img/winicon.png" width="35" height="35" alt="...">
                            </a>
                        </div>
                        <div class="media-body">
                            <small class="media-heading">Windows 10</small>
                        </div>
                    </div>
                    <div class="media">
                        <div class="media-left">
                            <a href="#">
                                <img class="media-object" src="https://mohamedelghandour.github.io/windows-10/img/Firefox.png" width="35" height="35" alt="...">
                            </a>
                        </div>
                        <div class="media-body">
                            <small class="media-heading">Firefox</small>
                        </div>
                    </div>
                    <div class="media">
                        <div class="media-left">
                            <a href="#">
                                <img class="media-object" src="https://mohamedelghandour.github.io/windows-10/img/chrome1600.png" width="35" height="35" alt="...">
                            </a>
                        </div>
                        <div class="media-body">
                            <small class="media-heading">chrome</small>
                        </div>
                    </div>
                    <div class="media">
                        <div class="media-left">
                            <a href="#">
                                <img class="media-object" src="https://mohamedelghandour.github.io/windows-10/img/favicon.ico" width="35" height="35" alt="...">
                            </a>
                        </div>
                        <div class="media-body">
                            <small class="media-heading">Visual Studio Code</small>
                        </div>
                    </div>
                    <div class="media">
                        <div class="media-left">
                            <a href="#">
                                <img class="media-object" src="https://mohamedelghandour.github.io/windows-10/img/Photoshop_CC_icon.png" width="35" height="35" alt="...">
                            </a>
                        </div>
                        <div class="media-body">
                            <small class="media-heading">Photoshop cc 2017</small>
                        </div>
                    </div>
                    <div class="media">
                        <div class="media-left">
                            <a href="#">
                                <img class="media-object" src="https://mohamedelghandour.github.io/windows-10/img/illustrator.png" width="35" height="35" alt="...">
                            </a>
                        </div>
                        <div class="media-body">
                            <small class="media-heading">illustrator cc 2017</small>
                        </div>
                    </div>
                    <div class="media">
                        <div class="media-left">
                            <a href="#">
                                <img class="media-object" src="https://mohamedelghandour.github.io/windows-10/img/github-desktop-icon.png" width="35" height="35" alt="...">
                            </a>
                        </div>
                        <div class="media-body">
                            <small class="media-heading">github</small>
                        </div>
                    </div>
                    <div class="media">
                        <div class="media-left">
                            <a href="#">
                                <img class="media-object" src="https://mohamedelghandour.github.io/windows-10/img/codepen1600.png" width="35" height="35" alt="...">
                            </a>
                        </div>
                        <div class="media-body">
                            <small class="media-heading">Codepen</small>
                        </div>
                    </div>
                    <div class="media">
                        <div class="media-left">
                            <a href="#">
                                <img class="media-object" src="https://mohamedelghandour.github.io/windows-10/img/photo.jpg" width="35" height="35" alt="...">
                            </a>
                        </div>
                        <div class="media-body">
                            <small class="media-heading">Upwork</small>
                        </div>
                    </div>



                    </div>
                </div>
                <!-- <div class="col-xs-4 third-column">
                    <div class="head-box">
                        <small>Life at a glance</small>
                    </div>
                    <div class="row">
                        <div class="col-xs-8 col-xs-push-4 box">
                            <div class="box-style">
                                <div class="icon-bottom text-center" style="margin: 20px;">
                                    <i class="fa fa-envelope fa-2x"></i>
                                </div>
                                <div>
                                    Mail
                                </div>
                            </div>
                        </div>
                        <div class="col-xs-4 col-xs-pull-8 box">
                            <div class="box-style text-center">
                                <div class="mycontainer">
                                    <div id="day">day</div>
                                    <div id="number-day">number</div>
                                </div>
                            </div>
                        </div>

                    </div>
                </div> -->

                <!-- <div class="col-xs-4">
                    <div class="head-box">
                        <small>Play And Explore</small>
                    </div>
                    <div class="row">
                        <div class="col-xs-4 box">
                            <div class="box-style" style="background:url('https://mohamedelghandour.github.io/windows-10/img/logo.PNG');background-size: cover;background-position: center;">
                                <div class="icon-bottom text-center" style="margin: 20px;">
                                    <i class="fa fa-twitter fa-2x" style="color: rgba(0,0,0,0);"></i>
                                </div>
                                <div style="font-size: 10px;">
                                    Xbox
                                </div>
                            </div>
                        </div>
                        <div class="col-xs-4 box">
                            <div class="box-style">
                                <div class="icon-bottom text-center" style="margin: 20px;">
                                    <i class="fa fa-music fa-2x"></i>
                                </div>
                                <div style="font-size: 10px;">
                                    Music
                                </div>
                            </div>
                        </div>
                        <div class="col-xs-4 box">
                            <div class="box-style">
                                <div class="icon-bottom text-center" style="margin: 20px;">
                                    <i class="fa fa-film fa-2x"></i>
                                </div>
                                <div style="font-size: 10px;">
                                    Film
                                </div>
                            </div>
                        </div>
                        <div class="col-xs-4 box">
                            <div class="box-style" style="background:url('https://mohamedelghandour.github.io/windows-10/img/microsoft-solitaire-collection-02-535x535.png');background-size: cover;background-position: center;">
                                <div class="icon-bottom text-center" style="margin: 20px;">
                                    <i class="fa fa-twitter fa-2x" style="color: rgba(0,0,0,0);"></i>
                                </div>
                                <div style="font-size: 10px;">

                                </div>
                            </div>
                        </div>
                        <div class="col-xs-4 box">
                            <div class="box-style" style="background:url('https://mohamedelghandour.github.io/windows-10/img/1200x630bb.jpg');background-size: cover;background-position: center;">
                                <div class="icon-bottom text-center" style="margin: 20px;">
                                    <i class="fa fa-twitter fa-2x" style="color: rgba(0,0,0,0);"></i>
                                </div>
                                <div style="font-size: 10px;">
                                    minecraft
                                </div>
                            </div>
                        </div>
                        <div class="col-xs-4 box">
                            <div class="box-style" style="background:url('https://mohamedelghandour.github.io/windows-10/img/shortcut-icon-180-393c2144.png');background-size: cover;background-position: center;">
                                <div class="icon-bottom text-center" style="margin: 20px;">
                                    <i class="fa fa-twitter fa-2x" style="color: rgba(0,0,0,0);"></i>
                                </div>
                                <div style="font-size: 10px;">

                                </div>
                            </div>
                        </div>
                        <div class="col-xs-8 col-xs-push-4 box">
                            <div class="box-style" style="background:url('https://mohamedelghandour.github.io/windows-10/img/bank.jpg');background-size: 130%;background-position: center;">
                                <div class="icon-bottom text-center" style="margin: 20px;">
                                    <i class="fa fa-twitter fa-2x" style="color: rgba(0,0,0,0);"></i>
                                </div>
                                <div>
                                    News
                                </div>
                            </div>
                        </div>
                        <div class="col-xs-4 col-xs-pull-8 box">
                            <div class="box-style" style="background:url('https://mohamedelghandour.github.io/windows-10/img/maxresdefault_live.jpg');background-size: cover;background-position: center;">
                                <div class="icon-bottom text-center" style="margin: 20px;">
                                    <i class="fa fa-twitter fa-2x" style="color: rgba(0,0,0,0);"></i>
                                </div>
                                <div>
                                    Money
                                </div>
                            </div>
                        </div>
                        <div class="col-xs-4 box">
                            <div class="box-style" style="background:url('https://mohamedelghandour.github.io/windows-10/img/unnamed.png');background-size: cover;background-position: center;">
                                <div class="icon-bottom text-center" style="margin: 20px;">
                                    <i class="fa fa-twitter fa-2x" style="color: rgba(0,0,0,0);"></i>
                                </div>
                                <div style="font-size: 10px;">

                                </div>
                            </div>
                        </div>
                        <div class="col-xs-4 box">
                            <div class="box-style" style="background:url('https://mohamedelghandour.github.io/windows-10/img/onenote-amazon-app-store-100361701-large.jpg');background-size: cover;background-position: center;">
                                <div class="icon-bottom text-center" style="margin: 20px;">
                                    <i class="fa fa-twitter fa-2x" style="color: rgba(0,0,0,0);"></i>
                                </div>
                                <div style="font-size:12px;">
                                    OneNote
                                </div>
                            </div>
                        </div>
                        <div class="col-xs-4 box">
                            <div class="box-style" style="background:url('https://mohamedelghandour.github.io/windows-10/img/office2016logo.png');background-size: cover;background-position: center;">
                                <div class="icon-bottom text-center" style="margin: 20px;">
                                    <i class="fa fa-twitter fa-2x" style="color: rgba(0,0,0,0);"></i>
                                </div>
                                <div style="font-size:10px;">
                                    Office
                                </div>
                            </div>
                        </div>
                    </div>
                </div> -->
            </div>
        </div>
    </div>
    <footer class="nav navbar-inverse navbar-fixed-bottom footer text-center">
        <div class="fluid-container">
            <div class="row">
                <div class="left">
                    <div class="col-xs-1-me">
                        <div class="icon-bottom strat-win" id="strat-win">
                            <i class="fa fa-windows fa-2x"></i>
                        </div>
                    </div>
                    <div class="col-xs-1-me">
                        <div class="icon-bottom">
                            <i class="fa fa-search fa-2x"></i>
                        </div>
                    </div>
                    <div class="col-xs-1-me">
                        <div class="icon-bottom">
                            <i class="fa fa-envelope fa-2x"></i>
                        </div>
                    </div>
                    <div class="col-xs-1-me" id="a1">
                        <div class="icon-bottom">
                            <i class="fa fa-folder fa-2x"></i>
                        </div>
                    </div>
                    <div class="col-xs-1-me" id="a2">
                        <div class="icon-bottom">
                            <i class="fa fa-picture-o fa-2x"></i>
                        </div>
                    </div>
                    <div class="col-xs-1-me" id="a3">
                        <div class="icon-bottom">
                            <i class="fa fa-film fa-2x"></i>
                        </div>
                    </div>
                    <div class="col-xs-1-me" id="a4">
                        <div class="icon-bottom">
                            <i class="fa fa-file-text-o fa-2x"></i>
                        </div>
                    </div>
                    <div class="col-xs-1-me" id="a5">
                        <div class="icon-bottom">
                            <i class="fa fa-id-card fa-2x"></i>
                        </div>
                    </div>
                    <span class=".clearfix"></span>
                </div>
                <div class="right">
                    <div class="col-xs-1-me" id="close-all">
                    </div>
                    <div class="col-xs-1-me">
                        <div class="icon-bottom">
                            <i class="fa fa-bell fa-2x"></i>
                        </div>
                    </div>
                    <div class="date col-xs-1-me">
                        <span id="time">00:00</span>
                        <span id="history">00/00/0000</span>
                    </div>
                    <div class="col-xs-1-me">
                        <div class="icon-bottom">
                            <i class="fa fa-volume-up  fa-2x"></i>
                        </div>
                    </div>
                    <div class="col-xs-1-me">
                        <div class="icon-bottom">
                            <i class="fa fa-chevron-up fa-2x"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </footer>
</div>
<!-- partial -->
  <script src='https://cdnjs.cloudflare.com/ajax/libs/jquery/3.2.1/jquery.min.js'></script>
<script src='https://cdnjs.cloudflare.com/ajax/libs/twitter-bootstrap/3.3.7/js/bootstrap.min.js'></script><script  src="script/script.js"></script>

</body>
</html>
