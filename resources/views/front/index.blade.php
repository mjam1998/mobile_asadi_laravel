@extends('front.layout.master')


@section('meta_title', 'فروشگاه آقای صفر تا صد | تجهیزات تاسیسات')
@section('meta_description', 'خرید آنلاین تجهیزات تاسیسات، لوله، شیرآلات و اتصالات با بهترین قیمت و ارسال سریع از فروشگاه آقای صفر تا صد')
@section('meta_keywords', 'تجهیزات تاسیسات، خرید لوله، شیرآلات، اتصالات، فروشگاه تاسیسات اصفهان')

@push('canonical')
    <link rel="canonical" href="{{ route('home') }}">
@endpush




@section('content')
    <!-- SLIDER SECTION -->
    <section class="w-full transition-colors duration-500" >
        <div class="w-full px-4 sm:px-6 lg:px-8">
            <!--Slider-->
            <div class="relative group overflow-hidden rounded-2xl sm:rounded-3xl lg:rounded-[2.5rem]">

                <div class="swiper mainHeroSwiper h-full min-h-[320px] sm:min-h-[400px] lg:min-h-[500px]" >
                    <div class="swiper-wrapper" >
                        @foreach($sliders as $slider)
                            <div class="swiper-slide relative">
                                <!-- اضافه شدن pointer-events-none -->
                                <div class="absolute inset-0 bg-gradient-to-t from-black/20 to-transparent pointer-events-none z-10"></div>

                                <!-- اضافه شدن کلاس‌ها برای پر کردن کل فضای اسلاید -->
                                <a href="{{$slider->url}}" class="block w-full h-full relative z-20">
                                    <img src="{{asset('banners/'.$slider->image)}}" alt="{{$slider->image_alt}}" title="{{$slider->image_title}}" class="w-full h-full object-cover">
                                </a>
                            </div>
                        @endforeach



                    </div>
                    <div class="absolute bottom-4 left-4 sm:bottom-8 sm:left-8 flex gap-2 sm:gap-3 z-10">
                        <div class="swiper-button-prev-custom w-10 h-10 sm:w-12 sm:h-12 rounded-full bg-white/20 backdrop-blur-md border border-white/30 text-white flex items-center justify-center cursor-pointer hover:bg-white hover:text-blue-600 transition-all">
                            <svg class="w-4 h-4 sm:w-5 sm:h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 5l7 7-7 7"/>
                            </svg>
                        </div>
                        <div class="swiper-button-next-custom w-10 h-10 sm:w-12 sm:h-12 rounded-full bg-white/20 backdrop-blur-md border border-white/30 text-white flex items-center justify-center cursor-pointer hover:bg-white hover:text-blue-600 transition-all">
                            <svg class="w-4 h-4 sm:w-5 sm:h-5 rotate-180" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 5l7 7-7 7"/>
                            </svg>
                        </div>
                    </div>
                    <div class="swiper-pagination !bottom-4 sm:!bottom-8 !right-4 sm:!right-8 !left-auto !w-auto"></div>
                </div>
            </div>
        </div>
    </section>


    <!-- END SLIDER SECTION -->
    <!-- CATEGORY SECTION -->
    <section class="relative overflow-hidden py-16 transition-colors duration-700">
        <div class="container relative z-10">
            <!-- Header -->
            <div class="flex items-end justify-between mb-10 gap-4 flex-wrap">
                <div class="flex items-center gap-6">
                    <div class="relative group">
                        <div class="relative w-16 h-16 bg-white dark:bg-black border border-gray-100 dark:border-blue-500/40 rounded-[1.8rem] flex items-center justify-center text-blue-600 shadow-2xl">
                            <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"></path>
                            </svg>
                        </div>
                    </div>
                    <div>
                        <h2 class="text-3xl font-black text-gray-900 dark:text-white tracking-tight">دسته‌بندی‌ها</h2>
                        <p class="text-[10px] font-black text-blue-500 uppercase tracking-[0.4em] mt-2 flex items-center gap-2">
                            <span class="w-8 h-[2px] bg-blue-500/30"></span>
                            Categories
                        </p>
                    </div>
                </div>
                <a href="{{route('search')}}" class="group/link relative overflow-hidden px-8 py-3.5 rounded-2xl transition-all duration-500 flex items-center gap-3 bg-white/40 backdrop-blur-md border border-gray-200 text-gray-800 hover:border-blue-500/50 hover:text-white dark:bg-white/[0.03] dark:border-white/10 dark:text-gray-300 dark:hover:text-white">
                    <span class="absolute inset-0 bg-blue-600 translate-y-full group-hover/link:translate-y-0 transition-transform duration-500 ease-out"></span>
                    <span class="relative z-10 text-[13px] font-black tracking-tight">مشاهده تمامی محصولات</span>
                    <div class="relative z-10 w-5 h-5 flex items-center justify-center bg-blue-600/10 dark:bg-white/5 rounded-lg group-hover/link:bg-white/20 transition-colors">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M15 19l-7-7 7-7"/>
                        </svg>
                    </div>
                </a>
            </div>
            <!-- Filter Buttons -->
            <div class="flex gap-3 mb-6 overflow-x-auto pb-2">
                @foreach($superCategories as $index=>$superCategory)
                    <button
                        class="category-filter-btn px-4 py-2 rounded-lg whitespace-nowrap
    {{ $index === 0 ? 'active bg-blue-600 text-white' : 'bg-gray-200 text-gray-700' }}"
                        data-category="{{$superCategory->id}}">
                        {{$superCategory->name}}
                    </button>

                @endforeach

            </div>
            <!-- Category Slider -->
            <div class="swiper categorySwiper !overflow-visible">
                <div class="swiper-wrapper">
                    @foreach($superCategories as $superCategory)
                        @foreach($superCategory->categories as $category)
                            <div class="swiper-slide h-auto p-2" data-category="{{ $superCategory->id }}">
                                <a href="{{ route('category', ['slug' => $category->slug]) }}"
                                   class="group relative flex flex-col items-center">
                                    <div class="relative w-full aspect-square max-w-[200px] flex items-center justify-center mb-6">
                                        <div class="absolute inset-0 bg-white/60 dark:bg-white/[0.03] backdrop-blur-2xl rounded-[3rem] border border-white dark:border-white/10 shadow-[0_20px_40px_-15px_rgba(0,0,0,0.05)] transition-all duration-700 group-hover:-translate-y-4 group-hover:bg-white/80 dark:group-hover:bg-white/[0.07] group-hover:shadow-2xl group-hover:shadow-primary/20 group-hover:border-primary/30"></div>
                                        <div class="relative z-10 p-2 flex flex-col items-center transition-transform duration-700 group-hover:scale-110">
                                            <div class="absolute inset-0 bg-primary/20 blur-[30px] rounded-full opacity-0 group-hover:opacity-100 transition-opacity"></div>
                                            <img src="{{ asset('category/' . $category->image) }}"
                                                 alt="{{ $category->image_alt }}"
                                                 title="{{ $category->image_title }}"
                                                 class="relative z-10 w-24 h-24 object-contain drop-shadow-2xl">
                                        </div>
                                    </div>
                                    <span class="text-[13px] font-black text-gray-500 dark:text-gray-400 group-hover:text-gray-900 dark:group-hover:text-white transition-colors duration-300">
                            {{ $category->name }}
                        </span>
                                    <div class="mt-4 w-1.5 h-1.5 bg-primary rounded-full opacity-0 group-hover:opacity-100 group-hover:scale-[3] transition-all duration-500"></div>
                                </a>
                            </div>
                        @endforeach
                    @endforeach
                </div>
            </div>




            <!-- Navigation Buttons -->
            <div class="flex justify-center gap-6 mt-12">
                <div class="swiper-cat-prev w-14 h-14 rounded-2xl bg-white/50 dark:bg-white/5 dark:text-white border border-white dark:border-white/10 flex items-center justify-center cursor-pointer hover:bg-blue-600 hover:text-white transition-all shadow-lg group">
                    <svg class="w-6 h-6 transition-transform group-hover:scale-110" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 5l7 7-7 7"/>
                    </svg>
                </div>
                <div class="swiper-cat-next w-14 h-14 rounded-2xl bg-white/50 dark:bg-white/5 dark:text-white border border-white dark:border-white/10 flex items-center justify-center cursor-pointer hover:bg-blue-600 hover:text-white transition-all shadow-lg group">
                    <svg class="w-6 h-6 transition-transform group-hover:scale-110" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M15 19l-7-7 7-7"/>
                    </svg>
                </div>
            </div>
        </div>
    </section>
    <!-- END CATEGORY SECTION -->

    <!--GOLDEN TIME SECTION-->
    <section class="overflow-hidden dark:bg-[#030712] transition-colors duration-500">
        <div class="container">
            <div class="relative bg-white/40 dark:bg-white/[0.02] backdrop-blur-3xl rounded-[2rem] sm:rounded-[4rem] p-1 sm:p-2 overflow-hidden border border-white/80 dark:border-white/10 shadow-2xl shadow-secondary-500/5">
                <div class="absolute top-0 left-0 w-full h-full pointer-events-none overflow-hidden rounded-[2rem] sm:rounded-[4rem]">
                    <div class="absolute -top-1/4 -right-1/4 w-[60%] h-[60%] bg-secondary-500/10 dark:bg-secondary-500/20 rounded-full blur-[120px] "></div>
                    <div class="absolute -bottom-1/4 -left-1/4 w-[60%] h-[60%] bg-blue-500/10 dark:bg-blue-600/10 rounded-full blur-[120px]"></div>
                </div>
                <div class="relative z-10 flex flex-col lg:flex-row items-stretch">
                    <div class="w-full lg:w-1/3 xl:w-1/4 p-6 sm:p-10 flex flex-col justify-between border-b lg:border-b-0 lg:border-l border-gray-100 dark:border-white/5">
                        <div>
                            <div class="flex items-center gap-3 mb-8">
                                <span class="flex h-4 w-4 relative">
                                    <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-red-400 opacity-75"></span>
                                    <span class="relative inline-flex rounded-full h-4 w-4 bg-red-500 shadow-[0_0_10px_rgba(239,68,68,0.5)]"></span>
                                </span>
                                <span class="text-red-500 dark:text-red-400 text-[11px] font-black uppercase tracking-[0.3em]">Special Offers</span>
                            </div>
                            <h2 class="text-5xl font-black text-gray-900 dark:text-white leading-[1.2] mb-6">
                                تایم <br>
                                <span class="relative">
                                    <span class="relative z-10 text-transparent bg-clip-text bg-gradient-to-l from-secondary-400 to-secondary-600">طلایی</span>
                                    <span class="absolute bottom-2 right-0 w-full h-3 bg-secondary-500/20 -rotate-2"></span>
                                </span>
                            </h2>
                            <p class="text-gray-500 dark:text-gray-400 text-sm leading-8 mb-10 font-medium">محصولات منتخب با تخفیف‌های باورنکردنی؛ فقط تا پایان زمان باقی‌مانده!
                            </p>
                        </div>
                        <div class="bg-black/5 dark:bg-white/5 backdrop-blur-xl rounded-[2.5rem] p-8 border border-black/5 dark:border-white/10 shadow-inner" dir="ltr">
                            <div class="flex flex-row-reverse justify-between items-center text-center" id="golden-timer" data-countdown-end="{{ $goldenEndsAt }}">
                                <div class="timer-block">
                                    <span data-unit="seconds" class="text-3xl font-black text-gray-900 dark:text-secondary-400 tracking-tighter">۰۰</span>
                                    <span class="text-[8px] text-gray-400 font-black uppercase mt-1">ثانیه</span>
                                </div>
                                <span class="text-secondary-500 font-black animate-pulse text-2xl mb-4">:</span>
                                <div class="timer-block">
                                    <span data-unit="minutes" class="text-3xl font-black text-gray-900 dark:text-secondary-400 tracking-tighter">۰۰</span>
                                    <span class="text-[8px] text-gray-400 font-black uppercase mt-1">دقیقه</span>
                                </div>
                                <span class="text-secondary-500 font-black animate-pulse text-2xl mb-4">:</span>
                                <div class="timer-block">
                                    <span data-unit="hours" class="text-3xl font-black text-gray-900 dark:text-secondary-400 tracking-tighter">۰۰</span>
                                    <span class="text-[8px] text-gray-400 font-black uppercase mt-1">ساعت</span>
                                </div>
                            </div>
                        </div>
                        <a href="{{ route('search', ['golden' => 1]) }}" class="mt-10 flex items-center justify-center gap-2 py-4 bg-gray-900 dark:bg-white text-white dark:text-gray-900 rounded-[2rem] font-black text-sm hover:scale-105 transition-all shadow-xl">
                            <span>مشاهده همه</span>
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-width="2.5" d="M17 8l4 4m0 0l-4 4m4-4H3"/>
                            </svg>
                        </a>
                    </div>
                    <div class="w-full lg:w-2/3 xl:w-3/4 p-3 sm:p-8 lg:p-14 overflow-hidden">
                        <div class="swiper incredibleSwiper !overflow-visible">
                            <div class="swiper-wrapper">
                                @forelse($goldenProducts as $product)
                                    @php
                                        $subProduct = $product->subProducts->first();
                                        $basePrice = $subProduct ? $subProduct->price : $product->price;
                                        $discountAmount = $subProduct ? $subProduct->discount : $product->discount;
                                        $finalPrice = $discountAmount > 0 ? $basePrice - $discountAmount : $basePrice;
                                        $discountPercent = ($discountAmount > 0 && $basePrice > 0) ? round($discountAmount * 100 / $basePrice) : 0;
                                        $productImage = $product->image ? asset('product/'.$product->image) : asset('category/'.$product->category->image);
                                    @endphp
                                    <div class="swiper-slide h-auto">
                                        <div class="group relative h-full pt-10">
                                            <div class="absolute inset-0 bg-white/60 dark:bg-white/[0.03] backdrop-blur-2xl rounded-[3.5rem] border border-white dark:border-white/10 shadow-xl transition-all duration-500 group-hover:border-secondary-400/50 group-hover:shadow-secondary-500/10"></div>
                                            <div class="relative p-5 sm:p-8 flex flex-col h-full z-10 transition-transform duration-500 group-hover:-translate-y-4">
                                                @if($discountPercent > 0)
                                                    <div class="absolute -top-4 -right-2 z-20">
                                                        <div class="bg-gradient-to-br from-secondary-400 to-secondary-600 text-white text-[11px] font-black w-12 h-12 rounded-2xl flex items-center justify-center shadow-lg shadow-secondary-500/40 rotate-12 group-hover:rotate-0 transition-transform">{{ $discountPercent }}٪
                                                        </div>
                                                    </div>
                                                @endif
                                                <div class="relative mb-8 flex items-center justify-center">
                                                    <div class="absolute w-32 h-32 bg-secondary-500/20 blur-[50px] rounded-full opacity-0 group-hover:opacity-100 transition-opacity"></div>
                                                    <a href="{{ route('product.detail', $product->slug) }}" class="relative z-10 block">
                                                        <img src="{{ $productImage }}" class="relative z-10 w-full h-36 sm:h-48 object-contain transition-all duration-700 group-hover:scale-110 group-hover:-rotate-3" alt="{{ $product->image_alt }}" title="{{ $product->image_title }}">
                                                    </a>
                                                    <div class="absolute top-0 left-0 z-20 flex flex-col gap-3 opacity-0 group-hover:opacity-100 -translate-x-4 group-hover:translate-x-0 transition-all duration-500">
                                                        <a href="{{ route('product.detail', $product->slug) }}" class="w-10 h-10 bg-white/90 dark:bg-gray-900/90 backdrop-blur-xl text-gray-900 dark:text-white rounded-xl flex items-center justify-center shadow-sm border border-white dark:border-gray-700 hover:bg-secondary-500 dark:hover:bg-secondary-500 hover:text-white transition-all">
                                                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
                                                            </svg>
                                                        </a>
                                                    </div>
                                                </div>
                                                <div class="mb-2">
                                                    @include('partials.condition-badge', ['condition' => $product->condition])
                                                </div>
                                                <a href="{{ route('product.detail', $product->slug) }}">
                                                    <h3 class="text-sm font-bold text-gray-800 dark:text-white mb-6 line-clamp-2 leading-7 h-14 group-hover:text-secondary-600 transition-colors">{{ $product->name }}
                                                    </h3>
                                                </a>
                                                <div class="flex items-center justify-between mt-auto pt-6 border-t border-black/5 dark:border-white/5">
                                                    <div class="flex flex-col">
                                                        @if($discountAmount > 0)
                                                            <span class="text-[10px] text-gray-400 line-through">{{ number_format($basePrice) }}</span>
                                                        @endif
                                                        <div class="flex items-center gap-1">
                                                            <span class="text-xl font-black text-gray-900 dark:text-white tracking-tighter">{{ number_format($finalPrice) }}</span>
                                                            <span class="text-[10px] text-gray-500 font-bold">تومان</span>
                                                        </div>
                                                    </div>
                                                    <a href="{{ route('product.detail', $product->slug) }}" class="w-14 h-14 bg-secondary-600 dark:bg-secondary-500 text-white rounded-[1.2rem] flex items-center justify-center shadow-xl hover:scale-110 transition-all group/btn relative overflow-hidden">
                                                        <svg class="w-6 h-6 relative z-10" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                            <path stroke-width="2.5" d="M12 4v16m8-8H4"/>
                                                        </svg>
                                                        <div class="absolute inset-0 bg-gradient-to-r from-transparent via-white/20 to-transparent -translate-x-full group-hover/btn:animate-[shimmer_1.5s_infinite]"></div>
                                                    </a>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                @empty
                                    <div class="swiper-slide h-auto">
                                        <div class="relative h-full pt-10">
                                            <div class="absolute inset-0 bg-white/60 dark:bg-white/[0.03] backdrop-blur-2xl rounded-[3.5rem] border border-white dark:border-white/10 shadow-xl"></div>
                                            <div class="relative p-10 flex flex-col items-center justify-center h-full z-10 min-h-[300px] text-center">
                                                <p class="text-gray-500 dark:text-gray-400 font-bold">در حال حاضر محصولی برای تایم طلایی ثبت نشده است.</p>
                                            </div>
                                        </div>
                                    </div>
                                @endforelse
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!--END GOLDEN TIME SECTION-->


    <!-- AMAZING SECTION -->
    <section class="amazing-deals-section relative overflow-hidden transition-colors duration-500">
        <div class="container pb-4 relative z-10">
            <div class="flex flex-col lg:flex-row items-center justify-between mb-30 gap-8 bg-white/30 dark:bg-white/[0.02] backdrop-blur-md p-8 rounded-[3rem] border border-white/50 dark:border-white/10 shadow-xl">
                <div class="flex items-center gap-5">
                    <div class="relative">
                        <div class="absolute inset-0 bg-secondary-500 blur-lg opacity-40 animate-ping"></div>
                        <div class="relative w-4 h-12 bg-secondary-500 rounded-full"></div>
                    </div>
                    <div>
                        <h2 class="text-4xl font-black text-gray-900 dark:text-white tracking-tight">
                            پیشنهاد <span class="text-secondary-600">شگفت‌انگیز</span>
                        </h2>
                        <p class="text-gray-500 dark:text-gray-400 font-medium mt-1">تخفیف‌های ویژه فقط برای امروز</p>
                    </div>
                </div>
                <div class="flex items-center gap-4 bg-black/5 dark:bg-white/5 p-3 rounded-2xl border border-black/5 dark:border-white/5">
                    <div class="flex gap-3 text-2xl font-black dark:text-white" id="special-timer-unique" data-countdown-end="{{ $amazingEndsAt }}">
                        <div class="timer-box flex flex-col items-center">
                            <span data-unit="seconds" class="bg-secondary-500 text-white px-3 py-1 rounded-xl shadow-lg shadow-red-500/30">۰۰</span>
                            <span class="text-[10px] mt-1 opacity-50">ثانیه</span>
                        </div>
                        <span class="mt-1 text-secondary-600">:</span>
                        <div class="timer-box flex flex-col items-center">
                            <span data-unit="minutes">۰۰</span>
                            <span class="text-[10px] mt-1 opacity-50">دقیقه</span>
                        </div>
                        <span class="mt-1 opacity-20">:</span>
                        <div class="timer-box flex flex-col items-center">
                            <span data-unit="hours">۰۰</span>
                            <span class="text-[10px] mt-1 opacity-50">ساعت</span>
                        </div>
                    </div>
                </div>
            </div>
            <div class="swiper main-amazing-swiper !overflow-visible">
                <div class="swiper-wrapper">
                    @forelse($amazingProducts as $product)
                        @php
                            $subProduct = $product->subProducts->first();
                            $basePrice = $subProduct ? $subProduct->price : $product->price;
                            $discountAmount = $subProduct ? $subProduct->discount : $product->discount;
                            $finalPrice = $discountAmount > 0 ? $basePrice - $discountAmount : $basePrice;
                            $discountPercent = ($discountAmount > 0 && $basePrice > 0) ? round($discountAmount * 100 / $basePrice) : 0;
                            $productImage = $product->image ? asset('product/'.$product->image) : asset('category/'.$product->category->image);
                        @endphp
                        <div class="swiper-slide">
                            <div class="group relative amazing-card-wrapper h-full">
                                <div class="absolute inset-0 bg-white/40 dark:bg-white/[0.03] backdrop-blur-2xl rounded-[3rem] border border-white/60 dark:border-white/10 shadow-2xl transition-all duration-500 group-hover:shadow-blue-500/20 group-hover:-translate-y-3"></div>
                                <div class="relative p-8 flex flex-col items-center text-center h-full">
                                    <div class="relative -mt-24 mb-6 transition-transform duration-700 group-hover:scale-110">
                                        <div class="absolute inset-0 bg-blue-500/20 blur-[60px] rounded-full scale-75"></div>
                                        <a href="{{ route('product.detail', $product->slug) }}" class="block relative z-10">
                                            <img src="{{ $productImage }}" class="w-40 h-40 object-contain drop-shadow-[0_20px_40px_rgba(0,0,0,0.2)] relative z-10" alt="{{ $product->image_alt }}" title="{{ $product->image_title }}">
                                        </a>
                                    </div>
                                    @if($discountPercent > 0)
                                        <div class="absolute top-8 left-8 bg-secondary-500 text-white text-[10px] font-black px-3 py-1.5 rounded-full shadow-lg transform -rotate-12">{{ $discountPercent }}٪-</div>
                                    @endif
                                    <div class="mb-2">
                                        @include('partials.condition-badge', ['condition' => $product->condition])
                                    </div>
                                    <a href="{{ route('product.detail', $product->slug) }}">
                                        <h3 class="text-xl font-black text-gray-800 dark:text-white mb-1 line-clamp-2 leading-8">{{ $product->name }}</h3>
                                    </a>
                                    <p class="text-[11px] text-gray-400 mb-6 font-medium">{{ $product->category->name }}</p>
                                    <div class="w-full mt-auto pt-6 border-t border-black/5 dark:border-white/5">
                                        <div class="flex flex-col mb-4 text-right">
                                            @if($discountAmount > 0)
                                                <span class="text-xs text-gray-400 line-through font-bold">{{ number_format($basePrice) }}</span>
                                            @endif
                                            <span class="text-2xl font-black text-blue-600 dark:text-blue-400">
                                                {{ number_format($finalPrice) }} <span class="text-[10px] opacity-60">تومان</span>
                                            </span>
                                        </div>
                                        <a href="{{ route('product.detail', $product->slug) }}" class="relative overflow-hidden block text-center w-full py-4 bg-primary-500 dark:bg-blue-600 text-white rounded-2xl font-black shadow-xl transition-all duration-500 group/btn">
                                            <span class="relative z-10">مشاهده و خرید</span>
                                            <div class="absolute inset-0 bg-gradient-to-r from-transparent via-white/20 to-transparent -translate-x-full group-hover/btn:animate-[shimmer_1.5s_infinite]"></div>
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @empty
                        <div class="swiper-slide">
                            <div class="group relative amazing-card-wrapper h-full">
                                <div class="absolute inset-0 bg-white/40 dark:bg-white/[0.03] backdrop-blur-2xl rounded-[3rem] border border-white/60 dark:border-white/10 shadow-2xl"></div>
                                <div class="relative p-10 flex flex-col items-center justify-center text-center h-full min-h-[300px]">
                                    <p class="text-gray-500 dark:text-gray-400 font-bold">در حال حاضر پیشنهاد شگفت‌انگیزی موجود نیست.</p>
                                </div>
                            </div>
                        </div>
                    @endforelse
                </div>
                <div class="flex justify-center gap-4 mt-10">
                    <div class="swiper-nav-prev w-14 h-14 rounded-2xl bg-white/50 dark:bg-white/5 dark:text-white border border-white dark:border-white/10 flex items-center justify-center cursor-pointer hover:bg-blue-600 hover:text-white transition-all shadow-lg group">
                        <svg class="w-6 h-6 transition-transform group-hover:scale-110" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-width="2.5" d="M9 5l7 7-7 7"/>
                        </svg>
                    </div>
                    <div class="swiper-nav-next w-14 h-14 rounded-2xl bg-white/50 dark:bg-white/5 dark:text-white border border-white dark:border-white/10 flex items-center justify-center cursor-pointer hover:bg-blue-600 hover:text-white transition-all shadow-lg group">
                        <svg class="w-6 h-6 transition-transform group-hover:scale-110" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-width="2.5" d="M15 19l-7-7 7-7"/>
                        </svg>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- END AMAZING SECTION -->

        <!-- PREMIUM SELECTION PRODUCTS-->
    <section class="best-sellers-glass relative overflow-hidden transition-colors duration-700">
        <div class="container pb-7 relative z-10">
            <div class="flex items-end justify-between mb-6 gap-4 flex-wrap">
                <div class="flex items-center gap-6">
                    <div class="relative group">
                        <div class="relative w-16 h-16 bg-white dark:bg-black border border-gray-100 dark:border-blue-500/40 rounded-[1.8rem] flex items-center justify-center text-blue-600 shadow-2xl">
                            <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"></path>
                            </svg>
                        </div>
                    </div>
                    <div>
                        <h2 class="text-3xl font-black text-gray-900 dark:text-white tracking-tight">پرفروش‌ترین‌ها</h2>
                        <p class="text-[10px] font-black text-blue-500 uppercase tracking-[0.4em] mt-2 flex items-center gap-2">
                            <span class="w-8 h-[2px] bg-blue-500/30"></span>
                            Premium Selection
                        </p>
                    </div>
                </div>
                <a href="{{ route('search', ['sort' => 'best_selling']) }}" class="group/link relative overflow-hidden px-8 py-3.5 rounded-2xl transition-all duration-500 flex items-center gap-3 bg-white/40 backdrop-blur-md border border-gray-200 text-gray-800 hover:border-blue-500/50 hover:text-white dark:bg-white/[0.03] dark:border-white/10 dark:text-gray-300 dark:hover:text-white">
                    <span class="absolute inset-0 bg-blue-600 translate-y-full group-hover/link:translate-y-0 transition-transform duration-500 ease-out"></span>
                    <span class="relative z-10 text-[13px] font-black tracking-tight">مشاهده همه محصولات</span>
                    <div class="relative z-10 w-5 h-5 flex items-center justify-center bg-blue-600/10 dark:bg-white/5 rounded-lg group-hover/link:bg-white/20 transition-colors">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M15 19l-7-7 7-7"/>
                        </svg>
                    </div>
                </a>
            </div>
            <div class="swiper productSwiper !overflow-visible">
                <div class="swiper-wrapper">
                    @forelse($bestSellers as $product)
                        @php
                            $subProduct = $product->subProducts->first();
                            $basePrice = $subProduct ? $subProduct->price : $product->price;
                            $discountAmount = $subProduct ? $subProduct->discount : $product->discount;
                            $finalPrice = $discountAmount > 0 ? $basePrice - $discountAmount : $basePrice;
                            $discountPercent = ($discountAmount > 0 && $basePrice > 0) ? round($discountAmount * 100 / $basePrice) : 0;
                            $productImage = $product->image ? asset('product/'.$product->image) : asset('category/'.$product->category->image);
                        @endphp
                        <div class="swiper-slide h-auto p-2 sm:p-4">
                            <div class="group relative h-full pt-10 sm:pt-12">
                                <div class="absolute inset-0 bg-white/80 dark:bg-[#0a0a0a]/40 backdrop-blur-[20px] rounded-[3rem] border border-gray-100 dark:border-white/[0.08] shadow-[0_20px_50px_rgba(0,0,0,0.02)] transition-all duration-700 group-hover:border-blue-500/50 dark:group-hover:shadow-[0_0_60px_rgba(37,99,235,0.12)]"></div>
                                <div class="relative p-5 sm:p-7 flex flex-col h-full z-10 transition-transform duration-500 group-hover:-translate-y-4">
                                    @if($discountPercent > 0)
                                        <div class="absolute -top-6 -right-2 z-20">
                                            <div class="bg-secondary-500 dark:bg-[#ff1744] text-white text-[12px] font-black w-12 h-12 rounded-[1.2rem] flex items-center justify-center shadow-xl shadow-red-500/40 dark:shadow-[#ff1744]/30 rotate-12 group-hover:rotate-0 transition-all duration-500 border-2 border-white dark:border-white/20">{{ $discountPercent }}٪
                                            </div>
                                        </div>
                                    @endif
                                    <div class="relative mb-5 sm:mb-8 flex items-center justify-center min-h-[140px] sm:min-h-[180px]">
                                        <div class="absolute w-40 h-40 bg-blue-500/20 dark:bg-indigo-500/20 blur-[70px] rounded-full opacity-0 group-hover:opacity-100 transition-all duration-1000"></div>
                                        <a href="{{ route('product.detail', $product->slug) }}" class="relative z-10 block w-full">
                                            <img src="{{ $productImage }}" class="relative z-10 w-full h-32 sm:h-44 object-contain transition-all duration-700 group-hover:scale-110 group-hover:drop-shadow-[0_15px_35px_rgba(37,99,235,0.3)]" alt="{{ $product->image_alt }}" title="{{ $product->image_title }}">
                                        </a>
                                        <div class="absolute top-0 -left-2 z-20 flex flex-col gap-3 opacity-0 group-hover:opacity-100 -translate-x-4 group-hover:translate-x-0 transition-all duration-500">
                                            <a href="{{ route('product.detail', $product->slug) }}" class="w-10 h-10 bg-white/90 dark:bg-zinc-900/90 backdrop-blur-xl text-gray-900 dark:text-white rounded-xl flex items-center justify-center shadow-sm border border-white dark:border-white/10 hover:bg-secondary-500 dark:hover:bg-secondary-500 hover:text-white transition-all">
                                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
                                                </svg>
                                            </a>
                                        </div>
                                    </div>
                                    <div class="mb-2">
                                        @include('partials.condition-badge', ['condition' => $product->condition])
                                    </div>
                                    <a href="{{ route('product.detail', $product->slug) }}">
                                        <h3 class="text-[15px] font-black text-gray-800 dark:text-zinc-100 mb-6 line-clamp-2 leading-7 h-14 group-hover:text-blue-600 dark:group-hover:text-blue-400 transition-colors">{{ $product->name }}
                                        </h3>
                                    </a>
                                    <div class="flex items-center justify-between mt-auto pt-5 border-t border-gray-100 dark:border-white/5">
                                        <div class="flex flex-col gap-1">
                                            @if($discountAmount > 0)
                                                <span class="text-[11px] text-gray-400 dark:text-zinc-500 line-through tabular-nums leading-none">{{ number_format($basePrice) }}</span>
                                            @endif
                                            <div class="flex items-center gap-1.5">
                                                <span class="text-2xl font-black text-gray-900 dark:text-white tracking-tighter tabular-nums">{{ number_format($finalPrice) }}</span>
                                                <span class="text-[10px] text-gray-400 dark:text-zinc-500 font-bold uppercase">تومان</span>
                                            </div>
                                        </div>
                                        <a href="{{ route('product.detail', $product->slug) }}" class="w-14 h-14 bg-primary-500 dark:bg-primary-600 text-white rounded-[1.5rem] flex items-center justify-center shadow-lg dark:shadow-[0_0_25px_rgba(37,99,235,0.3)] hover:scale-110 active:scale-90 transition-all group/btn relative overflow-hidden">
                                            <svg class="w-6 h-6 relative z-10" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4v16m8-8H4"/>
                                            </svg>
                                            <div class="absolute inset-0 bg-gradient-to-r from-transparent via-white/25 to-transparent -translate-x-full group-hover/btn:animate-[shimmer_2s_infinite]"></div>
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @empty
                        <div class="swiper-slide h-auto p-2 sm:p-4">
                            <div class="group relative h-full pt-10 sm:pt-12">
                                <div class="absolute inset-0 bg-white/80 dark:bg-[#0a0a0a]/40 backdrop-blur-[20px] rounded-[3rem] border border-gray-100 dark:border-white/[0.08]"></div>
                                <div class="relative p-10 flex items-center justify-center h-full min-h-[300px] text-center">
                                    <p class="text-gray-500 dark:text-gray-400 font-bold">در حال حاضر محصول پرفروشی ثبت نشده است.</p>
                                </div>
                            </div>
                        </div>
                    @endforelse
                </div>
            </div>
            <div class="flex justify-center gap-4 mt-10">
                <div class="prod-prev w-14 h-14 rounded-2xl bg-white/50 dark:bg-white/5 dark:text-white border border-white dark:border-white/10 flex items-center justify-center cursor-pointer hover:bg-blue-600 hover:text-white transition-all shadow-lg group">
                    <svg class="w-6 h-6 transition-transform group-hover:scale-110" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-width="2.5" d="M9 5l7 7-7 7"/>
                    </svg>
                </div>
                <div class="prod-next w-14 h-14 rounded-2xl bg-white/50 dark:bg-white/5 dark:text-white border border-white dark:border-white/10 flex items-center justify-center cursor-pointer hover:bg-blue-600 hover:text-white transition-all shadow-lg group">
                    <svg class="w-6 h-6 transition-transform group-hover:scale-110" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-width="2.5" d="M15 19l-7-7 7-7"/>
                    </svg>
                </div>
            </div>
        </div>
    </section>
    <!--END PREMIUM SELECTION PRODUCTS-->



    <!-- MAG -->
    <section class="magazine-section relative overflow-hidden py-16 transition-colors duration-700">
        <div class="container relative z-10">
            <div class="flex items-end justify-between mb-10 gap-4 flex-wrap">
                <div class="flex items-center gap-6">
                    <div class="relative group">
                        <div class="relative w-16 h-16 bg-white dark:bg-black border border-gray-100 dark:border-blue-500/40 rounded-[1.8rem] flex items-center justify-center text-blue-600 shadow-2xl">
                            <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10l4 4v10a2 2 0 01-2 2z"></path>
                            </svg>
                        </div>
                    </div>
                    <div>
                        <h2 class="text-3xl font-black text-gray-900 dark:text-white tracking-tight"> بلاگ</h2>
                        <p class="text-[10px] font-black text-blue-500 uppercase tracking-[0.4em] mt-2 flex items-center gap-2">
                            <span class="w-8 h-[2px] bg-blue-500/30"></span>
                           Blogs

                        </p>
                    </div>
                </div>
                <a href="{{route('blogs')}}" class="group/link relative overflow-hidden px-8 py-3.5 rounded-2xl transition-all duration-500 flex items-center gap-3 bg-white/40 backdrop-blur-md border border-gray-200 text-gray-800 hover:border-blue-500/50 hover:text-white dark:bg-white/[0.03] dark:border-white/10 dark:text-gray-300 dark:hover:text-white">
                    <span class="absolute inset-0 bg-blue-600 translate-y-full group-hover/link:translate-y-0 transition-transform duration-500 ease-out"></span>
                    <span class="relative z-10 text-[13px] font-black tracking-tight">مشاهده همه مطالب</span>
                    <div class="relative z-10 w-5 h-5 flex items-center justify-center bg-blue-600/10 dark:bg-white/5 rounded-lg group-hover/link:bg-white/20 transition-colors">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M15 19l-7-7 7-7"/>
                        </svg>
                    </div>
                </a>
            </div>
            <div class="swiper magazineSwiper !overflow-visible">
                <div class="swiper-wrapper">
                    @foreach($blogs as $blog)
                        <div class="swiper-slide h-auto p-4">
                            <a href="{{route('front.blog.show',['slug'=>$blog->slug])}}">
                                <div class="group relative h-full pt-10">
                                    <div class="absolute inset-0 bg-white/80 dark:bg-[#0a0a0a]/40 backdrop-blur-3xl rounded-[2.8rem] border border-gray-100 dark:border-white/5 shadow-sm transition-all duration-500 group-hover:border-blue-400/40 group-hover:shadow-blue-500/15"></div>
                                    <div class="relative p-5 flex flex-col h-full z-10 transition-transform duration-500 group-hover:-translate-y-4">

                                        <div class="relative mb-6 overflow-hidden rounded-[2rem] h-48 shadow-lg">
                                            <img src="{{'blog/'.$blog->image}}" class="w-full h-full object-cover transition-all duration-1000 group-hover:scale-110" alt="{{$blog->image_alt}}" title="{{$blog->image_title}}">
                                            <div class="absolute inset-0 bg-gradient-to-t from-black/50 to-transparent opacity-0 group-hover:opacity-100 transition-opacity"></div>
                                        </div>
                                        <div class="flex items-center gap-4 mb-4 text-[11px] font-bold text-gray-400">

                                            <span class="w-1 h-1 bg-gray-300 rounded-full"></span>
                                            <span class="tabular-nums">{{ \Morilog\Jalali\Jalalian::fromDateTime($blog->created_at)->format('Y/m/d') }}</span>
                                        </div>
                                        <h3 class="text-[16px] font-black text-gray-800 dark:text-gray-100 mb-6 line-clamp-2 leading-7 h-14 group-hover:text-blue-600 transition-colors">{{$blog->title}}
                                        </h3>
                                        <div class="flex items-center justify-between mt-auto pt-5 border-t border-gray-100 dark:border-white/5">

                                            <div class="w-10 h-10 bg-primary-500 dark:bg-primary-600 text-white rounded-xl flex items-center justify-center shadow-lg group-hover:scale-110 transition-all">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M15 19l-7-7 7-7"/>
                                                </svg>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </a>
                        </div>
                    @endforeach


                </div>
            </div>
            <div class="flex justify-center gap-6 mt-12">
                <div class="swiper-nav-prev w-14 h-14 rounded-2xl bg-white/50 dark:bg-white/5 dark:text-white border border-white dark:border-white/10 flex items-center justify-center cursor-pointer hover:bg-blue-600 hover:text-white transition-all shadow-lg group">
                    <svg class="w-6 h-6 transition-transform group-hover:scale-110" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 5l7 7-7 7"/>
                    </svg>
                </div>
                <div class="swiper-nav-next w-14 h-14 rounded-2xl bg-white/50 dark:bg-white/5 dark:text-white border border-white dark:border-white/10 flex items-center justify-center cursor-pointer hover:bg-blue-600 hover:text-white transition-all shadow-lg group">
                    <svg class="w-6 h-6 transition-transform group-hover:scale-110" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M15 19l-7-7 7-7"/>
                    </svg>
                </div>
            </div>
        </div>
    </section>
    <!-- END MAG -->


    <!-- SHOP FEATURE -->
    <section class="relative overflow-hidden transition-colors duration-500">
        <div class="container pt-5">
            <div class="grid grid-cols-2 lg:grid-cols-4 gap-12 lg:gap-8">
                <div class="flex flex-col items-center text-center group">
                    <div class="relative w-20 h-20 mb-6 flex items-center justify-center">
                        <div class="absolute inset-0 bg-blue-500/10 dark:bg-blue-500/20 blur-2xl rounded-full opacity-0 group-hover:opacity-100 transition-opacity duration-500"></div>
                        <div class="relative z-10 w-full h-full bg-white dark:bg-gray-900 rounded-[2rem] border border-gray-100 dark:border-gray-800 shadow-sm transition-all duration-500 group-hover:-translate-y-2 group-hover:border-blue-500/50 group-hover:shadow-xl group-hover:shadow-blue-500/10 flex items-center justify-center">
                            <svg class="w-9 h-9 text-gray-700 dark:text-gray-300 group-hover:text-blue-500 transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M13 10V3L4 14h7v7l9-11h-7z"/>
                            </svg>
                        </div>
                    </div>
                    <h3 class="text-sm font-black text-gray-900 dark:text-white mb-2 transition-colors group-hover:text-blue-600 dark:group-hover:text-blue-400">ارسال فوق سریع</h3>
                    <p class="text-[11px] text-gray-500 dark:text-gray-400 leading-6 max-w-[150px]">تحویل کالا در  سراسر کشور</p>
                </div>
                <div class="flex flex-col items-center text-center group">
                    <div class="relative w-20 h-20 mb-6 flex items-center justify-center">
                        <div class="absolute inset-0 bg-secondary-500/10 dark:bg-secondary-500/20 blur-2xl rounded-full opacity-0 group-hover:opacity-100 transition-opacity duration-500"></div>
                        <div class="relative z-10 w-full h-full bg-white dark:bg-gray-900 rounded-[2rem] border border-gray-100 dark:border-gray-800 shadow-sm transition-all duration-500 group-hover:-translate-y-2 group-hover:border-secondary-500/50 group-hover:shadow-xl group-hover:shadow-secondary-500/10 flex items-center justify-center">
                            <svg class="w-9 h-9 text-gray-700 dark:text-gray-300 group-hover:text-secondary-500 transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M16 15v-1a4 4 0 00-4-4H8m0 0l3 3m-3-3l3-3m9 14V5a2 2 0 00-2-2H6a2 2 0 00-2 2v16l4-2 4 2 4-2 4 2z"/>
                            </svg>
                        </div>
                    </div>
                    <h3 class="text-sm font-black text-gray-900 dark:text-white mb-2 transition-colors group-hover:text-secondary-600 dark:group-hover:text-secondary-500">قیمت مناسب</h3>
                    <p class="text-[11px] text-gray-500 dark:text-gray-400 leading-6 max-w-[150px]">کیفت بالا کالاهای ساختمانی</p>
                </div>
                <div class="flex flex-col items-center text-center group">
                    <div class="relative w-20 h-20 mb-6 flex items-center justify-center">
                        <div class="absolute inset-0 bg-emerald-500/10 dark:bg-emerald-500/20 blur-2xl rounded-full opacity-0 group-hover:opacity-100 transition-opacity duration-500"></div>
                        <div class="relative z-10 w-full h-full bg-white dark:bg-gray-900 rounded-[2rem] border border-gray-100 dark:border-gray-800 shadow-sm transition-all duration-500 group-hover:-translate-y-2 group-hover:border-emerald-500/50 group-hover:shadow-xl group-hover:shadow-emerald-500/10 flex items-center justify-center">
                            <svg class="w-9 h-9 text-gray-700 dark:text-gray-300 group-hover:text-emerald-500 transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>
                            </svg>
                        </div>
                    </div>
                    <h3 class="text-sm font-black text-gray-900 dark:text-white mb-2 transition-colors group-hover:text-emerald-600 dark:group-hover:text-emerald-500">پرداخت امن</h3>
                    <p class="text-[11px] text-gray-500 dark:text-gray-400 leading-6 max-w-[150px]">استفاده از پروتکل‌های امن و درگاه‌های معتبر</p>
                </div>
                <div class="flex flex-col items-center text-center group">
                    <div class="relative w-20 h-20 mb-6 flex items-center justify-center">
                        <div class="absolute inset-0 bg-indigo-500/10 dark:bg-indigo-500/20 blur-2xl rounded-full opacity-0 group-hover:opacity-100 transition-opacity duration-500"></div>
                        <div class="relative z-10 w-full h-full bg-white dark:bg-gray-900 rounded-[2rem] border border-gray-100 dark:border-gray-800 shadow-sm transition-all duration-500 group-hover:-translate-y-2 group-hover:border-indigo-500/50 group-hover:shadow-xl group-hover:shadow-indigo-500/10 flex items-center justify-center">
                            <svg class="w-9 h-9 text-gray-700 dark:text-gray-300 group-hover:text-indigo-500 transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12l2 2 4-4M7.835 4.697a3.42 3.42 0 001.946-.806 3.42 3.42 0 014.438 0 3.42 3.42 0 001.946.806 3.42 3.42 0 013.138 3.138 3.42 3.42 0 00.806 1.946 3.42 3.42 0 010 4.438 3.42 3.42 0 00-.806 1.946 3.42 3.42 0 01-3.138 3.138 3.42 3.42 0 00-1.946.806 3.42 3.42 0 01-4.438 0 3.42 3.42 0 00-1.946-.806 3.42 3.42 0 01-3.138-3.138 3.42 3.42 0 00-.806-1.946 3.42 3.42 0 010-4.438 3.42 3.42 0 00.806-1.946 3.42 3.42 0 013.138-3.138z"/>
                            </svg>
                        </div>
                    </div>
                    <h3 class="text-sm font-black text-gray-900 dark:text-white mb-2 transition-colors group-hover:text-indigo-600 dark:group-hover:text-indigo-400">ضمانت اصالت</h3>
                    <p class="text-[11px] text-gray-500 dark:text-gray-400 leading-6 max-w-[150px]">تضمین ۱۰۰٪ کالاها با گارانتی معتبر</p>
                </div>
            </div>
        </div>
    </section>



    @push('scripts')
        <script>
            (function () {
                var timers = document.querySelectorAll('[data-countdown-end]');
                if (!timers.length) {
                    return;
                }

                var faDigits = ['۰', '۱', '۲', '۳', '۴', '۵', '۶', '۷', '۸', '۹'];
                var reloadKey = 'goldenTimerReload';

                function toFa(value) {
                    return String(value).padStart(2, '0').replace(/\d/g, function (digit) {
                        return faDigits[Number(digit)];
                    });
                }

                function tick() {
                    var now = Date.now();
                    var allFinished = true;

                    timers.forEach(function (timer) {
                        var end = parseInt(timer.getAttribute('data-countdown-end'), 10) || 0;
                        var remaining = Math.max(0, end - now);

                        if (remaining > 0) {
                            allFinished = false;
                        }

                        var totalSeconds = Math.floor(remaining / 1000);
                        var values = {
                            hours: Math.floor(totalSeconds / 3600),
                            minutes: Math.floor((totalSeconds % 3600) / 60),
                            seconds: totalSeconds % 60
                        };

                        Object.keys(values).forEach(function (unit) {
                            var el = timer.querySelector('[data-unit="' + unit + '"]');
                            if (el) {
                                el.textContent = toFa(values[unit]);
                            }
                        });
                    });

                    if (allFinished) {
                        var lastReload = parseInt(sessionStorage.getItem(reloadKey) || '0', 10);
                        if (Date.now() - lastReload > 60000) {
                            sessionStorage.setItem(reloadKey, Date.now());
                            window.location.reload();
                        }
                    }
                }

                tick();
                setInterval(tick, 1000);
            })();
        </script>
    @endpush

@endsection
