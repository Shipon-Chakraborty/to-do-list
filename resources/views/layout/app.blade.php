
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>To Do App</title>

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <link href="https://fonts.googleapis.com/css2?family=Geist+Mono:wght@100..900&family=Geist:wght@100..900&display=swap" rel="stylesheet">

    <!-- Bootstrap 6 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@6.0.0-alpha.2/dist/css/bootstrap.min.css"
          rel="stylesheet"
          integrity="sha384-MKn5NWVBEuQXJE7TSKSgPUmMiSCmVTfCsR+VSSeQpHnoyJQZZFn/kBn+Ht5jZDPQ"
          crossorigin="anonymous">

    <!-- Custom CSS -->
<!-- Custom CSS -->
    <style>
        body {
            font-family: 'Geist', sans-serif;
        }

        h1 {
            font-weight: 700;
        }

        /* Navbar styling */
        .navbar {
            background-color: #f8f9fa !important;
        }

        .navbar .navbar-brand,
        .navbar .nav-link {
            color: #212529 !important;
        }

    </style>

</head>

<body>

    <!-- Navigation Bar -->
    <nav class="navbar md:navbar-expand bg-light navbar-light">

        <div class="container-fluid">

            <a class="navbar-brand" href="/">
                To Do App
            </a>

            <button class="btn-icon navbar-toggler"
                    type="button"
                    data-bs-toggle="drawer"
                    data-bs-target="#navbarDrawer"
                    aria-controls="navbarDrawer"
                    aria-label="Toggle navigation">

                <span class="navbar-toggler-icon" aria-hidden="true"></span>

            </button>

            <dialog class="drawer drawer-end"
                    id="navbarDrawer"
                    aria-labelledby="navbarDrawerLabel">

                <div class="drawer-header">

                    <h5 class="drawer-title" id="navbarDrawerLabel">
                        Menu
                    </h5>

                    <button type="button"
                            class="btn-close"
                            data-bs-dismiss="drawer"
                            aria-label="Close">
                    </button>

                </div>

                <div class="drawer-body mb-2 md:mb-0">

                    <ul class="nav navbar-nav me-auto">

                        <li class="nav-item">
                            <a class="nav-link active"
                               aria-current="page"
                               href="/">
                                Home
                            </a>
                        </li>

                        <li class="nav-item">
                            <a class="nav-link"
                               href="/tasks/create">
                                Create Task
                            </a>
                        </li>

                    </ul>

                    <form class="hstack gap-2" role="search">

                        <input class="form-control"
                               type="search"
                               placeholder="Search"
                               aria-label="Search">

                        <button class="btn-solid btn-icon theme-secondary"
                                type="submit">
                            Search
                        </button>

                    </form>

                </div>

            </dialog>

        </div>

    </nav>

    <!-- Main Content -->
    <div class="container mt-4">

        @yield('content')

    </div>

    <!-- Bootstrap 6 JavaScript -->
    <script type="module"
            src="https://cdn.jsdelivr.net/npm/bootstrap@6.0.0-alpha.2/dist/js/bootstrap.bundle.min.js"
            integrity="sha384-+PW0IDVGGwmpaBQvcXY+W0BcpHpITFB3dSfSoGvDdHtLbrLpSbpGcvtQRM/BJpz+"
            crossorigin="anonymous">
    </script>

</body>

</html>
