@extends('layouts.app')

@section('content')
    <!-- Hero Content -->
      <div class="w-full max-w-[1140px] mx-auto px-4 sm:px-6 lg:px-8 py-8 sm:py-12 lg:py-[44px] relative z-10" id="1:4800">
        <div class="relative w-full h-auto lg:h-[412px] flex flex-col lg:flex-row items-center justify-center">
          
          <!-- Left Side - 24/7 Service Badge -->
          <div class="absolute top-0 left-0 lg:relative lg:top-auto lg:left-auto flex items-center gap-2 bg-[#ffffff] border border-[#e5e5e5] rounded-[10px] p-3 mb-4 lg:mb-0 bounce-element" id="1:4818">
            <img src="../assets/images/img_vector.png" alt="24/7 service" class="w-[28px] sm:w-[32px] h-auto" id="1:4819">
            <span class="text-[12px] sm:text-[14px] font-normal text-[#101010] font-['Satoshi'] leading-[18px] sm:leading-[20px]" id="1:4820">24/7<br>Customer Service</span>
          </div>
          
          <!-- Center Content -->
          <div class="flex-1 flex flex-col items-center text-center px-4 sm:px-8">
            
            <!-- Customer Count Badge -->
            <div class="flex items-center gap-2 bg-[#ffffff] border border-[#e5e5e5] rounded-[10px] p-2 mb-6 bounce-element" id="1:4803">
              <img src="../assets/images/img_frame_2147227764.png" alt="rating" class="w-[60px] sm:w-[82px] h-auto" id="1:4804">
              <div class="flex flex-col">
                <span class="text-[16px] sm:text-[18px] font-black text-[#101010] font-['Satoshi'] leading-[23px] sm:leading-[25px]" id="1:4814">2.3 M+</span>
                <span class="text-[10px] sm:text-[12px] font-normal text-[#101010] font-['Satoshi'] leading-[15px] sm:leading-[17px]" id="1:4815">Happy Customers</span>
              </div>
            </div>
            
            <!-- Main Heading -->
            <h1 class="text-[32px] sm:text-[48px] lg:text-[64px] font-light text-center leading-[40px] sm:leading-[60px] lg:leading-[86px] mb-6" id="1:4816">
              <span class="text-[#101010] font-['Satoshi']">Seamless </span>
              <span class="text-[#f4633a] font-medium font-['Satoshi']">Connectivity</span>
              <span class="text-[#101010] font-['Satoshi']"> Anywhere </span>
              <span class="text-[#f4633a] font-medium font-['Satoshi']">You Go</span>
            </h1>
            
            <!-- Subtitle -->
            <p class="text-[16px] sm:text-[18px] lg:text-[20px] font-medium text-[#101010] font-['Satoshi'] leading-[28px] sm:leading-[32px] lg:leading-[36px] max-w-3xl" id="1:4817">
              Experience seamless global connectivity with eSIMs — instant activation, zero roaming charges, and flexible plans designed for every journey.
            </p>
          </div>
          
          <!-- Right Side Elements -->
          <div class="absolute top-4 right-4 lg:relative lg:top-auto lg:right-auto flex flex-col items-end gap-4">
            <img src="../assets/images/img_group.svg" alt="connectivity icon" class="w-[60px] sm:w-[88px] h-auto mouse-move" id="1:4821">
            <button class="flex items-center gap-2 bg-[#ffffff] border border-[#e5e5e5] rounded-[10px] p-3 text-[12px] sm:text-[14px] font-normal text-[#101010] font-['Satoshi'] leading-[17px] sm:leading-[19px]" id="1:4824">
              <img src="../assets/images/img_group_white_a700.png" alt="secure payment" class="w-[24px] sm:w-[28px] h-auto">
              Secure Payment
            </button>
          </div>
          
          <!-- Background Decorative Image -->
          <img src="../assets/images/img_group_black_900_01.svg" alt="decorative" class="absolute bottom-0 left-1/4 w-[80px] sm:w-[116px] h-auto opacity-50" id="1:4832">
        </div>
      </div>
      
 
      
      <!-- Countries Trust Section -->
      <div class="w-full max-w-[1140px] mx-auto px-4 sm:px-6 lg:px-8 py-8 sm:py-12 relative z-10" id="1:962">
        <div class="flex flex-col lg:flex-row items-center gap-6 lg:gap-8">
          
          <!-- Trust Text -->
          <div class="text-center lg:text-left lg:w-1/5">
            <p class="text-[14px] sm:text-[15px] font-normal text-[#101010] font-['Inter'] leading-[22px] sm:leading-[24px]" id="1:963">
              <span>Trusted by </span>
              <span class="font-medium text-[#f4633a] auto-scroll-text">5000+ Countries</span>
              <span><br>that we are connected</span>
            </p>
          </div>
          
          <!-- Country Flags Carousel -->
          <div class="flex-1 relative overflow-hidden">
            <div class="flex items-center gap-4 sm:gap-6 auto-scroll" id="1:964">
              <div class="flex items-center justify-center bg-[#ffffff] shadow-[0px_2px_4px_#0000003f] min-w-[50px] sm:min-w-[60px] h-[30px] sm:h-[36px]" id="1:965">
                <img src="../assets/images/img_image_14747570.png" alt="country flag" class="w-full h-full object-contain" id="1:966">
              </div>
              <div class="flex items-center justify-center bg-[#ffffff] shadow-[0px_2px_4px_#0000003f] min-w-[50px] sm:min-w-[60px] h-[30px] sm:h-[36px]" id="1:967">
                <img src="../assets/images/img_image_14747563.png" alt="country flag" class="w-full h-full object-contain" id="1:968">
              </div>
              <div class="flex items-center justify-center bg-[#ffffff] shadow-[0px_2px_4px_#0000003f] min-w-[50px] sm:min-w-[60px] h-[30px] sm:h-[36px]" id="1:969">
                <img src="../assets/images/img_image_14747564.png" alt="country flag" class="w-full h-full object-contain" id="1:970">
              </div>
              <div class="flex items-center justify-center bg-[#ffffff] shadow-[0px_2px_4px_#0000003f] min-w-[50px] sm:min-w-[60px] h-[30px] sm:h-[36px]" id="1:971">
                <img src="../assets/images/img_image_14747565.png" alt="country flag" class="w-full h-full object-contain" id="1:972">
              </div>
              <div class="flex items-center justify-center bg-[#ffffff] shadow-[0px_2px_4px_#0000003f] min-w-[50px] sm:min-w-[60px] h-[30px] sm:h-[36px]" id="1:973">
                <img src="../assets/images/img_image_14747566.png" alt="country flag" class="w-full h-full object-contain" id="1:974">
              </div>
              <div class="flex items-center justify-center bg-[#ffffff] shadow-[0px_2px_4px_#0000003f] min-w-[50px] sm:min-w-[60px] h-[30px] sm:h-[36px]" id="1:975">
                <img src="../assets/images/img_image_14747568.png" alt="country flag" class="w-full h-full object-contain" id="1:976">
              </div>
              <div class="flex items-center justify-center bg-[#ffffff] shadow-[0px_2px_4px_#0000003f] min-w-[50px] sm:min-w-[60px] h-[30px] sm:h-[36px]" id="1:977">
                <img src="../assets/images/img_image_14747569.png" alt="country flag" class="w-full h-full object-contain" id="1:978">
              </div>
              <div class="flex items-center justify-center bg-[#ffffff] shadow-[0px_2px_4px_#0000003f] min-w-[50px] sm:min-w-[60px] h-[30px] sm:h-[36px]" id="1:979">
                <img src="../assets/images/img_image_14747571.png" alt="country flag" class="w-full h-full object-contain" id="1:980">
              </div>
              <div class="flex items-center justify-center bg-[#ffffff] shadow-[0px_2px_4px_#0000003f] min-w-[50px] sm:min-w-[60px] h-[30px] sm:h-[36px]" id="1:981">
                <img src="../assets/images/img_image_14747565_36x60.png" alt="country flag" class="w-full h-full object-contain" id="1:982">
              </div>
              <div class="flex items-center justify-center bg-[#ffffff] shadow-[0px_2px_4px_#0000003f] min-w-[50px] sm:min-w-[60px] h-[30px] sm:h-[36px]" id="1:983">
                <img src="../assets/images/img_image_14747566_36x60.png" alt="country flag" class="w-full h-full object-contain" id="1:984">
              </div>
              <div class="flex items-center justify-center bg-[#ffffff] shadow-[0px_2px_4px_#0000003f] min-w-[50px] sm:min-w-[60px] h-[30px] sm:h-[36px]" id="1:985">
                <img src="../assets/images/img_image_14747568_36x60.png" alt="country flag" class="w-full h-full object-contain" id="1:986">
              </div>
            </div>
            <!-- Fade Gradient -->
            <div class="absolute right-0 top-0 w-12 h-full bg-[linear-gradient(270deg,#ffffff_0%,#ffffff99_50%,#ffffff00_100%)] pointer-events-none" id="1:987"></div>
          </div>
        </div>
      </div>
           <!-- Search Bar -->
