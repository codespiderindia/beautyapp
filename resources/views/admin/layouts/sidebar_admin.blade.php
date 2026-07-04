 <nav class="mt-2">
        <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu" data-accordion="false">
          <!-- Add icons to the links using the .nav-icon class
               with font-awesome or any other icon font library -->
          <li class="nav-item">
            <a href="{{ route('admin.home') }}" class="nav-link">
              <i class="nav-icon fas fa-tachometer-alt"></i>
              <p>
                Dashboard
              </p>
            </a>
          </li>

          <li class="nav-item">
            <a href="#" class="nav-link">
              <i class="nav-icon fas fa-tachometer-alt"></i>
              <p>
                Available Services
                <i class="right fas fa-angle-left"></i>
              </p>
            </a>
            <ul class="nav nav-treeview">
              <li class="nav-item">
                <a href="{{ route('admin.services') }}" class="nav-link">
                  <i class="far fa-circle nav-icon"></i>
                  <p>Service Category</p>
                </a>
              </li>
              <li class="nav-item">
                <a href="{{ url('admin/provider-services') }}" class="nav-link">
                  <i class="far fa-circle nav-icon"></i>
                  <p>Provider Services</p>
                </a>
              </li>
            </ul>
          </li>

          <li class="nav-item">
            <a href="{{ url('admin/providers') }}" class="nav-link">
              <i class="nav-icon fas fa-tachometer-alt"></i>
              <p>
                Service Providers
              </p>
            </a>
          </li>

          <li class="nav-item">
            <a href="{{ url('admin/users') }}" class="nav-link">
              <i class="nav-icon fas fa-tachometer-alt"></i>
              <p>
                Users
              </p>
            </a>
          </li>

          <li class="nav-item">
            <a href="{{ url('admin/leads') }}" class="nav-link">
              <i class="nav-icon fas fa-tachometer-alt"></i>
              <p>
                Leads
              </p>
            </a>
          </li>

          <!-- <li class="nav-item">
            <a href="{{ url('admin/finance-reports') }}" class="nav-link">
              <i class="nav-icon fas fa-tachometer-alt"></i>
              <p>
                Finanace Reports
              </p>
            </a>
          </li> -->

          <li class="nav-item">
            <a href="#" class="nav-link">
              <i class="nav-icon fas fa-tachometer-alt"></i>
              <p>
                Finance Reports
                <i class="right fas fa-angle-left"></i>
              </p>
            </a>
            <ul class="nav nav-treeview">
              <li class="nav-item">
                <a href="{{ url('admin/provider-earning') }}" class="nav-link">
                  <i class="far fa-circle nav-icon"></i>
                  <p>Provider Earning</p>
                </a>
              </li>
              <li class="nav-item">
                <a href="{{ url('admin/provider-credit-purchase') }}" class="nav-link">
                  <i class="far fa-circle nav-icon"></i>
                  <p>Provider Credit Purchases</p>
                </a>
              </li>

              
              
              
            </ul>
          </li>

          <li class="nav-item">
            <a href="{{ url('admin/credits') }}" class="nav-link">
              <i class="nav-icon fas fa-tachometer-alt"></i>
              <p>
                Credits
              </p>
            </a>
          </li>
          <li class="nav-item">
            <a href="{{ url('admin/staff') }}" class="nav-link">
              <i class="nav-icon fas fa-tachometer-alt"></i>
              <p>
                Staff
              </p>
            </a>
          </li>

          <li class="nav-item">
            <a href="#" class="nav-link">
              <i class="nav-icon fas fa-tachometer-alt"></i>
              <p>
                My Account
                <i class="right fas fa-angle-left"></i>
              </p>
            </a>
            <ul class="nav nav-treeview">
              <li class="nav-item">
                <a href="{{ url('admin/myaccount/change-profile-image') }}" class="nav-link">
                  <i class="far fa-circle nav-icon"></i>
                  <p>Change Profile Picture</p>
                </a>
              </li>
              
            </ul>
          </li>
          
          
        </ul>
      </nav>