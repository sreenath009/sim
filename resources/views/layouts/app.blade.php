<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Esimira')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link rel="stylesheet" href="{{ asset('assets/css/main.css') }}">
     <style>
    /* Hero Section Animations */
    .bg-squares {
      position: absolute;
      width: 100%;
      height: 100%;
      overflow: hidden;
      z-index: 0;
    }
    
    .square-box {
      position: absolute;
      background: rgba(244, 99, 58, 0.1);
      border: 1px solid rgba(244, 99, 58, 0.2);
      border-radius: 8px;
      animation: bulge 4s ease-in-out infinite;
    }
    
    .square-box:nth-child(odd) {
      background: rgba(244, 99, 58, 0.15);
      animation-delay: 2s;
    }
    
    .square-box:nth-child(1) { top: 10%; left: 5%; width: 60px; height: 60px; }
    .square-box:nth-child(2) { top: 20%; right: 10%; width: 40px; height: 40px; }
    .square-box:nth-child(3) { bottom: 30%; left: 15%; width: 80px; height: 80px; }
    .square-box:nth-child(4) { bottom: 15%; right: 20%; width: 50px; height: 50px; }
    .square-box:nth-child(5) { top: 50%; left: 8%; width: 35px; height: 35px; }
    .square-box:nth-child(6) { top: 70%; right: 15%; width: 70px; height: 70px; }
    
    @keyframes bulge {
      0%, 100% { transform: scale(1) rotate(0deg); opacity: 0.6; }
      50% { transform: scale(1.2) rotate(5deg); opacity: 1; }
    }
    
    .mouse-move {
      animation: mouseMovement 6s ease-in-out infinite;
    }
    
    @keyframes mouseMovement {
      0% { transform: translateX(0) translateY(0); }
      25% { transform: translateX(100px) translateY(-20px); }
      50% { transform: translateX(150px) translateY(0); }
      75% { transform: translateX(100px) translateY(20px); }
      100% { transform: translateX(0) translateY(0); }
    }
    
    .bounce-element {
      animation: bounce 2s ease-in-out infinite;
    }
    
    @keyframes bounce {
      0%, 20%, 50%, 80%, 100% { transform: translateY(0); }
      40% { transform: translateY(-10px); }
      60% { transform: translateY(-5px); }
    }
    
    .auto-scroll {
      animation: autoScroll 15s linear infinite;
    }
    
    @keyframes autoScroll {
      0% { transform: translateX(0); }
      100% { transform: translateX(-50%); }
    }
    
    /* Task Management Features Animations */
    .feature-card {
      transition: all 0.3s ease;
      border: 2px solid transparent;
    }
    
    .feature-card:hover {
      transform: scale(1.05);
      border-color: #f4633a;
      box-shadow: 0 10px 25px rgba(244, 99, 58, 0.2);
    }
    
    /* Pricing Plans Animations */
    .active-tab {
      color: #f4633a !important;
      font-weight: bold;
      position: relative;
    }
    
    .active-tab::after {
      content: '';
      position: absolute;
      bottom: -5px;
      left: 0;
      width: 100%;
      height: 2px;
      background: #f4633a;
    }
    
    .pricing-card {
      transition: all 0.3s ease;
      cursor: pointer;
    }
    
    .pricing-card:hover {
      background: #f4633a !important;
      color: white;
      transform: scale(1.05);
      border-color: #f4633a;
    }
    
    .pricing-card:hover h3,
    .pricing-card:hover p {
      color: white !important;
    }
    
    /* How It Works Animations */
    .small-flag-bounce {
      transition: all 0.3s ease;
    }
    
    .step-card:hover .small-flag-bounce {
      animation: smallBounce 0.6s ease-in-out;
    }
    
    @keyframes smallBounce {
      0%, 100% { transform: translateY(0); }
      50% { transform: translateY(-8px); }
    }
    
    .cart-mouse-move {
      animation: cartMovement 4s ease-in-out infinite;
    }
    
    @keyframes cartMovement {
      0% { transform: translateX(-50px); }
      50% { transform: translateX(20px); }
      100% { transform: translateX(-50px); }
    }
    
    .scan-animation {
      position: relative;
    }
    
    .scan-animation::after {
      content: '';
      position: absolute;
      top: 0;
      left: 0;
      width: 100%;
      height: 4px;
      background: linear-gradient(90deg, transparent, #f4633a, transparent);
      animation: scanLine 2s ease-in-out infinite;
    }
    
    @keyframes scanLine {
      0% { top: 0%; opacity: 0; }
      50% { opacity: 1; }
      100% { top: 100%; opacity: 0; }
    }
    
    .rotate-around {
      animation: rotateAround 4s linear infinite;
    }
    
    @keyframes rotateAround {
      0% { transform: rotate(0deg) translateX(30px) rotate(0deg); }
      100% { transform: rotate(360deg) translateX(30px) rotate(-360deg); }
    }
    
    /* Feature Overview Animations */
    .scrollable-content {
      max-height: 400px;
      overflow-y: auto;
      scrollbar-width: thin;
      scrollbar-color: #f4633a #f0f0f0;
    }
    
    .scrollable-content::-webkit-scrollbar {
      width: 6px;
    }
    
    .scrollable-content::-webkit-scrollbar-track {
      background: #f0f0f0;
      border-radius: 3px;
    }
    
    .scrollable-content::-webkit-scrollbar-thumb {
      background: #f4633a;
      border-radius: 3px;
    }
    
    .feature-overview-card {
      transition: all 0.3s ease;
    }
    
    .feature-overview-card:hover {
      transform: translateY(-5px);
      box-shadow: 0 8px 20px rgba(0,0,0,0.1);
    }
    
    /* Testimonials Animations */
    .avatar-selector {
      cursor: pointer;
      transition: all 0.3s ease;
      opacity: 0.6;
    }
    
    .avatar-selector:hover,
    .avatar-selector.active {
      opacity: 1;
      transform: scale(1.2);
      border: 3px solid #f4633a;
    }
    
    .testimonial-card {
      transition: all 0.3s ease;
    }
    
    .testimonial-card:hover {
      border-color: #f4633a;
      transform: translateY(-3px);
    }
    
    .testimonial-popup {
      position: absolute;
      bottom: 100%;
      left: 50%;
      transform: translateX(-50%);
      background: white;
      border: 2px solid #f4633a;
      padding: 15px;
      border-radius: 10px;
      box-shadow: 0 5px 15px rgba(0,0,0,0.2);
      opacity: 0;
      visibility: hidden;
      transition: all 0.3s ease;
      z-index: 10;
      min-width: 200px;
    }
    
    .testimonial-popup.show {
      opacity: 1;
      visibility: visible;
    }
    
    /* FAQ Animations */
    .faq-item {
      transition: all 0.3s ease;
    }
    
    .faq-expanded {
      background: #f9f9f9;
      border-color: #f4633a;
    }
    
    .faq-toggle {
      transition: transform 0.3s ease;
      cursor: pointer;
    }
    
    .faq-toggle.expanded {
      transform: rotate(45deg);
    }
    
    .faq-content {
      max-height: 0;
      overflow: hidden;
      transition: max-height 0.3s ease;
    }
    
    .faq-content.expanded {
      max-height: 200px;
    }
    
    .zoom-bounce {
      animation: zoomBounce 0.5s ease;
    }
    
    @keyframes zoomBounce {
      0% { transform: scale(1); }
      50% { transform: scale(1.1); }
      100% { transform: scale(1); }
    }
    
    /* Utility Classes */
    .hover-red {
      transition: all 0.3s ease;
    }
    
    .hover-red:hover {
      background-color: #f4633a !important;
      color: white !important;
    }
  </style>
</head>
<body class="scrollbar-hide">

    {{-- Header --}}
    @include('includes.header') {{-- corrected path --}}

    {{-- Main Content --}}
    <main>
        @yield('content')
    </main>

    {{-- Footer --}}
    @include('includes.footer') {{-- corrected path --}}

    {{-- Additional Scripts --}}
    @stack('scripts')
</body>
</html>
