

<nav class="sidebar sidebar-offcanvas" id="sidebar">
    <div class="sidebar-brand-wrapper d-none d-lg-flex align-items-center justify-content-center fixed-top">
      <a class="sidebar-brand brand-logo text-white" href="{{ URL::to('/') }}/admin/dashboard" ><span>MegaMart</span></a>
      <a class="sidebar-brand brand-logo-mini text-white" href="{{ URL::to('/') }}/admin/dashboard"><span>MM</span></a>
    </div>
    <ul class="nav">

      <li class="nav-item menu-items">
        <a class="nav-link" href="{{ URL::to('/') }}/admin/dashboard">
          <span class="menu-icon">
            <i class="mdi mdi-speedometer"></i>
          </span>
          <span class="menu-title">Dashboard</span>
        </a>
      </li>
      <li class="nav-item menu-items">
        <a class="nav-link" href="{{url('/admin/orders')}}">
          <span class="menu-icon">
            <i class="mdi mdi-cart"></i>
          </span>
          <span class="menu-title">Orders</span>
        </a>
      </li>
      <li class="nav-item menu-items">
        <a class="nav-link" data-bs-toggle="collapse" href="#categoriesDropdown" aria-expanded="false" aria-controls="categoriesDropdown">
          <span class="menu-icon">
            <i class="mdi mdi-folder-open"></i>
          </span>
          <span class="menu-title">Categories</span>
          <i class="menu-arrow"></i>
        </a>
        <div class="collapse" id="categoriesDropdown">
          <ul class="nav flex-column sub-menu">
            <li class="nav-item">
                <a class="nav-link" href="{{ url('admin/category/createCategory') }}">Add Category</a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="{{ url('admin/category/index') }}">Manage Categories</a>
            </li>
          </ul>
        </div>
      </li>

      <li class="nav-item menu-items">
        <a class="nav-link" data-bs-toggle="collapse" href="#subCategoriesDropdown" aria-expanded="false" aria-controls="subCategoriesDropdown">
          <span class="menu-icon">
            <i class="mdi mdi-folder-multiple-outline"></i>
          </span>
          <span class="menu-title">SubCategories</span>
          <i class="menu-arrow"></i>
        </a>
        <div class="collapse" id="subCategoriesDropdown">
          <ul class="nav flex-column sub-menu">
            <li class="nav-item">
                <a class="nav-link" href="{{ url('admin/subCategory/createSubcategory') }}">Add SubCategory</a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="{{ url('admin/subCategory/Index') }}">Manage SubCategories</a>
            </li>
        </ul>
        </div>
      </li>
      <li class="nav-item menu-items">
        <a class="nav-link" data-bs-toggle="collapse" href="#productsDropdown" aria-expanded="false" aria-controls="productsDropdown">
          <span class="menu-icon">
            <i class="mdi mdi-cube"></i>
          </span>
          <span class="menu-title">Products</span>
          <i class="menu-arrow"></i>
        </a>
        <div class="collapse" id="productsDropdown">
          <ul class="nav flex-column sub-menu">
            <li class="nav-item">
                <a class="nav-link" href="{{ url('admin/products/createProduct') }}">Add Product</a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="{{ url('admin/products/show') }}">Manage Products</a>
            </li>
        </ul>
        </div>
      </li>
      <li class="nav-item menu-items">
        <a class="nav-link" data-bs-toggle="collapse" href="#recommendationsDropdown" aria-expanded="false" aria-controls="recommendationsDropdown">
            <span class="menu-icon">
                <i class="mdi mdi-heart"></i>
            </span>
            <span class="menu-title">Recommendations</span>
            <i class="menu-arrow"></i>
        </a>
        <div class="collapse" id="recommendationsDropdown">
            <ul class="nav flex-column sub-menu">
                <li class="nav-item">
                    <a class="nav-link" href="{{ url('admin/recommendationCreate') }}">Add Recommendation</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="{{ url('admin/recommendations') }}">Manage Recommendations</a>
                </li>
            </ul>
        </div>
    </li>
    <li class="nav-item menu-items">
        <a class="nav-link" data-bs-toggle="collapse" href="#blogDropdown" aria-expanded="false" aria-controls="blogDropdown">
            <span class="menu-icon">
                <i class="mdi mdi-newspaper"></i>
            </span>
            <span class="menu-title">Blogs</span>
            <i class="menu-arrow"></i>
        </a>
        <div class="collapse" id="blogDropdown">
            <ul class="nav flex-column sub-menu">
                {{-- <li class="nav-item">
                    <a class="nav-link" href="{{ url('admin/blogcategory/createblogcategory') }}">Add Category</a>
                </li> --}}
                <li class="nav-item">
                    <a class="nav-link" href="{{ url('admin/blogcategories') }}">Manage Categories</a>
                </li>
                {{-- <li class="nav-item">
                    <a class="nav-link" href="{{ url('admin/blogpost/create') }}">Add Post</a>
                </li> --}}
                <li class="nav-item">
                    <a class="nav-link" href="{{ url('admin/blog/posts') }}">Manage Posts</a>
                </li>
            </ul>
        </div>
    </li>


    <li class="nav-item menu-items">
        <a class="nav-link" data-bs-toggle="collapse" href="#couponsDropdown" aria-expanded="false" aria-controls="couponsDropdown">
            <span class="menu-icon">
                <i class="mdi mdi-tag"></i>
            </span>
            <span class="menu-title">Coupons</span>
            <i class="menu-arrow"></i>
        </a>
        <div class="collapse" id="couponsDropdown">
            <ul class="nav flex-column sub-menu">
                <li class="nav-item">
                    <a class="nav-link" href="{{ url('admin/couponCreate') }}">Add Coupon</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="{{ url('admin/coupons') }}">Manage Coupons</a>
                </li>
            </ul>
        </div>
    </li>



      <li class="nav-item menu-items">
        <a class="nav-link" href="{{ url('admin/brands') }}">
          <span class="menu-icon">
            <i class="mdi mdi-folder"></i>
          </span>
          <span class="menu-title">Brands</span>
          <i class="menu-arrow"></i>
        </a>
      </li>
      <li class="nav-item menu-items">
        <a class="nav-link" href="{{ url('admin/colors') }} ">
          <span class="menu-icon">
            <i class="mdi mdi-palette"></i>
          </span>
          <span class="menu-title">Colors</span>
          <i class="menu-arrow"></i>
        </a>
      </li>
      <li class="nav-item menu-items">
        <a class="nav-link" data-bs-toggle="collapse" href="#usersDropdown" aria-expanded="false" aria-controls="usersDropdown">
          <span class="menu-icon">
            <i class="mdi mdi-account-group"></i>
          </span>
          <span class="menu-title">Users</span>
          <i class="menu-arrow"></i>
        </a>
        <div class="collapse" id="usersDropdown">
          <ul class="nav flex-column sub-menu">
            <li class="nav-item">
                <a class="nav-link" href="{{ url('admin/users/createUser') }}">Add User</a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="{{ url('admin/users/Show') }}">User List</a>
            </li>
         </ul>
        </div>
      </li>
      <li class="nav-item menu-items">
        <a class="nav-link" href="{{ url('admin/contacts') }}">
            <span class="menu-icon">
                <i class="mdi mdi-email-outline"></i>
            </span>
            <span class="menu-title">Contact Inquiries</span>
        </a>
       </li>
        <li class="nav-item menu-items">
            <a class="nav-link" href="{{ url('admin/reviews') }}">
                <span class="menu-icon">
                    <i class="mdi mdi-comment-multiple-outline"></i>
                </span>
                <span class="menu-title">Reviews</span>
            </a>
        </li>
      <li class="nav-item menu-items">
        <a class="nav-link" href="{{url('admin/sliders')}}">
          <span class="menu-icon">
            <i class="mdi mdi-presentation-play"></i>
          </span>
          <span class="menu-title">Home Slider</span>
        </a>
      </li>
      <li class="nav-item menu-items">
        <a class="nav-link" data-bs-toggle="collapse" href="#settingsDropdown" aria-expanded="false" aria-controls="settingsDropdown">
          <span class="menu-icon">
            <i class="mdi mdi-cogs"></i>
          </span>
          <span class="menu-title">Settings</span>
          <i class="menu-arrow"></i>
        </a>
        <div class="collapse" id="settingsDropdown">
          <ul class="nav flex-column sub-menu">
            <li class="nav-item">
                <a class="nav-link" href="{{ url('admin/site-settings') }}">Site Settings</a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="{{ url('admin/about') }}">About Page</a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="{{ url('admin/location') }}">Location Page</a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="{{ url('admin/theme-settings') }}">Theme Settings</a>
            </li>
          </ul>
        </div>
      </li>

    </ul>
  </nav>
