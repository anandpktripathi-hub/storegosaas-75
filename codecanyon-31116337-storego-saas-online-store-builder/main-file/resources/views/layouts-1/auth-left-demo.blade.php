<div class="hidden lg:flex lg:w-1/2 items-center justify-center p-12 relative overflow-hidden bg-slate-900">
    <!-- Static Background Grid -->
    <div class="absolute inset-0 z-0" style="background-image: url('data:image/svg+xml,%3Csvg width=%2240%22 height=%2240%22 viewBox=%220 0 40 40%22 xmlns=%22http://www.w3.org/2000/svg%22%3E%3Cg fill=%22%231e293b%22 fill-opacity=%220.4%22 fill-rule=%22evenodd%22%3E%3Cpath d=%22M0 40L40 0H20L0 20M40 40V20L20 40%22/%3E%3C/g%3E%3C/svg%3E');"></div>

    <!-- Animated "Data Comets" -->
    <div class="absolute inset-0 z-10 opacity-50">
        <div class="absolute top-[10%] left-[20%] w-1 h-1 bg-cyan-300 rounded-full animate-pulse" style="animation-duration: 3s; animation-delay: 0.5s;"></div>
        <div class="absolute top-[50%] left-[10%] w-1.5 h-1.5 bg-purple-300 rounded-full animate-pulse" style="animation-duration: 4s;"></div>
        <div class="absolute top-[30%] right-[15%] w-1 h-1 bg-green-300 rounded-full animate-pulse" style="animation-duration: 3s; animation-delay: 1s;"></div>
        <div class="absolute bottom-[20%] right-[25%] w-2 h-2 bg-blue-300 rounded-full animate-pulse" style="animation-duration: 2s;"></div>
        <div class="absolute bottom-[10%] left-[40%] w-1 h-1 bg-yellow-300 rounded-full animate-pulse" style="animation-duration: 4s; animation-delay: 1.5s;"></div>
    </div>
    
    <!-- Main Illustration -->
    <div class="relative z-20 w-full max-w-3xl animate-fade-in">
        {{-- <svg viewBox="0 0 800 600" xmlns="http://www.w3.org/2000/svg" class="w-full h-full">
            <defs>
                <!-- Soft drop shadow for cards -->
                <filter id="soft-shadow" x="-50%" y="-50%" width="200%" height="200%">
                    <feDropShadow dx="0" dy="10" stdDeviation="10" flood-color="#000000" flood-opacity="0.3"/>
                </filter>

                <!-- Vibrant gradients for charts -->
                <linearGradient id="gradient-green" x1="0%" y1="0%" x2="0%" y2="100%">
                    <stop offset="0%" style="stop-color: #34d399; stop-opacity: 1" />
                    <stop offset="100%" style="stop-color: #10b981; stop-opacity: 1" />
                </linearGradient>
                <linearGradient id="gradient-blue" x1="0%" y1="0%" x2="0%" y2="100%">
                    <stop offset="0%" style="stop-color: #60a5fa; stop-opacity: 1" />
                    <stop offset="100%" style="stop-color: #3b82f6; stop-opacity: 1" />
                </linearGradient>
                <linearGradient id="gradient-purple" x1="0%" y1="0%" x2="0%" y2="100%">
                    <stop offset="0%" style="stop-color: #c084fc; stop-opacity: 1" />
                    <stop offset="100%" style="stop-color: #a855f7; stop-opacity: 1" />
                </linearGradient>
            </defs>

            <!-- Main Isometric Dashboard Group -->
            <g transform="translate(100, 150) rotate(-10 300 150)">

                <!-- Base Panel -->
                <rect x="50" y="0" width="600" height="350" rx="20" fill="#1f2937" fill-opacity="0.6" filter="url(#soft-shadow)"/>
                <rect x="50" y="0" width="600" height="350" rx="20" stroke="#4b5563" stroke-width="1.5" fill="none"/>

                <!-- === Left Side: Main Analytics Card === -->
                <g transform="translate(80, 30)">
                    <!-- Card Base -->
                    <rect x="0" y="0" width="320" height="290" rx="12" fill="#374151"/>
                    <!-- Card Header -->
                    <rect x="0" y="0" width="320" height="45" rx="12" ry="12" fill="#4b5563" style="border-bottom-left-radius: 0; border-bottom-right-radius: 0;"></rect>
                    <circle cx="20" cy="22.5" r="6" fill="#22c55e"/>
                    <circle cx="40" cy="22.5" r="6" fill="#f59e0b"/>
                    <circle cx="60" cy="22.5" r="6" fill="#ef4444"/>

                    <!-- Chart Content -->
                    <!-- Bar Chart -->
                    <rect x="30" y="150" width="40" height="110" rx="4" fill="url(#gradient-green)"/>
                    <rect x="90" y="120" width="40" height="140" rx="4" fill="url(#gradient-blue)"/>
                    <rect x="150" y="180" width="40" height="80" rx="4" fill="url(#gradient-purple)"/>
                    <rect x="210" y="100" width="40" height="160" rx="4" fill="url(#gradient-green)"/>
                    <!-- Line Chart Overlay -->
                    <path d="M 30 130 C 60 100, 90 150, 150 120 S 210 80, 250 100" stroke="#f87171" stroke-width="4" fill="none" stroke-linecap="round"/>
                    <circle cx="30" cy="130" r="5" fill="#f87171" stroke="white" stroke-width="2"/>
                    <circle cx="150" cy="120" r="5" fill="#f87171" stroke="white" stroke-width="2"/>
                    <circle cx="250" cy="100" r="5" fill="#f87171" stroke="white" stroke-width="2"/>

                    <!-- Chart Axis -->
                    <path d="M 20 260 L 270 260 L 270 270" stroke="#6b7280" stroke-width="2" fill="none"/>
                </g>

                <!-- === Right Side: Smaller Info Cards === -->
                <g transform="translate(420, 30)">
                    <!-- Product Card -->
                    <g>
                        <rect x="0" y="0" width="200" height="130" rx="12" fill="#374151"/>
                        <!-- Image Placeholder -->
                        <rect x="15" y="15" width="60" height="60" rx="8" fill="#4b5563"/>
                        <path d="M25 60 l 15 -20 l 10 10 l 15 -15" stroke="#9ca3af" stroke-width="3" fill="none" stroke-linecap="round" stroke-linejoin="round"/>
                        <circle cx="55" cy="35" r="5" fill="#f59e0b"/>
                        <!-- Text lines -->
                        <rect x="90" y="20" width="90" height="10" rx="3" fill="#6b7280"/>
                        <rect x="90" y="40" width="60" height="8" rx="3" fill="#4b5563"/>
                        <!-- Button -->
                        <rect x="15" y="85" width="170" height="30" rx="6" fill="url(#gradient-blue)"/>
                        <text x="100" y="105" font-family="Inter, sans-serif" font-size="12" fill="white" text-anchor="middle" font-weight="bold">View Product</text>
                    </g>

                    <!-- Recent Orders Card -->
                    <g transform="translate(0, 150)">
                        <rect x="0" y="0" width="200" height="140" rx="12" fill="#374151"/>
                        <rect x="15" y="15" width="120" height="10" rx="3" fill="#6b7280"/>
                        <!-- List Item 1 -->
                        <circle cx="25" cy="50" r="10" fill="#10b981"/>
                        <rect x="45" y="45" width="90" height="8" rx="3" fill="#4b5563"/>
                        <rect x="150" y="45" width="35" height="10" rx="5" fill="#166534"/>
                        <!-- List Item 2 -->
                        <circle cx="25" cy="80" r="10" fill="#3b82f6"/>
                        <rect x="45" y="75" width="80" height="8" rx="3" fill="#4b5563"/>
                        <rect x="150" y="75" width="35" height="10" rx="5" fill="#1e40af"/>
                        <!-- List Item 3 -->
                        <circle cx="25" cy="110" r="10" fill="#f59e0b"/>
                        <rect x="45" y="105" width="100" height="8" rx="3" fill="#4b5563"/>
                        <rect x="150" y="105" width="35" height="10" rx="5" fill="#78350f"/>
                    </g>
                </g>
            </g>
        </svg> --}}
        <svg viewBox="0 0 800 600" xmlns="http://www.w3.org/2000/svg">
            <defs>
                <filter id="neon-glow" x="-50%" y="-50%" width="200%" height="200%">
                    <feGaussianBlur in="SourceGraphic" stdDeviation="5" result="blur"/>
                    <feColorMatrix in="blur" mode="matrix" values="1 0 0 0 0  0 1 0 0 0  0 0 1 0 0  0 0 0 2 0" result="glow"/>
                    <feMerge>
                        <feMergeNode in="glow"/>
                        <feMergeNode in="SourceGraphic"/>
                    </feMerge>
                </filter>
                <pattern id="grid" width="40" height="40" patternUnits="userSpaceOnUse">
                    <path d="M 0 0 L 0 40 M 0 0 L 40 0" fill="none" stroke="#2dd4bf" stroke-width="0.5" opacity="0.3"/>
                </pattern>
                <linearGradient id="architect-grad" x1="0%" y1="0%" x2="100%" y2="100%">
                     <stop offset="0%" style="stop-color: #2dd4bf;"/>
                     <stop offset="100%" style="stop-color: #3b82f6;"/>
                </linearGradient>
            </defs>
        
            <!-- Background Grid -->
            <rect width="800" height="600" fill="url(#grid)" />
        
            <!-- Main Wireframe Structure -->
            <g transform="translate(400, 300) rotate(20)">
                <g transform="scale(1.5)">
                    <path d="M-100 -100 L100 -100 L100 100 L-100 100 Z" fill="none" stroke="#4f46e5" stroke-width="2"/>
                    <path d="M-50 -150 L150 -150 L150 50 L-50 50 Z" fill="none" stroke="#4f46e5" stroke-width="2"/>
                    <path d="M-100 -100 L-50 -150 M100 -100 L150 -150 M100 100 L150 50 M-100 100 L-50 50" fill="none" stroke="#4f46e5" stroke-width="2"/>
                </g>
            </g>
        
            <!-- Floating UI Card 1: Analytics -->
            <g transform="translate(150, 100)" filter="url(#neon-glow)">
                <rect x="0" y="0" width="250" height="150" rx="10" fill="rgba(15, 23, 42, 0.5)" stroke="url(#architect-grad)" stroke-width="2"/>
                <path d="M20 110 C 60 40, 100 120, 140 80 S 230 20, 230 20" stroke="#2dd4bf" stroke-width="3" fill="none" stroke-linecap="round"/>
                <rect x="20" y="120" width="210" height="2" fill="#2dd4bf" opacity="0.5"/>
                <circle cx="230" cy="20" r="4" fill="white"/>
            </g>
        
            <!-- Floating UI Card 2: Products -->
            <g transform="translate(450, 350)" filter="url(#neon-glow)">
                <rect x="0" y="0" width="220" height="120" rx="10" fill="rgba(15, 23, 42, 0.5)" stroke="url(#architect-grad)" stroke-width="2"/>
                <rect x="20" y="20" width="60" height="60" rx="5" fill="none" stroke="#3b82f6" stroke-width="2" stroke-dasharray="4"/>
                <rect x="100" y="30" width="100" height="6" rx="2" fill="#3b82f6"/>
                <rect x="100" y="50" width="80" height="6" rx="2" fill="#3b82f6" opacity="0.7"/>
                <rect x="100" y="70" width="90" height="6" rx="2" fill="#3b82f6" opacity="0.7"/>
            </g>
        
            <!-- Connection Lines -->
            <path d="M300 250 Q 400 300 450 380" stroke="#6366f1" stroke-width="2" stroke-dasharray="5 5" fill="none"/>
            <path d="M250 100 Q 200 50 150 50" stroke="#2dd4bf" stroke-width="2" stroke-dasharray="5 5" fill="none"/>
        </svg>
    </div>
</div>