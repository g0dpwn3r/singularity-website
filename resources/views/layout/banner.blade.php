
<nav class="navbar navbar-inverse navbar-fixed-top">
  <div class="container-fluid">
    <div class="navbar-header row">
      <a class="navbar-brand page-scroll" href="#page-top">Wizitwebs</a>
      <div class="collapse navbar-collapse col-p col-md-6" id="bs-example-navbar-collapse">
        <ul class="nav navbar-nav navbar-left">
          <li><a class="page-scroll" href="#page-top">{{ __('home.navbar-home') }}</a></li>
          <li><a class="page-scroll" href="#services">{{ __('home.navbar-service') }}</a></li>
          <li><a class="page-scroll" href="#port">{{ __('home.mavnar-products') }}</a></li>
          <li><a class="page-scroll" href="#contact">{{ __('home.navbar-contact') }}</a></li>
        </ul>
      </div>
      <div class='container-fluid pull-right'>
        {!! Form::open(array('url' => '/login', 'class' => 'form-inline')) !!}
          <div class="form-group">
            {!! Form::email('email', null, array(
              'required', 'class' => 'form-control', 'type' => 'email', 'placeholder' => 'email@example.com'))
            !!}
            {!! Form::password('password', array(
              'required', 'class'=> 'form-control', 'type' => 'password', 'placeholder' => 'Welcom@123'))
            !!}

            {!! Form::submit('login',
              array('class' => 'form-control btn btn-primary'))
            !!}

            {!! Form::checkbox('remember', null, false, array(
              'class' => 'form-control', 'id' => 'remember'
            )) !!}

            <p class='col-md-3 pull-right error'>
              test
              @foreach($errors->all() as $error)
                {{ $error }}
              @endforeach
            </p>
            {!! Form::close() !!}
      </div>
      <div class='container-fluid link-container'>
        <a href="{{ Url('/forgot_pw') }}" class='links'>forgot password ?</a>
      </div>
    </div>
  </div><!-- /.container-fluid -->
</nav>
<header>
  <div id="banner" class="container-fluid" style="background-image: url('/img/3218_Computer-power-abstract-binary-code.jpg');">
    <div class="intro-text">
      <div class="intro-lead-in">{{ __('home.intro-lead-in') }}</div>
      <div class="intro-heading">{{ __('home.intro-heading') }}</div>
      <a href="img/3218_Computer-power-abstract-binary-code.jpg" class="page-scroll btn btn-primary">{{ __('home.intro-heading') }}</a>
    </div>
  </div>
</header>
