<!doctype html>
<html lang="en">

    <head>
        
        <meta charset="utf-8" />
        <title>@yield('title')</title>
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <meta content="Premium Multipurpose Admin & Dashboard Template" name="description" />
        <meta content="Themesbrand" name="author" />
    @include('back.partials.styles')

    </head>

    <body data-sidebar="dark">
        <div id="layout-wrapper">

        
        @include('back.partials.header')

            <!-- ========== Left Sidebar Start ========== -->
            @include('back.partials.sidebar')
            <div class="main-content">

                <div class="page-content">
                    <div class="container-fluid">
                        <div class="row">
                            <div class="col-12">
                               @yield('dashboard-header')
                            </div>
                        </div>
                         
                            @yield('dashboard-content')
                    </div>
                </div>

               @include('back.partials.footer')
            </div>

        </div>
        @include('back.partials.settings')
        <div class="rightbar-overlay"></div>

        @include('back.partials.scripts')
       
    </body>

@if(session()->get('error'))
<script>
iziToast.error({
    title:"Erreur",
    position:"topRight",
    message:"{{session()->get('error')}}"
})
</script>
@endif
@if(session()->get('success'))
<script>
iziToast.succes({
    title:"Succes",
    position:"topRight",
    message:"{{session()->get('success')}}"
})
</script>
@endif
</html>