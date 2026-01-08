<!DOCTYPE html>
<html lang="en">

<head>
    @include('admin.layout.head')
</head>

<body>
    @if (session('success'))
        <div aria-live="polite" aria-atomic="true" class="position-relative">
            <div class="toast-container position-fixed top-0 end-0 p-3">

                <div class="toast show" id="successToast">
                    <div class="toast-header">
                        <i class="far fa-bell text-muted me-2"></i>
                        <strong class="me-auto">Notifikasi</strong>
                        <small class="text-muted">Baru saja</small>
                        <button type="button" class="btn-close" data-bs-dismiss="toast"></button>
                    </div>

                    <div class="toast-body">
                        {{ session('success') }}
                    </div>
                </div>

            </div>
        </div>
    @endif
    <!-- BEGIN #app -->
    <div id="app" class="app">
        <!-- BEGIN #header -->
        @include('admin.layout.header')
        <!-- END #header -->

        <!-- BEGIN #sidebar -->
        @include('admin.layout.sidebar')
        <!-- END #sidebar -->

        <!-- BEGIN #content -->
        @yield('content')
        <!-- END #content -->

        <!-- BEGIN btn-scroll-top -->
        <a href="#" data-click="scroll-top" class="btn-scroll-top fade"><i class="fa fa-arrow-up"></i></a>
        <!-- END btn-scroll-top -->
        <!-- BEGIN theme-panel -->
        @include('admin.layout.theme')
        <!-- END theme-panel -->
    </div>
    <!-- END #app -->

    <!-- ================== BEGIN page & core-js ================== -->
    @include('admin.layout.scripts')
    <!-- ================== END page& core -js ================== -->

</body>

</html>
