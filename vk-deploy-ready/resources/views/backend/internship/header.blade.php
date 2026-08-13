<style type="text/css">
	* {
  box-sizing: border-box;
}

/* Style the search field */
form.example input[type=text] {
  padding: 10px;
  
  float: left;
  width: 80%;
  background: #f1f1f1;
}

/* Style the submit button */
form.example button {
  float: left;
  width: 15%;
  padding: 6px;
  background: #8ac24a;
  color: white;
  font-size: 14px;
  border: 1px solid grey;
  border-left: none; /* Prevent double borders */
  cursor: pointer;
}

form.example button:hover {
  background: #0b7dda;
}

/* Clear floats */
form.example::after {
  content: "";
  clear: both;
  display: table;
}
</style>
<header class="app-header navbar">
  <button class="navbar-toggler sidebar-toggler d-lg-none mr-auto" type="button" data-toggle="sidebar-show">
    <span class="navbar-toggler-icon"></span>
  </button>
  <button class="navbar-toggler sidebar-toggler d-md-down-none" type="button" data-toggle="sidebar-lg-show">
    <span class="navbar-toggler-icon"></span>
  </button>
 
      <ul class="nav navbar-nav d-md-down-none">
      
      </ul>
      <ul class="navbar-nav navbar-right">
        
     
        <li class="nav-item  d-md-down-none" style="margin-right: 10px;">
          <form method="get" action="../search" class="example">
            <input class="form-control" type="text" name="q" placeholder="Search for Courses..">
            <button type="submit"><i class="fa fa-search"></i></button>
          </form>
        </li>
   
 
       
      
        <li class="dropdown">
          <a href="#" data-toggle="dropdown"
              class="nav-link nav-link-lg nav-link-user" style="cursor: default;"> <img src="" class="user-img-radious-style" alt=""> <span class="d-sm-none d-lg-inline-block"></span>
          </a>
         
          </li>
        <li class="dropdown">
          <a href="#" data-toggle="dropdown"
              class="nav-link dropdown-toggle nav-link-lg nav-link-user maywelcome" style="padding-left: 10px !important;"> <strong>Welcome</strong> <span class="d-sm-none d-lg-inline-block"></span>
          </a>
          <div class="dropdown-menu dropdown-menu-right pullDown" style="width:unset;position: absolute;min-width: 12rem; transform: translate3d(-15px, 44px, 0px); top: 0px; right: 0px; will-change: transform;" x-placement="bottom-end">
              <div class="dropdown-title">Welcome </div>
                <a href="{{route('admin.messages')}}" class="dropdown-item has-icon"> <i class="fa fa-envelope"></i>
                  @lang('navs.general.messages')  <span class="badge unreadMessageCounter d-none badge-success">5</span>
                </a> 
                <a href="{{ route('admin.account') }}" class="dropdown-item has-icon"> <i class="fa fa-user"></i>
                  @lang('navs.general.profile')
                </a>
                <a href="{{ route('frontend.auth.logout') }}" class="dropdown-item has-icon text-danger"> <i class="fas fa-sign-out-alt"></i>
                  @lang('navs.general.logout')
                </a>
            </div>
          </li>
        <!--message code comment-->
      
        <li class="dropdown dropdown-list-toggle">
         
         
             <a href="#" data-toggle="dropdown"
              class="nav-link nav-link-lg message-toggle" aria-expanded="true"><i data-feather="mail"></i>
              <span class="badge headerBadge1" style="color:#fff;background-color:red;" title="New Notification">
               </a>
         
        
          <div class="dropdown-menu dropdown-menu-right pullDown notificationdrop" x-placement="bottom-end" style="position: absolute; will-change: transform; top: 0px; left: 12px; transform: translate3d(-283px, 34px, 0px);">

           
         
		<a href="{{url('user/feedback')}}" class="dropdown-item">
             
              <div class="media">
                <div class="media-body">
                  <h6 class="dropdown-item-title">
                    <b>
                    
                    </b>
                  </h6>
                  <p class="text-sm text-muted" style="margin-bottom: 0.5rem;">Training Completed On : </p>
                  <p class="text-sm" style="margin-bottom: 0.5rem;">Please submit your valuable feedback!!</p>
                </div>
              </div>
              <!-- Message End -->
            </a>
           
          </div>
        </li>
     
     
        
       
        </ul>
</header>

