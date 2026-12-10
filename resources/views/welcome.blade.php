<!DOCTYPE html>
<html lang="en" class="scroll-smooth overflow-x-clip [scrollbar-width:none]">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#111c18">
    <meta name="description"
        content="Welcome to Royal Restaurant. Enjoy exceptional food, memorable dining and warm hospitality.">
    <title>Royal Restaurant | A Royal Dining Experience</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Playfair+Display:wght@400;500;600;700&display=swap"
        rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/leaflet/1.9.4/leaflet.min.css">
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
    tailwind.config = {
        theme: {
            extend: {
                colors: {
                    gold: '#d6ad69',
                    'gold-light': '#efd39a',
                    'gold-dark': '#a17b41',
                    dark: '#111c18',
                    'dark-2': '#192720',
                    cream: '#f8f5ee',
                    sand: '#f0ece3'
                },
                fontFamily: {
                    serif: ['"Playfair Display"', 'serif'],
                    sans: ['"DM Sans"', 'sans-serif']
                }
            }
        }
    };
    </script>
</head>

<body class="max-w-full overflow-x-clip bg-cream font-sans text-dark">

@php
    // ---------- Shared Tailwind class sets (no custom CSS needed) ----------
    $reveal       = 'reveal translate-y-9 opacity-0 transition duration-700 ease-out motion-reduce:translate-y-0 motion-reduce:opacity-100 [&.visible]:translate-y-0 [&.visible]:opacity-100';
    $sectionLabel = 'mb-4 text-[11px] font-bold uppercase tracking-[4px] text-[#a77f42]';
    $sectionTitle = 'font-serif text-[clamp(34px,5vw,57px)] font-medium leading-[1.15]';
    $sectionDesc  = 'text-[15px] leading-[1.9] text-[#777a73]';
    $goldBtn      = 'inline-flex cursor-pointer items-center justify-center gap-2 border border-gold bg-gold px-5 py-3 text-[10px] font-bold uppercase tracking-[1.5px] text-[#172019] transition duration-300 hover:-translate-y-0.5 hover:bg-transparent hover:text-gold active:scale-95 sm:gap-3 sm:px-6 sm:py-4 sm:text-xs';
    $outlineBtn   = 'inline-flex items-center justify-center gap-2 border border-white/70 px-5 py-3 text-[10px] font-bold uppercase tracking-[1.5px] text-white transition duration-300 hover:bg-white hover:text-dark active:scale-95 sm:gap-3 sm:px-6 sm:py-4 sm:text-[11px]';
    $navLink      = 'text-[11px] uppercase tracking-[1px] transition hover:text-gold';
    $menuLink     = 'inline-flex items-center gap-2.5 text-[10px] font-bold uppercase tracking-[1.5px] text-[#9e773c] transition-all hover:gap-4';
    $footerLink   = 'text-[13px] text-[#adb5ae] transition-all hover:pl-1 hover:text-gold';
    $tabBtn       = 'tab-btn cursor-pointer px-5 py-2.5 text-[11px] font-bold uppercase tracking-[1.5px] transition duration-300 data-[on=false]:hover:text-gold-dark data-[on=true]:bg-gold data-[on=true]:text-dark data-[on=true]:shadow-[0_8px_20px_rgba(214,173,105,.35)]';
    $rcTrack      = 'rc-track flex snap-x snap-mandatory gap-3.5 overflow-x-auto scroll-smooth [scrollbar-width:none] [&::-webkit-scrollbar]:hidden [&>*]:shrink-0 [&>*]:snap-start';
    $rcArrow      = 'rc-arrow absolute top-1/2 z-[5] grid h-[42px] w-[42px] -translate-y-1/2 place-items-center rounded-full bg-gold text-dark shadow-[0_6px_18px_rgba(0,0,0,.25)] transition duration-300 hover:bg-dark hover:text-gold-light';

    $u = fn ($id) => "https://images.unsplash.com/{$id}?auto=format&fit=crop&w=700&q=80";
    $ambience = ['photo-1517248135467-4c7edcad34c4','photo-1555396273-367ea4eb4db5','photo-1559339352-11d035aa65de','photo-1414235077428-338989a2e8c0','photo-1550966871-3ed3cdb5ed0c'];
    $food = ['photo-1565557623262-b51c2513a641','photo-1544025162-d76694265947','photo-1547592180-85f173990554','photo-1476224203421-9ac39bcb3327','photo-1504674900247-0877df9cc836'];
    $locations = [
        ['city'=>'Rawalpindi','addr'=>'Murree Road, Saddar, Rawalpindi','tel'=>'+92 51 5130304','wa'=>'+92 325 0000669','hrs'=>'Mon-Thu: 11 AM - 11:30 PM','lat'=>33.5958,'lng'=>73.0479],
        ['city'=>'Murree','addr'=>'Park Ridge Apartment, Lower Topa, Murree','tel'=>'+92 325 0000662','wa'=>'+92 325 0000661','hrs'=>'Mon-Sun: 9 AM - 12 AM','lat'=>33.9100,'lng'=>73.4000],
        ['city'=>'Peshawar','addr'=>'Peshawar Cantonment, Peshawar','tel'=>'+92 91 7242224','wa'=>'+92 301 1189124','hrs'=>'Mon-Sat: 12 PM - 11:30 PM','lat'=>34.0049,'lng'=>71.5370],
        ['city'=>'Bhera (Fusion)','addr'=>'Motorway Service Area, Bhera (North)','tel'=>'+92 309 2108000','wa'=>'+92 308 2108000','hrs'=>'Mon-Sun: 7 AM - 2 AM','lat'=>32.4845,'lng'=>72.9186],
    ];
    $menuCities = ['Islamabad','Lahore','Rawalpindi','Murree','Peshawar','Bhera (Fusion)'];
    $mapPlaces = array_merge($locations, [
        ['city'=>'Islamabad','addr'=>'','lat'=>33.6844,'lng'=>73.0479],
        ['city'=>'Lahore','addr'=>'','lat'=>31.5204,'lng'=>74.3587],
    ]);
