@extends('layouts.frontend')

@section('content')
    <!-- Page Title -->
    <div class="page-title">
        <div class="heading">
            <div class="container">
                <div class="row d-flex justify-content-center text-center">
                    <div class="col-lg-8">
                        <h1 class="heading-title">Dashboard</h1>
                    </div>
                </div>
            </div>
        </div>
        <nav class="breadcrumbs">
            <div class="container">
                <ol>
                    <li><a href="index.html">Backends</a></li>
                    <li class="current">Dashboard</li>
                </ol>
            </div>
        </nav>
    </div><!-- End Page Title -->

    <!-- Doctors Section -->
    <section id="doctors" class="doctors section">

        <div class="container" data-aos="fade-up" data-aos-delay="100">

            <div class="row gy-4">
                <div class="col-md-3" data-aos="fade-up" data-aos-delay="100">
                    @include('includes.backends_sidebar')
                </div>

                <div class="col-md-9" data-aos="fade-up" data-aos-delay="100">
                    <div class="container-fluid">

                        <!-- Page Heading -->
                        <div class="d-sm-flex align-items-center justify-content-between mb-4">
                            <h1 class="h3 mb-0 text-gray-800">Welcome to Dashboard</h1>
                        </div>

                        <!-- Content Row -->
                        <div class="row">

                            <!--doctor card -->
                            <div class="col-xl-3 col-md-6 mb-4">
                                <div class="card shadow h-100 py-2">
                                    <div class="card-body">
                                        <div class="row no-gutters align-items-center">
                                            <div class="col mr-2">
                                                <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">
                                                    Doctors</div>
                                                <div class="h2 mb-0 font-weight-bold text-gray-800">{{ $doctorCount }}
                                                </div>
                                            </div>
                                            <div class="col-auto">
                                                <i class="fa-solid fa-user-doctor fa-2x text-primary"></i>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <!-- User Card -->
                            <div class="col-xl-3 col-md-6 mb-4">
                                <div class="card shadow h-100 py-2">
                                    <div class="card-body">
                                        <div class="row no-gutters align-items-center">
                                            <div class="col mr-2">
                                                <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">
                                                    Users</div>
                                                <div class="h2 mb-0 font-weight-bold text-gray-800">{{ $userCount }}
                                                </div>
                                            </div>
                                            <div class="col-auto">
                                                <i class="fa-solid fa-user fa-2x text-primary"></i>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="row">

                            <!-- Bar Chart -->
                            <div class="col-xl-8 col-lg-7">
                                <div class="card shadow mb-4 h-100">
                                    <div class="card-header py-3">
                                        <h6 class="m-0 font-weight-bold text-primary">Bar Chart</h6>
                                    </div>
                                    <div class="card-body">
                                        <div class="chart-container">
                                            <canvas id="myBarChart"></canvas>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Doughnut Chart -->
                            <div class="col-xl-4 col-lg-5">
                                <div class="card shadow mb-4 h-100">
                                    <div class="card-header py-3">
                                        <h6 class="m-0 font-weight-bold text-primary">Donut Chart</h6>
                                    </div>
                                    <div class="card-body">
                                        <div class="chart-container">
                                            <canvas id="myPieChart"></canvas>
                                        </div>
                                    </div>
                                </div>
                            </div>

                        </div>
                    </div>
                </div>

            </div>

    </section><!-- /Doctors Section -->

    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <script>
        const pieCtx = document.getElementById('myPieChart');
        const barCtx = document.getElementById('myBarChart').getContext('2d');

        const doctorCount = {{ $doctorCount }};
        const userCount = {{ $userCount }};


        new Chart(barCtx, {
            type: 'bar',
            data: {
                labels: ['Doctors', 'Users'],
                datasets: [{
                    label: 'Total Count',
                    data: [doctorCount, userCount],
                    backgroundColor: [
                        '#4e73df',
                        '#1cc88a'
                    ],
                    borderRadius: 6,
                    barThickness: 40
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        display: false
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: {
                            precision: 0
                        }
                    }
                }
            }
        });

        new Chart(pieCtx, {
            type: 'doughnut',
            data: {
                labels: ['Doctors', 'Users', ],
                datasets: [{
                    data: [doctorCount, userCount],
                    backgroundColor: [
                        '#4e73df',
                        '#1cc88a',
                    ],
                    borderWidth: 0
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        position: 'bottom'
                    }
                }
            }
        });
    </script>
@endsection
