@extends("app")
@section("content")

@if(getcong('home_properties_layout')=='slider')

@include("_particles.slidersearch")

@else

@include("_particles.mapsearch")

@endif
 
  
<!-- Recent Properties -->
 <div class="margin">
     
     @if(count($featured_properties)>0)
  <!-- Featured Properties -->
  <section class="property-listing boxed-view clearfix">
    <h2 class="hsq-heading type-1">Aanbod in de kijker</h2>
    <div class="inner-container container">
      @foreach($featured_properties as $i => $property)
      <div class="property-box col-xs-12 col-sm-6 col-md-4">
        <div class="inner-box">
          <a href="{{ url('properties/'.$property->property_slug.'/'.Crypt::encryptString($property->id)) }}" class="img-container">             
            <img src="{{ URL::asset('upload/properties/'.$property->featured_image.'-s.jpg') }}" alt="Image of Property">
            <span class="price">{{getcong('currency_sign').' '.$property->price}}</span>
          </a>
          <div class="bottom-sec">
            <a href="{{ url('properties/'.$property->property_slug.'/'.Crypt::encryptString($property->id)) }}" class="title">{{ str_limit($property->property_name,35) }}</a>
            <div class="location">{{ str_limit($property->address,40) }}</div>
            <div class="desc">
              {!! str_limit($property->description,100) !!}
            </div>
            <div class="extra-info clearfix">
              <div class="area col-xs-4">
                <div class="value">{{$property->land_area}}</div>
                m2
              </div>
              <div class="bedroom col-xs-4">
                <div class="value">{{$property->bedrooms}}</div>
                Slk
              </div>
              <div class="bathroom col-xs-4">
                <div class="value">{{$property->bathrooms}}</div>
                Bdk
              </div>
            </div>
          </div>
          <a href="{{ url('properties/'.$property->property_slug.'/'.Crypt::encryptString($property->id)) }}" class="btn more-link">Meer</a>
        </div>
      </div>
      @endforeach
    
    </div>
    
 
  <!-- End of Featured Properties -->
 @endif

<div class="section-2">
    <div class="kolomnieuwsbriefrij">
      <div   class="col-sm-6 column-8 ">
        <h3 class="tekst-nieuwsbrief">Als eerste op de hoogte van ons nieuw aanbod</h3>
        <p style="text-align:center;">Bezorg ons uw vastgoedwensen en wordt als<br> eerste op de hoogte gebracht van ons nieuwe aanbod.</p>
        
        
  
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
        
     <div class="col-sm-6 column-9 "></div>
    </div>
  </div>
    </section>
  <!-- End of Recent Properties -->

  

  <!--Our Partners-->
  
    
  <!--End of Our Partners-->

@endsection
