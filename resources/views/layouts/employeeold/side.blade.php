<aside id="layout-menu" class="layout-menu menu-vertical menu bg-menu-theme" data-bg-class="bg-menu-theme" style="background-color:#242745!important;touch-action: none; user-select: none; -webkit-user-drag: none; -webkit-tap-highlight-color: rgba(0, 0, 0, 0);">
  <div class="app-brand demo " style="padding-top:16px;">
  
    <a href="#" class="app-brand-link">
      <span class="app-brand-logo demo" >
        <svg width="32" height="22" viewBox="0 0 32 22" fill="none" xmlns="http://www.w3.org/2000/svg">
          <path fill-rule="evenodd" clip-rule="evenodd" d="M0.00172773 0V6.85398C0.00172773 6.85398 -0.133178 9.01207 1.98092 10.8388L13.6912 21.9964L19.7809 21.9181L18.8042 9.88248L16.4951 7.17289L9.23799 0H0.00172773Z" fill="#7367F0"></path>
          <path opacity="0.06" fill-rule="evenodd" clip-rule="evenodd" d="M7.69824 16.4364L12.5199 3.23696L16.5541 7.25596L7.69824 16.4364Z" fill="#161616"></path>
          <path opacity="0.06" fill-rule="evenodd" clip-rule="evenodd" d="M8.07751 15.9175L13.9419 4.63989L16.5849 7.28475L8.07751 15.9175Z" fill="#161616"></path>
          <path fill-rule="evenodd" clip-rule="evenodd" d="M7.77295 16.3566L23.6563 0H32V6.88383C32 6.88383 31.8262 9.17836 30.6591 10.4057L19.7824 22H13.6938L7.77295 16.3566Z" fill="#7367F0"></path>
        </svg> 
        <!-- <img src="{{asset('assets/img/logo.png')}}"> -->
      </span>
      <span class="app-brand-text demo menu-text fw-bold" style="color: #fff;">VJEC ERP</span>
     </a>

    <a href="javascript:void(0);" class="layout-menu-toggle menu-link text-large ms-auto">
      <i class="ti menu-toggle-icon d-none d-xl-block align-middle"></i>
      <i class="ti ti-x d-block d-xl-none ti-md align-middle"></i>
    </a>
  </div>
          <!-- <div class="menu-inner-shadow"></div> -->

          <ul class="menu-inner py-1" style="margin-top: 5px;">
            <li class="menu-item">
              <a href="javascript:void(0);" class="menu-link menu-toggle">
                <i class="menu-icon tf-icons ti ti-smart-home"></i>
                <div >Dashboards</div>
                <!-- <div class="badge bg-primary rounded-pill ms-auto">5</div> -->
              </a>
              <ul class="menu-sub">
                <li class="menu-item">
                  <a href="{{url('/')}}" class="menu-link">
                    <div data-i18n="Dashboard">Dashboard</div>
                  </a>
                </li>
               
              </ul>
            </li>
            <!-- <li class="menu-item">
              <a href="javascript:void(0);" class="menu-link menu-toggle">
                <i class="menu-icon tf-icons ti ti-smart-home"></i>
                <div >Configuration</div>
              
              </a>
              <ul class="menu-sub">
                 <li class="menu-item">
                  <a href="{{url('admin/employment-status')}}" class="menu-link">
                    <div data-i18n="Employment Status">Employment Status</div>
                  </a>
                  
                </li>
                <li class="menu-item">
                  <a href="{{url('admin/employeeTypes')}}" class="menu-link">
                    <div data-i18n="Employee Type">Employee Type</div>
                  </a>
                  
                </li>
                <li class="menu-item">
                  <a href="{{url('admin/branches')}}" class="menu-link">
                    <div data-i18n="Branch">Branch</div>
                  </a>
                  
                </li>
                <li class="menu-item">
                  <a href="{{url('admin/allied-branches')}}" class="menu-link">
                    <div data-i18n="Allied Branch">Allied Branch</div>
                  </a>
                  
                </li>
                <li class="menu-item">
                  <a href="{{url('admin/designation')}}" class="menu-link">
                    <div data-i18n="Designation">Designation</div>
                  </a>
                  
                </li>
                <li class="menu-item">
                  <a href="{{url('admin/department')}}" class="menu-link">
                    <div data-i18n="Department">Department</div>
                  </a>
                  
                </li>
                <li class="menu-item">
                  <a href="{{url('admin/country')}}" class="menu-link">
                    <div data-i18n="Country">Country</div>
                  </a>
                  
                </li>
                <li class="menu-item">
                  <a href="{{url('admin/state')}}" class="menu-link">
                    <div data-i18n="State">State</div>
                  </a>
                  
                </li>
              
              </ul>
            </li> -->
            <li class="menu-item">
              <a href="{{url('admin/configurations')}}" class="menu-link">
              <i class="fa fa-cog" aria-hidden="true"></i>

                &nbsp;<div data-i18n="Configurations">Configurations</div>
              </a>
            </li>
            <li class="menu-item">
              <a href="{{url('admin/candidates')}}" class="menu-link">
                <i class="fa fa-users"></i>
                &nbsp;<div data-i18n="Candidate">Candidates</div>
              </a>
            </li>
            <li class="menu-item">
              <a href="{{url('admin/employees')}}" class="menu-link">
                <i class="fa fa-users"></i>
                &nbsp;<div data-i18n="Employee">Employees</div>
              </a>
            </li>

            <!-- Layouts -->
            <li class="menu-item">
              <a href="app-email.html" class="menu-link">
                <i class="menu-icon tf-icons ti ti-mail"></i>
                <div data-i18n="Email">Email</div>
              </a>
            </li>

            <!-- Front Pages -->
            <li class="menu-item">
              <a href="app-email.html" class="menu-link">
                <i class="menu-icon tf-icons ti ti-mail"></i>
                <div data-i18n="Email">Email</div>
              </a>
            </li>

            <!-- Apps & Pages -->
           
            <li class="menu-item">
              <a href="app-email.html" class="menu-link">
                <i class="menu-icon tf-icons ti ti-mail"></i>
                <div data-i18n="Email">Email</div>
              </a>
            </li>
            <li class="menu-item">
              <a href="app-chat.html" class="menu-link">
                <i class="menu-icon tf-icons ti ti-messages"></i>
                <div data-i18n="Chat">Chat</div>
              </a>
            </li>
            <li class="menu-item">
              <a href="app-calendar.html" class="menu-link">
                <i class="menu-icon tf-icons ti ti-calendar"></i>
                <div data-i18n="Calendar">Calendar</div>
              </a>
            </li>
            <li class="menu-item">
              <a href="app-kanban.html" class="menu-link">
                <i class="menu-icon tf-icons ti ti-layout-kanban"></i>
                <div data-i18n="Kanban">Kanban</div>
              </a>
            </li>
           
           
          

          
           
           

           

           

          
           
          
           
           
           
          

            
           
           

            
            
          
          </ul>
        </aside>