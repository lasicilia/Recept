@extends('layouts.base')

@section('content')
<header class="py-16 bg-white dark:bg-slate-900 border-b border-slate-200 dark:border-slate-800 pt-24">
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
<h1 class="text-4xl md:text-5xl font-bold text-slate-900 dark:text-white mb-4">Notre Équipe et Contact</h1>
<p class="text-lg text-slate-600 dark:text-slate-400 max-w-2xl mx-auto">
                Découvrez les passionnés qui se cachent derrière Recept et n'hésitez pas à nous contacter.
            </p>
</div>
</header>
<section class="py-20 bg-slate-50 dark:bg-slate-900/50">
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
<div class="grid grid-cols-1 lg:grid-cols-2 gap-12 items-start">
<div class="bg-white dark:bg-slate-800 p-8 md:p-10 rounded-[2rem] shadow-xl border border-slate-100 dark:border-slate-700">
<h2 class="text-3xl font-bold text-slate-900 dark:text-white mb-8">Envoyez-nous un message</h2>
<form action="#" class="space-y-6">
<div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
<div>
<label class="block text-sm font-semibold text-slate-700 dark:text-slate-300 mb-2">Prénom</label>
<input class="w-full px-4 py-3 rounded-xl border border-slate-200 dark:border-slate-600 bg-slate-50 dark:bg-slate-700 focus:ring-2 focus:ring-primary focus:border-transparent transition-all outline-none" type="text"/>
</div>
<div>
<label class="block text-sm font-semibold text-slate-700 dark:text-slate-300 mb-2">Nom</label>
<input class="w-full px-4 py-3 rounded-xl border border-slate-200 dark:border-slate-600 bg-slate-50 dark:bg-slate-700 focus:ring-2 focus:ring-primary focus:border-transparent transition-all outline-none" type="text"/>
</div>
</div>
<div>
<label class="block text-sm font-semibold text-slate-700 dark:text-slate-300 mb-2">Email</label>
<input class="w-full px-4 py-3 rounded-xl border border-slate-200 dark:border-slate-600 bg-slate-50 dark:bg-slate-700 focus:ring-2 focus:ring-primary focus:border-transparent transition-all outline-none" type="email"/>
</div>
<div>
<label class="block text-sm font-semibold text-slate-700 dark:text-slate-300 mb-2">Message</label>
<textarea class="w-full px-4 py-3 rounded-xl border border-slate-200 dark:border-slate-600 bg-slate-50 dark:bg-slate-700 focus:ring-2 focus:ring-primary focus:border-transparent transition-all outline-none" rows="4"></textarea>
</div>
<button class="w-full py-4 bg-primary hover:bg-indigo-600 text-white font-bold rounded-xl shadow-lg shadow-indigo-500/30 transition-all transform hover:-translate-y-1" type="submit">
                            Envoyer le message
                        </button>
</form>
</div>
<div class="space-y-8">
<div class="bg-white dark:bg-slate-800 p-8 rounded-[2rem] shadow-sm border border-slate-100 dark:border-slate-700">
<h3 class="text-xl font-bold text-slate-900 dark:text-white mb-6">Nos Coordonnées</h3>
<!-- Contact info... -->
<p>contact@recept.com</p>
</div>
</div>
</div>
</div>
</section>
@endsection
