    


<header id="navbarheader">
    <div class="topnav" id="myTopnav">
        <a class="navbar-brand" href="{{ URL::to('/') }}">
            @if(getcong('site_logo')) 
                <img src="{{ URL::asset('upload/'.getcong('site_logo')) }}" alt="{{getcong('site_name')}}" height="48">
            @else 
                <span>{{getcong('site_name')}}</span> 
            @endif
        </a>
        <nav>
            <a href="{{ URL::to('/') }}" class="{{classActivePathPublic('')}}">Home</a>
            <a href="{{ URL::to('sale/') }}" class="{{classActivePathPublic('sale')}}">Woningen</a>
            <a href="{{ URL::to('contact-us/') }}" class="{{classActivePathPublic('contact-us')}}">Contact</a>
            <a href="javascript:void(0);" style="font-size:15px;" class="icon" onclick="myFunction()">&#9776;</a>
        </nav>
    </div>
</header>