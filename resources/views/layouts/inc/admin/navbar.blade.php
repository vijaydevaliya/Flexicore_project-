<nav class="navbar p-0 fixed-top d-flex flex-row">
    <div class="navbar-brand-wrapper d-flex d-lg-none align-items-center justify-content-center">
      <a class="navbar-brand brand-logo-mini" href="index.html"><img src="../../../assets/images/logo-mini.svg" alt="logo" /></a>
    </div>
    <div class="navbar-menu-wrapper flex-grow d-flex align-items-stretch">
      <button class="navbar-toggler navbar-toggler align-self-center" type="button" data-toggle="minimize">
        <span class="mdi mdi-menu"></span>
      </button>
      {{-- <ul class="navbar-nav w-100">
        <li class="nav-item w-100">
          <form class="nav-link mt-2 mt-md-0 d-none d-lg-flex search">
            <input type="text" class="form-control" placeholder="Search products">
          </form>
        </li>
      </ul> --}}
      <ul class="navbar-nav navbar-nav-right">
        <div id="google_translate_element"></div>
        <li class="nav-item dropdown">
            <a class="nav-link" id="profileDropdown" href="#" data-bs-toggle="dropdown">
                <div class="navbar-profile d-flex align-items-center">
                    <p class="mb-0 d-none d-sm-block navbar-profile-name">{{ Auth::user()->name }}</p>
                    <i class="mdi mdi-menu-down d-none d-sm-block ms-2"></i>
                </div>
            </a>
            <div class="dropdown-menu dropdown-menu-end navbar-dropdown preview-list" aria-labelledby="profileDropdown">
                <!-- Profile Header -->

                {{-- <div class="dropdown-divider"></div> --}}

                <!-- Edit Profile -->
                <a class="dropdown-item preview-item" href="{{url('admin/profile')}}">
                    <div class="d-flex align-items-center">
                        <div class="preview-icon bg-dark rounded-circle d-flex align-items-center justify-content-center">
                            <i class="mdi mdi-account text-success"></i>
                        </div>
                        <p class="preview-subject mb-0 ms-3">Profile</p>
                    </div>
                </a>
                <div class="dropdown-divider"></div>

                <!-- Logout -->
                <a class="dropdown-item preview-item" href="{{ url('logout') }}"
              >
                    <div class="d-flex align-items-center">
                        <div class="preview-icon bg-dark rounded-circle d-flex align-items-center justify-content-center">
                            <i class="mdi mdi-logout text-danger"></i>
                        </div>
                        <p class="preview-subject mb-0 ms-3">Log out</p>
                    </div>
                </a>

            </div>
        </li>

      </ul>
      <button class="navbar-toggler navbar-toggler-right d-lg-none align-self-center" type="button" data-toggle="offcanvas">
        <span class="mdi mdi-format-line-spacing"></span>
      </button>
    </div>
  </nav>

  <script>
    $(document).ready(function(){
      $('#google_translate_element').bind('DOMNodeInserted', function(event) {
        $('.goog-te-menu-value span:first').html('LANGUAGE');
        $('.goog-te-menu-frame.skiptranslate').load(function(){
          setTimeout(function(){
            $('.goog-te-menu-frame.skiptranslate').contents().find('.goog-te-menu2-item-selected .text').html('LANGUAGE');
          }, 100);
        });
      });
    });
  </script>
