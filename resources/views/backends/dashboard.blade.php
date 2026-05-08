@extends('layouts.frontend')

{{-- @section('title', 'Admin Site / Dashboard') --}}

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

                        <div class="col-xl-3 col-md-6 mb-4">
                            <div class="card border-left-primary shadow h-100 py-2">
                                <div class="card-body">
                                    <div class="row no-gutters align-items-center">
                                        <div class="col mr-2">
                                            <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">
                                                Doctors</div>
                                            <div class="h2 mb-0 font-weight-bold text-gray-800">{{$doctorCount}}</div>
                                        </div>
                                        <div class="col-auto">
                                            <i class="fas fa-user-md fa-2x text-gray-300"></i>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                {{-- <h2>Welcome to Dashboard</h2>

                <div class="card text-bg-light mb-3 text-center" style="max-width: 15rem;">
                    <div class="card-header">Doctor Lists</div>
                    <div class="card-body">
                        <h2 class="card-title"><strong>{{$doctorCount}}</strong></h2>
                    </div>
                </div> --}}
            </div>
        </div>

      </div>

    </section><!-- /Doctors Section -->
@endsection
