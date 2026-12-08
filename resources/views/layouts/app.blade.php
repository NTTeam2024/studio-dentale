<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $meta_title ?? 'Studio Dentale | World-Class, Patient-Centred Dental Care in Kathmandu' }}</title>
    <meta name="description"
        content="{{ $meta_description ?? 'Studio Dentale offers world-class, patient-centred dental care in Kathmandu, Nepal — cosmetic, restorative, preventive and general dentistry, led by Dr. Nikita Agarwal.' }}" />
    <meta name="keywords"
        content="{{ $meta_keywords ?? 'Studio Dentale, dental clinic Kathmandu, cosmetic dentistry, dental implants, teeth whitening Nepal' }}" />
    <link rel="canonical" href="{{ rtrim(url()->current(), '/') . '/' }}" />
    <link rel="icon" href="{{ asset('assets/images/favicon.png') }}">

    <link rel="stylesheet" href="{{ asset('css/style.css') }}" />

    <!-- Google tag (gtag.js) -->
    <script async src="https://www.googletagmanager.com/gtag/js?id=G-X0EXNV4CN4"></script>
    <script>
      window.dataLayer = window.dataLayer || [];
      function gtag(){dataLayer.push(arguments);}
      gtag('js', new Date());

      gtag('config', 'G-X0EXNV4CN4');
    </script>

    <!-- Microsoft Clarity -->
    <script type="text/javascript">
        (function(c,l,a,r,i,t,y){
            c[a]=c[a]||function(){(c[a].q=c[a].q||[]).push(arguments)};
            t=l.createElement(r);t.async=1;t.src="https://www.clarity.ms/tag/"+i;
            y=l.getElementsByTagName(r)[0];y.parentNode.insertBefore(t,y);
        })(window, document, "clarity", "script", "x1negadoki");
    </script>

    <!-- Structured Data / Schema.org -->
    @include('frontend.partials.schema')
    @stack('schema')

    @stack('styles')
</head>

<body>
    {{-- In-Body Review & Video Schemas --}}
    @include('frontend.partials.body-schema')

    {{-- Header Partial (shared across every page) --}}
    @include('frontend.partials.header')

    <main>
        @yield('content')
    </main>

    {{-- Footer Partial (shared across every page) --}}
    @include('frontend.partials.footer')

    <script src="https://www.google.com/recaptcha/api.js" async defer></script>
    <script src="{{ asset('js/main.js') }}" defer></script>

    @stack('scripts')
</body>

</html>
