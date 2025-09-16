@extends("app")

@section('head_title', 'Testimonials | '.getcong('site_name') )
@section('head_url', Request::url())

@section("content")
 
  <!--Breadcrumb Section-->
  <section class="breadcrumb-box" data-parallax="scroll" data-image-src="@if(getcong('title_bg')) {{ URL::asset('upload/'.getcong('title_bg')) }} @else {{ URL::asset('site_assets/img/breadcrumb-bg.jpg') }} @endif">
  
  </section>
  <!--Breadcrumb Section--> 

 <section class="main-container container">
    <div class="testimonials-main-container">
      <h2 class="hsq-heading type-1">Nieuwsberichten</h2>
      <div class="subtitle">Blijf op de hoogte van onze nieuwste projecten!</div>
      
      
  <div style="width:350px; margin:auto;">
        @if(Session::has('error_flash_message'))
                  <div class="alert alert-danger">                  
                      {{ Session::get('error_flash_message') }}
                  </div>
        @endif
        @if(Session::has('flash_message_subscribe'))
                <div class="alert alert-success">                 
                    {{ Session::get('flash_message_subscribe') }}
                </div>
        @endif

        {!! Form::open(array('url' => array('subscribe'),'name'=>'search_form','id'=>'newsletter-form','role'=>'form')) !!}   
        <meta name="_token" content="{!! csrf_token() !!}"/>
          <div class="input-container">
              
              
               
	
            <input type="text" name="email" id="email_id" placeholder="Your Email" required>
             <div class="subtitle">
          
               <input type="checkbox" value="1" checked id="remember_me" name="checkbox">
			Ik ben akkoord dat mijn gegevens worden opgeslagen. <br> Voor meer informatie, <a class="regularbtn" href="https://www.devastgoedtafel.be/nl/privacy" target="_blank">klik hier</a> </div>
          </div>
          <button class="btn">Submit</button>
        {!! Form::close() !!} 
      </div>
      </div>
   </div>
    <div class="testimonials-main-container">
      <div class="testimonials-container clearfix">
        
        @foreach($alltestimonials as $i => $testimonials)
        <div class="col-md-6 testimonials-box">
          <div class="inner-container" style="min-height: 390px;">
            <div class="client-img">
              @if($testimonials->t_user_image)
                <img src="{{ URL::asset('upload/testimonial/'.$testimonials->t_user_image.'.jpg')}}" alt="Client Image">
              @else
                <img src="{{ URL::asset('upload/testimonial/default.jpg')}}" alt="Client Image">
              @endif
              
            </div>
            <div class="title-box">
              <div class="name">{{$testimonials->name}}</div>
              <div class="title">{{$testimonials->designation}}</div>
            </div>
            <blockquote>
              {!! stripslashes($testimonials->testimonial) !!}
            </blockquote>
          </div>
        </div>
        @endforeach
         
         
      </div>
      <!-- Pagination -->
      <div class="pagination-box">
        @include('_particles.pagination', ['paginator' => $alltestimonials]) 
      </div>
      <!-- End of Pagination -->

    </div>

  </section>
  
 
@endsection
