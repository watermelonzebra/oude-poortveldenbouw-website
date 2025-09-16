<!--Top Footer-->
  
  <!--End of Top Footer-->

  <footer id="main-footer">
    <div class="inner-container container">
      <div class="top-section clearfix">
        <div class="col-md-4 widgets">
          <h4 class="titlefooter">{{getcong('footer_widget1_title')}}</h4> 
           
            {!! stripslashes(getcong('footer_widget1')) !!}
           
        </div>
        <div class="col-md-4 widgets">
          <h4 class="titlefooter">{{getcong('footer_widget2_title')}}</h4>
        
          {!! stripslashes(getcong('footer_widget2')) !!}
        
        </div>
        <div class="col-md-4 widgets">
          <h4 class="titlefooter">{{getcong('footer_widget3_title')}}</h4>
        
          {!! stripslashes(getcong('footer_widget3')) !!}
         <ul class="list-inline">
            <li><a href="{{getcong('social_facebook')}}" class="fa fa-facebook" target="_blank"></a></li>
        
           </ul>
           
            <ul id="login-boxes" class="list-inline">
         @if(Auth::check())
         <li><a href="{{ URL::to('dashboard') }}">Dashboard</a></li>
          <li><a href="{{ URL::to('logout') }}">Logout</a></li>
         @else
         <li><a href="{{ URL::to('login') }}">Login</a></li>
        
         @endif
          
        </ul>
           
           
           
        </div>
      </div>
    
    </div>
  </footer>