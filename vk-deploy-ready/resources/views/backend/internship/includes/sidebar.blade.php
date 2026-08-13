<div class="l-navbar show pe-0" id="nav-bar">
    <nav class="nav">
        <div class="main-nav-content">
            <div class="d-flex justify-content-center w-100">
                <img class="mb-3" src="{{asset('assets/images/nic.png')}}">
            </div>
            <div class="row px-0 nav-container">
                <div class="col-12 nav-sub-heading py-2 text-center">
                    STUDENT DASHBOARD
                </div>
                <div class="col-12 p-0">
                    <ul class="p-0">
					<li>
                            <a href="{{  route('internship.dashboard') }}" class="nav_logo"> <i class='bx bx-layer nav_logo-icon'></i> <span class="nav_logo-name">Dashboard</span> </a>
                        </li>
						 {{--  <li>
                            <a href="#" class="nav_logo"> <i class='bx bx-user nav_logo-icon'></i> <span class="nav_logo-name">User Profile</span> </a>
					</li> ---}}
					<?php  $appstatus = DB::table('internship_users')->where('form_submit_value','>', 0)->where('id',auth('internship_users')->user()->id)->count(); 
					
					?> 
					 <?php if($appstatus >0){ ?>
						  <li>
                            <a href="{{  route('internship.track') }}" class="nav_logo"> <i class='bx bx-station'></i> <span class="nav_logo-name">Track Application</span> </a>
                        </li>
                      <?php  }?>
						 
                     
                        <li>
                            <a target="_blank" href="{{asset('DII/guideline/Students-Internship-Guidelines.pdf')}}" class="nav_logo"> <i class='bx bx-book' ></i> <span class="nav_logo-name">Guidelines</span> </a>
                        </li>
						<li>
                          <a target="_blank" href="{{asset('DII/guideline/Digital_India_Internship _usermanual_v1.1.pdf')}}" class="nav_logo"> <i class='bx bx-book' ></i> <span class="nav_logo-name">User Manual</span> </a>
						</li>
                        <li>
                            <a href="{{route('contactusInternship')}}" class="nav_logo"> <i class='bx bxs-contact'></i> <span class="nav_logo-name">Contact Us</span> </a>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
        <div>
            <a href="{{route('intlogout')}}" class="nav_link"> <i class='bx bx-log-out nav_icon'></i> <span class="nav_name">SignOut</span> </a>
        </div>
    </nav>
</div>