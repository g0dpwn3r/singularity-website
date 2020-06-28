<!DOCTYPE HTML>
<html>
  <head>
      @include('layout.head');
  </head>
  <body>
    <div id="page-top" class="index">
      @include('layout.banner');
    </div>
    <!-- ===== services ===== -->
    <section id="content">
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
    <section id="contact">
      @include('layout.contact');
    </section>
  </body>
</html>
