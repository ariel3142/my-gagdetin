<!DOCTYPE html>
<html>
  <head>
    @include('landing.layout.head')
  </head>
  <body data-bs-spy="scroll" data-bs-target="#navbar" data-bs-root-margin="0px 0px -40%" data-bs-smooth-scroll="true" tabindex="0">
    @include('landing.layout.svg')
    <!-- start Search Popup -->
    @include('landing.layout.search')
    <!-- end Search Popup -->

    <header>
        @include('landing.layout.header')
    </header>
    
    <main>
        @yield('content')
    </main>

    <footer>
        @include('landing.layout.footer')
    </footer>

    @include('landing.layout.scripts')
  </body>
</html>