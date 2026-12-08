<div class="app-menu">
    <div class="navbar-vertical navbar nav-dashboard">
        <div class="h-100 bg-dark-menu" data-simplebar>
            <a class="navbar-brand" href="{{ url('/admin/') }}">
                <img src="{{asset('frontend/images/site-logo.svg')}}" alt="logo" />
            </a>
            <ul class="navbar-nav mt-3 flex-column" id="sideNavbar">
                <li class="nav-item">
                    <a class="nav-link has-arrow" href="{{ url('/admin/') }}">
                        <i data-feather="home" class="nav-icon me-2 icon-xxs"></i> Dashboard
                    </a>
                </li>

                <!-- Page Management -->
                <li class="nav-item">
                    <a class="nav-link collapsed" data-bs-toggle="collapse" href="#pagemanagement" aria-expanded="false">
                        <i data-feather="file" class="nav-icon me-2 icon-xxs"></i> Page Management
                    </a>
                    <div id="pagemanagement" class="collapse">
                        <ul class="nav flex-column">
                            <li class="nav-item"><a class="nav-link" href="{{ url('admin/pages') }}">All Pages</a></li>
                            <li class="nav-item"><a class="nav-link" href="{{ url('admin/add-page') }}">Create Page</a></li>
                            <li class="nav-item"><a class="nav-link" href="{{ url('admin/template') }}">Template</a></li>
                        </ul>
                    </div>
                </li>
                <li class="nav-item">
                    <a class="nav-link has-arrow  collapsed " href="#!" data-bs-toggle="collapse" data-bs-target="#blogmangement" aria-expanded="false" aria-controls="blogmangement"> <i data-feather="file-text" class="nav-icon me-2 icon-xxs"></i> Blog Management</a>
                    <div id="blogmangement" class="collapse">
                        <ul class="nav flex-column">
                            <li class="nav-item"><a class="nav-link has-arrow " href="{{ url('admin/blogs') }}">All Blogs</a></li>
                            <li class="nav-item"><a class="nav-link has-arrow " href="{{ url('admin/add-blog') }}">Add Blog</a></li>
                            <li class="nav-item"><a class="nav-link has-arrow " href="{{ url('admin/categories') }}">Categories</a></li>
                        </ul>
                    </div>
                </li>
                <li class="nav-item">
                    <a class="nav-link has-arrow  collapsed " href="#!" data-bs-toggle="collapse" data-bs-target="#faqmanagement" aria-expanded="false" aria-controls="faqmanagement"> <i data-feather="help-circle" class="nav-icon me-2 icon-xxs"></i> FAQ Management</a>
                    <div id="faqmanagement" class="collapse">
                        <ul class="nav flex-column">
                            <li class="nav-item"><a class="nav-link has-arrow " href="{{ url('admin/faqs') }}">All FAQs</a></li>
                            <li class="nav-item"><a class="nav-link has-arrow " href="{{ url('admin/add-faq') }}">Add FAQ</a></li>
                        </ul>
                    </div>
                </li>
                <li class="nav-item">
                    <a class="nav-link has-arrow  collapsed " href="#!" data-bs-toggle="collapse" data-bs-target="#smiletransformationsmanagement" aria-expanded="false" aria-controls="smiletransformationsmanagement"> <i data-feather="image" class="nav-icon me-2 icon-xxs"></i> Smile Transformations</a>
                    <div id="smiletransformationsmanagement" class="collapse">
                        <ul class="nav flex-column">
                            <li class="nav-item"><a class="nav-link has-arrow " href="{{ url('admin/smile-transformations') }}">All Smile Transformations</a></li>
                            <li class="nav-item"><a class="nav-link has-arrow " href="{{ url('admin/add-smile-transformation') }}">Add Smile Transformation</a></li>
                        </ul>
                    </div>
                </li>
                <li class="nav-item">
                    <a class="nav-link has-arrow  collapsed " href="#!" data-bs-toggle="collapse" data-bs-target="#testimonialsmanagement" aria-expanded="false" aria-controls="testimonialsmanagement"> <i data-feather="message-square" class="nav-icon me-2 icon-xxs"></i> Testimonials</a>
                    <div id="testimonialsmanagement" class="collapse">
                        <ul class="nav flex-column">
                            <li class="nav-item"><a class="nav-link has-arrow " href="{{ url('admin/testimonials') }}">All Testimonials</a></li>
                            <li class="nav-item"><a class="nav-link has-arrow " href="{{ url('admin/testimonials?type=text') }}">Text Reviews</a></li>
                            <li class="nav-item"><a class="nav-link has-arrow " href="{{ url('admin/testimonials?type=video') }}">Video Stories</a></li>
                            <li class="nav-item"><a class="nav-link has-arrow " href="{{ url('admin/add-testimonial') }}">Add Testimonial</a></li>
                        </ul>
                    </div>
                <li class="nav-item">
                    <a class="nav-link has-arrow  collapsed " href="#!" data-bs-toggle="collapse" data-bs-target="#practicegallerymanagement" aria-expanded="false" aria-controls="practicegallerymanagement"> <i data-feather="camera" class="nav-icon me-2 icon-xxs"></i> Practice Gallery</a>
                    <div id="practicegallerymanagement" class="collapse">
                        <ul class="nav flex-column">
                            <li class="nav-item"><a class="nav-link has-arrow " href="{{ url('admin/practice-galleries') }}">All Practice Photos</a></li>
                            <li class="nav-item"><a class="nav-link has-arrow " href="{{ url('admin/add-practice-gallery') }}">Add Practice Photo</a></li>
                        </ul>
                    </div>
                </li>
                <li class="nav-item">
                    <a class="nav-link has-arrow  collapsed " href="#!" data-bs-toggle="collapse" data-bs-target="#leadsmanagement" aria-expanded="false" aria-controls="leadsmanagement"> <i data-feather="inbox" class="nav-icon me-2 icon-xxs"></i> Leads</a>
                    <div id="leadsmanagement" class="collapse">
                        <ul class="nav flex-column">
                            <li class="nav-item"><a class="nav-link has-arrow " href="{{ url('admin/leads') }}">All Leads</a></li>
                            <li class="nav-item"><a class="nav-link has-arrow " href="{{ url('admin/trash-leads') }}">Trash</a></li>
                        </ul>
                    </div>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="{{ url('admin/redirects') }}">
                        <i data-feather="corner-up-right" class="nav-icon me-2 icon-xxs"></i> URL Redirects
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link has-arrow  collapsed " href="#!" data-bs-toggle="collapse" data-bs-target="#usermangement" aria-expanded="false" aria-controls="usermangement"> <i data-feather="user" class="nav-icon me-2 icon-xxs"></i> User Management</a>
                    <div id="usermangement" class="collapse " data-bs-parent="#sideNavbar">
                        <ul class="nav flex-column">
                            <li class="nav-item"> <a class="nav-link has-arrow " href="{{ url('admin/users/')}}">User List</a> </li>
                            <li class="nav-item"> <a class="nav-link has-arrow " href="{{ url('admin/add-user/')}}">Add User</a> </li>
                        </ul>
                    </div>
                </li>
            </ul>
        </div>
    </div>
</div>
