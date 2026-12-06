<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Admin Panel')</title>
    <link rel="stylesheet" href="{{ asset('css/bootstrap.css') }}">
</head>

<body class="bg-light">
    <header class="bg-white border-bottom py-3">
        <div class="container-fluid d-flex flex-wrap align-items-center justify-content-between gap-2">
            <div>
                <h1 class="h4 mb-0">Teacher Portfolio — Admin Panel</h1>
                <small class="text-body-secondary">Portfolio content management</small>
            </div>
            <a href="{{ url('/') }}" class="btn btn-outline-secondary btn-sm">View public website</a>
            <form action="{{ route('logout') }}" method="POST">

                @csrf

                <button type="submit"
                    class="btn btn-outline-danger btn-sm">
                    Sign out
                </button>

            </form>
        </div>
    </header>

    <div class="container-fluid">
        <div class="row">
            <aside class="col-12 col-md-3 col-lg-2 bg-dark text-white min-vh-100 p-3">
                <div class="mb-3">
                    <h2 class="h6 text-uppercase text-white-50">Navigation</h2>
                </div>
                <div class="list-group list-group-flush mb-4">
                    <a href="{{ url('/admin') }}" class="list-group-item list-group-item-action bg-dark text-white border-secondary">Dashboard</a>
                    <a href="{{ url('/admin/home') }}" class="list-group-item list-group-item-action bg-dark text-white border-secondary">Home</a>
                    <a href="{{ url('/admin/education') }}" class="list-group-item list-group-item-action bg-dark text-white border-secondary">Education</a>
                    <a href="{{ url('/admin/experience') }}" class="list-group-item list-group-item-action bg-dark text-white border-secondary">Experience</a>
                    <a href="{{ url('/admin/publications') }}" class="list-group-item list-group-item-action bg-dark text-white border-secondary">Publications</a>
                    <a href="{{ url('/admin/teaching') }}" class="list-group-item list-group-item-action bg-dark text-white border-secondary">Teaching</a>
                    <a href="{{ url('/admin/students') }}" class="list-group-item list-group-item-action bg-dark text-white border-secondary">Students</a>
                    <a href="{{ route('admin.users.index') }}"
                        class="list-group-item list-group-item-action
          bg-dark text-white border-secondary">
                        Users
                    </a>
                    <a href="{{ url('/admin/others') }}" class="list-group-item list-group-item-action bg-dark text-white border-secondary">Others</a>
                </div>

                <div class="mb-3">
                    <h2 class="h6 text-uppercase text-white-50">Connection</h2>
                </div>
                <div class="list-group list-group-flush">
                    <a href="{{ url('/admin/messages') }}" class="list-group-item list-group-item-action bg-dark text-white border-secondary">Messages</a>
                    <a href="{{ url('/admin/evaluations') }}" class="list-group-item list-group-item-action bg-dark text-white border-secondary">Website Evaluations</a>
                </div>
            </aside>

            <main class="col-12 col-md-9 col-lg-10 p-4">
                @include('admin.partials.alerts')
                @yield('content')
            </main>
        </div>
    </div>

    <script src="{{ asset('js/bootstrap.bundle.js') }}"></script>
</body>

</html>