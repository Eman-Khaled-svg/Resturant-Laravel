<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <link rel="stylesheet" href="{{ asset('css/bootstrap.min.css') }}">
    <title>Admin</title>
</head>
<body>
    <div class="container">
        <div class="row">
            <div class="col-md-3 sidebar bg-light   mt-3">
                <h3>Resturant Admin</h3>
                <ul class="nav flex-column py-4">
                    <li class="nav-item"><a href="{{route('dashboard')}}" class="nav-link">Dashboard</a></li>
                    <li class="nav-item"><a href="{{ route('admin.category.index') }}" class="nav-link">Category</a></li>
                    <li class="nav-item"><a href="{{ route('admin.meals.index') }}" class="nav-link">Meals</a></li>
                    <li class="nav-item">
                        <form action="{{ route('logout') }}" method="POST">
                            @csrf
                        <button class="btn btn-danger">Logout</button>
                    </form></li>
                </ul>
            </div>
            <div class="col-md-9">
                @yield('content')
            </div>
        </div>
    </div>
</body>
</html>