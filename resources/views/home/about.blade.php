@extends('layouts.base')

@section('content')
<section class="py-20 relative overflow-hidden">
<div class="absolute top-0 left-1/2 -translate-x-1/2 w-full h-full opacity-10 pointer-events-none">
<div class="absolute top-0 right-0 w-96 h-96 bg-primary rounded-full blur-[120px]"></div>
<div class="absolute bottom-0 left-0 w-96 h-96 bg-purple-400 rounded-full blur-[120px]"></div>
</div>
<div class="container mx-auto px-6 text-center relative z-10 pt-16">
<span class="inline-block px-4 py-1.5 rounded-full bg-primary/10 text-primary text-xs font-bold uppercase tracking-wider mb-4">Besoin d'aide ?</span>
<h1 class="text-4xl md:text-6xl font-extrabold mb-6 text-slate-900 dark:text-white leading-tight">
                    Nous sommes là pour <br/><span class="text-primary">vous accompagner.</span>
</h1>
<p class="text-lg text-slate-600 dark:text-slate-400 max-w-2xl mx-auto">
                    Découvrez qui nous sommes et trouvez les réponses à toutes vos questions sur l'organisation de vos événements d'exception.
                </p>
</div>
</section>
<section class="py-16 bg-white dark:bg-slate-900/50">
    <div class="container mx-auto px-6">
        <!-- Content from original HTML FAQ & About -->
        <div class="grid lg:grid-cols-2 gap-16 items-center">
             <!-- Images and Story content -->
             <div class="relative">
                <div class="grid grid-cols-2 gap-4">
                <img alt="Réception élégante" class="rounded-3xl shadow-2xl h-64 w-full object-cover" src="https://lh3.googleusercontent.com/aida-public/AB6AXuCqBSdFxPSYQGSNeZwaJB9kCPrbZL07QBzTjDB4MlLna3ghvto0wTpJVahQESBW-TqEnUCtO7oVRMABrG80BSNaHh9fVnUkd6M9BmRHc2YDx2mgQG9E8VqxkS3AukZER_LOa0cTH8y6_g3Li_-49RxUsopbRiBi_yudNIAwwJJOOT4AoOL3TZC3cx9W9w5k2ihgc1BgJ1wVgDsfgyNvF1T3FlK17kc3sIpy4_aE0JEaujjPso9MfDEBGm7U2xc_9RrmNHFeimeDSJs"/>
                <img alt="Salle de réception" class="rounded-3xl shadow-2xl h-80 w-full object-cover mt-8" src="https://lh3.googleusercontent.com/aida-public/AB6AXuDjsKowQnp111-DyjMgibI88rAFnxcGBreHI05RskNLggNok1xOGghTQVi7CgHNbOKdpC5Omgn60lZk0M5P3ngvHnyBqQbv5YqelRqdq3JGGE1mjWbbOge1i5wEVd6pSHSEZvInyjcN9Ldr00bv6DF27N5OXFWA_04yhTPFOwX3LIkpO8D2iX5gp6kqqq7zQE7KscOWTd9BNuDMCqbM_9i1DetuqmDHsBwLtMflCFdK32gvjn_Vg36Qr8O4gNTdfOZhH65XTRon4Dw"/>
                </div>
            </div>
            <div class="space-y-6">
                <h2 class="text-3xl font-bold text-slate-900 dark:text-white">Notre Histoire</h2>
                <p class="text-lg text-slate-600 dark:text-slate-400">Fondée avec la passion de créer des moments inoubliables...</p>
            </div>
        </div>
    </div>
</section>
@endsection
