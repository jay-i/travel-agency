 <aside id="sidebar" class="sidebar">

    <ul class="sidebar-nav" id="sidebar-nav">
      @php
        $permissionUser =  App\Models\PermissionRole::getPermission('User', Auth::user()->role_id);
        $permissionRole =  App\Models\PermissionRole::getPermission('Role', Auth::user()->role_id);
        $permissionSlide =  App\Models\PermissionRole::getPermission('Slides', Auth::user()->role_id);
        $permissionAbout =  App\Models\PermissionRole::getPermission('About Us', Auth::user()->role_id);
        $permissionService =  App\Models\PermissionRole::getPermission('Services', Auth::user()->role_id);
        $permissionTestimony =  App\Models\PermissionRole::getPermission('Testimonies', Auth::user()->role_id);
        $permissionBlog =  App\Models\PermissionRole::getPermission('Blog', Auth::user()->role_id);
        $permissionTeam =  App\Models\PermissionRole::getPermission('Team', Auth::user()->role_id);
        $permissionContact =  App\Models\PermissionRole::getPermission('Contact Us', Auth::user()->role_id);
        $permissionVisaApplication =  App\Models\PermissionRole::getPermission('Visa Application', Auth::user()->role_id);
        $permissionSetting =  App\Models\PermissionRole::getPermission('Setting', Auth::user()->role_id);
      @endphp

      <li class="nav-item">
        <a class="nav-link @if (Request::segment(2) != 'dashboard') collapsed @endif " href="{{ url('panel/dashboard') }}">
          <i class="bi bi-grid"></i>
          <span>Dashboard</span>
        </a>
      </li>
      
      @if (!empty($permissionUser))
        <li class="nav-item">
          <a class="nav-link @if (Request::segment(2) != 'users') collapsed @endif" href="{{ url('panel/user') }}">
            <i class="bi bi-person"></i>
            <span>Users</span>
          </a>
        </li>
      @endif
      
      @if (!empty($permissionRole))
      <li class="nav-item">
        <a class="nav-link @if (Request::segment(2) != 'role') collapsed @endif" href="{{ url('panel/role') }}">
          <i class="bi bi-card-list"></i>
          <span>Roles</span>
        </a>
      </li>
      @endif

      @if (!empty($permissionSlide))
      <li class="nav-item">
        <a class="nav-link @if (Request::segment(2) != 'slides') collapsed @endif" href="{{ url('panel/slides') }}">
          <i class="bi bi-card-list"></i>
          <span>Slides</span>
        </a>
      </li>
      @endif

      @if (!empty($permissionAbout))
      <li class="nav-item">
        <a class="nav-link @if (Request::segment(2) != 'aboutus') collapsed @endif" href="{{ url('panel/about-us') }}">
          <i class="bi bi-card-list"></i>
          <span>About Us</span>
        </a>
      </li>
      @endif

      @if (!empty($permissionService))
      <li class="nav-item">
        <a class="nav-link @if (Request::segment(2) != 'services') collapsed @endif" href="{{ url('panel/services') }}">
          <i class="bi bi-card-list"></i>
          <span>Services</span>
        </a>
      </li>
      @endif

      @if (!empty($permissionTestimony))
      <li class="nav-item">
        <a class="nav-link @if (Request::segment(2) != 'testimonies') collapsed @endif" href="{{ url('panel/testimonies') }}">
          <i class="bi bi-card-list"></i>
          <span>Testimonies</span>
        </a>
      </li>
      @endif

      @if (!empty($permissionBlog))
      <li class="nav-item">
        <a class="nav-link @if (Request::segment(2) != 'blog') collapsed @endif" href="{{ url('panel/blogs') }}">
          <i class="bi bi-card-list"></i>
          <span>Blog</span>
        </a>
      </li>
      @endif

      @if (!empty($permissionTeam))
      <li class="nav-item">
        <a class="nav-link @if (Request::segment(2) != 'team') collapsed @endif" href="{{ url('panel/team') }}">
          <i class="bi bi-card-list"></i>
          <span>Team</span>
        </a>
      </li>
      @endif

      @if (!empty($permissionContact))
      <li class="nav-item">
        <a class="nav-link @if (Request::segment(2) != 'contact') collapsed @endif" href="{{ url('panel/contacts') }}">
          <i class="bi bi-card-list"></i>
          <span>Contact Us</span>
        </a>
      </li>
      @endif
      
      @if (!empty($permissionVisaApplication))
      <li class="nav-item">
        <a class="nav-link @if (Request::segment(2) != 'visa application') collapsed @endif" href="{{ url('panel/visa-applications') }}">
          <i class="bi bi-card-list"></i>
          <span>Visa Applications</span>
        </a>
      </li>
      @endif

      @if (!empty($permissionSetting))
      <li class="nav-item">
        <a class="nav-link @if (Request::segment(2) != 'setting') collapsed @endif" href="{{ url('panel/setting') }}">
          <i class="bi bi-card-list"></i>
          <span>Setting</span>
        </a>
      </li>
      @endif

      <li class="nav-item">
        <a class="nav-link @if (Request::segment(2) != 'logout') collapsed @endif" href="{{ url('logout') }}">
          <i class="bi bi-box-arrow-right"></i>
          <span>Logout</span>
        </a>
      </li>

    </ul>

  </aside>