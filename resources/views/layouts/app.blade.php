<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" dir="{{ app()->getLocale() == 'ar' ? 'rtl' : 'ltr' }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'HR System') }}</title>

        <!-- Fonts -->
        <link rel="stylesheet" href="{{ asset('assets/fonts/figtree.css') }}">
        <!-- For Arabic support -->
        <link rel="stylesheet" href="{{ asset('assets/fonts/tajawal.css') }}">
        
        <!-- Bootstrap -->
        <script src="{{ asset('assets/js/bootstrap.bundle.min.js') }}"></script>
        <link rel="stylesheet" href="{{ asset('assets/css/bootstrap.min.css') }}">
        
        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
        
        <style>
            /* Custom styles to match the sail.net theme */
            :root {
                --sama-teal: #00B295;
                --sama-teal-light: #00D6B3;
                --sama-teal-dark: #00937A;
            }
            
            body {
                background-color: #f8f9fa;
            }
            
            .btn-primary {
                background-color: var(--sama-teal);
                border-color: var(--sama-teal-dark);
            }
            
            .btn-primary:hover, .btn-primary:focus {
                background-color: var(--sama-teal-dark);
                border-color: var(--sama-teal-dark);
            }
            
            .bg-header {
                background-color: var(--sama-teal);
                color: white;
            }
            
            .card-header {
                background-color: var(--sama-teal);
                color: white;
            }
            
            .text-header {
                color: var(--sama-teal);
            }
            
            .text-sama-teal {
                color: var(--sama-teal);
            }
            
            .bg-sama-teal {
                background-color: var(--sama-teal);
            }
            
            .table-striped>tbody>tr:nth-of-type(odd)>* {
                background-color: rgba(90, 44, 130, 0.05);
            }
            
            .page-item.active .page-link {
                background-color: var(--sama-teal);
                border-color: var(--sama-teal);
            }
            
            .page-link {
                color: var(--sama-teal);
            }
            
            .nav-tabs .nav-link.active {
                color: var(--sama-teal);
                border-bottom-color: var(--sama-teal);
            }
            
            /* Content box shadow */
            .content-box {
                background-color: white;
                border-radius: 0.5rem;
                box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
                padding: 1.5rem;
            }
        </style>
    </head>
    <body class="font-sans antialiased">
        <div class="min-h-screen">
            @include('layouts.navigation')

            <!-- Page Content -->
            <main class="py-3">
                <div class="container-fluid px-3">
                    {{ $slot }}
                </div>
            </main>
        </div>
    </body>
</html>
