@extends("app")

@section('head_title', 'Submit Property | '.getcong('site_name') )
@section('head_url', Request::url())

@section("content")

<style type="text/css">
 @media (max-width: 991px) {
    .mobile-only {
        display:block !important;
    }
 
    .desktop-only {
        display:none !important;
    }
} 

</style> 
<!--Breadcrumb Section-->
  <section class="breadcrumb-box" data-parallax="scroll" data-image-src="@if(getcong('title_bg')){{ URL::asset('upload/'.getcong('title_bg'))}} @else {{URL::asset('site_assets/img/breadcrumb-bg.jpg')}} @endif">
   
  </section>
  <!--Breadcrumb Section-->
<!-- begin:content -->
    <section class="main-container container">
    <div class="descriptive-section">
      <h2 class="hsq-heading type-1">Voeg aanbod toe</h2>
 
         @if(Session::has('flash_message'))
                  <div class="alert alert-success">
                  <button type="button" class="close" data-dismiss="alert" aria-label="Close"></button>
                      {{ Session::get('flash_message') }}
                  </div>
        @endif
 
    </div>
    <div class="submit-main-box clearfix">
         {!! Form::open(array('url' => 'submit-property','class'=>'','id'=>'submit-property-main-form','role'=>'form','enctype' => 'multipart/form-data')) !!}


        <div class="row t-sec">
          <div class="col-md-6 l-sec">
            <div class="information-box">
              <h3>Basis Details </h3>

              <div class="box-content">
                <div class="field-row">
                  <input type="text" placeholder="Naam aanbod" name="property_name" id="p-title" value="{{ old('property_name') }}">
                  @if ($errors->has('property_name'))
                    <span style="color:#fb0303">
                        {{ $errors->first('property_name') }}
                    </span>
                 @endif
                 </div>
                <div class="field-row clearfix">
                  <div class="col-xs-6">
                    <select id="p-status" name="property_purpose">
                      <option value="">Woningen/Gronden</option>
                      <option value="Sale" @if(old('property_purpose')=='Sale') selected @endif>Woningen</option>
                      <option value="Rent" @if(old('property_purpose')=='Rent') selected @endif>Gronden</option>
                    </select>
                    @if ($errors->has('property_purpose'))
                    <span style="color:#fb0303">
                        {{ $errors->first('property_purpose') }}
                    </span>
                 @endif
                  </div>
                  <div class="col-xs-6">
                    <select id="p-type" name="property_type">
                      <option value="">Woning Type</option>
                      @foreach($types as $type)  
                        <option value="{{$type->id}}" @if(old('property_type')==$type->id) selected @endif>{{$type->types}}</option>
                    
                    @endforeach
                    </select>
                    @if ($errors->has('property_type'))
                    <span style="color:#fb0303">
                        {{ $errors->first('property_type') }}
                    </span>
                 @endif
                  </div>
                </div>
                <div class="field-row clearfix">
                  <div class="col-xs-6">
                    <div class="input-group l-icon">
                      <span class="input-group-addon"><i class="fa-eur"></i></span>
                      <input type="text" name="price" class="form-control number-field" id="p-price"
                           placeholder="Prijs excl btw" value="{{ old('price') }}">  
                    </div>
                    @if ($errors->has('price'))
                    <span style="color:#fb0303">
                        {{ $errors->first('price') }}
                    </span>
                 @endif
                  </div>
                  <div class="col-xs-6">
                    <select id="p-bedroom" name="bedrooms">
                      <option value="">Slaapkamer</option>
                      <option value="1" @if(old('bedrooms')=='1') selected @endif>1</option>
                      <option value="2" @if(old('bedrooms')=='2') selected @endif>2</option>
                      <option value="3" @if(old('bedrooms')=='3') selected @endif>3</option>
                      <option value="4" @if(old('bedrooms')=='4') selected @endif>4</option>
                      <option value="5" @if(old('bedrooms')=='5') selected @endif>5</option>
                      <option value="+5" @if(old('bedrooms')=='+5') selected @endif>+5</option>
                    </select>
                  </div>
                </div>
                <div class="field-row clearfix">
                  <div class="col-xs-6">
                    <select id="bathroom" name="bathrooms">
                      <option value="">Badkamer</option>
                      <option value="1" @if(old('bathrooms')=='1') selected @endif>1</option>
                      <option value="2" @if(old('bathrooms')=='2') selected @endif>2</option>
                      <option value="3" @if(old('bathrooms')=='3') selected @endif>3</option>
                      <option value="4" @if(old('bathrooms')=='4') selected @endif>4</option>
                      <option value="5" @if(old('bathrooms')=='5') selected @endif>5</option>
                      <option value="+5" @if(old('bathrooms')=='+5') selected @endif>+5</option>
                    </select>
                  </div>
                  <div class="col-xs-6">
                    <select id="garage" name="garage">
                      <option value="">Garages</option>
                      <option value="1" @if(old('garage')=='1') selected @endif>1</option>
                      <option value="2" @if(old('garage')=='2') selected @endif>2</option>
                      <option value="3" @if(old('garage')=='3') selected @endif>3</option>
                      <option value="4" @if(old('garage')=='4') selected @endif>4</option>
                      <option value="5" @if(old('garage')=='5') selected @endif>5</option>
                      <option value="+5" @if(old('garage')=='+5') selected @endif>+5</option>
                    </select>
                  </div>
                </div>
                <div class="field-row clearfix">
                  <div class="col-xs-6">
                    <div class="input-group r-icon">
                      <input type="text" name="land_area" class="form-control number-field" id="p-land"
                           placeholder="Oppervlakte terrein" value="{{ old('land_area') }}">
                      <span class="input-group-addon">m2</span>
                    </div>
                  </div>
                  <div class="col-xs-6">
                    <div class="input-group r-icon">
                      <input type="text" name="build_area" class="form-control number-field" id="p-build"
                           placeholder="Bewoonbare oppervlak" value="{{ old('build_area') }}">
                      <span class="input-group-addon">m2</span>
                    </div>
                  </div>
                </div>
                <div class="field-row">
                  <textarea name="description" id="p-desc" placeholder="Omschrijving">{{ old('description') }}</textarea>
                  @if ($errors->has('description'))
                    <span style="color:#fb0303">
                        {{ $errors->first('description') }}
                    </span>
                 @endif
                </div>
              </div>
            </div>

            <div class="information-box">
              <h3>EXTRA TAGS</h3>`
                
                <div class="box-content">
                  <div class="field-row">
                     <input type="text" name="property_features" value="Gym,Front yard,Pool,Roof Deck,Balcony {{ old('property_features') }}" data-role="tagsinput">
                  </div>
                </div>  
            </div>
            <div class="information-box">
              <h3>Hoofd-foto</h3>
                <div class="box-content">
                   
                    <input type="file" name="featured_image" id="featured_image" style="color: green;padding: 5px;border: 1px dashed #123456;background-color: #f9ffe5;"/><br/>
                   @if ($errors->has('featured_image'))
                    <span style="color:#fb0303">
                        {{ $errors->first('featured_image') }}
                    </span>
                 @endif
                </div>    
            </div>
            <div class="information-box">
              <h3>Vloerplan</h3>
                <div class="box-content">
                   
                    <input type="file" name="floor_plan" id="floor_plan" style="color: green;padding: 5px;border: 1px dashed #123456;background-color: #f9ffe5;" />
                   
                </div>    
            </div>
          </div>
          <div class="col-md-6 r-sec">
          <div class="information-box">
            <h3>Locatie</h3>

            <div class="box-content">
              <div class="field-row">
                <input type="text" placeholder="Adres" name="address" id="p-address" value="{{ old('address') }}" onkeydown="if (event.keyCode == 13) return false;">
                @if ($errors->has('address'))
                    <span style="color:#fb0303">
                        {{ $errors->first('address') }}
                    </span>
                 @endif
              </div>
              <div class="field-row">
                <div id="p-map"></div>
              </div>
              <div class="field-row clearfix">
                <div class="col-xs-6">
                  <input type="text" name="map_longitude" placeholder="Longitude" id="p-long" value="{{ old('map_longitude') }}" readonly>
                </div>
                <div class="col-xs-6">
                  <input type="text" name="map_latitude" placeholder="Latitude" id="p-lat" value="{{ old('map_latitude') }}" readonly>
                </div>
              </div>

            </div>
          </div>           
          <div class="information-box">
            <h3>Video  </h3>

            <div class="box-content">
              <div class="field-row">
                <textarea id="p-video" name="video_code" placeholder="Paste the embed code here">{{ old('video_code') }}</textarea>
              </div>
            </div>
          </div>
        </div>
        </div>
        <div class="row b-sec desktop-only">

          <link rel="stylesheet" href="{{ URL::asset('site_assets/css/gallery_style.css') }}">
          <div class="information-box">
            <h3>Gallery</h3>
             <div id="formdiv"> 
                 <div id="filediv"></div>
                 <div style="margin-top:5px;">
                <input name="gallery_file[]" type="file" id="file"/>
                <input type="button" id="add_more" class="upload" value="Add More Images"/>
                </div>
    
            </div>
          </div>
        </div>
      <div class="row b-sec" align="center">
          <button type="submit" class="btn btn-lg submit">Save Changes</button>
        </div>
        
      {!! Form::close() !!}
    </div>
  </section>
    <!-- end:content -->
 
@endsection
