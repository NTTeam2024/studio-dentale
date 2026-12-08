<div class="header">
    <!-- navbar -->
    <div class="navbar-custom navbar navbar-expand-lg">
        <div class="container-fluid px-0">
            <a class="navbar-brand d-block d-md-none" href="{{ url('/admin/') }}" target="_blank">
                <img src="{{asset('frontend/images/site-logo.svg')}}" width="100" alt="Image" />
            </a>
            <a id="nav-toggle" href="#!" class="ms-auto ms-md-0 me-0 me-lg-3">
                <!-- SVG Icon here -->
            </a>
            <div class="d-none d-md-none d-lg-block">
                <a href="{{ url('/') }}" class="btn btn-primary btn-sm" target="_blank" rel="noopener noreferrer">
                    <i class="uil uil-globe"></i> Web View
                </a>
            </div>

            <!-- User Profile Dropdown -->
            <ul class="navbar-nav navbar-right-wrap ms-lg-auto d-flex nav-top-wrap align-items-center ms-4 ms-lg-0">
                <li class="dropdown ms-2">
                    <a class="rounded-circle" href="#!" data-bs-toggle="dropdown" aria-expanded="false">
                        <div class="avatar avatar-md avatar-indicators avatar-online">
                            <img alt="avatar" src="{{ asset('backend/images/avatar/user-placeholder.jpg') }}" class="rounded-circle" />
                        </div>
                    </a>
                    <div class="dropdown-menu dropdown-menu-end">
                        <div class="px-4 pb-0 pt-2">
                            <div class="lh-1">
                                <h5 class="mb-1">{{ auth()->user()->name }}</h5>
                                <a href="#!" class="text-inherit fs-6">{{ auth()->user()->email }}</a>
                            </div>
                            <div class="dropdown-divider mt-3 mb-2"></div>
                        </div>
                        <ul class="list-unstyled">
                            <li><a class="dropdown-item" href="#"><i data-feather="user" class="me-2"></i> Edit Profile</a></li>
                            <li><a class="dropdown-item" href="#"><i data-feather="settings" class="me-2"></i> Settings</a></li>
                            <li>
                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf
                                    <button class="dropdown-item" type="submit"><i data-feather="power" class="me-2"></i> Sign Out</button>
                                </form>
                            </li>
                        </ul>
                    </div>
                </li>
            </ul>
        </div>
    </div>
</div>
