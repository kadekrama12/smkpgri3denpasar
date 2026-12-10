<?php

namespace App\Http\Controllers;

use App\Models\History;
use App\Models\SchoolProfile;
use App\Models\VisionMission;

class AboutController extends Controller
{
    /**
     * Profil Sekolah.
     */
    public function profil()
    {
        $schoolProfile = SchoolProfile::query()
            ->where('is_active', true)
            ->first();

        return view('tentang.profil', [
            'schoolProfile' => $schoolProfile,
        ]);
    }


    /**
     * Sejarah Sekolah.
     *
     * Data diambil dari modul Sejarah
     * yang dikelola di dashboard.
     */
    public function sejarah()
    {
        $sejarah = History::query()
            ->where('is_active', true)
            ->ordered()
            ->get();

        return view('tentang.sejarah', [
            'items' => $sejarah,
        ]);
    }


    /**
     * Visi & Misi.
     *
     * Data diambil dari modul Visi & Misi
     * yang dikelola di dashboard.
     */
    public function visiMisi()
    {
        $visiMisi = VisionMission::query()
            ->where('is_active', true)
            ->first();

        return view('tentang.visi-misi', [
            'visiMisi' => $visiMisi,
            'misiItems' => $this->misiItems(
                $visiMisi?->misi
            ),
        ]);
    }


    /**
     * Ubah isi misi menjadi daftar bernomor.
     *
     * Isi misi diisi dari editor Quill, jadi
     * bentuknya bisa berupa paragraf, butir,
     * atau teks polos. Semuanya dinormalkan
     * menjadi array baris supaya bisa
     * dirender sebagai daftar bernomor.
     */
    protected function misiItems(?string $html): array
    {
        if (!$html) {
            return [];
        }

        $ambil = function (
            string $html,
            string $tag
        ): array {
            $pattern =
                '/<' . $tag . '[^>]*>'
                . '(.*?)'
                . '<\/' . $tag . '>/is';

            if (
                ! preg_match_all(
                    $pattern,
                    $html,
                    $matches
                )
            ) {
                return [];
            }

            return array_values(
                array_filter(
                    array_map(
                        fn ($isi) => trim(
                            strip_tags(
                                $isi,
                                '<strong><em><b><i><u>'
                            )
                        ),
                        $matches[1]
                    )
                )
            );
        };

        /* Admin sudah menulis butir */
        $items = $ambil($html, 'li');

        if ($items !== []) {
            return $items;
        }

        /* Masih dalam bentuk paragraf */
        $items = $ambil($html, 'p');

        if ($items !== []) {
            return $items;
        }

        /* Teks polos: pecah per baris */
        $baris = preg_split(
            '/\r\n|\r|\n/',
            strip_tags($html)
        );

        return array_values(
            array_filter(
                array_map('trim', $baris)
            )
        );
    }
}