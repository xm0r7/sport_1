<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}" dir="{{ app()->getLocale() === 'ar' ? 'rtl' : 'ltr' }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', __('ui.app_name')) }}</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Beiruti:wght@200;300;400;500;600;700;800;900&display=swap" rel="stylesheet">

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
        
        <style>
            body {
                font-family: 'Beiruti', sans-serif;
            }
            
            /* Ultra Modern Purple Dynamic Background */
            .fitness-bg {
                background: linear-gradient(135deg, #4c1d95 0%, #7c3aed 25%, #a855f7 50%, #c084fc 75%, #e879f9 100%);
                position: relative;
                overflow: hidden;
            }
            
            /* Animated Gradient Overlay */
            .fitness-bg::before {
                content: '';
                position: absolute;
                top: -50%;
                left: -50%;
                width: 200%;
                height: 200%;
                background: 
                    radial-gradient(circle at 20% 20%, rgba(168, 85, 247, 0.4) 0%, transparent 40%),
                    radial-gradient(circle at 80% 80%, rgba(192, 132, 252, 0.3) 0%, transparent 40%),
                    radial-gradient(circle at 40% 60%, rgba(147, 51, 234, 0.5) 0%, transparent 40%),
                    conic-gradient(from 0deg at 50% 50%, rgba(139, 92, 246, 0.2) 0deg, transparent 60deg, rgba(168, 85, 247, 0.3) 120deg, transparent 180deg, rgba(192, 132, 252, 0.2) 240deg, transparent 300deg, rgba(139, 92, 246, 0.2) 360deg);
                animation: gradientRotate 20s linear infinite;
            }
            
            /* Flowing Wave Pattern */
            .fitness-bg::after {
                content: '';
                position: absolute;
                top: 0;
                left: 0;
                right: 0;
                bottom: 0;
                background-image: 
                    repeating-linear-gradient(
                        45deg,
                        transparent 0px,
                        rgba(255, 255, 255, 0.03) 1px,
                        rgba(255, 255, 255, 0.06) 2px,
                        transparent 3px,
                        transparent 20px
                    ),
                    repeating-linear-gradient(
                        -45deg,
                        transparent 0px,
                        rgba(139, 92, 246, 0.05) 1px,
                        rgba(168, 85, 247, 0.08) 2px,
                        transparent 3px,
                        transparent 25px
                    );
                animation: waveFlow 15s ease-in-out infinite;
            }
            
            @keyframes gradientRotate {
                0% { 
                    transform: rotate(0deg) scale(1);
                    opacity: 0.8;
                }
                25% { 
                    transform: rotate(90deg) scale(1.1);
                    opacity: 1;
                }
                50% { 
                    transform: rotate(180deg) scale(0.9);
                    opacity: 0.7;
                }
                75% { 
                    transform: rotate(270deg) scale(1.05);
                    opacity: 0.9;
                }
                100% { 
                    transform: rotate(360deg) scale(1);
                    opacity: 0.8;
                }
            }
            
            @keyframes waveFlow {
                0%, 100% { 
                    transform: translateX(0) translateY(0) scale(1);
                }
                25% { 
                    transform: translateX(20px) translateY(-10px) scale(1.02);
                }
                50% { 
                    transform: translateX(-15px) translateY(15px) scale(0.98);
                }
                75% { 
                    transform: translateX(10px) translateY(-20px) scale(1.01);
                }
            }
            
            /* Ultra Glass Effect */
            .glass-card {
                backdrop-filter: blur(30px);
                -webkit-backdrop-filter: blur(30px);
                background: rgba(255, 255, 255, 0.95);
                border: 2px solid rgba(168, 85, 247, 0.2);
                box-shadow: 
                    0 25px 50px -12px rgba(139, 92, 246, 0.4),
                    0 0 0 1px rgba(255, 255, 255, 0.1) inset,
                    0 0 50px rgba(168, 85, 247, 0.2);
            }
            
            /* Floating Orbs */
            .floating-orbs {
                position: absolute;
                width: 100%;
                height: 100%;
                overflow: hidden;
                z-index: 1;
            }
            
            .orb {
                position: absolute;
                border-radius: 50%;
                background: linear-gradient(135deg, rgba(168, 85, 247, 0.3), rgba(192, 132, 252, 0.2));
                animation: orbFloat 25s infinite ease-in-out;
                filter: blur(1px);
            }
            
            .orb:nth-child(1) {
                width: 120px;
                height: 120px;
                top: 10%;
                left: 10%;
                animation-delay: 0s;
                animation-duration: 30s;
            }
            
            .orb:nth-child(2) {
                width: 80px;
                height: 80px;
                top: 70%;
                left: 80%;
                animation-delay: 5s;
                animation-duration: 25s;
            }
            
            .orb:nth-child(3) {
                width: 150px;
                height: 150px;
                top: 30%;
                left: 70%;
                animation-delay: 10s;
                animation-duration: 35s;
            }
            
            .orb:nth-child(4) {
                width: 100px;
                height: 100px;
                top: 80%;
                left: 20%;
                animation-delay: 15s;
                animation-duration: 28s;
            }
            
            .orb:nth-child(5) {
                width: 60px;
                height: 60px;
                top: 50%;
                left: 90%;
                animation-delay: 20s;
                animation-duration: 22s;
            }
            
            @keyframes orbFloat {
                0%, 100% { 
                    transform: translateY(0px) translateX(0px) scale(1);
                    opacity: 0.6;
                }
                25% { 
                    transform: translateY(-80px) translateX(40px) scale(1.2);
                    opacity: 0.8;
                }
                50% { 
                    transform: translateY(-160px) translateX(-20px) scale(0.8);
                    opacity: 0.4;
                }
                75% { 
                    transform: translateY(-80px) translateX(-60px) scale(1.1);
                    opacity: 0.7;
                }
            }
            
            /* Floating Fitness Elements Enhanced */
            .floating-elements {
                position: absolute;
                width: 100%;
                height: 100%;
                overflow: hidden;
                z-index: 2;
            }
            
            .fitness-element {
                position: absolute;
                opacity: 0.12;
                animation: enhancedFloat 30s infinite linear;
                filter: drop-shadow(0 0 10px rgba(168, 85, 247, 0.3));
            }
            
            .fitness-element:nth-child(1) {
                top: 15%;
                left: 5%;
                animation-delay: 0s;
                animation-duration: 35s;
            }
            
            .fitness-element:nth-child(2) {
                top: 75%;
                left: 85%;
                animation-delay: 4s;
                animation-duration: 28s;
            }
            
            .fitness-element:nth-child(3) {
                top: 35%;
                left: 75%;
                animation-delay: 8s;
                animation-duration: 32s;
            }
            
            .fitness-element:nth-child(4) {
                top: 85%;
                left: 15%;
                animation-delay: 12s;
                animation-duration: 26s;
            }
            
            .fitness-element:nth-child(5) {
                top: 55%;
                left: 50%;
                animation-delay: 16s;
                animation-duration: 38s;
            }
            
            .fitness-element:nth-child(6) {
                top: 25%;
                left: 90%;
                animation-delay: 20s;
                animation-duration: 24s;
            }
            
            @keyframes enhancedFloat {
                0% { 
                    transform: translateY(0px) translateX(0px) rotate(0deg) scale(1);
                    opacity: 0.12;
                }
                20% { 
                    transform: translateY(-60px) translateX(30px) rotate(72deg) scale(1.15);
                    opacity: 0.18;
                }
                40% { 
                    transform: translateY(-120px) translateX(-15px) rotate(144deg) scale(0.85);
                    opacity: 0.08;
                }
                60% { 
                    transform: translateY(-80px) translateX(-45px) rotate(216deg) scale(1.25);
                    opacity: 0.15;
                }
                80% { 
                    transform: translateY(-40px) translateX(20px) rotate(288deg) scale(0.95);
                    opacity: 0.10;
                }
                100% { 
                    transform: translateY(0px) translateX(0px) rotate(360deg) scale(1);
                    opacity: 0.12;
                }
            }
            
            /* Mega Enhanced Logo Animation */
            .pulse-logo {
                animation: megaLogoGlow 4s ease-in-out infinite alternate;
            }
            
            @keyframes megaLogoGlow {
                0% { 
                    box-shadow: 
                        0 0 30px rgba(168, 85, 247, 0.8),
                        0 0 60px rgba(139, 92, 246, 0.6),
                        0 0 90px rgba(192, 132, 252, 0.4);
                    transform: scale(1) rotate(0deg);
                }
                50% { 
                    box-shadow: 
                        0 0 50px rgba(168, 85, 247, 1),
                        0 0 100px rgba(139, 92, 246, 0.8),
                        0 0 150px rgba(192, 132, 252, 0.6);
                    transform: scale(1.08) rotate(2deg);
                }
                100% { 
                    box-shadow: 
                        0 0 40px rgba(168, 85, 247, 0.9),
                        0 0 80px rgba(139, 92, 246, 0.7),
                        0 0 120px rgba(192, 132, 252, 0.5);
                    transform: scale(1.05) rotate(-1deg);
                }
            }
            
            /* Ultra Enhanced Input Effects */
            .input-glow:focus {
                box-shadow: 
                    0 0 0 4px rgba(168, 85, 247, 0.2), 
                    0 0 30px rgba(139, 92, 246, 0.4),
                    0 8px 25px rgba(0, 0, 0, 0.15),
                    0 0 50px rgba(168, 85, 247, 0.2) inset;
                border-color: rgba(168, 85, 247, 0.8);
            }
            
            /* Ultra Enhanced Button Effects */
            .btn-sports {
                background: linear-gradient(135deg, #7c3aed 0%, #a855f7 25%, #c084fc 50%, #e879f9 75%, #f3e8ff 100%);
                position: relative;
                overflow: hidden;
            }
            
            .btn-sports::before {
                content: '';
                position: absolute;
                top: 0;
                left: -100%;
                width: 100%;
                height: 100%;
                background: linear-gradient(90deg, transparent, rgba(255,255,255,0.4), transparent);
                transition: left 0.8s ease;
            }
            
            .btn-sports:hover::before {
                left: 100%;
            }
            
            .btn-sports:hover {
                transform: translateY(-3px) scale(1.03);
                box-shadow: 
                    0 15px 40px rgba(168, 85, 247, 0.5),
                    0 0 50px rgba(139, 92, 246, 0.3);
            }
            
            /* Responsive Animation Adjustments */
            @media (max-width: 1024px) {
                .fitness-character {
                    display: none;
                }
            }
            
            @media (min-width: 1024px) {
                .auth-container {
                    display: flex;
                    align-items: center;
                    gap: 3rem;
                }
            }
            
            /* Character Animation Enhancements */
            .character-container {
                position: relative;
                filter: drop-shadow(0 25px 50px rgba(139, 92, 246, 0.3));
            }
            
            .character-container:hover {
                transform: scale(1.05);
                transition: transform 0.3s ease;
            }
            
            /* Floating Animation for Character */
            .floating-character {
                animation: characterFloat 6s ease-in-out infinite;
            }
            
            @keyframes characterFloat {
                0%, 100% { 
                    transform: translateY(0px);
                }
                50% { 
                    transform: translateY(-15px);
                }
            }
            .particles {
                position: absolute;
                width: 100%;
                height: 100%;
                overflow: hidden;
                z-index: 0;
            }
            
            .particle {
                position: absolute;
                width: 4px;
                height: 4px;
                background: linear-gradient(45deg, rgba(168, 85, 247, 0.8), rgba(192, 132, 252, 0.6));
                border-radius: 50%;
                animation: magicalFloat 20s infinite linear;
                box-shadow: 0 0 10px rgba(168, 85, 247, 0.5);
            }
            
            .particle:nth-child(odd) {
                animation-duration: 25s;
                background: linear-gradient(45deg, rgba(139, 92, 246, 0.7), rgba(168, 85, 247, 0.5));
            }
            
            .particle:nth-child(1) { top: 20%; left: 10%; animation-delay: 0s; }
            .particle:nth-child(2) { top: 80%; left: 20%; animation-delay: 3s; }
            .particle:nth-child(3) { top: 40%; left: 80%; animation-delay: 6s; }
            .particle:nth-child(4) { top: 60%; left: 70%; animation-delay: 9s; }
            .particle:nth-child(5) { top: 30%; left: 50%; animation-delay: 12s; }
            .particle:nth-child(6) { top: 70%; left: 90%; animation-delay: 15s; }
            .particle:nth-child(7) { top: 50%; left: 30%; animation-delay: 18s; }
            .particle:nth-child(8) { top: 90%; left: 60%; animation-delay: 21s; }
            
            @keyframes magicalFloat {
                0% { 
                    transform: translateY(0px) translateX(0px) scale(0);
                    opacity: 0;
                }
                10% { 
                    opacity: 1;
                    transform: scale(1);
                }
                90% { 
                    opacity: 1;
                }
                100% { 
                    transform: translateY(-120vh) translateX(100px) scale(0);
                    opacity: 0;
                }
            }
            
            /* Pulsing Background Accent */
            .bg-accent {
                position: absolute;
                top: 0;
                left: 0;
                right: 0;
                bottom: 0;
                background: radial-gradient(circle at center, rgba(168, 85, 247, 0.1) 0%, transparent 70%);
                animation: bgPulse 8s ease-in-out infinite;
                z-index: 0;
            }
            
            @keyframes bgPulse {
                0%, 100% { 
                    transform: scale(1);
                    opacity: 0.5;
                }
                50% { 
                    transform: scale(1.1);
                    opacity: 0.8;
                }
            }
        </style>
    </head>
    <body class="font-sans antialiased">
        <div class="min-h-screen fitness-bg flex flex-col justify-center items-center px-4 sm:px-6 lg:px-8 relative">
            
            <!-- Background Accent -->
            <div class="bg-accent"></div>
            
            <!-- Magical Particles -->
            <div class="particles">
                <div class="particle"></div>
                <div class="particle"></div>
                <div class="particle"></div>
                <div class="particle"></div>
                <div class="particle"></div>
                <div class="particle"></div>
                <div class="particle"></div>
                <div class="particle"></div>
            </div>

            <!-- Floating Orbs -->
            <div class="floating-orbs">
                <div class="orb"></div>
                <div class="orb"></div>
                <div class="orb"></div>
                <div class="orb"></div>
                <div class="orb"></div>
            </div>

            <!-- Floating Fitness Elements -->
            <div class="floating-elements">
                <!-- Barbell -->
                <div class="fitness-element">
                    <svg class="w-32 h-32 text-white" fill="currentColor" viewBox="0 0 24 24">
                        <path d="M2 12h2v-2H2v2zm18-2v2h2v-2h-2zM6.5 12c0-3.31 2.69-6 6-6s6 2.69 6 6-2.69 6-6 6-6-2.69-6-6zM12 4C8.13 4 5 7.13 5 11h2c0-2.76 2.24-5 5-5s5 2.24 5 5h2c0-3.87-3.13-7-7-7z"/>
                    </svg>
                </div>
                
                <!-- Dumbbell -->
                <div class="fitness-element">
                    <svg class="w-28 h-28 text-white" fill="currentColor" viewBox="0 0 24 24">
                        <path d="M20.57 14.86L22 13.43 20.57 12 17 15.57 8.43 7 12 3.43 10.57 2 9.14 3.43 7.71 2 5.57 4.14 4.14 2.71 2.71 4.14l1.43 1.43L2 7.71l1.43 1.43L2 10.57 3.43 12 7 8.43 15.57 17 12 20.57 13.43 22l1.43-1.43L16.29 22l2.14-2.14 1.43 1.43 1.43-1.43-1.43-1.43L22 16.29l-1.43-1.43z"/>
                    </svg>
                </div>
                
                <!-- Weight Plate -->
                <div class="fitness-element">
                    <svg class="w-30 h-30 text-white" fill="currentColor" viewBox="0 0 24 24">
                        <path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm0 18c-4.41 0-8-3.59-8-8s3.59-8 8-8 8 3.59 8 8-3.59 8-8 8zm0-14c-3.31 0-6 2.69-6 6s2.69 6 6 6 6-2.69 6-6-2.69-6-6-6zm0 10c-2.21 0-4-1.79-4-4s1.79-4 4-4 4 1.79 4 4-1.79 4-4 4z"/>
                    </svg>
                </div>

                <!-- Kettlebell -->
                <div class="fitness-element">
                    <svg class="w-26 h-26 text-white" fill="currentColor" viewBox="0 0 24 24">
                        <path d="M12 2C9.79 2 8 3.79 8 6c0 1.1.45 2.1 1.17 2.83L8 10v8c0 2.21 1.79 4 4 4s4-1.79 4-4v-8l-1.17-1.17C15.55 8.1 16 7.1 16 6c0-2.21-1.79-4-4-4z"/>
                    </svg>
                </div>

                <!-- Trophy -->
                <div class="fitness-element">
                    <svg class="w-24 h-24 text-white" fill="currentColor" viewBox="0 0 24 24">
                        <path d="M7 4V2C7 1.45 7.45 1 8 1H16C16.55 1 17 1.45 17 2V4H20.38C20.8 4 21.11 4.42 20.96 4.82L20.76 5.26C20.54 5.73 20 6 19.45 6H18.5C18.5 8.5 16.5 10.5 14 10.5H10C7.5 10.5 5.5 8.5 5.5 6H4.55C4 6 3.46 5.73 3.24 5.26L3.04 4.82C2.89 4.42 3.2 4 3.62 4H7ZM9 12H15L14.5 18H9.5L9 12Z"/>
                    </svg>
                </div>

                <!-- Stopwatch -->
                <div class="fitness-element">
                    <svg class="w-22 h-22 text-white" fill="currentColor" viewBox="0 0 24 24">
                        <path d="M15 1H9v2h6V1zm-4 13h2V8h-2v6zm8.03-6.61l1.42-1.42c-.43-.51-.9-.99-1.41-1.41l-1.42 1.42C16.07 4.74 14.12 4 12 4c-4.97 0-9 4.03-9 9s4.02 9 9 9 9-4.03 9-9c0-2.12-.74-4.07-1.97-5.61zM12 20c-3.87 0-7-3.13-7-7s3.13-7 7-7 7 3.13 7 7-3.13 7-7 7z"/>
                    </svg>
                </div>
            </div>

            <!-- Logo/Brand Section -->
            <div class="mb-8 text-center relative z-10">
                <div class="inline-flex items-center justify-center w-28 h-28 bg-gradient-to-r from-purple-600 via-violet-600 to-fuchsia-600 rounded-full shadow-2xl mb-6 pulse-logo">
                    <svg class="w-14 h-14 text-white" fill="currentColor" viewBox="0 0 24 24">
                        <path d="M20.57 14.86L22 13.43 20.57 12 17 15.57 8.43 7 12 3.43 10.57 2 9.14 3.43 7.71 2 5.57 4.14 4.14 2.71 2.71 4.14l1.43 1.43L2 7.71l1.43 1.43L2 10.57 3.43 12 7 8.43 15.57 17 12 20.57 13.43 22l1.43-1.43L16.29 22l2.14-2.14 1.43 1.43 1.43-1.43-1.43-1.43L22 16.29l-1.43-1.43z"/>
                    </svg>
                </div>
                <h1 class="text-6xl font-bold text-white mb-4 drop-shadow-2xl">{{ __('ui.app_name') }}</h1>
                <p class="text-purple-100 text-2xl font-semibold drop-shadow-lg">{{ __('ui.auth_tagline') }}</p>
                <div class="mt-8 flex justify-center space-x-4">
                    <div class="w-4 h-4 bg-white rounded-full opacity-80 animate-pulse"></div>
                    <div class="w-4 h-4 bg-purple-200 rounded-full opacity-80 animate-pulse" style="animation-delay: 0.4s"></div>
                    <div class="w-4 h-4 bg-white rounded-full opacity-80 animate-pulse" style="animation-delay: 0.8s"></div>
                </div>
            </div>

            <!-- Auth Card -->
            <div class="w-full max-w-xl relative z-10">
                <div class="glass-card rounded-3xl p-12 transform hover:scale-105 transition-all duration-700 shadow-2xl">
                    {{ $slot }}
                </div>
            </div>
            
            <!-- Footer -->
            <div class="mt-12 text-center relative z-10">
                <div class="flex items-center justify-center space-x-8 mb-8">
                    <div class="w-16 h-0.5 bg-gradient-to-r from-transparent to-purple-300 opacity-60"></div>
                    <svg class="w-8 h-8 text-purple-200 opacity-80" fill="currentColor" viewBox="0 0 24 24">
                        <path d="M20.57 14.86L22 13.43 20.57 12 17 15.57 8.43 7 12 3.43 10.57 2 9.14 3.43 7.71 2 5.57 4.14 4.14 2.71 2.71 4.14l1.43 1.43L2 7.71l1.43 1.43L2 10.57 3.43 12 7 8.43 15.57 17 12 20.57 13.43 22l1.43-1.43L16.29 22l2.14-2.14 1.43 1.43 1.43-1.43-1.43-1.43L22 16.29l-1.43-1.43z"/>
                    </svg>
                    <div class="w-16 h-0.5 bg-gradient-to-l from-transparent to-purple-300 opacity-60"></div>
                </div>
                <p class="text-purple-100 text-lg font-bold">
                    © {{ date('Y') }} {{ __('ui.app_name') }}
                </p>
                <p class="text-purple-200 text-base mt-3 opacity-90">
                    {{ __('ui.auth_tagline') }}
                </p>
            </div>
        </div>
    </body>
</html>
