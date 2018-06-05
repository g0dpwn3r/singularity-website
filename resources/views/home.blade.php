<!DOCTYPE HTML>
<html>
    <head>
        <title>Wizitwebs compressing your media</title>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        {{ Html::style('css/jquery-ui.css') }}
        {{ Html::style('css/jquery-ui.structure.css') }}
        {{ Html::style('css/jquery-ui.theme.css') }}
        {{ Html::style('css/style.css') }}
        {{ Html::style('css/boot.css') }}
        {{ Html::style('css/font-awesome.min.css') }}
        {{ Html::style('css/bootstrap.min.css') }}
        {{ Html::style('css/bootstrap.css') }}
        {{ Html::style('css/style_common.css') }}
        {{ Html::style('css/style1.css') }}

        <script src="https://use.fontawesome.com/0fe523447a.js"></script>
        <script src="assets/js/modernizr.custom.69142.js"></script>
        <script src="/js/jquery.min.js"></script>
        <script src="/js/jquery-ui.min.js"></script>
        <script src="assets/js/bootstrap.min.js" ></script>
        <script src="/js/button.js"></script>
        <script type="text/javascript" src="/js/panel.js"></script>
    </head>
    <body>
        <div id="page-top" class="index">
            <nav class="navbar navbar-inverse navbar-fixed-top">
                <div class="container-fluid">
                    <div class="navbar-header">
                        <button type="button" class="navbar-toggle collapsed" data-toggle="collapse" data-target="#bs-example-navbar-collapse-1" aria-expanded="false"><span class="sr-only">Toggle navigation</span><span class="icon-bar"></span><span class="icon-bar"></span><span class="icon-bar"></span></button>
                        <a class="navbar-brand page-scroll" href="#page-top">Wizitwebs</a>
                        @if($profileSwitch == 'false')
                            <button id="login" type="button" class="btn btn-primary">Login</button>
                            <button id="register" type="button" class="btn btn-primary">Register</button>
                        @else
                            <button id="controllpanel" type="button" class="btn btn-primary">Controll panel</button>

                        @endif
                    </div>
                    <div class="collapse navbar-collapse" id="bs-example-navbar-collapse-1">
                        <ul class="nav navbar-nav navbar-right">
                            <li><a class="page-scroll" href="#page-top">{{ __('home.navbar-home') }}</a></li>
                            <li><a class="page-scroll" href="#services">{{ __('home.navbar-service') }}</a></li>
                            <li><a class="page-scroll" href="#port">{{ __('home.mavnar-products') }}</a></li>
                            <li><a class="page-scroll" href="#contact">{{ __('home.navbar-contact') }}</a></li>
                        </ul>
                    </div>
                </div><!-- /.container-fluid -->
            </nav>
            <div class="row">
                <div id="menu" class="col-md-12">
                    <ul id="nav" class="item col-md-2 ">
                        <li><a id="seriallink">Serial</a></li>
                        <li><a id="userinfolink">User information</a></li>
                        <li><a id="logout">Logout</a></li>
                    </ul>
                    <div id="serial" class="col-md-10">
                        <label for="serialOutput" class="col-md-10">Serial:</label>
                        <p id="serialOutput" class="col-md-4"></p>
                    </div>
                    <div id="userinfo" class="col-md-10">
                        <div class="row">
                            <label for="email" class="col-md-5">Email:</label>
                            <p id="email" class="col-md-5"></p>
                        </div>
                        <p id="changeemail">change</p>
                        <div class="row">
                            <label for="firstname" class="col-md-5">Firstname:</label>
                            <p id="firstname" class="col-md-5"></p>
                        </div>
                        <p id="changefirstname">change</p>
                        <div class="row">
                            <label for="lastname" class="col-md-5">Lastname:</label>
                            <p id="lastname" class="col-md-5"></p>
                        </div>
                        <p id="changelastname">change</p>
                        <div class="row">
                            <label for="middlename" class="col-md-5">Middlename:</label>
                            <p id="middlename" class="col-md-5"></p>
                        </div>
                        <p id="changemiddle">change</p>
                        <div class="row">
                            <label for="appversion" class="col-md-5">Appversion:</label>
                            <p id="appversion" class="col-md-5"></p>
                        </div>
                        <button id="upgrade" class="btn btn-primary">Upgrade!</button>
                    </div>
                </div>

            </div>
            <!-- Header -->

            <header>

                <div id="banner" class="container-fluid" style="background-image: url('/img/3218_Computer-power-abstract-binary-code.jpg');">

                    <div class="intro-text">

                        <div class="intro-lead-in">{{ __('home.intro-lead-in') }}</div>

                        <div class="intro-heading">{{ __('home.intro-heading') }}</div>
                        <a href="img/3218_Computer-power-abstract-binary-code.jpg" class="page-scroll btn btn-primary">{{ __('home.intro-heading') }}</a></div>
                </div>


            </header>

        </div>

        <!-- ===== services ===== -->
        <section id="services">
            <div class="container">
                <div class="row">
                    <div class="col-lg-12 text-center">
                        <h2 class="section-heading" style="color:#3680C1">{{__('home.intro-btn')}}</h2>
                        <h3 class="section-subheading text-muted">{{ __('home.section-heading') }}</h3>
                    </div>
                </div>
                <div class="row text-center">
                    <div class="col-md-4"><span class="fa-stack fa-4x"><i class="fa fa-circle fa-stack-2x text-primary"></i><i class="fa fa-server fa-stack-1x fa-inverse"></i></span>
                        <h4 class="service-heading">{{ __('home.service-heading-1') }}</h4>
                        <p class="text-muted">{{__('home.text-muted-1')}}</p>
                        <button id="download-btn-1" class="btn btn-primary download"><a class="btn btn-primary" href="">{{ __('home.download-btn-1') }}</a></button>
                    </div>

                    <div class="col-md-4"><span class="fa-stack fa-4x"><i class="fa fa-circle fa-stack-2x text-primary"></i><i class="fa fa-desktop fa-stack-1x fa-inverse"></i></span>
                        <h4 class="service-heading">{{ __('home.service-heading-2') }}</h4>
                        <p class="text-muted">{{ __('home.text-muted-2') }}</p>
                        <button id="download-btn-2" class="btn btn-primary download"><a class="btn btn-primary" href="">{{ __('home.download-btn-2') }}</a></button>
                    </div>
                    <div class="col-md-4"><span class="fa-stack fa-4x"><i class="fa fa-circle fa-stack-2x text-primary"></i><i class="fa fa-mobile fa-stack-1x fa-inverse"></i></span>
                        <h4 class="service-heading">{{ __('home.service-heading-3') }}</h4>
                        <p class="text-muted">{{ __('home.text-muted-3') }}</p>
                        <button id="download-btn-3" class="btn btn-primary download"><a class="btn btn-primary" href="">{{ __('home.download-btn-3') }}</a></button>
                    </div>
                </div>
            </div>
        </section>
        <!-- ===== Team Section ===== -->
        <section id="port" class="bg-danger" hidden="true">
            <div class="container">
                <div class="row">
                    <div class="col-lg-12 text-center">
                        <h2 class="section-heading" style="color:#3680C1">{{ __('home.prod-section-heading') }}</h2>
                        <h3 class="section-subheading text-muted">{{ __('home.prod-text-muted') }}</h3>
                    </div>
                </div>
                <div id="grid" class="main">

                </div>
            </div>
        </section>
        <script>
            Modernizr.load({
                test: Modernizr.csstransforms3d && Modernizr.csstransitions,
                yep: ['js/jquery-1.10.1.min.js', 'js/jquery.hoverfold.js'],
                nope: '',
                callback: function(url, result, key) {
                    if (url === 'js/jquery.hoverfold.js') {
                        $('#grid').hoverfold();
                    }
                }
            });
        </script>
        <!-- ===== Contact Us ===== -->
        <section id="contact">
            <div class="container">
                <div class="row">
                    <div class="col-lg-12 text-center">
                        <h2 class="section-heading" style="color:#3680C1">{{ __('home.con-section-heading') }}</h2>
                        <h3 class="section-subheading text-muted">{{ __('home.con-text-muted') }}</h3>
                    </div>
                </div>
                <div class="row">
                    <div class="col-lg-12">
                        <ul>
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach

                        </ul>
                        {!! Form::open(array('route' => 'contact_store', 'class' => 'form')) !!}
                            <div class="form-group">
                                {!! Form::text('name', null, array(
                                    'required', 'class' => 'form-control', 'placeholder' => 'Your name')) !!}
                            </div>
                            <div class="form-group">
                                {!! Form::text('email', null, array(
                                'required', 'class' => 'form-control', 'placeholder' => 'email@example.com')) !!}
                            </div>
                            <div class="form-group">
                                {!! Form::textarea('message', null, array(
                                    'required', 'class' => 'form-control', 'placeholder' => 'Your message')) !!}
                            </div>
                            <div class="form-group">
                                {!! Form::submit('Contact us!',
                                    array('class' => 'btn btn-primary')) !!}
                            </div>
                        {!! Form::close() !!}
                    </div>
                </div>
            </div>
        </section>
        <footer>
            <div class="container">
                <div class="row">
                    <div class="col-md-4"></div>
                    <div class="col-md-4 col-md-offset-">
                        <ul class="list-inline social-buttons">
                            <li><a href=""><i class="fa fa-reddit"></i></a></li>
                            <li><a href="#"><i class="fa fa-twitter"></i></a></li>
                            <li><a href="#"><i class="fa fa-facebook"></i></a></li>
                            <li><a href="#"><i class="fa fa-linkedin"></i></a></li>
                        </ul>
                    </div>
                    <div class="col-md-4"></div>
                </div>
            </div>
            <br>
            <div class="container">
                <div class="row">
                    <div class="col-md-3"></div>
                    <div class="col-md-6">
                        <p style="color:#3680C1">{{ __('home.thnx') }}</p>
                        <p style="color:#3680C1">{{ __('home.copyright') }}</p>
                    </div>
                    <div class="col-md-3"></div>
                </div>
            </div>
        </footer>
    </body>
</html>