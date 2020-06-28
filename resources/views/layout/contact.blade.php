<div class="container">
  <div class="row">
    <div class="col-lg-12 text-center">
      <h2 class="section-heading" style="color:#3680C1">{{ __('home.con-section-heading') }}</h2>
      <h3 class="section-subheading text-muted">{{ __('home.con-text-muted') }}</h3>
    </div>
  </div>
  <div class="row">
    <div class="col-lg-12">
      {!! Form::open(array('url' => '/contact', 'class' => 'form')) !!}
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
              array('class' => 'form-control btn btn-primary')) !!}

          <p class='error'>
            @foreach($errors->all() as $error)
              {{ $error }}
            @endforeach
          </p>
        </div>
      {!! Form::close() !!}
    </div>
  </div>
</div>
