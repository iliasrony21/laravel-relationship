<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>@yield('title', 'Admin Dashboard')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f8f9fa;
        }

        .sidebar {
            min-height: 100vh;
            background-color: #343a40;
            color: white;
            padding-top: 20px;
        }

        .sidebar a {
            color: #adb5bd;
            text-decoration: none;
            display: block;
            padding: 10px 20px;
            transition: background 0.3s;
        }

        .sidebar a:hover {
            background-color: #495057;
            color: #fff;
        }

        .content {
            padding: 20px;
        }

        .navbar {
            background-color: #fff;
            border-bottom: 1px solid #dee2e6;
        }
    </style>
</head>

<body>

    <div class="container-fluid">
        <div class="row">
            <!-- Sidebar -->
           <nav class="col-md-2 col-lg-2 d-md-block sidebar collapse">
    <h4 class="px-3">Admin</h4>
    <ul class="nav flex-column">

        <li class="nav-item">
            <a href=""
               class="nav-link {{ request()->routeIs('dashboard') ? 'text-white bg-primary' : '' }}">
               Dashboard
            </a>
        </li>

        <li class="nav-item">
            <a href="{{ route('one-to-one.index') }}"
               class="nav-link {{ request()->routeIs('one-to-one.index') ? 'text-white bg-primary' : '' }}">
               One To One
            </a>
        </li>
        <li class="nav-item">
            <a href="{{ route('post-comment.index') }}"
               class="nav-link {{ request()->routeIs('post-comment.index') ? 'text-white bg-primary' : '' }}">
               One To Many Relationship
            </a>
        </li>
        <li class="nav-item">
            <a href="{{ route('upload.index') }}"
               class="nav-link {{ request()->routeIs('upload.index') ? 'text-white bg-primary' : '' }}">
               Cloudinary Image
            </a>
        </li>

        {{--  <li class="nav-item">
            <a href="{{ route('one-to-many.index') }}"
               class="nav-link {{ request()->routeIs('one-to-many.index') ? 'text-white bg-primary' : '' }}">
               One To Many
            </a>
        </li>

        <li class="nav-item">
            <a href="#" class="nav-link {{ request()->routeIs('polymorphic-*') ? 'text-white bg-primary' : '' }}">
                Polymorphic Relationships
            </a>
            <ul class="nav flex-column ms-3">
                <li class="nav-item">
                    <a href="{{ route('polymorphic-one-to-one.index') }}"
                       class="nav-link {{ request()->routeIs('polymorphic-one-to-one.index') ? 'text-white bg-primary' : '' }}">
                       One To One
                    </a>
                </li>
                <li class="nav-item">
                    <a href="{{ route('polymorphic-one-to-many.index') }}"
                       class="nav-link {{ request()->routeIs('polymorphic-one-to-many.index') ? 'text-white bg-primary' : '' }}">
                       One To Many
                    </a>
                </li>
                <li class="nav-item">
                    <a href="{{ route('many-to-many-polymorphic.index') }}"
                       class="nav-link {{ request()->routeIs('many-to-many-polymorphic.index') ? 'text-white bg-primary' : '' }}">
                       Many To Many
                    </a>
                </li>
            </ul>
        </li>  --}}

    </ul>
</nav>


            <!-- Main Content -->
            <main class="col-md-10 col-lg-10 ms-sm-auto px-md-4">
                <!-- Top Navbar -->
                <nav class="navbar navbar-light sticky-top flex-md-nowrap p-2">
                    <span class="navbar-brand mb-0 h5">@yield('page-title', 'Dashboard')</span>
                    <div>
                        <form action="" method="POST">
                            @csrf
                            <button class="btn btn-sm btn-outline-primary">Logout</button>
                        </form>
                    </div>
                </nav>

                <!-- Dynamic Page Content -->
                <div class="content mt-4">
                    @yield('content')
                </div>

            </main>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>