<div class="w-full max-w-[1140px] mx-auto px-4 sm:px-6 lg:px-8 mt-8 lg:mt-12 relative z-10" id="1:4990">
  <div class="relative max-w-2xl mx-auto">
    <input 
      type="text" 
      placeholder="Search for a country or region..." 
      class="w-full bg-[#ffffff] rounded-[26px] px-6 py-4 pr-16 text-[14px] sm:text-[16px] font-normal text-[#101010] font-['Satoshi'] leading-[20px] sm:leading-[22px] shadow-[0px_2px_30px_#1d0a0033] focus:outline-none focus:ring-2 focus:ring-[#f4633a]"
    >
    <button class="absolute right-4 top-1/2 transform -translate-y-1/2 p-2">
      <img src="../assets/images/img_frame_black_900_01.svg" alt="search" class="w-[20px] sm:w-[22px] h-auto">
    </button>
  </div>
</div>

    </div>
    
    <!-- Features Section -->
    <section class="w-full py-16 sm:py-20 lg:py-24" id="1_38_0_930_1440_406">
      <div class="w-full max-w-[1140px] mx-auto px-4 sm:px-6 lg:px-8">
        
        <!-- Section Header -->
        <div class="flex flex-col lg:flex-row items-start lg:items-center justify-between gap-8 mb-12 lg:mb-16">
          <div class="flex-1">
            <div class="flex items-center gap-2 mb-4" id="1:991">
              <img src="../assets/images/img_group_5911.svg" alt="about icon" class="w-[14px] h-[16px]" id="1:992">
              <span class="text-[12px] font-medium text-[#000000] font-['Satoshi'] leading-[17px] uppercase" id="1:995">About Us</span>
            </div>
            <h2 class="text-[28px] sm:text-[32px] lg:text-[35px] font-normal text-[#101010] font-['Satoshi'] leading-[36px] sm:leading-[40px] lg:leading-[43px] capitalize" id="1:996">
              <span>Task management </span>
              <span class="font-bold text-[#f4633a]">features</span>
              <span> &<br>capabilities</span>
            </h2>
          </div>
          <div class="lg:w-2/5">
            <p class="text-[14px] sm:text-[16px] font-medium text-[#101010] font-['Satoshi'] leading-[22px] sm:leading-[26px]" id="1:998">
              Sassly-CRM in the past allowing you to focus more on your business simply enjoy your newfound legal time to reflect leaving pen
            </p>
          </div>
        </div>
        
        <!-- Features Grid -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 lg:gap-8">
          
          <!-- Instant Activation Feature -->
          <div class="flex flex-col items-start gap-6 feature-card bg-[#fdfdfd] border border-[#e5e5e5] rounded-[10px] p-5" id="1:1016">
            <!-- Icon Container -->
            <div class="relative w-[76px] h-[68px] bg-[url('../assets/images/img_vector_gray_200.svg')] bg-cover bg-center p-2" id="1_38_91_1116_76_68">
              <div class="relative w-full h-full">
                <!-- Multiple layered icons for complex illustration -->
                <div class="absolute inset-0 bg-[url('../assets/images/img_group_blue_gray_200.svg')] bg-cover bg-center"></div>
                <div class="absolute top-1 left-3 w-[18px] h-[18px] bg-[#f4633a] rounded-[8px]" id="1:1004"></div>
                <img src="../assets/images/img_vector_deep_orange_700.svg" alt="activation icon" class="absolute top-2 left-4 w-[10px] h-[18px]" id="1:1005">
                <img src="../assets/images/img_vector_gray_100.svg" alt="device icon" class="absolute bottom-2 left-2 w-[34px] h-[42px]" id="1:1007">
                <img src="../assets/images/img_vector_blue_gray_100_14.svg" alt="signal icon" class="absolute bottom-2 left-2 w-[32px] h-[42px]" id="1:1009">
                <img src="../assets/images/img_vector_black_900_01.svg" alt="phone icon" class="absolute top-0 left-1 w-[36px] h-[52px]" id="1:1015">
              </div>
            </div>
            
            <div class="flex flex-col gap-3">
              <h3 class="text-[16px] sm:text-[18px] font-bold text-[#101010] font-['Satoshi'] leading-[22px] sm:leading-[25px]" id="1:1017">
                Instant Activation
              </h3>
              <p class="text-[12px] sm:text-[14px] font-normal text-[#636363] font-['Satoshi'] leading-[16px] sm:leading-[18px]" id="1:1018">
                Experience hassle-free connectivity with our fast and seamless setup process, allowing you to get started instantly without any complicated steps or delays.
              </p>
            </div>
          </div>
          
          <!-- Global Plans Feature -->
          <div class="bg-[#fdfdfd] border border-[#e5e5e5] rounded-[10px] p-5 flex flex-col gap-5 feature-card" id="1:1019">
            <img src="../assets/images/img_frame_gray_200.svg" alt="global plans icon" class="w-[80px] h-[80px]" id="1:1020">
            <div class="flex flex-col gap-3">
              <h3 class="text-[16px] sm:text-[18px] font-bold text-[#101010] font-['Satoshi'] leading-[22px] sm:leading-[25px]" id="1:1033">
                Global Plans
              </h3>
              <p class="text-[12px] sm:text-[14px] font-normal text-[#636363] font-['Satoshi'] leading-[16px] sm:leading-[18px]" id="1:1034">
                Stay connected in over 190 countries with a single eSIM—no multiple SIMs or complicated setups needed..
              </p>
            </div>
          </div>
          
          <!-- Roaming-Free Feature -->
          <div class="bg-[#fdfdfd] border border-[#e5e5e5] rounded-[10px] p-4 flex flex-col gap-5 feature-card" id="1:1035">
            <img src="../assets/images/img_frame_gray_200_80x80.svg" alt="roaming free icon" class="w-[80px] h-[80px]" id="1:1036">
            <div class="flex flex-col gap-3">
              <h3 class="text-[16px] sm:text-[18px] font-bold text-[#101010] font-['Satoshi'] leading-[22px] sm:leading-[25px]" id="1:1049">
                Roaming-Free
              </h3>
              <p class="text-[12px] sm:text-[14px] font-normal text-[#636363] font-['Satoshi'] leading-[16px] sm:leading-[18px]" id="1:1050">
                Say goodbye to costly roaming fees and enjoy smart, worry-free travel with seamless connectivity wherever you go.
              </p>
            </div>
          </div>
          
          <!-- App Management Feature -->
          <div class="bg-[#fdfdfd] border border-[#e5e5e5] rounded-[10px] p-4 flex flex-col gap-5 feature-card" id="1:1051">
            <img src="../assets/images/img_frame_80x80.svg" alt="app management icon" class="w-[80px] h-[80px]" id="1:1052">
            <div class="flex flex-col gap-3">
              <h3 class="text-[16px] sm:text-[18px] font-bold text-[#101010] font-['Satoshi'] leading-[22px] sm:leading-[25px]" id="1:1068">
                Effortless App Management
              </h3>
              <p class="text-[12px] sm:text-[14px] font-normal text-[#636363] font-['Satoshi'] leading-[16px] sm:leading-[18px]" id="1:1069">
                Easily manage your data, top-ups, and plans directly from our intuitive app, giving you full control and a seamless experience at your fingertips.
              </p>
            </div>
          </div>
        </div>
      </div>
    </section>
    
    <!-- Pricing Plans Section -->
    <section class="w-full py-16 sm:py-20 lg:py-24" id="1_38_150_1437_1140_596">
      <div class="w-full max-w-[1140px] mx-auto px-4 sm:px-6 lg:px-8">
        
        <!-- Section Header -->
        <div class="text-center mb-12">
          <div class="flex items-center justify-center gap-2 mb-4" id="1:5069">
            <img src="../assets/images/img_group_5911.svg" alt="plans icon" class="w-[14px] h-[16px]" id="1:5070">
            <span class="text-[12px] font-medium text-[#000000] font-['Satoshi'] leading-[17px] uppercase" id="1:5073">our Plans</span>
          </div>
          <h2 class="text-[28px] sm:text-[32px] lg:text-[35px] font-normal text-[#101010] font-['Satoshi'] leading-[36px] sm:leading-[40px] lg:leading-[43px] capitalize text-center" id="1:5075">
            <span>flexible pricing </span>
            <span class="font-bold text-[#f4633a]">plan</span>
            <span> that<br>include business</span>
          </h2>
        </div>
        
        <!-- Plan Categories -->
        <div class="flex flex-col items-center gap-6 mb-8">
          <div class="flex flex-wrap justify-center items-center gap-8 sm:gap-12">
            <button class="text-[16px] sm:text-[18px] font-bold text-[#f4633a] font-['Satoshi'] leading-[22px] sm:leading-[25px] active-tab plan-tab" id="1:5078" data-active="true">Local eSIMs</button>
            <button class="text-[16px] sm:text-[18px] font-normal text-[#101010] font-['Satoshi'] leading-[22px] sm:leading-[25px] hover:text-[#f4633a] transition-colors plan-tab" id="1:5079">Regional eSIMs</button>
            <button class="text-[16px] sm:text-[18px] font-normal text-[#101010] font-['Satoshi'] leading-[22px] sm:leading-[25px] hover:text-[#f4633a] transition-colors plan-tab" id="1:5080">Global eSIMs</button>
            <button class="text-[14px] sm:text-[16px] font-normal text-[#101010] font-['Satoshi'] leading-[20px] sm:leading-[22px] hover:text-[#f4633a] transition-colors plan-tab" id="1:5081">GCC eSIMs</button>
            <button class="text-[14px] sm:text-[16px] font-normal text-[#101010] font-['Satoshi'] leading-[20px] sm:leading-[22px] hover:text-[#f4633a] transition-colors plan-tab" id="1:5082">Monthly</button>
            <button class="text-[14px] sm:text-[16px] font-normal text-[#101010] font-['Satoshi'] leading-[20px] sm:leading-[22px] hover:text-[#f4633a] transition-colors plan-tab" id="1:5083">Global</button>
          </div>
          
          <!-- Category Indicator -->
          <div class="w-full max-w-3xl relative" id="1:5084">
            <div class="w-full h-[1px] bg-[#d9d9d9]" id="1:5085"></div>
            <div class="absolute top-0 left-0 w-[100px] h-[2px] bg-[#f4633a] shadow-[0px_2px_5px_#f4633a99] tab-indicator" id="1:5086"></div>
          </div>
        </div>
        
        <!-- Countries Grid -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 sm:gap-6 mb-8" id="1:5087">
          
          <!-- USA - Featured -->
          <div class="bg-[#fdfdfd] border border-[#f4633a] rounded-[10px] p-3 shadow-[0px_0px_5px_#f4633a7f] pricing-card" id="1:5089">
            <div class="flex items-center gap-3">
              <img src="../assets/images/img_group_red_a700.svg" alt="USA flag" class="w-[40px] sm:w-[50px] h-[40px] sm:h-[50px]" id="1:5091">
              <div class="flex-1">
                <div class="flex justify-between items-center mb-1">
                  <h3 class="text-[18px] sm:text-[20px] font-bold text-[#000000] font-['Satoshi'] leading-[24px] sm:leading-[27px]" id="1:5095">USA</h3>
                  <img src="../assets/images/img_vector_deep_orange_a200.svg" alt="arrow" class="w-[6px] h-[12px]" id="1:5097">
                </div>
                <p class="text-[12px] sm:text-[14px] font-normal text-[#828282] font-['Satoshi'] leading-[17px] sm:leading-[19px]" id="1:5096">From $1 USD</p>
              </div>
            </div>
          </div>
          
          <!-- UK -->
          <div class="bg-[#fdfdfd] rounded-[10px] p-3 shadow-[0px_0px_5px_#00000033] pricing-card" id="1:5098">
            <div class="flex items-center gap-3">
              <img src="../assets/images/img_layer_1.svg" alt="UK flag" class="w-[40px] sm:w-[50px] h-[40px] sm:h-[50px]" id="1:5100">
              <div class="flex-1">
                <div class="flex justify-between items-center mb-1">
                  <h3 class="text-[18px] sm:text-[20px] font-bold text-[#000000] font-['Satoshi'] leading-[24px] sm:leading-[27px]" id="1:5118">UK</h3>
                  <img src="../assets/images/img_vector_gray_500_12.svg" alt="arrow" class="w-[6px] h-[12px]" id="1:5120">
                </div>
                <p class="text-[12px] sm:text-[14px] font-normal text-[#828282] font-['Satoshi'] leading-[17px] sm:leading-[19px]" id="1:5119">From $1 USD</p>
              </div>
            </div>
          </div>
          
          <!-- UAE -->
          <div class="bg-[#fdfdfd] rounded-[10px] p-3 shadow-[0px_0px_5px_#00000033] pricing-card" id="1:5121">
            <div class="flex items-center gap-3">
              <img src="../assets/images/img_capa_1.svg" alt="UAE flag" class="w-[40px] sm:w-[50px] h-[40px] sm:h-[50px]" id="1:5123">
              <div class="flex-1">
                <div class="flex justify-between items-center mb-1">
                  <h3 class="text-[18px] sm:text-[20px] font-bold text-[#000000] font-['Satoshi'] leading-[24px] sm:leading-[27px]" id="1:5133">UAE</h3>
                  <img src="../assets/images/img_vector_gray_500_12.svg" alt="arrow" class="w-[6px] h-[12px]" id="1:5135">
                </div>
                <p class="text-[12px] sm:text-[14px] font-normal text-[#828282] font-['Satoshi'] leading-[17px] sm:leading-[19px]" id="1:5134">From $2.8 USD</p>
              </div>
            </div>
          </div>
          
          <!-- Thailand -->
          <div class="bg-[#fdfdfd] rounded-[10px] p-3 shadow-[0px_0px_5px_#00000033] pricing-card" id="1:5136">
            <div class="flex items-center gap-3">
              <img src="../assets/images/img_group_red_a700.svg" alt="Thailand flag" class="w-[40px] sm:w-[50px] h-[40px] sm:h-[50px]" id="1:5138">
              <div class="flex-1">
                <div class="flex justify-between items-center mb-1">
                  <h3 class="text-[18px] sm:text-[20px] font-bold text-[#000000] font-['Satoshi'] leading-[24px] sm:leading-[27px]" id="1:5142">Thailand</h3>
                  <img src="../assets/images/img_vector_gray_500_12.svg" alt="arrow" class="w-[6px] h-[12px]" id="1:5144">
                </div>
                <p class="text-[12px] sm:text-[14px] font-normal text-[#828282] font-['Satoshi'] leading-[17px] sm:leading-[19px]" id="1:5143">From $0.85 USD</p>
              </div>
            </div>
          </div>
          
          <!-- Additional Countries Row 2 -->
          <div class="bg-[#fdfdfd] rounded-[10px] p-3 shadow-[0px_0px_5px_#00000033] pricing-card" id="1:5146">
            <div class="flex items-center gap-3">
              <img src="../assets/images/img_layer_1_red_a700.svg" alt="Switzerland flag" class="w-[40px] sm:w-[50px] h-[40px] sm:h-[50px]" id="1:5148">
              <div class="flex-1">
                <div class="flex justify-between items-center mb-1">
                  <h3 class="text-[18px] sm:text-[20px] font-bold text-[#000000] font-['Satoshi'] leading-[24px] sm:leading-[27px]" id="1:5152">Switzerland</h3>
                  <img src="../assets/images/img_vector_gray_500_12.svg" alt="arrow" class="w-[6px] h-[12px]" id="1:5154">
                </div>
                <p class="text-[12px] sm:text-[14px] font-normal text-[#828282] font-['Satoshi'] leading-[17px] sm:leading-[19px]" id="1:5153">From $3.5 USD</p>
              </div>
            </div>
          </div>
          
          <div class="bg-[#fdfdfd] rounded-[10px] p-4 shadow-[0px_0px_5px_#00000033] pricing-card" id="1:5155">
            <div class="flex items-center gap-3">
              <img src="../assets/images/img_layer_1_gray_200_01.svg" alt="Japan flag" class="w-[40px] sm:w-[50px] h-[40px] sm:h-[50px]" id="1:5157">
              <div class="flex-1">
                <div class="flex justify-between items-center mb-1">
                  <h3 class="text-[18px] sm:text-[20px] font-bold text-[#000000] font-['Satoshi'] leading-[24px] sm:leading-[27px]" id="1:5161">Japan</h3>
                  <img src="../assets/images/img_vector_gray_500_12.svg" alt="arrow" class="w-[6px] h-[12px]" id="1:5163">
                </div>
                <p class="text-[12px] sm:text-[14px] font-normal text-[#828282] font-['Satoshi'] leading-[17px] sm:leading-[19px]" id="1:5162">From $1.55 USD</p>
              </div>
            </div>
          </div>
          
          <div class="bg-[#fdfdfd] rounded-[10px] p-3 shadow-[0px_0px_5px_#00000033] pricing-card" id="1:5164">
            <div class="flex items-center gap-3">
              <img src="../assets/images/img_frame_indigo_800.svg" alt="Australia flag" class="w-[40px] sm:w-[50px] h-[40px] sm:h-[50px]" id="1:5166">
              <div class="flex-1">
                <div class="flex justify-between items-center mb-1">
                  <h3 class="text-[18px] sm:text-[20px] font-bold text-[#000000] font-['Satoshi'] leading-[24px] sm:leading-[27px]" id="1:5197">Australia</h3>
                  <img src="../assets/images/img_vector_gray_500_12.svg" alt="arrow" class="w-[6px] h-[12px]" id="1:5199">
                </div>
                <p class="text-[12px] sm:text-[14px] font-normal text-[#828282] font-['Satoshi'] leading-[17px] sm:leading-[19px]" id="1:5198">From $1 USD</p>
              </div>
            </div>
          </div>
          
          <div class="bg-[#fdfdfd] rounded-[10px] p-4 shadow-[0px_0px_5px_#00000033] pricing-card" id="1:5200">
            <div class="flex items-center gap-3">
              <img src="../assets/images/img_group_red_700.png" alt="Italy flag" class="w-[40px] sm:w-[50px] h-[40px] sm:h-[50px]" id="1:5203">
              <div class="flex-1">
                <div class="flex justify-between items-center mb-1">
                  <h3 class="text-[18px] sm:text-[20px] font-bold text-[#000000] font-['Satoshi'] leading-[24px] sm:leading-[27px]" id="1:5209">Italy</h3>
                  <img src="../assets/images/img_vector_gray_500_12.svg" alt="arrow" class="w-[6px] h-[12px]" id="1:5211">
                </div>
                <p class="text-[12px] sm:text-[14px] font-normal text-[#828282] font-['Satoshi'] leading-[17px] sm:leading-[19px]" id="1:5210">From $1 USD</p>
              </div>
            </div>
          </div>
          
          <!-- Additional Countries Row 3 -->
          <div class="bg-[#fdfdfd] rounded-[10px] p-3 shadow-[0px_0px_5px_#00000033] pricing-card" id="1:5213">
            <div class="flex items-center gap-3">
              <img src="../assets/images/img_layer_1_gray_200_01_50x50.svg" alt="Canada flag" class="w-[40px] sm:w-[50px] h-[40px] sm:h-[50px]" id="1:5215">
              <div class="flex-1">
                <div class="flex justify-between items-center mb-1">
                  <h3 class="text-[18px] sm:text-[20px] font-bold text-[#000000] font-['Satoshi'] leading-[24px] sm:leading-[27px]" id="1:5222">Canada</h3>
                  <img src="../assets/images/img_vector_gray_500_12.svg" alt="arrow" class="w-[6px] h-[12px]" id="1:5224">
                </div>
                <p class="text-[12px] sm:text-[14px] font-normal text-[#828282] font-['Satoshi'] leading-[17px] sm:leading-[19px]" id="1:5223">From $1.8 USD</p>
              </div>
            </div>
          </div>
          
          <div class="bg-[#fdfdfd] rounded-[10px] p-3 shadow-[0px_0px_5px_#00000033] pricing-card" id="1:5225">
            <div class="flex items-center gap-3">
              <img src="../assets/images/img_capa_1_red_700_01.svg" alt="France flag" class="w-[40px] sm:w-[50px] h-[40px] sm:h-[50px]" id="1:5227">
              <div class="flex-1">
                <div class="flex justify-between items-center mb-1">
                  <h3 class="text-[18px] sm:text-[20px] font-bold text-[#000000] font-['Satoshi'] leading-[24px] sm:leading-[27px]" id="1:5236">France</h3>
                  <img src="../assets/images/img_vector_gray_500_12.svg" alt="arrow" class="w-[6px] h-[12px]" id="1:5238">
                </div>
                <p class="text-[12px] sm:text-[14px] font-normal text-[#828282] font-['Satoshi'] leading-[17px] sm:leading-[19px]" id="1:5237">From $1 USD</p>
              </div>
            </div>
          </div>
          
          <div class="bg-[#fdfdfd] rounded-[10px] p-3 shadow-[0px_0px_5px_#00000033] pricing-card" id="1:5239">
            <div class="flex items-center gap-3">
              <img src="../assets/images/img_group_green_a700.svg" alt="Brazil flag" class="w-[40px] sm:w-[50px] h-[40px] sm:h-[50px]" id="1:5241">
              <div class="flex-1">
                <div class="flex justify-between items-center mb-1">
                  <h3 class="text-[18px] sm:text-[20px] font-bold text-[#000000] font-['Satoshi'] leading-[24px] sm:leading-[27px]" id="1:5247">Brazil</h3>
                  <img src="../assets/images/img_vector_gray_500_12.svg" alt="arrow" class="w-[6px] h-[12px]" id="1:5249">
                </div>
                <p class="text-[12px] sm:text-[14px] font-normal text-[#828282] font-['Satoshi'] leading-[17px] sm:leading-[19px]" id="1:5248">From $2.69 USD</p>
              </div>
            </div>
          </div>
          
          <div class="bg-[#fdfdfd] rounded-[10px] p-4 shadow-[0px_0px_5px_#00000033] pricing-card" id="1:5250">
            <div class="flex items-center gap-3">
              <img src="../assets/images/img_g342562.svg" alt="Spain flag" class="w-[40px] sm:w-[50px] h-[40px] sm:h-[50px]" id="1:5254">
              <div class="flex-1">
                <div class="flex justify-between items-center mb-1">
                  <h3 class="text-[18px] sm:text-[20px] font-bold text-[#000000] font-['Satoshi'] leading-[24px] sm:leading-[27px]" id="1:5289">Spain</h3>
                  <img src="../assets/images/img_vector_gray_500_12.svg" alt="arrow" class="w-[6px] h-[12px]" id="1:5291">
                </div>
                <p class="text-[12px] sm:text-[14px] font-normal text-[#828282] font-['Satoshi'] leading-[17px] sm:leading-[19px]" id="1:5290">From $1 USD</p>
              </div>
            </div>
          </div>
        </div>
        
        <!-- See All Button -->
        <div class="text-center">
          <a href="#" class="inline-block text-[16px] sm:text-[18px] font-normal text-[#ffffff] font-['Satoshi'] leading-[22px] sm:leading-[25px] uppercase bg-[#f4633a] rounded-[22px] px-8 py-2 hover:bg-[#e55a33] transition-all" id="1:5292">
            See all
          </a>
        </div>
      </div>
    </section>
    
    <!-- How It Works Section -->
    <section class="w-full py-16 sm:py-20 lg:py-24" id="1_38_150_2134_1140_1084">
      <div class="w-full max-w-[1140px] mx-auto px-4 sm:px-6 lg:px-8">
        
        <!-- Section Header -->
        <div class="text-center mb-12">
          <div class="flex items-center justify-center gap-2 mb-4" id="1:1072">
            <img src="../assets/images/img_group_5911.svg" alt="process icon" class="w-[14px] h-[16px]" id="1:1073">
            <span class="text-[12px] font-medium text-[#000000] font-['Satoshi'] leading-[17px] uppercase" id="1:1076">Connected Easily</span>
          </div>
          <h2 class="text-[28px] sm:text-[32px] lg:text-[35px] font-normal text-[#101010] font-['Satoshi'] leading-[36px] sm:leading-[40px] lg:leading-[43px] capitalize text-center" id="1:1078">
            <span>How It Works:</span>
            <span class="font-bold text-[#f4633a]">Simple Steps</span>
            <span> to Stay connected</span>
          </h2>
        </div>
        
        <!-- Steps Grid -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 lg:gap-12">
          
          <!-- Step 1: Choose Your Plan -->
          <div class="bg-[linear-gradient(180deg,#eeeeee_0%,#ffffff_100%)] border border-[#e5e5e5] rounded-[5px] p-4 relative step-card" id="1_38_151_2300_500_450">
            <!-- Step Number -->
            <div class="absolute top-4 left-6 text-[120px] sm:text-[150px] lg:text-[193px] font-normal text-[#00000011] font-['Satoshi'] leading-[160px] sm:text-[200px] lg:leading-[262px] pointer-events-none" id="1:2770">1</div>
            
            <!-- Content -->
            <div class="relative z-10 pt-16 sm:pt-20 lg:pt-24">
              <!-- Interactive Map/Countries -->
              <div class="mb-8">
                <div class="flex justify-between items-start mb-4">
                  <button class="flex items-center gap-1 bg-[#fdfdfd90] border border-[#00000033] rounded-[3px] px-3 py-1 text-[11px] sm:text-[13px] font-bold text-[#000000] font-['Satoshi'] leading-[16px] sm:leading-[18px] small-flag-bounce" id="1:2772">
                    <img src="../assets/images/img_layer1_gray_800.svg" alt="UK flag" class="w-[12px] sm:w-[14px] h-[12px] sm:h-[14px]">
                    UK
                  </button>
                  <button class="flex items-center gap-1 bg-[#fdfdfd90] border border-[#00000033] rounded-[3px] px-3 py-1 text-[11px] sm:text-[13px] font-bold text-[#000000] font-['Satoshi'] leading-[16px] sm:leading-[18px] small-flag-bounce" id="1:2806">
                    <img src="../assets/images/img_thailand_cvmuvdno_svg.svg" alt="Thailand flag" class="w-[12px] sm:w-[14px] h-[12px] sm:h-[14px] rounded-[6px]">
                    Thailand
                  </button>
                </div>
                
                <!-- Plan Selection Card -->
                <div class="bg-[#ffffff] border border-[#ae43004c] rounded-[3px] p-3 shadow-[0px_0px_5px_#1351d833] max-w-sm ml-auto">
                  <div class="flex justify-between items-center mb-4">
                    <h4 class="text-[16px] sm:text-[19px] font-medium text-[#000000] font-['Satoshi'] leading-[22px] sm:leading-[26px] capitalize" id="1:2858">Premium plan</h4>
                    <span class="text-[18px] sm:text-[20px] font-bold text-[#101010] font-['Satoshi'] leading-[24px] sm:leading-[27px] capitalize" id="1:2859">$3.00</span>
                  </div>
                  <div class="flex justify-end">
                    <button class="bg-[#f4633a] rounded-[3px] px-3 py-1 text-[8px] sm:text-[10px] font-medium text-[#f9fafb] font-['Satoshi'] leading-[12px] sm:leading-[15px] uppercase" id="1:2860">
                      subscribe
                    </button>
                  </div>
                </div>
              </div>
              
              <div class="flex flex-col gap-4">
                <h3 class="text-[22px] sm:text-[26px] font-medium text-[#101010] font-['Satoshi'] leading-[30px] sm:leading-[36px]" id="1:2768">Choose Your Plan</h3>
                <p class="text-[12px] sm:text-[14px] font-normal text-[#454545] font-['Satoshi'] leading-[18px] sm:leading-[22px]" id="1:2769">
                  Find the perfect eSIM plan from our wide range of global and regional options, tailored to keep you connected wherever you travel.
                </p>
              </div>
            </div>
          </div>
          
          <!-- Step 2: Secure Payments -->
          <div class="bg-[linear-gradient(180deg,#eeeeee_0%,#ffffff_100%)] border border-[#e5e5e5] rounded-[5px] p-5 relative step-card" id="1:2863">
            <!-- Step Number -->
            <div class="absolute top-4 right-6 text-[120px] sm:text-[150px] lg:text-[193px] font-normal text-[#00000011] font-['Satoshi'] leading-[160px] sm:text-[200px] lg:leading-[262px] pointer-events-none" id="1:2916">2</div>
            
            <!-- Content -->
            <div class="relative z-10 pt-16 sm:pt-20 lg:pt-24">
              <!-- Payment Interface Mockup -->
              <div class="mb-8 bg-[url('../assets/images/img_group_5900.png')] bg-cover bg-center h-[200px] sm:h-[250px] rounded-lg flex items-end justify-end p-4">
                <img src="../assets/images/img_vector_deep_orange_a200_22x22.svg" alt="payment icon" class="w-[18px] sm:w-[22px] h-[18px] sm:h-[22px] cart-mouse-move" id="1:2912">
              </div>
              
              <div class="flex flex-col gap-4">
                <h3 class="text-[22px] sm:text-[26px] font-medium text-[#101010] font-['Satoshi'] leading-[30px] sm:leading-[36px]" id="1:2914">Secure Payments</h3>
                <p class="text-[12px] sm:text-[14px] font-normal text-[#454545] font-['Satoshi'] leading-[18px] sm:leading-[22px]" id="1:2915">
                  Complete your purchase securely with safe and reliable payment options, ensuring a fast and hassle-free checkout.
                </p>
              </div>
            </div>
          </div>
          
          <!-- Step 3: Scan & Connect -->
          <div class="bg-[linear-gradient(180deg,#eeeeee_0%,#ffffff_100%)] border border-[#e5e5e5] rounded-[5px] p-4 relative step-card scan-step" id="1:2917">
            <!-- Step Number -->
            <div class="absolute top-4 left-6 text-[120px] sm:text-[150px] lg:text-[193px] font-normal text-[#00000011] font-['Satoshi'] leading-[160px] sm:text-[200px] lg:leading-[262px] pointer-events-none" id="1:2921">3</div>
            
            <!-- Content -->
            <div class="relative z-10 pt-16 sm:pt-20 lg:pt-24">
              <!-- QR Code and Setup Illustration -->
              <div class="mb-8 flex justify-center">
                <div class="relative">
                  <img src="../assets/images/img_group_5914.svg" alt="connection line" class="w-full max-w-[200px] sm:max-w-[246px] h-auto mb-4" id="1:3058">
                  <div class="scan-animation cursor-pointer" data-scan="qr">
                    <img src="../assets/images/img_isolation_mode.svg" alt="QR code scan" class="w-full max-w-[200px] sm:max-w-[254px] h-auto rounded-[10px]" id="1:2922">
                  </div>
                </div>
              </div>
              
              <div class="flex flex-col gap-4">
                <h3 class="text-[22px] sm:text-[26px] font-medium text-[#101010] font-['Satoshi'] leading-[30px] sm:leading-[36px]" id="1:2919">Scan & Connect</h3>
                <p class="text-[12px] sm:text-[14px] font-normal text-[#454545] font-['Satoshi'] leading-[18px] sm:leading-[22px]" id="1:2920">
                  Set up your eSIM by scanning the QR code and get connected instantly—no extra SIMs or complicated steps needed.
                </p>
              </div>
            </div>
          </div>
          
          <!-- Step 4: Activate & Go -->
          <div class="bg-[linear-gradient(180deg,#eeeeee_0%,#ffffff_100%)] border border-[#e5e5e5] rounded-[5px] p-4 relative step-card" id="1:3065">
            <!-- Step Number -->
            <div class="absolute top-4 right-6 text-[120px] sm:text-[150px] lg:text-[193px] font-normal text-[#00000011] font-['Satoshi'] leading-[160px] sm:text-[200px] lg:leading-[262px] pointer-events-none" id="1:4755">4</div>
            
            <!-- Content -->
            <div class="relative z-10 pt-16 sm:pt-20 lg:pt-24">
              <!-- Activation Illustration -->
              <div class="mb-8 flex justify-center">
                <div class="relative">
                  <img src="../assets/images/img_group_5907.svg" alt="activation complete" class="w-full max-w-[240px] sm:max-w-[300px] h-auto" id="1:4756">
                  <div class="absolute top-1/2 left-1/2 transform -translate-x-1/2 -translate-y-1/2">
                    <div class="rotate-around w-8 h-8 bg-[#f4633a] rounded-full"></div>
                  </div>
                </div>
              </div>
              
              <div class="flex flex-col gap-4">
                <h3 class="text-[22px] sm:text-[26px] font-medium text-[#101010] font-['Satoshi'] leading-[30px] sm:leading-[36px]" id="1:4753">Activate & Go</h3>
                <p class="text-[12px] sm:text-[14px] font-normal text-[#454545] font-['Satoshi'] leading-[18px] sm:leading-[22px]" id="1:4754">
                  Activate your eSIM in a few steps and enjoy seamless, instant connectivity worldwide, keeping you connected wherever you travel.
                </p>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>
    
    <!-- Feature Overview Section -->
    <section class="w-full py-16 sm:py-20 lg:py-24" id="1_38_150_3319_1140_468">
      <div class="w-full max-w-[1140px] mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex flex-col lg:flex-row items-start gap-12 lg:gap-16">
          
          <!-- Left Content - Constant -->
          <div class="lg:w-2/5 lg:sticky lg:top-20">
            <div class="flex items-center gap-2 mb-5" id="1:4837">
              <img src="../assets/images/img_group_5911.svg" alt="feature icon" class="w-[14px] h-[16px]" id="1:4838">
              <span class="text-[12px] font-medium text-[#000000] font-['Satoshi'] leading-[17px] uppercase" id="1:4841">Feature Overview</span>
            </div>
            <h2 class="text-[28px] sm:text-[32px] lg:text-[35px] font-normal text-[#101010] font-['Satoshi'] leading-[36px] sm:leading-[40px] lg:leading-[45px] capitalize" id="1:4842">
              <span>Travel </span>
              <span class="font-bold text-[#f4633a]">Free,</span>
              <span><br>Let Go of Every Worry</span>
            </h2>
          </div>
          
          <!-- Right Content - Scrollable Features -->
          <div class="lg:w-3/5 scrollable-content" id="1:4843">
            
            <!-- Feature 1 - Expanded -->
            <div class="bg-[#f9fafb] border border-[#e5e7eb] rounded-[10px] p-3 sm:p-4 mb-5 feature-overview-card" id="1:4844">
              <div class="flex items-center gap-5">
                <img src="../assets/images/img_layer_1_white_a700.png" alt="time saving icon" class="w-[40px] sm:w-[50px] h-[40px] sm:h-[50px]" id="1:4849">
                <div class="flex-1">
                  <h3 class="text-[18px] sm:text-[20px] font-bold text-[#000000] font-['Satoshi'] leading-[24px] sm:leading-[27px] mb-2" id="1:4859">Save Time, Avoid the Hassle</h3>
                  <p class="text-[12px] sm:text-[14px] font-normal text-[#828282] font-['Satoshi'] leading-[16px] sm:leading-[18px]" id="1:4860">
                    Stay connected the easy way — our fast, seamless eSIM service eliminates the hassle and keeps you online wherever you go.
                  </p>
                </div>
              </div>
            </div>
            
            <!-- Feature 2 -->
            <div class="bg-[#f9fafb] border border-[#e5e7eb] rounded-[10px] p-4 mb-5 feature-overview-card" id="1:4861">
              <div class="flex items-center gap-5">
                <img src="../assets/images/img_group_gray_200.png" alt="smart plans icon" class="w-[30px] sm:w-[38px] h-[40px] sm:h-[50px]" id="1:4863">
                <div class="flex-1">
                  <h3 class="text-[18px] sm:text-[20px] font-bold text-[#000000] font-['Satoshi'] leading-[24px] sm:leading-[27px] mb-2" id="1:4868">Smart Plans, No Roaming</h3>
                  <p class="text-[12px] sm:text-[14px] font-normal text-[#828282] font-['Satoshi'] leading-[16px] sm:leading-[18px]" id="1:4869">
                    Get unbeatable prices and hassle-free connectivity — no roaming worries, just smooth connections wherever you go.
                  </p>
                </div>
              </div>
            </div>
            
            <!-- Feature 3 -->
            <div class="bg-[#f9fafb] border border-[#e5e7eb] rounded-[10px] p-4 mb-5 feature-overview-card" id="1:4870">
              <div class="flex items-center gap-5">
                <img src="../assets/images/img_group_5922.png" alt="device compatibility icon" class="w-[32px] sm:w-[40px] h-[40px] sm:h-[50px]" id="1:4872">
                <div class="flex-1">
                  <h3 class="text-[18px] sm:text-[20px] font-bold text-[#000000] font-['Satoshi'] leading-[24px] sm:leading-[27px] mb-2" id="1:4878">Ready to Go on Any Device</h3>
                  <p class="text-[12px] sm:text-[14px] font-normal text-[#828282] font-['Satoshi'] leading-[16px] sm:leading-[18px]" id="1:4879">
                    With an eSIM-compatible device, you'll experience effortless connectivity and smooth performance across all your gadgets.
                  </p>
                </div>
              </div>
            </div>
            
            <!-- Feature 4 -->
            <div class="bg-[#f9fafb] border border-[#e5e7eb] rounded-[10px] p-4 mb-5 feature-overview-card" id="1:4880">
              <div class="flex items-start gap-5">
                <img src="../assets/images/img_frame_gray_200_50x50.png" alt="eco friendly icon" class="w-[40px] sm:w-[50px] h-[40px] sm:h-[50px] mt-3" id="1:4882">
                <div class="flex-1">
                  <h3 class="text-[18px] sm:text-[20px] font-bold text-[#000000] font-['Satoshi'] leading-[24px] sm:leading-[27px] mb-2" id="1:4887">Go Green — Better for the Planet</h3>
                  <p class="text-[12px] sm:text-[14px] font-normal text-[#828282] font-['Satoshi'] leading-[16px] sm:leading-[18px]" id="1:4888">
                    Our eSIMs are eco-friendly and completely plastic-free, keeping you connected while supporting a greener future.
                  </p>
                </div>
              </div>
            </div>
            
            <!-- Additional Feature Cards for Scrolling -->
            <div class="bg-[#f9fafb] border border-[#e5e7eb] rounded-[10px] p-4 mb-5 feature-overview-card">
              <div class="flex items-center gap-5">
                <div class="w-[40px] sm:w-[50px] h-[40px] sm:h-[50px] bg-[#f4633a] rounded-lg flex items-center justify-center">
                  <span class="text-white font-bold text-lg">24</span>
                </div>
                <div class="flex-1">
                  <h3 class="text-[18px] sm:text-[20px] font-bold text-[#000000] font-['Satoshi'] leading-[24px] sm:leading-[27px] mb-2">24/7 Support</h3>
                  <p class="text-[12px] sm:text-[14px] font-normal text-[#828282] font-['Satoshi'] leading-[16px] sm:leading-[18px]">
                    Get round-the-clock support from our expert team whenever you need assistance with your eSIM connection.
                  </p>
                </div>
              </div>
            </div>
            
            <div class="bg-[#f9fafb] border border-[#e5e7eb] rounded-[10px] p-4 mb-5 feature-overview-card">
              <div class="flex items-center gap-5">
                <div class="w-[40px] sm:w-[50px] h-[40px] sm:h-[50px] bg-[#f4633a] rounded-lg flex items-center justify-center">
                  <span class="text-white font-bold text-lg">⚡</span>
                </div>
                <div class="flex-1">
                  <h3 class="text-[18px] sm:text-[20px] font-bold text-[#000000] font-['Satoshi'] leading-[24px] sm:leading-[27px] mb-2">Lightning Fast Speed</h3>
                  <p class="text-[12px] sm:text-[14px] font-normal text-[#828282] font-['Satoshi'] leading-[16px] sm:leading-[18px]">
                    Experience ultra-fast data speeds with our premium network partners across all supported countries.
                  </p>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>
    
    <!-- Testimonials Section -->
    <section class="w-full py-16 sm:py-20 lg:py-24 bg-[linear-gradient(180deg,#ffffff_0%,#e3e3e3_50%,#ffffff_100%)]" id="1_38_0_3837_1440_490">
      <div class="w-full max-w-[1140px] mx-auto px-4 sm:px-6 lg:px-8">
        
        <!-- Section Header -->
        <div class="text-center mb-12">
          <div class="flex items-center justify-center gap-2 mb-4" id="1:847">
            <img src="../assets/images/img_group_5911.svg" alt="testimonials icon" class="w-[14px] h-[16px]" id="1:848">
            <span class="text-[12px] font-medium text-[#000000] font-['Satoshi'] leading-[17px] uppercase" id="1:851">Testimonials</span>
          </div>
          <h2 class="text-[28px] sm:text-[32px] lg:text-[35px] font-normal text-[#101010] font-['Satoshi'] leading-[36px] sm:leading-[40px] lg:leading-[43px] capitalize text-center" id="1:853">
            <span>Our Happy </span>
            <span class="font-bold text-[#f4633a]">Clients</span>
          </h2>
        </div>
        
        <!-- Testimonials Grid -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
          
          <!-- Testimonial 1 -->
          <div class="bg-[#f4f4f6] rounded-[12px] p-6 testimonial-card" id="1:857">
            <p class="text-[12px] sm:text-[14px] font-normal text-[#020203] font-['Satoshi'] leading-[16px] sm:leading-[18px] mb-6" id="1:859">
              "Bloomr always asked good questions for<br>our projects and helped us execute them at<br>a high level, top work!."
            </p>
            <div class="flex items-center gap-3">
              <img src="../assets/images/img_670e85fe14e5634.png" alt="Robert profile" class="w-[36px] h-[36px] rounded-[18px]" id="1:861">
              <div>
                <h4 class="text-[12px] font-bold text-[#020203] font-['Satoshi'] leading-[17px]" id="1:866">Robert</h4>
                <p class="text-[12px] font-light text-[#020203] font-['Satoshi'] leading-[17px]" id="1:868">HR Manager at etc.venues</p>
              </div>
            </div>
          </div>
          
          <!-- Testimonial 2 - Featured -->
          <div class="bg-[#f1f1f1] border border-[#f4633a] rounded-[20px] p-1 testimonial-card" id="1_38_529_3995_382_214">
            <div class="bg-[#f4f4f6] rounded-[16px] p-8 shadow-[0px_0px_10px_#00000019]">
              <p class="text-[16px] sm:text-[18px] font-normal text-[#020203] font-['Satoshi'] leading-[20px] sm:leading-[24px] mb-8" id="1:871">
                "Bloomr always asked good questions for<br>our projects and helped us execute them at a high level, top work!."
              </p>
              <div class="flex items-center gap-4">
                <img src="../assets/images/img_670e85fe14e5634_48x48.png" alt="Alice profile" class="w-[48px] h-[48px] rounded-[24px]" id="1:873">
                <div>
                  <h4 class="text-[16px] font-bold text-[#020203] font-['Satoshi'] leading-[22px]" id="1:876">Alice</h4>
                  <p class="text-[16px] font-normal text-[#020203] font-['Satoshi'] leading-[22px]" id="1:878">HR Manager at etc.venues</p>
                </div>
              </div>
            </div>
          </div>
          
          <!-- Testimonial 3 -->
          <div class="bg-[#f4f4f6] rounded-[12px] p-6 testimonial-card" id="1:879">
            <p class="text-[12px] sm:text-[14px] font-normal text-[#020203] font-['Satoshi'] leading-[16px] sm:leading-[18px] mb-6" id="1:881">
              "Bloomr always asked good questions for<br>our projects and helped us execute them at<br>a high level, top work!."
            </p>
            <div class="flex items-center gap-3">
              <img src="../assets/images/img_670e85fe14e5634.png" alt="Alan profile" class="w-[36px] h-[36px] rounded-[18px]" id="1:883">
              <div>
                <h4 class="text-[12px] font-bold text-[#020203] font-['Satoshi'] leading-[17px]" id="1:887">Alan</h4>
                <p class="text-[12px] font-light text-[#020203] font-['Satoshi'] leading-[17px]" id="1:889">HR Manager at etc.venues</p>
              </div>
            </div>
          </div>
        </div>
        
        <!-- Profile Images Row -->
        <div class="flex justify-center items-center gap-2 relative">
          <img src="../assets/images/img_tab_raghav_pavaman.png" alt="client profile" class="w-[32px] sm:w-[38px] h-[32px] sm:h-[38px] rounded-full avatar-selector" id="1:892" data-testimonial="0">
          <img src="../assets/images/img_kain_kyel_seo.png" alt="client profile" class="w-[30px] sm:w-[36px] h-[30px] sm:h-[36px] rounded-[18px] avatar-selector active" id="1:896" data-testimonial="1">
          <img src="../assets/images/img_tab_raghav_pavaman.png" alt="client profile" class="w-[32px] sm:w-[38px] h-[32px] sm:h-[38px] rounded-full avatar-selector" id="1:898" data-testimonial="2">
          <img src="../assets/images/img_tab_raghav_pavaman.png" alt="client profile" class="w-[32px] sm:w-[38px] h-[32px] sm:h-[38px] rounded-full avatar-selector" id="1:902" data-testimonial="3">
          <img src="../assets/images/img_tab_raghav_pavaman.png" alt="client profile" class="w-[32px] sm:w-[38px] h-[32px] sm:h-[38px] rounded-full avatar-selector" id="1:906" data-testimonial="4">
          
          <!-- Testimonial Popup -->
          <div class="testimonial-popup" id="testimonialPopup">
            <p class="text-sm font-medium text-[#020203] mb-2">John Doe</p>
            <p class="text-xs text-[#666] mb-3">CEO, Tech Company</p>
            <p class="text-xs text-[#020203]">"Amazing service! Highly recommended for travelers."</p>
          </div>
        </div>
      </div>
    </section>
    
    <!-- FAQ Section -->
    <section class="w-full py-16 sm:py-20 lg:py-24" id="1_38_0_4377_1440_748">
      <div class="w-full max-w-[1140px] mx-auto px-4 sm:px-6 lg:px-8">
        
        <!-- Section Header -->
        <div class="text-center mb-12">
          <div class="flex items-center justify-center gap-2 mb-4" id="1:4892">
            <img src="../assets/images/img_group_5911.svg" alt="FAQ icon" class="w-[14px] h-[16px]" id="1:4893">
            <span class="text-[12px] font-medium text-[#000000] font-['Satoshi'] leading-[17px] uppercase" id="1:4896">FAQ</span>
          </div>
          <h2 class="text-[28px] sm:text-[32px] lg:text-[35px] font-normal text-[#101010] font-['Satoshi'] leading-[36px] sm:leading-[40px] lg:leading-[43px] capitalize text-center" id="1:4898">
            <span>Everything You Need to Know About </span>
            <span class="font-bold text-[#f4633a]">Our Services</span>
          </h2>
        </div>
        
        <!-- FAQ Items -->
        <div class="max-w-4xl mx-auto space-y-5">
          
          <!-- FAQ Item 1 - Expanded -->
          <div class="bg-[#ffffff] border border-[#7f7f7f] rounded-[12px] p-4 faq-item faq-expanded" id="1:4920" data-expanded="true">
            <div class="flex justify-between items-center mb-2 cursor-pointer faq-header">
              <h3 class="text-[16px] sm:text-[18px] font-medium text-[#2d2d2d] font-['Satoshi'] leading-[22px] sm:leading-[25px] pr-4" id="1:4922">
                What is an eSIM, and how is it different from a traditional SIM card?
              </h3>
              <div class="faq-toggle w-[24px] h-[24px] flex items-center justify-center">
                <span class="text-2xl text-[#f4633a] font-bold">×</span>
              </div>
            </div>
            <div class="faq-content expanded">
              <p class="text-[14px] sm:text-[16px] font-normal text-[#545454] font-['Satoshi'] leading-[20px] sm:leading-[24px]" id="1:4929">
                An eSIM, or embedded SIM, digitally stores your mobile network information on compatible devices. Unlike traditional SIM cards, it doesn't need to be physically inserted or swapped when changing phones. Instead, you can easily activate your new device's eSIM for instant connectivity without using a physical card.
              </p>
            </div>
          </div>
          
          <!-- FAQ Item 2 -->
          <div class="bg-[#ffffff] border border-[#eaeaea] rounded-[12px] p-5 faq-item" id="1:4930">
            <div class="flex justify-between items-center cursor-pointer faq-header">
              <h3 class="text-[16px] sm:text-[18px] font-medium text-[#2d2d2d] font-['Satoshi'] leading-[22px] sm:leading-[25px] pr-4" id="1:4932">
                How easily can you switch between multiple SIM profiles?
              </h3>
              <div class="faq-toggle w-[24px] h-[24px] flex items-center justify-center">
                <span class="text-2xl text-[#666] font-bold">+</span>
              </div>
            </div>
            <div class="faq-content">
              <p class="text-[14px] sm:text-[16px] font-normal text-[#545454] font-['Satoshi'] leading-[20px] sm:leading-[24px] mt-3">
                Switching between SIM profiles is incredibly easy with eSIM technology. You can manage multiple profiles through your device settings without any physical SIM card swapping.
              </p>
            </div>
          </div>
          
          <!-- FAQ Item 3 -->
          <div class="bg-[#ffffff] border border-[#eaeaea] rounded-[12px] p-5 faq-item" id="1:4940">
            <div class="flex justify-between items-center cursor-pointer faq-header">
              <h3 class="text-[16px] sm:text-[18px] font-medium text-[#2d2d2d] font-['Satoshi'] leading-[22px] sm:leading-[25px] pr-4" id="1:4942">
                How convenient is it to switch between multiple SIM profiles?
              </h3>
              <div class="faq-toggle w-[24px] h-[24px] flex items-center justify-center">
                <span class="text-2xl text-[#666] font-bold">+</span>
              </div>
            </div>
            <div class="faq-content">
              <p class="text-[14px] sm:text-[16px] font-normal text-[#545454] font-['Satoshi'] leading-[20px] sm:leading-[24px] mt-3">
                It's extremely convenient! You can switch between different carriers and plans instantly through your device settings, making it perfect for international travel.
              </p>
            </div>
          </div>
          
          <!-- FAQ Item 4 -->
          <div class="bg-[#ffffff] border border-[#eaeaea] rounded-[12px] p-5 faq-item" id="1:4950">
            <div class="flex justify-between items-center cursor-pointer faq-header">
              <h3 class="text-[16px] sm:text-[18px] font-medium text-[#2d2d2d] font-['Satoshi'] leading-[22px] sm:leading-[25px] pr-4" id="1:4952">
                How many eSIMs can my phone store?
              </h3>
              <div class="faq-toggle w-[24px] h-[24px] flex items-center justify-center">
                <span class="text-2xl text-[#666] font-bold">+</span>
              </div>
            </div>
            <div class="faq-content">
              <p class="text-[14px] sm:text-[16px] font-normal text-[#545454] font-['Satoshi'] leading-[20px] sm:leading-[24px] mt-3">
                Most modern smartphones can store between 5-20 eSIM profiles, depending on the device model. You can have multiple profiles but typically use only one or two at a time.
              </p>
            </div>
          </div>
          
          <!-- FAQ Item 5 -->
          <div class="bg-[#ffffff] border border-[#eaeaea] rounded-[12px] p-3 faq-item" id="1:4960">
            <div class="flex justify-between items-start cursor-pointer faq-header">
              <h3 class="text-[16px] sm:text-[18px] font-medium text-[#2d2d2d] font-['Satoshi'] leading-[22px] sm:leading-[25px] pr-4 flex-1" id="1:4962">
                When does the validity period of my eSIM begin?
              </h3>
              <div class="faq-toggle w-[24px] h-[24px] flex items-center justify-center mt-1">
                <span class="text-2xl text-[#666] font-bold">+</span>
              </div>
            </div>
            <div class="faq-content">
              <p class="text-[14px] sm:text-[16px] font-normal text-[#545454] font-['Satoshi'] leading-[20px] sm:leading-[24px] mt-3">
                The validity period typically begins when you first connect to a mobile network using your eSIM, not when you purchase or install it.
              </p>
            </div>
          </div>
          
          <!-- FAQ Item 6 -->
          <div class="bg-[#ffffff] border border-[#eaeaea] rounded-[12px] p-5 faq-item" id="1:4970">
            <div class="flex justify-between items-center cursor-pointer faq-header">
              <h3 class="text-[16px] sm:text-[18px] font-medium text-[#2d2d2d] font-['Satoshi'] leading-[22px] sm:leading-[25px] pr-4" id="1:4972">
                I have deleted my eSIM. Could you please issue a new one or process a refund?
              </h3>
              <div class="faq-toggle w-[24px] h-[24px] flex items-center justify-center">
                <span class="text-2xl text-[#666] font-bold">+</span>
              </div>
            </div>
            <div class="faq-content">
              <p class="text-[14px] sm:text-[16px] font-normal text-[#545454] font-['Satoshi'] leading-[20px] sm:leading-[24px] mt-3">
                If you accidentally delete your eSIM, please contact our support team. We can help restore access or provide a replacement based on our terms and conditions.
              </p>
            </div>
          </div>
          
          <!-- FAQ Item 7 -->
          <div class="bg-[#ffffff] border border-[#eaeaea] rounded-[12px] p-5 faq-item" id="1:4980">
            <div class="flex justify-between items-center cursor-pointer faq-header">
              <h3 class="text-[16px] sm:text-[18px] font-medium text-[#2d2d2d] font-['Satoshi'] leading-[22px] sm:leading-[25px] pr-4" id="1:4982">
                Which payment methods are accepted?
              </h3>
              <div class="faq-toggle w-[24px] h-[24px] flex items-center justify-center">
                <span class="text-2xl text-[#666] font-bold">+</span>
              </div>
            </div>
            <div class="faq-content">
              <p class="text-[14px] sm:text-[16px] font-normal text-[#545454] font-['Satoshi'] leading-[20px] sm:leading-[24px] mt-3">
                We accept major credit cards (Visa, MasterCard, American Express), PayPal, Apple Pay, Google Pay, and various digital payment methods for your convenience.
              </p>
            </div>
          </div>
        </div>
      </div>
    </section>
@endsection
