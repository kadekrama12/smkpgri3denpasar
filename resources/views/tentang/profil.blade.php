@extends('layouts.app')

@section('title', 'Profil Sekolah')

@section('content')

<section class="about-page py-5">

    <div class="container">

        @if($schoolProfile)

            {{-- HEADER --}}
            <div class="text-center mb-5">

                <span class="section-badge">
                    TENTANG SEKOLAH
                </span>

                <h1 class="section-title mt-3">
                    {{ $schoolProfile->title }}
                </h1>

                <p class="section-subtitle">
                    Mengenal lebih dekat SMK PGRI 3 Denpasar
                </p>

            </div>


            <div class="row align-items-center g-5">

                {{-- VIDEO YOUTUBE --}}
                <div class="col-lg-6">

                    @if($schoolProfile->youtube_url)

                        @php

                            preg_match(
                                '/(?:youtube\.com\/(?:watch\?v=|embed\/|shorts\/)|youtu\.be\/)([^&?\/\s]+)/',
                                $schoolProfile->youtube_url,
                                $matches
                            );

                            $youtubeId = $matches[1] ?? null;

                        @endphp


                        @if($youtubeId)

                            <div class="profile-video-wrapper">

                                <div class="ratio ratio-16x9">

                                    <iframe
                                        src="https://www.youtube.com/embed/{{ $youtubeId }}"
                                        title="Video Profil SMK PGRI 3 Denpasar"
                                        allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share"
                                        allowfullscreen>
                                    </iframe>

                                </div>

                            </div>

                        @else

                            <div class="profile-video-empty">

                                <i class="bi bi-youtube"></i>

                                <p>
                                    Link YouTube tidak valid.
                                </p>

                            </div>

                        @endif

                    @else

                        <div class="profile-video-empty">

                            <i class="bi bi-building"></i>

                            <p>
                                Video profil sekolah belum tersedia.
                            </p>

                        </div>

                    @endif

                </div>


                {{-- DESKRIPSI --}}
                <div class="col-lg-6">

                    <div class="profile-content">

                        <span class="profile-label">
                            SMK PGRI 3 DENPASAR
                        </span>

                        <h2>
                            {{ $schoolProfile->title }}
                        </h2>

                        <div class="profile-description">

                            {{-- Isi dari editor Quill --}}
                            @richtext($schoolProfile->description)

                        </div>

                    </div>

                </div>

            </div>

        @else

            {{-- JIKA DATA BELUM ADA --}}

            <div class="text-center py-5">

                <i class="bi bi-building fs-1 text-secondary"></i>

                <h3 class="mt-3">
                    Profil Sekolah Belum Tersedia
                </h3>

                <p class="text-muted">
                    Data Profil Sekolah belum ditambahkan melalui Dashboard.
                </p>

            </div>

        @endif

    </div>

</section>

@endsection