<!DOCTYPE HTML>
<html>
<head>
    <title>Wizitwebs compressing your media</title>
    <meta charset="utf-8">
    {{ Html::style('css/style.css') }}
    {{ Html::style('css/boot.css') }}
    {{ Html::style('css/font-awesome.min.css') }}
    {{ Html::style('css/bootstrap.min.css') }}
    {{ Html::style('css/bootstrap.css') }}
    {{ Html::style('css/style_common.css') }}
    {{ Html::style('css/style1.css') }}

    <script src="js/jquery.min.js"></script>
    <script src="https://use.fontawesome.com/0fe523447a.js"></script>
    <script src="js/modernizr.custom.69142.js"></script>
    <script src="js/bootstrap.min.js" ></script>
    <script src="/js/button.js"></script>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    {{ Html::script('js/submitForm.js') }}
</head>
<body>
<div id="page-top" class="index">
    <nav class="navbar navbar-inverse navbar-fixed-top">
        <div class="container-fluid">
            <div class="navbar-header">
                <button type="button" class="navbar-toggle collapsed" data-toggle="collapse" data-target="#bs-example-navbar-collapse-1" aria-expanded="false"><span class="sr-only">Toggle navigation</span><span class="icon-bar"></span><span class="icon-bar"></span><span class="icon-bar"></span></button>
                <a class="navbar-brand page-scroll" href="#page-top">Wizitwebs</a></div>
                @if($profileSwitch == 'false')
                    <button id="login" type="button" class="btn btn-primary">Login</button>
                    <button id="register" type="button" class="btn btn-primary">Register</button>
                @else
                    <button id="controllpanel" type="button" class="btn btn-primary">Controll panel</button>
                @endif
            <div class="collapse navbar-collapse pull-right col-md-8" id="bs-example-navbar-collapse-1">
                <ul class="nav navbar-nav navbar-right">
                    <li><a class="page-scroll" href="#page-top">{{ __('home.navbar-home') }}</a></li>
                    <li><a class="page-scroll" href="#services">{{ __('home.navbar-service') }}</a></li>
                    <li><a class="page-scroll" href="#port">{{ __('home.mavnar-products') }}</a></li>
                    <li><a class="page-scroll" href="#contact">{{ __('home.navbar-contact') }}</a></li>
                </ul>
            </div>
        </div><!-- /.container-fluid -->
    </nav>
    <!-- Header -->
    <header style="background-image:url('img/3218_Computer-power-abstract-binary-code.jpg')">
        <div class="container">
            <div class="intro-text">
                <div class="intro-lead-in">{{ __('home.intro-lead-in') }}</div>
                <div class="intro-heading">{{ __('home.intro-heading') }}</div>
                <a href="img/3218_Computer-power-abstract-binary-code.jpg" class="page-scroll btn btn-primary">{{ __('home.intro-heading') }}</a></div>
        </div>
    </header>
</div>
<!-- ===== services ===== -->
<section id="services">
    <div class="col-md-push-1 col-md-10" >
        <div class="col-md-push-1 col-md-10">
            <form>
                <div class="form-group col-md-push-2 col-md-8">
                    <label for="email">Email:</label>
                    <input type="text" name="email" id="email" class="form-control"/>
                    <p id="notice" class="col-md-4"></p>
                </div>
                <div class="form-group col-md-push-2 col-md-8">
                    <label for="password">Password:</label>
                    <input type="password" name="password" id="password" class="form-control"/>
                </div>
                <div class="form-group col-md-push-2 col-md-8">
                    <label for="confpassword">Confirm password:</label>
                    <input type="password" name="confpassword" id="confpassword" class="form-control"/>
                    <p id="notice2"></p>
                </div>
                <div class="form-group col-md-push-2 col-md-8">
                    <label for="firstname">Firstname:</label>
                    <input type="text" name="firstname" id="firstname" class="form-control"/>
                </div>
                <div class="form-group col-md-push-2 col-md-8">
                    <label for="lastname">Lastname:</label>
                    <input type="text" name="lastname" id="lastname" class="form-control"/>
                </div>
                <div class="form-group col-md-push-2 col-md-8">
                    <label for="midlename">Middlename:</label>
                    <input type="text" name="midlename" id="midlename" class="form-control"/>
                </div>
                <div class="form-group col-md-push-2 col-md-8">
                    <label for="appversion">Appversion:</label>
                    <select class="form-control" id="appversion">
                        <option name="free">Free</option>
                        <option name="pro">Pro</option>
                        <option name="enteprise">Enteprise</option>
                    </select>
                </div>
                <div class="form-group col-md-push-2 col-md-8">
                    <label for="submit">Submit:</label>
                    <div id="submit" class="form-control">
                        <p>Submit</p>
                    </div>
                </div>
            </from>
        </form>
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