@endphp

    <header id="navbar" class="fixed inset-x-0 top-0 z-[1000] flex h-[75px] items-center border-b border-white/15 bg-[#0f1814]/30 backdrop-blur-md transition-all duration-300 md:h-[88px]">
        <div class="mx-auto flex w-[90%] max-w-[1200px] items-center justify-between gap-6">
            <a href="{{ route('home') }}" class="flex shrink-0 items-center gap-3 text-white">
                <div class="grid h-10 w-10 place-items-center border border-gold font-serif text-[28px] text-gold sm:h-[45px] sm:w-[45px]"> R</div>
                <div>
                    <div class="font-serif text-lg tracking-[2px] sm:text-[21px]">ROYAL</div>
                    <small class="mt-1 block text-[8px] uppercase tracking-[3px] text-gold">Restaurant</small>
                </div>
            </a>
            <button id="menuToggle" class="text-[23px] text-white md:hidden" aria-label="Toggle navigation" aria-expanded="false" aria-controls="navLinks"><i class="fas fa-bars"></i></button>
            <nav id="navLinks" class="absolute left-0 top-[75px] hidden w-full flex-col items-start gap-6 border-t border-gold/20 bg-dark px-[5%] py-6 text-white md:static md:flex md:w-auto md:flex-row md:items-center md:gap-4 md:border-0 md:bg-transparent md:p-0 lg:gap-6">
                <a href="#home" class="{{ $navLink }}">Home</a>
                <a href="#about" class="{{ $navLink }}">Our Story</a>
                <a href="#menu" class="{{ $navLink }}">Menu</a>
                <a href="#experience" class="{{ $navLink }}">Experience</a>
                <a href="#gallery" class="{{ $navLink }}">Gallery</a>
                <a href="#locations" class="{{ $navLink }}">Locations</a>
                <a href="#contact" class="{{ $navLink }}">Contact</a>
                <div class="flex w-full flex-col gap-3 md:ml-2 md:w-auto md:flex-row md:items-center md:gap-3">
                    @auth
                    <a href="{{ route('dashboard') }}" class="{{ $navLink }} border border-white/50 px-4 py-3 text-center hover:border-gold"><i class="fas fa-gauge-high mr-1"></i> Dashboard</a>
                    <form method="POST" action="{{ route('logout') }}" class="w-full md:w-auto">
                        @csrf
                        <button type="submit" class="{{ $navLink }} w-full cursor-pointer border border-white/50 px-4 py-3 text-center uppercase hover:border-red-400 hover:text-red-400"><i class="fas fa-right-from-bracket mr-1"></i> Logout</button>
                    </form>
                    @else
                    <a href="{{ route('login') }}" class="{{ $navLink }} border border-white/50 px-4 py-3 text-center hover:border-gold"><i class="fas fa-right-to-bracket mr-1"></i> Login</a>
                    @if(Route::has('register'))
                    <a href="{{ route('register') }}" class="{{ $navLink }} border border-white/50 px-4 py-3 text-center hover:border-gold"><i class="fas fa-user-plus mr-1"></i> Register</a>
                    @endif
                    @endauth
                    <a href="{{ route('reservation.create') }}" class="border border-gold bg-gold px-4 py-3 text-center text-[11px] font-bold uppercase tracking-[1px] text-dark transition hover:bg-transparent hover:text-gold">Reserve a Table</a>
                </div>
            </nav>
        </div>
    </header>

    @if($orderReceipt)
        <section id="orderNotification" class="fixed left-1/2 top-[88px] z-[1100] w-[calc(100%-24px)] max-w-[390px] -translate-x-1/2 rounded-2xl border border-emerald-100 bg-white/95 p-3.5 shadow-[0_16px_45px_rgba(17,28,24,.2)] backdrop-blur-md transition duration-300 sm:top-[104px] sm:p-4" role="status" aria-live="polite">
            <div class="flex items-center gap-3">
                <span class="grid h-10 w-10 shrink-0 place-items-center rounded-full bg-emerald-50 text-emerald-600">
                    <i class="fas fa-check" aria-hidden="true"></i>
                </span>
                <div class="min-w-0 flex-1">
                    <h2 class="text-sm font-bold text-dark">Order placed successfully</h2>
                    <p class="mt-0.5 truncate text-xs text-[#68736a]">Order {{ $orderReceipt->order_number }} · {{ $orderReceipt->status === 'pending' ? 'Awaiting confirmation' : ucfirst($orderReceipt->status) }}</p>
                </div>
                <a href="{{ route('orders.receipt', $orderReceipt->receipt_token) }}" aria-label="View order receipt" class="grid h-9 w-9 shrink-0 place-items-center rounded-xl bg-dark text-xs text-gold-light transition hover:bg-[#26372e]">
                    <i class="fas fa-arrow-right" aria-hidden="true"></i>
                </a>
            </div>
        </section>
    @endif

    {{-- HERO --}}
    <section id="home" class="relative isolate flex h-[100svh] min-h-[520px] items-start overflow-hidden pb-[80px] pt-[150px] text-center text-white md:items-center md:pt-[104px] md:text-left">
        <video id="royalHeroVideo" class="absolute inset-0 z-0 h-full w-full object-cover max-sm:object-center" autoplay muted loop playsinline preload="metadata" aria-label="Royal Restaurant cinematic background video">
            <source src="{{ asset('videos/royal-restaurant.mp4') }}" type="video/mp4">
        </video>
        <div class="absolute inset-0 z-[1] bg-[linear-gradient(90deg,rgba(9,18,14,.82),rgba(9,18,14,.35)_65%,rgba(9,18,14,.2)),linear-gradient(0deg,rgba(8,16,12,.62),transparent_65%)]"></div>
        <div class="relative z-10 mx-auto w-[90%] max-w-[1200px]">
            <div class="mx-auto max-w-[790px] sm:mx-0">
                <p class="mb-3 text-[9px] font-semibold uppercase tracking-[3px] text-gold-light sm:mb-6 sm:text-xs sm:tracking-[5px]"> Welcome to Royal Restaurant</p>
                <h1 class="mb-3 font-serif text-[34px] font-medium leading-[1.12] sm:mb-6 sm:text-[clamp(38px,min(5vw,9vh),68px)] sm:leading-[1.08]"> Taste the Art<span class="block italic text-gold-light transition-colors duration-300 hover:text-gold">of Fine Dining.</span></h1>
                <p class="mb-4 max-w-[560px] text-[12px] leading-[1.8] text-white/80 sm:mb-7 sm:text-[14px] sm:leading-[1.8] lg:text-[15px]"> Discover exceptional flavours, elegant surroundings and warm hospitality. Every visit to Royal Restaurant is an invitation to create a beautiful memory.</p>
                <div class="flex flex-col items-center gap-3 sm:flex-row sm:flex-wrap sm:items-center sm:gap-4 sm:text-left">
                    <a href="{{ route('reservation.create') }}" class="{{ $goldBtn }}">Reserve Your Table <i class="fas fa-arrow-right"></i></a>
                    <a href="#menu" class="{{ $outlineBtn }}">Discover Our Menu<i class="fas fa-angle-right"></i></a>
                </div>
            </div>
        </div>
        <div class="absolute inset-x-0 bottom-5 z-10 mx-auto flex w-[90%] max-w-[1200px] items-center justify-between text-[9px] uppercase tracking-[2px] text-white/70 sm:bottom-9 sm:text-[11px]">
            <div class="flex items-center gap-3"><a href="https://www.facebook.com/profile.php?id=61590594772205" target="_blank" rel="noopener noreferrer" aria-label="Facebook" class="grid h-9 w-9 place-items-center rounded-full border border-white/30 bg-white/10 text-sm text-white backdrop-blur-md transition duration-300 hover:-translate-y-1 hover:border-[#1877F2] hover:bg-[#1877F2] sm:h-10 sm:w-10"><i class="fab fa-facebook-f"></i></a>
                <a href="https://wa.me/923005371521?text=Assalam%20o%20Alaikum%2C%20I%20would%20like%20to%20know%20more%20about%20Royal%20Restaurant." target="_blank" rel="noopener noreferrer" aria-label="WhatsApp" class="grid h-9 w-9 place-items-center rounded-full border border-white/30 bg-white/10 text-base text-white backdrop-blur-md transition duration-300 hover:-translate-y-1 hover:border-[#25D366] hover:bg-[#25D366] sm:h-10 sm:w-10"><i class="fab fa-whatsapp"></i></a>
            </div>
            <div class="absolute left-1/2 hidden -translate-x-1/2 items-center gap-3 sm:flex"><span>Scroll to Discover</span><i class="fas fa-arrow-down text-gold"></i></div>
        </div>
    </section>

    <section id="about" class="overflow-hidden bg-cream py-[75px] sm:py-[110px]">
        <div class="mx-auto grid w-[90%] max-w-[1200px] items-center gap-12 md:grid-cols-2 lg:gap-[90px]">
            <div class="{{ $reveal }} relative min-h-[400px] sm:min-h-[490px] lg:min-h-[540px]">
                <img class="h-[360px] w-[82%] object-cover sm:h-[490px]" src="https://images.unsplash.com/photo-1555396273-367ea4eb4db5?auto=format&fit=crop&w=1000&q=85" alt="Beautiful restaurant dining experience" loading="lazy">
                <img class="absolute bottom-0 right-0 h-[190px] w-[47%] border-[7px] border-cream object-cover sm:h-[270px] sm:border-[10px]" src="https://images.unsplash.com/photo-1517248135467-4c7edcad34c4?auto=format&fit=crop&w=700&q=85" alt="Elegant restaurant interior" loading="lazy">
            </div>
            <div class="{{ $reveal }}">
                <p class="{{ $sectionLabel }}">A Story of Flavour</p>
                <h2 class="{{ $sectionTitle }}">A Tradition of <span class="text-gold">Great Taste.</span></h2>
                <p class="{{ $sectionDesc }} my-6">At Royal Restaurant, we believe that extraordinary dining begins with exceptional ingredients and thoughtful preparation.</p>
                <p class="{{ $sectionDesc }} my-6">Our passion is bringing people together through memorable food, welcoming hospitality and an atmosphere designed for special moments.</p>
                <p class="mt-8 border-t border-[#ded9cd] pt-6 font-serif text-[23px] italic text-[#8b6a38]">The Royal Way of Dining</p>
                <a href="#experience" class="{{ $menuLink }} mt-5">Discover Our Story <i class="fas fa-arrow-right"></i></a>
            </div>
        </div>
    </section>

    <section class="bg-dark py-10 text-white">
        <div class="mx-auto grid w-[90%] max-w-[1200px] gap-7 sm:grid-cols-3 sm:gap-8">
            @foreach([['fa-utensils','Exceptional Cuisine','Thoughtfully prepared flavours'],['fa-concierge-bell','Warm Hospitality','Service with care and attention'],['fa-star','Memorable Moments','A setting for special occasions']] as [$icon, $title, $text])
            <div class="border-b border-white/15 pb-6 text-center last:border-0 last:pb-0 sm:border-b-0 sm:border-r sm:pb-0 sm:last:border-r-0">
                <i class="fas {{ $icon }} mb-3 text-2xl text-gold"></i>
                <h4 class="mb-2 font-serif text-xl font-medium">{{ $title }}</h4>
                <p class="text-xs text-[#aeb5ad]">{{ $text }}</p>
            </div>
            @endforeach
        </div>
    </section>

    {{-- MENU: EACH AVAILABLE DATABASE ITEM GETS ITS OWN CARD --}}
    @php
        $fallbackImg = fn ($id) => "https://images.unsplash.com/{$id}?auto=format&fit=crop&w=1000&q=85";

        // Convert common Laravel upload paths and external image URLs into browser URLs.
        $menuImageUrl = function ($path) use ($fallbackImg) {
            if (!is_string($path) || trim($path) === '') {
                return $fallbackImg('photo-1476224203421-9ac39bcb3327');
            }

            $path = trim($path);
            if (\Illuminate\Support\Str::startsWith($path, ['http://', 'https://', 'data:image/'])) {
                return $path;
            }

            $path = str_replace('\\', '/', $path);
            $path = ltrim($path, '/');
            foreach (['public/storage/', 'storage/app/public/', 'public/'] as $prefix) {
                if (\Illuminate\Support\Str::startsWith($path, $prefix)) {
                    $path = substr($path, strlen($prefix));
                    break;
                }
            }
            if (\Illuminate\Support\Str::startsWith($path, 'storage/')) {
                $path = substr($path, 8);
            }

            // Laravel public disk URL; requires php artisan storage:link for uploaded files.
            return \Illuminate\Support\Facades\Storage::disk('public')->url($path);
        };

        $liveMenuItems = \App\Models\MenuItem::with('category')
            ->where('is_available', true)
            ->orderBy('category_id')
            ->orderBy('name')
            ->get();

        $cards = $liveMenuItems->map(function ($item) use ($menuImageUrl) {
            // Support common image column names so the homepage uses the actual uploaded image field.
            $itemImage = $item->image
                ?? $item->image_path
                ?? $item->image_url
                ?? $item->photo
                ?? $item->thumbnail
                ?? null;
            $categoryImage = $item->category?->image
                ?? $item->category?->image_path
                ?? $item->category?->image_url
                ?? null;
            $imageUrl = $menuImageUrl($itemImage ?: $categoryImage);

            return [
                'img' => $imageUrl,
                'alt' => $item->name ?? 'Menu item',
                'tag' => $item->category?->name ?? 'Available Menu',
                'name' => $item->name ?? 'Menu Item',
                'desc' => $item->description ?: ($item->category?->description ?? 'Freshly prepared at Royal Restaurant.'),
                'items' => [[
                    'id' => (int) $item->id,
                    'name' => $item->name,
                    'prices' => ['Regular' => (float) ($item->price ?? 0)],
                ]],
            ];
        })->values();
    @endphp
    <section id="menu" class="bg-sand py-[75px] sm:py-[110px]">
        <div class="mx-auto w-[90%] max-w-[1200px]">
            <div class="{{ $reveal }} mx-auto mb-14 max-w-[650px] text-center">
                <p class="{{ $sectionLabel }}">A Taste of Royalty</p>
                <h2 class="{{ $sectionTitle }}">Our Signature <span class="text-gold">Selections</span></h2>
                <p class="{{ $sectionDesc }} mt-5">Database mein available menu items aur unki current prices dekhein.</p>
            </div>
            <div id="menuGrid" class="grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
                @forelse($cards as $idx => $card)
                <button type="button" data-open-menu="{{ $idx }}" data-active="false" aria-label="{{ $card['name'] }}"
                        class="menu-card {{ $reveal }} group block overflow-hidden border-b-[3px] border-transparent bg-white text-left [transition-property:translate,transform,opacity,box-shadow,border-color] hover:border-gold hover:shadow-[0_22px_45px_rgba(0,0,0,.12)] hover:[translate:0_-8px] data-[active=true]:border-gold data-[active=true]:shadow-[0_22px_45px_rgba(0,0,0,.12)] data-[active=true]:[translate:0_-8px]">
                    <div class="h-[245px] overflow-hidden bg-[#eee8dc] sm:h-[265px]"><img src="{{ $card['img'] }}" alt="{{ $card['alt'] }}" loading="lazy" onerror="this.onerror=null;this.src='{{ $fallbackImg('photo-1476224203421-9ac39bcb3327') }}';" class="h-full w-full object-cover transition duration-700 group-hover:scale-110 group-data-[active=true]:scale-110"></div>
                    <div class="p-7">
                        <small class="text-[10px] font-bold uppercase tracking-[2px] text-[#a17b41]">{{ $card['tag'] }}</small>
                        <h3 class="my-2.5 font-serif text-[26px] font-medium transition-colors duration-500 group-hover:text-gold-dark group-data-[active=true]:text-gold-dark">{{ $card['name'] }}</h3>
                        <p class="text-[13px] leading-[1.8] text-[#777a73]">{{ $card['desc'] }}</p>
                        <div class="mt-4 flex items-center justify-between border-t border-[#eee8dc] pt-4">
                            <span class="font-bold text-gold-dark">Rs. {{ number_format((float) ($card['items'][0]['prices']['Regular'] ?? 0)) }}</span>
                            <span class="{{ $menuLink }} group-hover:gap-4 group-data-[active=true]:gap-4">Order Now <i class="fas fa-arrow-right"></i></span>
                        </div>
                    </div>
                </button>
                @empty
                <div class="border border-[#ded9cd] bg-white p-8 text-center sm:col-span-2 lg:col-span-3">
                    <i class="fas fa-utensils mb-3 text-3xl text-[#a17b41]"></i>
                    <h3 class="font-serif text-2xl">Menu is being updated</h3>
                    <p class="mt-2 text-sm text-[#777a73]">Abhi database mein koi available menu item nahi hai. Admin Dashboard &gt; Menu Items se items add karein aur Available enable karein.</p>
                </div>
                @endforelse
            </div>
            <div class="{{ $reveal }} mt-11 text-center"><a href="{{ route('contact.create') }}" class="{{ $goldBtn }}">Ask About Our Full Menu <i class="fas fa-arrow-right"></i></a></div>
        </div>
    </section>

    {{-- ROYAL MENUS: CITY + MENU TYPE + DISH PRICES --}}
    <section id="menus" class="bg-cream py-[75px] sm:py-[110px]">
        <div class="mx-auto w-[90%] max-w-[1200px] text-center">
            <div class="{{ $reveal }} mx-auto mb-10 max-w-[700px]">
                <p class="{{ $sectionLabel }}">Explore Our Food</p>
                <h2 class="{{ $sectionTitle }}">Royal <span class="text-gold">Menus</span></h2>
                <p class="{{ $sectionDesc }} mt-4">Choose your city and explore our À la carte and Buffet Menu selections.</p>
            </div>
            <div id="cityTabs" class="{{ $reveal }} mb-6 flex flex-wrap justify-center gap-2">
                @foreach($menuCities as $i => $c)
                <button type="button" data-city="{{ $c }}" data-on="{{ $i === 0 ? 'true' : 'false' }}" class="{{ $tabBtn }}">{{ $c }}</button>
                @endforeach
            </div>
            <div id="typeTabs" class="{{ $reveal }} mx-auto mb-8 inline-flex flex-wrap justify-center rounded-full border border-gold/40 p-1.5">
                <button type="button" data-type="À la carte" data-on="true" class="{{ $tabBtn }} !rounded-full">À la carte</button>
                <button type="button" data-type="Buffet Menu" data-on="false" class="{{ $tabBtn }} !rounded-full">Buffet Menu</button>
            </div>
            <h3 id="menuTitle" class="mb-2 font-serif text-2xl text-gold-dark">Islamabad — À la carte</h3>
            <p id="menuSubtitle" class="mb-8 text-sm text-[#777a73]">Our freshly prepared selections</p>
            <div id="cityMenuCards" class="grid gap-5 text-left sm:grid-cols-2 lg:grid-cols-3"></div>
            <p class="mt-8 text-xs text-[#8b887f]">Prices shown are sample prices. Please confirm current prices with your selected branch.</p>
        </div>
    </section>

    <section id="experience" class="bg-dark text-white">
        <div class="grid min-h-[650px] md:grid-cols-2">
            <div class="min-h-[330px] bg-cover bg-center sm:min-h-[440px] md:min-h-[500px]" style="background-image:url('https://picsum.photos/seed/royal-experience/1300/900')" role="img" aria-label="Elegant dining table and food"></div>
            <div class="{{ $reveal }} flex flex-col justify-center px-[5%] py-[70px] sm:px-[8%] md:py-[75px] lg:px-[10%] lg:py-[100px]">
                <p class="{{ $sectionLabel }}">The Royal Experience</p>
                <h2 class="{{ $sectionTitle }}">More Than a Meal. <span class="text-gold">A Memory.</span></h2>
                <p class="{{ $sectionDesc }} my-6 !text-[#adb7af]">Whether it is a family dinner, an intimate gathering or a celebration with friends, Royal Restaurant welcomes you with a thoughtful dining experience.</p>
                <div class="mb-9 mt-4 grid gap-6 sm:grid-cols-2">
                    @foreach(['Carefully selected flavours','Welcoming atmosphere','Family dining','Special occasions'] as $item)
                    <div class="flex items-center gap-3 text-[13px] text-[#d9dfd9]"><i class="fas fa-check-circle text-base text-gold"></i>{{ $item }}</div>
                    @endforeach
                </div>
                <div><a href="{{ route('reservation.create') }}" class="{{ $goldBtn }}">Plan Your Visit <i class="fas fa-arrow-right"></i></a></div>
            </div>
        </div>
    </section>

    <section id="gallery" class="bg-cream py-[75px] sm:py-[110px]">
        <div class="mx-auto w-[90%] max-w-[1200px]">
            <div class="{{ $reveal }} mx-auto mb-14 max-w-[650px] text-center">
                <p class="{{ $sectionLabel }}">Our Gallery</p>
                <h2 class="{{ $sectionTitle }}">Moments at <span class="text-gold">Royal</span></h2>
                <p class="{{ $sectionDesc }} mt-5">A glimpse of beautiful dining spaces, food and moments worth remembering.</p>
            </div>
            <div class="grid auto-rows-[240px] gap-4 sm:grid-cols-2 md:grid-cols-[1.35fr_1fr_1fr] md:grid-rows-2">
                @foreach([['photo-1517248135467-4c7edcad34c4','Royal restaurant ambience','Our Ambience'],['photo-1547592180-85f173990554','Fresh prepared food','Fresh Flavours'],['photo-1414235077428-338989a2e8c0','Fine dining presentation','Fine Dining'],['photo-1544025162-d76694265947','Barbecue selection','Signature Food'],['photo-1559339352-11d035aa65de','Restaurant dining','Dining Moments']] as $i => [$img, $alt, $label])
                <div class="{{ $reveal }} group relative overflow-hidden {{ $i === 0 ? 'sm:col-span-2 md:col-span-1 md:row-span-2' : '' }}">
                    <img src="https://images.unsplash.com/{{ $img }}?auto=format&fit=crop&w=1000&q=85" alt="{{ $alt }}" loading="lazy" class="h-full w-full object-cover transition duration-700 group-hover:scale-[1.07]">
                    <div class="absolute inset-0 flex items-end bg-gradient-to-t from-black/75 to-transparent p-6 text-white"><span class="font-serif text-[23px]">{{ $label }}</span></div>
                </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- AMBIENCE CAROUSEL --}}
    <section id="ambience" class="bg-sand py-[75px] sm:py-[110px]">
        <div class="mx-auto w-[90%] max-w-[1200px]">
            <div class="{{ $reveal }} mx-auto mb-12 max-w-[650px] text-center">
                <p class="{{ $sectionLabel }}">Our Space</p>
                <h2 class="{{ $sectionTitle }}">The <span class="text-gold">Ambience</span></h2>
            </div>
            <div class="{{ $reveal }} relative" data-carousel>
                <button class="{{ $rcArrow }} left-2" data-dir="-1" aria-label="Previous"><i class="fas fa-chevron-left"></i></button>
                <div class="{{ $rcTrack }}">
                    @foreach($ambience as $img)
                    <img src="{{ $u($img) }}" alt="Royal Restaurant ambience" loading="lazy" class="h-[300px] w-[260px] object-cover sm:w-[290px]">
                    @endforeach
                </div>
                <button class="{{ $rcArrow }} right-2" data-dir="1" aria-label="Next"><i class="fas fa-chevron-right"></i></button>
            </div>
        </div>
    </section>

    {{-- FOOD CAROUSEL --}}
    <section id="food" class="bg-cream py-[75px] sm:py-[110px]">
        <div class="mx-auto w-[90%] max-w-[1200px]">
            <div class="{{ $reveal }} mx-auto mb-12 max-w-[650px] text-center">
                <p class="{{ $sectionLabel }}">Taste</p>
                <h2 class="{{ $sectionTitle }}"><span class="text-gold">Food</span></h2>
            </div>
            <div class="{{ $reveal }} relative" data-carousel>
                <button class="{{ $rcArrow }} left-2" data-dir="-1" aria-label="Previous"><i class="fas fa-chevron-left"></i></button>
                <div class="{{ $rcTrack }}">
                    @foreach($food as $img)
                    <img src="{{ $u($img) }}" alt="Royal Restaurant food" loading="lazy" class="h-[300px] w-[260px] object-cover sm:w-[290px]">
                    @endforeach
                </div>
                <button class="{{ $rcArrow }} right-2" data-dir="1" aria-label="Next"><i class="fas fa-chevron-right"></i></button>
            </div>
        </div>
    </section>

    <section class="bg-[linear-gradient(rgba(12,24,17,.78),rgba(12,24,17,.78)),url('https://picsum.photos/seed/royal-restaurant/2000/1000')] bg-cover bg-center px-0 py-20 text-center text-white sm:bg-fixed sm:py-[110px]">
        <div class="{{ $reveal }} mx-auto w-[90%] max-w-[1200px]">
            <p class="{{ $sectionLabel }} !text-gold">Your Table Awaits</p>
            <h2 class="mb-5 font-serif text-[clamp(38px,5vw,60px)] font-medium">Make Every Occasion Special.</h2>
            <p class="mx-auto mb-8 max-w-[570px] text-sm leading-[1.8] text-white/80">Gather your favourite people and enjoy an experience created around good food, great company and genuine hospitality.</p>
            <a href="{{ route('reservation.create') }}" class="{{ $goldBtn }}">Book Your Table <i class="fas fa-arrow-right"></i></a>
        </div>
    </section>

    <section class="bg-sand py-[75px] sm:py-[110px]">
        <div class="mx-auto w-[90%] max-w-[1200px]">
            <div class="{{ $reveal }} mx-auto mb-14 max-w-[650px] text-center">
                <p class="{{ $sectionLabel }}">Why Royal Restaurant</p>
                <h2 class="{{ $sectionTitle }}">Hospitality <span class="text-gold">with Heart</span></h2>
                <p class="{{ $sectionDesc }} mt-5">The details that make every dining experience feel special.</p>
            </div>
            <div class="grid gap-6 md:grid-cols-3">
                @foreach([['fa-heart','Made with Passion','We believe good food starts with care, quality ingredients and attention to detail.'],['fa-users','For Every Gathering','A welcoming place for families, friends, celebrations and meaningful conversations.'],['fa-concierge-bell','Warm Service','Every guest deserves thoughtful attention and a comfortable dining experience.']] as [$icon, $title, $text])
                <div class="{{ $reveal }} border-b-[3px] border-transparent bg-white px-7 py-10 text-center hover:-translate-y-1 hover:border-gold">
                    <div class="mx-auto mb-6 grid h-[65px] w-[65px] place-items-center border border-gold text-[23px] text-gold-dark"><i class="fas {{ $icon }}"></i></div>
                    <h3 class="mb-3 font-serif text-[23px] font-medium">{{ $title }}</h3>
                    <p class="text-[13px] leading-[1.9] text-[#777a73]">{{ $text }}</p>
                </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- LOCATIONS + MAP --}}
    <section id="locations" class="bg-cream py-[75px] sm:py-[110px]">
        <div class="mx-auto w-[90%] max-w-[1200px]">
            <div class="{{ $reveal }} mx-auto mb-12 max-w-[650px] text-center">
                <p class="{{ $sectionLabel }}">Find Us</p>
                <h2 class="{{ $sectionTitle }}">Our <span class="text-gold">Locations</span></h2>
            </div>
            <div class="{{ $reveal }} relative" data-carousel>
                <button class="{{ $rcArrow }} left-0" data-dir="-1" aria-label="Previous"><i class="fas fa-chevron-left"></i></button>
                <div class="{{ $rcTrack }} py-2">
                    @foreach($locations as $l)
                    <div class="w-[290px] border-b-[3px] border-transparent bg-white p-7 shadow-sm transition duration-300 hover:-translate-y-1 hover:border-gold sm:w-[320px]">
                        <h3 class="mb-5 text-center font-serif text-[24px] text-gold-dark">{{ $l['city'] }}</h3>
                        <ul class="space-y-3 text-[13px] text-[#555]">
                            <li class="flex gap-3"><i class="fas fa-location-dot mt-0.5 text-gold-dark"></i>{{ $l['addr'] }}</li>
                            <li class="flex gap-3"><i class="fas fa-phone text-gold-dark"></i><a href="tel:{{ preg_replace('/\s/', '', $l['tel']) }}">{{ $l['tel'] }}</a></li>
                            <li class="flex gap-3"><i class="fab fa-whatsapp text-gold-dark"></i><a target="_blank" rel="noopener" href="https://wa.me/{{ preg_replace('/\D/', '', $l['wa']) }}">{{ $l['wa'] }}</a></li>
                            <li class="flex gap-3"><i class="far fa-clock text-gold-dark"></i>{{ $l['hrs'] }}</li>
                        </ul>
                        <button type="button" data-fly="{{ $l['lat'] }},{{ $l['lng'] }}" class="{{ $menuLink }} mt-5">View on map <i class="fas fa-arrow-right"></i></button>
                    </div>
                    @endforeach
                </div>
                <button class="{{ $rcArrow }} right-0" data-dir="1" aria-label="Next"><i class="fas fa-chevron-right"></i></button>
            </div>
            <div class="{{ $reveal }} mt-10 overflow-hidden rounded-xl border border-gold/30"><div id="royalMap" class="z-[1] h-[420px]"></div></div>
        </div>
    </section>

    {{-- FEEDBACK --}}
    <section id="feedback" class="bg-sand py-[75px] sm:py-[110px]">
        <div class="mx-auto w-[90%] max-w-[600px]">
            <form method="POST" action="{{ route('feedback.store') }}" class="{{ $reveal }} border border-gold/20 bg-white p-7 shadow-sm sm:p-10">
                @csrf
                <h2 class="mb-8 text-center font-serif text-[32px] font-medium text-gold-dark">Share Your Feedback</h2>
                @if(session('success'))<p class="mb-5 border border-gold/40 p-3 text-sm text-gold-dark">{{ session('success') }}</p>@endif
                @foreach([['name','Full Name','text','Enter your name'],['email','Email Address','email','Enter your email'],['phone','Phone Number','tel','Enter your phone number']] as [$n, $lb, $t, $ph])
                <label class="mb-5 block text-sm font-medium">{{ $lb }}
                    <input name="{{ $n }}" type="{{ $t }}" value="{{ old($n) }}" placeholder="{{ $ph }}" {{ $n !== 'phone' ? 'required' : '' }} class="mt-2 w-full border border-[#ded9cd] bg-white px-4 py-3.5 text-sm outline-none transition focus:border-gold">
                    @error($n)<span class="text-xs text-red-500">{{ $message }}</span>@enderror
                </label>
                @endforeach
                <label class="mb-6 block text-sm font-medium">Your Feedback
                    <textarea name="message" rows="5" required placeholder="Tell us about your experience..." class="mt-2 w-full border border-[#ded9cd] bg-white px-4 py-3.5 text-sm outline-none transition focus:border-gold">{{ old('message') }}</textarea>
                    @error('message')<span class="text-xs text-red-500">{{ $message }}</span>@enderror
                </label>
                <button type="submit" class="{{ $goldBtn }} w-full">Submit Feedback <i class="fas fa-paper-plane"></i></button>
            </form>
        </div>
    </section>

    {{-- CONTACT --}}
    <section id="contact" class="bg-dark py-[75px] text-white sm:py-[110px]">
        <div class="mx-auto grid w-[90%] max-w-[1200px] gap-12 md:grid-cols-2 lg:gap-20">
            <div class="{{ $reveal }}">
                <p class="{{ $sectionLabel }}">Get in Touch</p>
                <h2 class="{{ $sectionTitle }}">We Would Love <span class="text-gold">to Welcome You.</span></h2>
                <p class="{{ $sectionDesc }} my-5 !text-[#aeb5ad]">Planning a visit or have a question? Get in touch with our team for reservations and enquiries.</p>
                @foreach([['fas','fa-calendar-check','Table Reservations','Reserve your preferred table online.'],['fas','fa-envelope','General Enquiries','Send your questions through our contact form.'],['fas','fa-clock','Visiting Hours','Please contact our team for current opening hours.'],['fab','fa-whatsapp','WhatsApp','0300 5371521']] as [$style, $icon, $title, $text])
                <div class="mt-6 flex items-start gap-4">
                    <i class="{{ $style }} {{ $icon }} mt-1 text-xl text-gold"></i>
                    <div>
                        <h4 class="mb-1.5 text-[13px]">{{ $title }}</h4>
                        <p class="text-[13px] leading-[1.8] text-[#aeb5ad]">{{ $text }}</p>
                    </div>
                </div>
                @endforeach
            </div>
            <div class="{{ $reveal }} border border-gold/20 bg-[#1a2a22] p-7 sm:p-10">
                <h3 class="mb-4 font-serif text-[30px] font-medium">Plan Your Visit</h3>
                <p class="mb-6 text-sm leading-[1.9] text-[#aeb5ad]">We look forward to welcoming you. Make a reservation or send us a message and our team will assist you.</p>
                <div class="grid gap-4">
                    <a href="{{ route('reservation.create') }}" class="{{ $goldBtn }}"><i class="fas fa-calendar-alt"></i> Reserve a Table</a>
                    <a href="https://wa.me/923005371521?text=Assalam%20o%20Alaikum%2C%20I%20would%20like%20to%20make%20a%20reservation." target="_blank" rel="noopener noreferrer" class="inline-flex items-center justify-center gap-3 border border-[#25D366] bg-[#25D366] px-6 py-4 text-xs font-bold uppercase tracking-[1.5px] text-white transition duration-300 hover:-translate-y-0.5 hover:bg-transparent hover:text-[#25D366]"><i class="fab fa-whatsapp text-base"></i> Chat on WhatsApp</a>
                    <a href="{{ route('contact.create') }}" class="{{ $outlineBtn }}"><i class="fas fa-paper-plane"></i> Contact Our Team</a>
                    @auth
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="{{ $outlineBtn }} w-full cursor-pointer hover:!border-red-400 hover:!bg-red-500 hover:!text-white"><i class="fas fa-right-from-bracket"></i> Logout</button>
                    </form>
                    @endauth
                </div>
            </div>
        </div>
    </section>

    {{-- FOOTER --}}
    <footer class="bg-[#0c1511] pb-6 pt-16 text-white">
        <div class="mx-auto w-[90%] max-w-[1200px]">
            <div class="grid gap-9 pb-12 sm:grid-cols-2 md:gap-12 lg:grid-cols-[1.5fr_1fr_1fr_1fr]">
                <div>
                    <a href="{{ route('home') }}" class="flex items-center gap-3 text-white">
                        <div class="grid h-[45px] w-[45px] place-items-center border border-gold font-serif text-[28px] text-gold"> R</div>
                        <div>
                            <div class="font-serif text-[21px] tracking-[2px]">ROYAL</div>
                            <small class="mt-1 block text-[8px] uppercase tracking-[3px] text-gold">Restaurant</small>
                        </div>
                    </a>
                    <p class="my-5 max-w-[300px] text-[13px] leading-[1.9] text-[#aeb5ad]">Bringing together beautiful flavours, warm hospitality and memorable dining moments.</p>
                    <div class="flex gap-3">
                        <a href="https://www.facebook.com/profile.php?id=61590594772205" target="_blank" rel="noopener noreferrer" aria-label="Facebook" class="grid h-[42px] w-[42px] place-items-center rounded-full border border-gold/40 text-gold transition duration-300 hover:-translate-y-1 hover:border-[#1877F2] hover:bg-[#1877F2] hover:text-white"><i class="fab fa-facebook-f"></i></a>
                        <a href="https://wa.me/923005371521" target="_blank" rel="noopener noreferrer" aria-label="WhatsApp" class="grid h-[42px] w-[42px] place-items-center rounded-full border border-gold/40 text-lg text-gold transition duration-300 hover:-translate-y-1 hover:border-[#25D366] hover:bg-[#25D366] hover:text-white"><i class="fab fa-whatsapp"></i></a>
                    </div>
                </div>
                <div>
                    <h4 class="mb-6 font-serif text-xl font-medium text-gold">Explore</h4>
                    <ul class="space-y-4">
                        <li><a class="{{ $footerLink }}" href="#home">Home</a></li>
                        <li><a class="{{ $footerLink }}" href="#about">Our Story</a></li>
                        <li><a class="{{ $footerLink }}" href="#menu">Our Menu</a></li>
                        <li><a class="{{ $footerLink }}" href="#experience">Experience</a></li>
                        <li><a class="{{ $footerLink }}" href="#gallery">Gallery</a></li>
                        <li><a class="{{ $footerLink }}" href="#locations">Locations</a></li>
                    </ul>
                </div>
                <div>
                    <h4 class="mb-6 font-serif text-xl font-medium text-gold">Quick Links</h4>
                    <ul class="space-y-4">
                        <li><a class="{{ $footerLink }}" href="{{ route('reservation.create') }}">Reservations</a></li>
                        <li><a class="{{ $footerLink }}" href="{{ route('contact.create') }}">Contact Us</a></li>
                        <li><a class="{{ $footerLink }}" href="#feedback">Feedback</a></li>
                        @auth
                        <li><a class="{{ $footerLink }}" href="{{ route('dashboard') }}">Dashboard</a></li>
                        <li>
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit" class="{{ $footerLink }} cursor-pointer hover:!text-red-400"><i class="fas fa-right-from-bracket mr-1"></i> Logout</button>
                            </form>
                        </li>
                        @else
                        <li><a class="{{ $footerLink }}" href="{{ route('login') }}">Login</a></li>
                        @if(Route::has('register'))
                        <li><a class="{{ $footerLink }}" href="{{ route('register') }}">Register</a></li>
                        @endif
                        @endauth
                    </ul>
                </div>
                <div>
                    <h4 class="mb-6 font-serif text-xl font-medium text-gold">Visit Us</h4>
                    <ul class="space-y-4">
                        <li><a class="{{ $footerLink }}" href="#contact">Reservations &amp; Enquiries</a></li>
                        <li><a class="{{ $footerLink }}" href="#contact">Opening Hours</a></li>
                        <li><a class="{{ $footerLink }}" href="{{ route('contact.create') }}">Send a Message</a></li>
                        <li><a class="{{ $footerLink }}" href="{{ route('reservation.create') }}">Book a Table</a></li>
                    </ul>
                </div>
            </div>
            <div class="flex flex-col gap-5 border-t border-white/10 pt-6 text-center text-xs text-[#89948c] sm:flex-row sm:justify-between sm:text-left">
                <p>&copy; <span id="year"></span> Royal Restaurant. All Rights Reserved.</p>
                <p>Crafted with care for a royal dining experience.</p>
            </div>
        </div>
    </footer>

    {{-- MENU + CHECKOUT POPUPS --}}
    <div id="menuModal" class="fixed inset-0 z-[100000] hidden items-center justify-center bg-black/70 p-4" role="dialog" aria-modal="true" aria-labelledby="mmTitle">
        <div class="max-h-[88vh] w-full max-w-[560px] overflow-y-auto bg-white shadow-2xl">
            <div class="sticky top-0 flex items-center justify-between border-b border-gold/30 bg-dark px-6 py-4 text-white">
                <h3 id="mmTitle" class="font-serif text-2xl text-gold-light"></h3>
                <button type="button" id="mmClose" class="text-2xl leading-none hover:text-gold" aria-label="Close">&times;</button>
            </div>
            <div id="mmItems" class="divide-y divide-[#ece7da] px-6"></div>
            <div class="border-t border-gold/30 bg-sand px-6 py-5">
                <div class="mb-4 flex items-center justify-between text-sm font-bold"><span>Total</span><span id="mmTotal" class="font-serif text-xl text-gold-dark">Rs. 0</span></div>
                <button type="button" id="mmCheckout" class="{{ $goldBtn }} w-full"><i class="fas fa-shopping-cart"></i> Continue to Order</button>
            </div>
        </div>
    </div>

    <div id="checkoutModal" class="fixed inset-0 z-[100001] hidden items-center justify-center bg-black/70 p-4" role="dialog" aria-modal="true" aria-labelledby="checkoutTitle">
        <div class="max-h-[90vh] w-full max-w-lg overflow-y-auto bg-white p-6 shadow-2xl">
            <div class="mb-5 flex items-center justify-between"><h3 id="checkoutTitle" class="font-serif text-2xl">Complete Your Order</h3><button type="button" id="checkoutClose" class="text-2xl" aria-label="Close">&times;</button></div>
            <form method="POST" action="{{ route('orders.store') }}" id="orderForm">
                @csrf
                <input type="hidden" name="items" id="orderItems">
                <label class="mb-4 block text-sm font-semibold">Customer Name<input name="customer_name" value="{{ old('customer_name') }}" required maxlength="120" class="mt-2 w-full border border-[#ded9cd] p-3" placeholder="Enter your name"></label>
                <label class="mb-4 block text-sm font-semibold">Phone Number<input name="phone" type="tel" value="{{ old('phone') }}" required maxlength="30" class="mt-2 w-full border border-[#ded9cd] p-3" placeholder="03XXXXXXXXX"></label>
                <label class="mb-4 block text-sm font-semibold">Delivery Address<textarea name="address" required maxlength="1000" rows="3" class="mt-2 w-full border border-[#ded9cd] p-3" placeholder="Enter complete address">{{ old('address') }}</textarea></label>
                <label class="mb-4 block text-sm font-semibold">Order Notes<textarea name="notes" maxlength="1000" rows="2" class="mt-2 w-full border border-[#ded9cd] p-3" placeholder="Optional instructions">{{ old('notes') }}</textarea></label>
                <div class="mb-5 flex justify-between border-t pt-4 font-bold"><span>Order Total</span><span id="checkoutTotal" class="text-gold-dark">Rs. 0</span></div>
                <button type="submit" id="submitOrder" class="{{ $goldBtn }} w-full"><i class="fas fa-check-circle"></i> Place Order</button>
            </form>
        </div>
    </div>

    <a href="https://wa.me/923005371521?text=Assalam%20o%20Alaikum%2C%20I%20would%20like%20to%20make%20a%20reservation." target="_blank" rel="noopener noreferrer" aria-label="Chat on WhatsApp" class="group fixed bottom-[132px] right-[12px] z-[99999] overflow-hidden rounded-full focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-[#25D366] sm:bottom-[86px] sm:right-[22px]">
        <span class="absolute inset-0 animate-ping rounded-full bg-[#25D366] opacity-40 transition-opacity duration-300 group-hover:opacity-70"></span>
        <span class="relative grid h-11 w-11 place-items-center rounded-full bg-[#25D366] text-[23px] text-white shadow-[0_8px_25px_rgba(37,211,102,.45)] transition duration-300 group-hover:scale-110 group-hover:bg-[#20b85a] group-hover:shadow-[0_10px_30px_rgba(37,211,102,.7)] group-active:scale-95 sm:h-[54px] sm:w-[54px] sm:text-[26px]"><i class="fab fa-whatsapp"></i></span>
    </a>
    <audio id="royalMusic" loop preload="auto"><source src="{{ asset('videos/royal-restaurant-music.mp3') }}" type="audio/mpeg"></audio>
    <button id="musicToggle" type="button" data-playing="false" aria-label="Play background music" title="Play background music"
            class="fixed bottom-[78px] right-[12px] z-[99999] flex cursor-pointer items-center gap-2 border border-gold-light bg-gold px-3 py-2.5 text-[9px] font-bold uppercase tracking-[1px] text-dark shadow-[0_8px_25px_rgba(0,0,0,.25)] transition-all duration-300 hover:-translate-y-[3px] hover:bg-gold-light sm:bottom-[22px] sm:right-[22px] sm:px-[19px] sm:py-[13px] sm:text-[11px] data-[playing=true]:bg-dark data-[playing=true]:text-gold-light">
        <i id="musicIcon" class="fas fa-music"></i><span id="musicText">Play Music</span>
    </button>

