<!doctype html>
<html lang="fr">

    <head>
        
        <meta charset="utf-8" />
        <title>@yield('title')</title>
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <meta content="Programme en epidemiologie de terrain en Haiti" name="description" />
        <meta content="" name="author" />
        <!-- App favicon -->
        <link rel="shortcut icon" href="{{asset('back_auth/assets/images/favicon.ico')}}">

        <!-- owl.carousel css -->
        <link rel="stylesheet" href="{{asset('back_auth/assets/libs/owl.carousel/assets/owl.carousel.min.css')}}">

        <link rel="stylesheet" href="{{asset('back_auth/assets/libs/owl.carousel/assets/owl.theme.default.min.css')}}">

        <!-- Bootstrap Css -->
        <link href="{{asset('back_auth/assets/css/bootstrap.min.css')}}" id="" rel="stylesheet" type="text/css" />
        <!-- Icons Css -->
        <link href="{{asset('back_auth/assets/css/icons.min.css')}}" rel="stylesheet" type="text/css" />
        <!-- App Css-->
        <link href="{{asset('back_auth/assets/css/app.min.css')}}" id="" rel="stylesheet" type="text/css" />
        <!-- App js -->
        <script src="{{asset('back_auth/assets/js/plugin.js')}}"></script>

    </head>

    <body class="auth-body-bg">
        
    <div class="account-pages my-5 pt-sm-5">
            <div class="container">
                <div class="row justify-content-center">
                    <div class="col-md-8 col-lg-6 col-xl-5">
                        <div class="card overflow-hidden">
                            <div class="bg-primary-subtle">
                                <div class="row">
                                    <div class="col-7">
                                        <div class="text-primary p-2">
                                            <h5 class="text-primary"> Bienvenue au Pure Bien-etre Clinique!</h5>
                                            <p>Connectez-vous pour prendre un rendez-vous et <code>PRÉ-CONSULTATION PÉDIATRIQUE</code> en ligne</p>
                                        </div>
                                    </div>
                                    
                                </div>
                            </div>
                            <div class="card-body pt-0"> 
                                <div class="auth-logo">
                                    <a href="index.html" class="auth-logo-light">
                                        <div class="avatar-md profile-user-wid mb-4">
                                           
                                        </div>
                                    </a>

                                   
                                </div>
                 
                                
                                <div class="p-2">
                                     <!--Formulaire-->
                                     @yield('auth_form')
                                    <!-- Fin Formulaire-->
            
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- JAVASCRIPT -->
        <script src="{{asset('back_auth/assets/libs/jquery/jquery.min.js')}}"></script>
        <script src="{{asset('back_auth/assets/libs/bootstrap/js/bootstrap.bundle.min.js')}}"></script>
        <script src="{{asset('back_auth/assets/libs/metismenu/metisMenu.min.js')}}"></script>
        <script src="{{asset('back_auth/assets/libs/simplebar/simplebar.min.js')}}"></script>
        <script src="{{asset('back_auth/assets/libs/node-waves/waves.min.js')}}"></script>

        <!-- owl.carousel js -->
        <script src="{{asset('back_auth/assets/libs/owl.carousel/owl.carousel.min.js')}}"></script>

        <!-- auth-2-carousel init -->
        <script src="{{asset('back_auth/assets/js/pages/auth-2-carousel.init.js')}}"></script>
        
        <!-- App js -->
        <script src="{{asset('back_auth/assets/js/app.js')}}"></script>

    </body>
</html>
