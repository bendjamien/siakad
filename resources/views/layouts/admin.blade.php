<!DOCTYPE html>
<html
  lang="en"
  class="light-style layout-menu-fixed"
  dir="ltr"
  data-theme="theme-default"
  data-assets-path="{{ asset('sneat/assets/') }}" 
  data-template="vertical-menu-template-free"
>
  <head>
    <meta charset="utf-8" />
    <meta
      name="viewport"
      content="width=device-width, initial-scale=1.0, user-scalable=no, minimum-scale=1.0, maximum-scale=1.0"
    />
    <meta name="csrf-token" content="{{ csrf_token() }}">
    
    <title>Dashboard Admin Sekolah</title>

    <link rel="icon" type="image/x-icon" href="{{ asset('sneat/assets/img/favicon/favicon.ico') }}" />

    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link href="https://fonts.googleapis.com/css2?family=Public+Sans:ital,wght@0,300;0,400;0,500;0,600;0,700;1,300;1,400;1,500;1,600;1,700&display=swap" rel="stylesheet" />

    {{-- Sneat Vendor CSS --}}
    <link rel="stylesheet" href="{{ asset('sneat/assets/vendor/fonts/boxicons.css') }}">
    <link rel="stylesheet" href="{{ asset('sneat/assets/vendor/css/core.css') }}" class="template-customizer-core-css" />
    <link rel="stylesheet" href="{{ asset('sneat/assets/vendor/css/theme-default.css') }}" class="template-customizer-theme-css" />
    <link rel="stylesheet" href="{{ asset('sneat/assets/css/demo.css') }}">
    <link rel="stylesheet" href="{{ asset('sneat/assets/vendor/libs/perfect-scrollbar/perfect-scrollbar.css') }}">
    <link rel="stylesheet" href="{{ asset('sneat/assets/vendor/libs/apex-charts/apex-charts.css') }}">

    {{-- Helpers (Wajib ditaruh di head) --}}
    <script src="{{ asset('sneat/assets/vendor/js/helpers.js') }}"></script>
    <script src="{{ asset('sneat/assets/js/config.js') }}"></script>

    {{-- Tailwind + Vite --}}
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('styles')
  </head>
  <body>

    @include('layouts.partials.toast')

    <div class="layout-wrapper layout-content-navbar">
        <div class="layout-container">
            
            {{-- 1. SIDEBAR --}}
            @include('layouts.partials.sidebar')
            
            <div class="layout-page">
                
                {{-- 2. TOPBAR / NAVBAR --}}
                @include('layouts.partials.topbar')
                
                <div class="content-wrapper">
                    <div class="container-xxl flex-grow-1 container-p-y">
                        
                        {{-- LOGIKA HYBRID: Cek apakah pakai $slot atau @yield --}}
                        @if(isset($slot))
                            {{ $slot }}
                        @else
                            @yield('content')
                        @endif

                    </div>
                    
                    @include('layouts.partials.footer')
                    
                    <div class="content-backdrop fade"></div>
                </div>
            </div>
        </div>
        
        <div class="layout-overlay layout-menu-toggle"></div>
    </div>

    {{-- Core JS Sneat (WAJIB ADA AGAR SIDEBAR JALAN) --}}
    <script src="{{ asset('sneat/assets/vendor/libs/jquery/jquery.js') }}"></script>
    <script src="{{ asset('sneat/assets/vendor/libs/popper/popper.js') }}"></script>
    <script src="{{ asset('sneat/assets/vendor/js/bootstrap.js') }}"></script>
    <script src="{{ asset('sneat/assets/vendor/libs/perfect-scrollbar/perfect-scrollbar.js') }}"></script>
    <script src="{{ asset('sneat/assets/vendor/js/menu.js') }}"></script>
    
    {{-- Main JS --}}
    <script src="{{ asset('sneat/assets/js/main.js') }}"></script>

    <script async defer src="https://buttons.github.io/buttons.js"></script>
    
    {{-- Script Toast --}}
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            @if(session('success'))
                const successToast = document.getElementById('successToast');
                if(successToast){
                    const successToastBody = document.getElementById('successToastBody');
                    successToastBody.innerHTML = "{{ session('success') }}";
                    const toast = new bootstrap.Toast(successToast);
                    toast.show();
                }
            @endif

            @if(session('error'))
                const errorToast = document.getElementById('errorToast');
                if(errorToast){
                    const errorToastBody = document.getElementById('errorToastBody');
                    errorToastBody.innerHTML = "{{ session('error') }}";
                    const toast = new bootstrap.Toast(errorToast);
                    toast.show();
                }
            @endif
        });
    </script>
          
    @stack('scripts')
  </body>
</html>