<script src="https://cdnjs.cloudflare.com/ajax/libs/leaflet/1.9.4/leaflet.min.js"></script>
<script>
    const orderNotification = document.getElementById('orderNotification');
    if (orderNotification) {
        window.setTimeout(() => {
            orderNotification.classList.add('pointer-events-none', '-translate-y-2', 'opacity-0');
            window.setTimeout(() => orderNotification.remove(), 300);
        }, 5000);
    }

    const navbar = document.getElementById('navbar');
    const menuToggle = document.getElementById('menuToggle');
    const navLinks = document.getElementById('navLinks');

    function onScroll() {
        const scrolled = window.scrollY > 40;
        navbar.classList.toggle('bg-[#0f1814]/90', scrolled);
        navbar.classList.toggle('bg-[#0f1814]/30', !scrolled);
    }
    window.addEventListener('scroll', onScroll, { passive: true });
    onScroll();

    menuToggle.addEventListener('click', () => {
        const open = navLinks.classList.toggle('hidden') === false;
        navLinks.classList.toggle('flex', open);
        menuToggle.setAttribute('aria-expanded', open);
    });
    navLinks.querySelectorAll('a[href^="#"]').forEach(link => {
        link.addEventListener('click', () => {
            if (window.innerWidth < 768) {
                navLinks.classList.add('hidden');
                navLinks.classList.remove('flex');
                menuToggle.setAttribute('aria-expanded', 'false');
            }
        });
    });

    const revealObserver = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) { entry.target.classList.add('visible'); revealObserver.unobserve(entry.target); }
        });
    }, { threshold: 0.12 });
    document.querySelectorAll('.reveal').forEach(el => revealObserver.observe(el));

    // Auto-highlight menu cards (state lives in data-active)
    const menuCards = document.querySelectorAll('#menuGrid .menu-card');
    if (menuCards.length) {
        let current = 0;
        setInterval(() => {
            menuCards.forEach(card => card.dataset.active = 'false');
            menuCards[current].dataset.active = 'true';
            current = (current + 1) % menuCards.length;
        }, 2500);
    }

    document.getElementById('year').textContent = new Date().getFullYear();

    const heroVideo = document.getElementById('royalHeroVideo');
    if (heroVideo) heroVideo.play().catch(() => {});

    const music = document.getElementById('royalMusic');
    const musicToggle = document.getElementById('musicToggle');
    const musicText = document.getElementById('musicText');
    const musicIcon = document.getElementById('musicIcon');
    musicToggle.addEventListener('click', () => {
        if (music.paused) {
            music.play().then(() => {
                musicToggle.dataset.playing = 'true';
                musicText.textContent = 'Pause Music';
                musicIcon.className = 'fas fa-pause';
            }).catch(() => {});
        } else {
            music.pause();
            musicToggle.dataset.playing = 'false';
            musicText.textContent = 'Play Music';
            musicIcon.className = 'fas fa-music';
        }
    });

    // ---- Carousels ----
    document.querySelectorAll('[data-carousel]').forEach(box => {
        const track = box.querySelector('.rc-track');
        box.querySelectorAll('[data-dir]').forEach(b => b.addEventListener('click', () => {
            track.scrollBy({ left: b.dataset.dir * Math.max(track.clientWidth * 0.8, 280), behavior: 'smooth' });
        }));
    });

    // ---- Royal city menus ----
    // Update these sample prices with each branch's approved menu prices.
    const royalMenuData = {
        'À la carte': [
            {name:'Chicken Karahi', detail:'Traditional Pakistani favourite', price:'Half Rs. 1,800 · Full Rs. 3,200', image:'photo-1565557623262-b51c2513a641'},
            {name:'Chicken Tikka', detail:'Freshly marinated and grilled', price:'Quarter Rs. 550 · Half Rs. 1,000', image:'photo-1544025162-d76694265947'},
            {name:'Seekh Kabab', detail:'Charcoal grilled kababs', price:'4 Pieces Rs. 700', image:'photo-1555939594-58d7cb561ad1'},
            {name:'Mutton Handi', detail:'Slow-cooked rich handi', price:'Half Rs. 2,400', image:'photo-1547592180-85f173990554'},
            {name:'BBQ Family Platter', detail:'A selection made for sharing', price:'Rs. 3,500', image:'photo-1476224203421-9ac39bcb3327'},
            {name:'Daal Mash', detail:'Classic comfort food', price:'Rs. 750', image:'photo-1504674900247-0877df9cc836'},
            {name:'Fresh Salad', detail:'Seasonal fresh vegetables', price:'Rs. 450', image:'photo-1540189549336-e6e99c3679fe'}
        ],
        'Buffet Menu': [
            {name:'Royal Lunch Buffet', detail:'A selection of lunch favourites', price:'Rs. 1,999 per person', image:'photo-1555244162-803834f70033'},
            {name:'Royal Dinner Buffet', detail:'An evening dining selection', price:'Rs. 2,499 per person', image:'photo-1414235077428-338989a2e8c0'},
            {name:'Weekend Family Buffet', detail:'Enjoy a meal together', price:'Rs. 2,799 per person', image:'photo-1559339352-11d035aa65de'}
        ]
    };
    let selectedCity = 'Islamabad';
    let selectedMenuType = 'À la carte';
    const cityMenuCards = document.getElementById('cityMenuCards');
    const menuTitle = document.getElementById('menuTitle');
    const menuSubtitle = document.getElementById('menuSubtitle');

    function renderCityMenu() {
        menuTitle.textContent = selectedCity + ' — ' + selectedMenuType;
        menuSubtitle.textContent = selectedMenuType === 'Buffet Menu'
            ? 'Buffet prices are shown per person where applicable.'
            : 'Explore individual dishes and their sample prices.';
        cityMenuCards.innerHTML = '';
        (royalMenuData[selectedMenuType] || []).forEach(item => {
            const card = document.createElement('article');
            card.className = 'overflow-hidden border border-[#e4ddcf] bg-white shadow-sm transition duration-300 hover:-translate-y-1 hover:shadow-xl';
            const img = document.createElement('img');
            img.src = 'https://images.unsplash.com/' + item.image + '?auto=format&fit=crop&w=700&q=80';
            img.alt = item.name;
            img.loading = 'lazy';
            img.className = 'h-48 w-full object-cover';
            const body = document.createElement('div');
            body.className = 'p-5';
            const name = document.createElement('h4');
            name.className = 'font-serif text-xl text-dark';
            name.textContent = item.name;
            const detail = document.createElement('p');
            detail.className = 'mt-2 min-h-10 text-sm leading-6 text-[#777a73]';
            detail.textContent = item.detail;
            const price = document.createElement('p');
            price.className = 'mt-4 border-t border-[#eee8dc] pt-4 text-sm font-bold text-gold-dark';
            price.textContent = item.price;
            body.append(name, detail, price);
            card.append(img, body);
            cityMenuCards.appendChild(card);
        });
    }

    function setupMenuTabs(id, dataAttr, onSelect) {
        const wrap = document.getElementById(id);
        if (!wrap) return;
        wrap.querySelectorAll('button').forEach(button => {
            button.addEventListener('click', () => {
                wrap.querySelectorAll('button').forEach(tab => tab.dataset.on = 'false');
                button.dataset.on = 'true';
                onSelect(button.dataset[dataAttr]);
                renderCityMenu();
            });
        });
    }
    setupMenuTabs('cityTabs', 'city', value => selectedCity = value);
    setupMenuTabs('typeTabs', 'type', value => selectedMenuType = value);
    renderCityMenu();

    // ---- Map ----
    const places = {!! json_encode($mapPlaces) !!};
    const map = L.map('royalMap', { scrollWheelZoom: false }).setView([32.9, 73.0], 6);
    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', { attribution: '&copy; OpenStreetMap contributors' }).addTo(map);
    places.forEach(p => L.marker([p.lat, p.lng]).addTo(map).bindPopup('<b>' + p.city + '</b><br>' + (p.addr || '')));
    document.querySelectorAll('[data-fly]').forEach(b => b.addEventListener('click', () => {
        const [la, ln] = b.dataset.fly.split(',').map(Number);
        map.flyTo([la, ln], 13);
        document.getElementById('royalMap').scrollIntoView({ behavior: 'smooth', block: 'center' });
    }));

    // ---- Menu selection + database checkout ----
    const menuCardsData = {!! json_encode($cards->values()) !!};
    const modal = document.getElementById('menuModal');
    const checkoutModal = document.getElementById('checkoutModal');
    const mmItems = document.getElementById('mmItems');
    const mmTotal = document.getElementById('mmTotal');
    const rs = n => 'Rs. ' + Number(n).toLocaleString('en-PK');
    let currentCat = null;

    function selectedItems() {
        const items = [];
        mmItems.querySelectorAll('[data-row]').forEach(row => {
            const quantity = Math.max(0, Math.min(50, parseInt(row.querySelector('.qty').value, 10) || 0));
            const select = row.querySelector('select');
            if (quantity > 0) {
                items.push({ menu_item_id: Number(row.dataset.id), size: select.options[select.selectedIndex].dataset.label || 'Regular', quantity });
            }
        });
        return items;
    }

    function recalcMenu() {
        let total = 0;
        mmItems.querySelectorAll('[data-row]').forEach(row => {
            const quantity = Math.max(0, Math.min(50, parseInt(row.querySelector('.qty').value, 10) || 0));
            const select = row.querySelector('select');
            const price = Number(select.value) || 0;
            row.querySelector('.line-price').textContent = rs(price);
            total += price * quantity;
        });
        mmTotal.textContent = rs(total);
    }

    function openMenu(index) {
        currentCat = menuCardsData[index];
        document.getElementById('mmTitle').textContent = currentCat.name;
        mmItems.innerHTML = '';
        const items = currentCat.items || [];
        if (!items.length) mmItems.innerHTML = '<p class="py-8 text-center text-sm text-[#777a73]">Is category mein abhi items available nahi hain.</p>';

        items.forEach(item => {
            const row = document.createElement('div');
            row.dataset.row = '1';
            row.dataset.id = item.id || '';
            row.className = 'flex flex-wrap items-center gap-3 py-4';
            const details = document.createElement('div');
            details.className = 'min-w-[140px] flex-1';
            const name = document.createElement('div');
            name.className = 'font-serif text-lg';
            name.textContent = item.name;
            const priceLabel = document.createElement('div');
            priceLabel.className = 'line-price text-sm font-bold text-gold-dark';
            details.append(name, priceLabel);

            const select = document.createElement('select');
            select.className = 'border border-[#ded9cd] bg-white px-3 py-2 text-sm';
            const prices = item.prices || {};
            Object.entries(prices).forEach(([label, amount]) => {
                const option = document.createElement('option');
                option.value = Number(amount) || 0;
                option.dataset.label = label;
                option.textContent = `${label} - ${rs(amount)}`;
                select.appendChild(option);
            });
            const qty = document.createElement('input');
            qty.type = 'number'; qty.min = '0'; qty.max = '50'; qty.value = '0';
            qty.className = 'qty w-16 border border-[#ded9cd] px-2 py-2 text-center text-sm';
            qty.setAttribute('aria-label', 'Quantity');
            select.addEventListener('change', recalcMenu);
            qty.addEventListener('input', recalcMenu);
            row.append(details, select, qty);
            mmItems.appendChild(row);
        });
        recalcMenu();
        modal.classList.remove('hidden'); modal.classList.add('flex');
        document.body.style.overflow = 'hidden';
    }

    function closeMenu() { modal.classList.add('hidden'); modal.classList.remove('flex'); document.body.style.overflow = ''; }
    function closeCheckout() { checkoutModal.classList.add('hidden'); checkoutModal.classList.remove('flex'); document.body.style.overflow = ''; }

    document.querySelectorAll('[data-open-menu]').forEach(button => button.addEventListener('click', () => openMenu(Number(button.dataset.openMenu))));
    document.getElementById('mmClose').addEventListener('click', closeMenu);
    modal.addEventListener('click', event => { if (event.target === modal) closeMenu(); });

    document.getElementById('mmCheckout').addEventListener('click', () => {
        const items = selectedItems();
        if (!items.length) { alert('Order ke liye kam az kam aik item aur quantity select karein.'); return; }
        if (items.some(item => !Number.isInteger(item.menu_item_id) || item.menu_item_id <= 0)) {
            alert('Selected menu item database record se link nahi hai. Admin se menu item verify karein.'); return;
        }
        document.getElementById('orderItems').value = JSON.stringify(items);
        document.getElementById('checkoutTotal').textContent = mmTotal.textContent;
        closeMenu();
        checkoutModal.classList.remove('hidden'); checkoutModal.classList.add('flex');
        document.body.style.overflow = 'hidden';
    });

    document.getElementById('checkoutClose').addEventListener('click', closeCheckout);
    checkoutModal.addEventListener('click', event => { if (event.target === checkoutModal) closeCheckout(); });
    document.getElementById('orderForm').addEventListener('submit', event => {
        const items = selectedItems();
        if (!items.length || items.some(item => !item.menu_item_id)) {
            event.preventDefault(); alert('Please select valid database menu items.'); return;
        }
        document.getElementById('orderItems').value = JSON.stringify(items);
        const button = document.getElementById('submitOrder');
        button.disabled = true; button.textContent = 'Submitting Order...';
    });
    document.addEventListener('keydown', event => { if (event.key === 'Escape') { closeMenu(); closeCheckout(); } });

    // ---- Image fallback: Unsplash/storage image fail ho to alternate photo try karein ----
    (function () {
        function fallbackImage(img) {
            if (!img || img.dataset.fallbackTried === '2') return;
            const seed = (img.alt || 'royal-food').toLowerCase().replace(/[^a-z0-9]+/g, '-').slice(0, 35) || 'royal-food';
            if (img.dataset.fallbackTried !== '1') {
                img.dataset.fallbackTried = '1';
                img.src = 'https://picsum.photos/seed/royal-' + seed + '/900/650';
            } else {
                img.dataset.fallbackTried = '2';
                img.onerror = null;
                // Offline-safe visible fallback if both image services fail.
                img.src = 'data:image/svg+xml;charset=UTF-8,' + encodeURIComponent(
                    '<svg xmlns="http://www.w3.org/2000/svg" width="900" height="650" viewBox="0 0 900 650"><defs><linearGradient id="g" x1="0" y1="0" x2="1" y2="1"><stop stop-color="#192720"/><stop offset="1" stop-color="#354b3d"/></linearGradient></defs><rect width="900" height="650" fill="url(#g)"/><circle cx="450" cy="255" r="105" fill="#d6ad69" opacity=".18"/><path d="M300 390 Q450 280 600 390 L650 475 L250 475Z" fill="#d6ad69" opacity=".8"/><text x="450" y="545" text-anchor="middle" font-family="Arial" font-size="34" fill="#efd39a">ROYAL RESTAURANT</text></svg>'
                );
            }
        }
        // Capture errors for existing and dynamically inserted images.
        document.addEventListener('error', event => {
            if (event.target && event.target.tagName === 'IMG') fallbackImage(event.target);
        }, true);
    })();

</script>
</body>
</html>