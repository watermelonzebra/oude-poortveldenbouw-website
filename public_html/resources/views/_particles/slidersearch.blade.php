<!-- Main Slider -->
  <section id="main-slider">
    
    @foreach(\App\Slider::orderBy('slider_title')->get() as $slide)
    <div class="items">
      <div class="img-container" data-bg-img="{{ URL::asset('upload/slides/'.$slide->image_name.'.jpg') }}"></div>
      <!-- Change the URL section based on your image\'s name -->
      <div class="slide-caption">
          
        <div class="inner-container clearfix">
          
    
          <div class="first-sec"> <span class="title">{{getcong('about_us_title')}}</span><br>
             {!! getcong('about_us_description') !!}
              
              </div>
     
         
        </div>
      </div>
    </div>
    @endforeach
   
  </section>
  <!-- End of Main Slider -->
