<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#090d0b">

    <title>{{ __('Access Restricted') }} | {{ config('app.name', 'Royal Restaurant') }}</title>

    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700;800&family=Playfair+Display:wght@600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

    <style>
        body {
            font-family: 'DM Sans', sans-serif;
            background:
                radial-gradient(circle at 15% 20%, rgba(214, 173, 105, 0.10), transparent 26rem),
                radial-gradient(circle at 85% 80%, rgba(214, 173, 105, 0.08), transparent 24rem),
                #090d0b;
        }

        .error-card {
            box-shadow:
                0 24px 70px rgba(0, 0, 0, 0.48),
                inset 0 1px 0 rgba(255, 255, 255, 0.04);
        }

        .lock-ring {
            box-shadow:
                0 0 0 10px rgba(214, 173, 105, 0.055),
                0 18px 45px rgba(214, 173, 105, 0.16);
        }
    </style>
</head>
<body class="min-h-screen text-[#f7f4ed]">
    <main class="relative grid min-h-screen place-items-center overflow-hidden px-3 py-4">
        <div aria-hidden="true" class="absolute left-6 top-6 h-24 w-24 rounded-full border border-[#d6ad69]/10"></div>
        <div aria-hidden="true" class="absolute bottom-8 right-8 h-36 w-36 rounded-full border border-[#d6ad69]/10"></div>

        <section class="error-card relative w-full max-w-[360px] rounded-[20px] border border-white/[0.08] bg-[#111815] px-4 py-5 text-center sm:px-6 sm:py-6" aria-labelledby="error-title">
            <div class="mx-auto grid h-14 w-14 place-items-center rounded-full border border-[#d6ad69]/35 bg-[#d6ad69]/10 text-[#d6ad69] lock-ring">
                <i class="fas fa-lock text-[22px]" aria-hidden="true"></i>
            </div>

            <p class="mt-4 text-[10px] font-extrabold uppercase tracking-[0.32em] text-[#d6ad69]">
                Error 403
            </p>

            <h1 id="error-title" class="mt-2 font-['Playfair_Display'] text-2xl font-bold leading-tight sm:text-[28px]">
                Access Restricted
            </h1>
            <p dir="rtl" class="mt-1 text-base font-bold leading-tight text-[#f7f4ed]">
                رسائی محدود ہے
            </p>

            <p class="mx-auto mt-2 max-w-[300px] text-xs leading-5 text-[#aeb8b1] sm:text-sm">
                {{ $exception->getMessage() ?: __('You do not have permission to perform this action.') }}
            </p>
            <p dir="rtl" class="mx-auto mt-1 max-w-[300px] text-xs leading-5 text-[#aeb8b1]">
                آپ کو یہ عمل انجام دینے کی اجازت نہیں ہے۔
            </p>

            <div class="mt-4 h-px w-full bg-gradient-to-r from-transparent via-[#d6ad69]/25 to-transparent"></div>

            <div class="mt-4 flex flex-col-reverse justify-center gap-2 sm:flex-row">
                <a href="{{ url('/') }}"
                   class="grid h-10 place-items-center rounded-xl border border-white/10 px-3 text-xs font-bold text-[#dbe2dc] transition hover:border-[#d6ad69]/40 hover:text-[#d6ad69]">
                    <span class="flex items-center gap-2">
                        <i class="fas fa-house text-xs" aria-hidden="true"></i>
                        Home / ہوم
                    </span>
                </a>

                <button type="button" onclick="goBack()"
                        class="h-10 rounded-xl bg-gradient-to-r from-[#efd39a] via-[#d6ad69] to-[#a17b41] px-3 text-xs font-extrabold text-[#111815] transition hover:-translate-y-0.5 hover:shadow-lg hover:shadow-[#d6ad69]/10">
                    <span class="flex items-center justify-center gap-2">
                        <i class="fas fa-arrow-left text-xs" aria-hidden="true"></i>
                        Go Back / واپس جائیں
                    </span>
                </button>
            </div>
        </section>
    </main>

    <script>
        function goBack() {
            if (window.history.length > 1 && document.referrer) {
                window.history.back();
                return;
            }

            window.location.href = "{{ url('/') }}";
        }
    </script>
</body>
</html>
