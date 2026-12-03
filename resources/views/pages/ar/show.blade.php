@extends('layouts.ar')

@section('title', $arModel->nama_model.' · WireNest AR')

@section('content')
    <section class="mx-auto max-w-5xl px-4 py-8 sm:px-6 sm:py-12">
        <div class="rounded-3xl border border-line bg-white p-5 shadow-sm sm:p-8">
            <div class="flex flex-col gap-3 sm:flex-row sm:items-end sm:justify-between">
                <div>
                    <p class="store-eyebrow">Model augmented reality</p>
                    <h1 class="store-title mt-2 text-3xl sm:text-4xl">{{ $arModel->nama_model }}</h1>
                    <p class="mt-2 text-sm text-stone-500">Format {{ strtoupper($modelFormat) }} · Geser untuk memutar, cubit untuk memperbesar.</p>
                </div>
                <a href="{{ $modelUrl }}" download class="inline-flex min-h-11 items-center justify-center rounded-xl border border-line px-4 text-sm font-semibold text-botanical-800 transition hover:bg-botanical-50 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-botanical-700">Unduh model 3D</a>
            </div>

            <div data-ar-viewer data-model-url="{{ $modelUrl }}" data-model-format="{{ $modelFormat }}" class="mt-6">
                <div data-ar-stage class="relative h-[min(64vh,560px)] min-h-[320px] overflow-hidden rounded-2xl bg-[#f3f1e8]">
                    <p data-ar-loading role="status" aria-live="polite" class="absolute inset-0 z-10 flex items-center justify-center px-6 text-center text-sm text-stone-600">Menyiapkan model 3D...</p>
                    <p data-ar-error role="alert" hidden class="absolute inset-x-4 top-4 z-20 rounded-xl border border-rose-200 bg-white/95 p-4 text-sm text-rose-800 shadow-sm"></p>
                </div>
                <div class="mt-4 flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
                    <p data-ar-capability role="status" aria-live="polite" class="text-sm leading-5 text-stone-600">Model 3D dapat diputar langsung di halaman ini. Di AR bebas, arahkan kamera ke permukaan datar lalu ketuk untuk meletakkan model.</p>
                    <div class="flex flex-wrap gap-2">
                        <button type="button" data-ar-enter disabled class="inline-flex min-h-11 items-center justify-center rounded-xl border border-line px-4 text-sm font-semibold text-botanical-800 transition hover:bg-botanical-50 disabled:cursor-not-allowed disabled:text-stone-400 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-botanical-700">AR bebas</button>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
