<!DOCTYPE html>
<html lang="fr">

<head>
  <meta charset="utf-8">
  <meta content="width=device-width, initial-scale=1.0" name="viewport">
  <title>@yield('title')</title>
  <meta name="description" content="">
  <meta name="keywords" content="">
  @include('front.partials.styles')

</head>

<body class="index-page">
@include('front.partials.sidebar_menu')
  
  <main class="main">

    <!-- Hero Section -->
  @yield('dashboard-hero')
    <!-- /Hero Section -->

    <!-- About Section -->
    @yield('dashboard-about')
    <!-- /About Section -->

    <!-- Stats Section -->
    @yield('dashboard-stat')
    <!-- /Stats Section -->

    <!-- Services Section -->
    @yield('dashboard-services')
    <!-- /Services Section -->

    <!-- Appointment Section -->
    @yield('dashboard-appointment')
    <!-- /Appointment Section -->

    <!-- Departments Section -->
    @yield('dashboard-departement')
    <!-- /Departments Section -->

    <!-- Doctors Section -->
    @yield('dashboard-doctors')
  <!--/Doctors Section -->

    <!-- Faq Section -->
    @yield('dashboard-faq')
    <!-- /Faq Section -->

    <!-- Testimonials Section 
    @yield('dashboard-testimonials')
    /Testimonials Section -->

    <!-- Gallery Section 
    @yield('dashboard-gallery')
    /Gallery Section -->

    <!-- Contact Section -->
     @yield('dashboard-contact')
    <!-- /Contact Section -->

  </main>

@include('front.partials.sidebar_footer')

@include('front.partials.scripts')

</body>

</html>