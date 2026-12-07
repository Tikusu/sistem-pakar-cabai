@extends('layouts.kiosk')

@section('idle', true)
@section('content')
    <div class="mx-auto max-w-4xl space-y-6">
        <div class="flex flex-wrap items-center justify-between gap-4">
            <div>
                <h1 class="text-3xl font-extrabold">Info Hama & Penyakit Daun Cabai Rawit</h1>
                <p class="text-base text-base-content/70">Sentuh salah satu kartu untuk melihat ciri dan cara pengendaliannya.</p>
            </div>
            <a href="{{ route('kiosk.home') }}" class="btn btn-outline btn-lg">
                <x-icon name="arrow-left" class="size-6" /> Kembali ke Beranda
            </a>
        </div>

        <div class="space-y-4">
            @foreach ($penyakit as $p)
                <div x-data="{ buka: false }" class="card shadow-md">
                    <div class="card-body p-6">
                        <button type="button" @click="buka = !buka" class="flex w-full items-center justify-between gap-4 text-left">
                            <div>
                                <div class="flex flex-wrap items-center gap-2">
                                    <span class="badge badge-primary badge-lg font-mono">{{ $p->kode }}</span>
                                    <span class="badge badge-soft {{ $p->jenis === 'hama' ? 'badge-warning' : 'badge-secondary' }}">{{ ucfirst($p->jenis) }}</span>
                                </div>
                                <h2 class="mt-2 text-2xl font-extrabold">{{ $p->nama }}</h2>
                                <p class="text-sm text-base-content/60 italic">{{ $p->penyebab }}</p>
                            </div>
                            <x-icon name="chevron-down" class="size-6 shrink-0 transition" x-bind:class="buka && 'rotate-180'" />
                        </button>

                        <div x-show="buka" x-transition class="mt-3 space-y-3 text-base">
                            <p>{{ $p->deskripsi }}</p>
                            <p class="rounded-box bg-primary/10 p-3"><strong class="text-primary">Pengendalian:</strong> {{ $p->pengendalian }}</p>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
@endsection
