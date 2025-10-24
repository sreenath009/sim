<header class="w-full max-w-[1140px] mx-auto px-4 sm:px-6 lg:px-8 py-4 sm:py-5 lg:py-[20px] relative z-10">
    <div class="flex justify-between items-center w-full bg-[#ffffff] rounded-lg px-4 sm:px-5 lg:px-[20px] py-3 sm:py-4 lg:py-[16px] shadow-[0px_1px_5px_#00000014]">

        <!-- Logo -->
        <div class="flex items-center">
            <img src="{{ asset('assets/images/img_frame.svg') }}" alt="Esimira Logo" class="w-[80px] sm:w-[96px] lg:w-[112px] h-auto">
        </div>

        <!-- Desktop Navigation -->
        <nav class="hidden lg:flex items-center gap-6">
            <a href="#" class="text-[16px] font-bold text-[#f4633a] font-['Satoshi'] leading-[22px]">Home</a>
            <a href="#" class="text-[16px] font-normal text-[#101010] font-['Satoshi'] leading-[22px] hover:text-[#f4633a] transition-colors">About</a>
            <a href="#" class="text-[16px] font-normal text-[#101010] font-['Satoshi'] leading-[22px] hover:text-[#f4633a] transition-colors">Our Plan</a>
            <a href="#" class="text-[16px] font-normal text-[#101010] font-['Satoshi'] leading-[22px] hover:text-[#f4633a] transition-colors">Connect</a>
        </nav>

        <!-- Right Section -->
        <div class="flex items-center gap-4">
            <!-- Language Selector -->
            <div class="hidden sm:flex items-center gap-1">
                <span class="text-[16px] font-bold text-[#101010] font-['Satoshi'] leading-[22px]">EL</span>
                <img src="{{ asset('assets/images/img_arrow_down.svg') }}" alt="dropdown" class="w-[10px] h-[5px]">
            </div>

            <!-- Auth Buttons -->
            <div class="flex items-center gap-3 sm:gap-5">
                <button class="text-[14px] sm:text-[16px] font-normal text-[#f4633a] font-['Satoshi'] leading-[22px] uppercase border border-[#f4633a] rounded-[18px] px-4 sm:px-6 py-2 bg-[#ffffff] hover:bg-[#f4633a] hover:text-white transition-all">
                    Sign UP
                </button>
                <button class="text-[14px] sm:text-[16px] font-normal text-[#ffffff] font-['Satoshi'] leading-[22px] uppercase rounded-[18px] px-4 sm:px-6 py-2 bg-[#f4633a] hover:bg-[#e55a33] transition-all">
                    Sign In
                </button>
            </div>

            <!-- Mobile Menu Button -->
            <button class="lg:hidden p-2" aria-label="Open menu">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path>
                </svg>
            </button>
        </div>
    </div>
</header>
