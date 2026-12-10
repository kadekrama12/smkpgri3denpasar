<?php

namespace App\Models;

use App\Traits\Filterable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class HeroSlide extends Model
{
    use Filterable;

    protected $fillable = [
        'title',
        'subtitle',
        'description',
        'button_text',
        'button_url',
        'image',
        'object_position',
        'sort_order',
        'is_active',
    ];

    /**
     * Nilai object_position yang diperbolehkan.
     *
     * Dipakai controller untuk memvalidasi
     * input dari form admin.
     *
     * @return array<int, string>
     */
    public static function posisiValid(): array
    {
        return array_keys(self::POSISI);
    }

    protected $casts = [
        'is_active' => 'boolean',
    ];

    /**
     * Nilai object-position yang boleh dipakai.
     *
     * Nilai ini mengatur titik fokus saat
     * gambar di-crop supaya wajah atau
     * objek utama tidak terpotong.
     */
    public const POSISI = [
        'center' => 'Tengah',
        'center top' => 'Tengah atas',
        'center 25%' => 'Tengah 25% (wajah)',
        'center 30%' => 'Tengah 30%',
        'left center' => 'Kiri tengah',
        'right center' => 'Kanan tengah',
    ];

    /**
     * Posisi fokus gambar.
     *
     * Default "center 25%" supaya bagian atas
     * foto (area wajah) selalu terlihat
     * saat gambar dipotong di layar kecil.
     */
    public function getObjectPositionAttribute(
        ?string $value
    ): string {
        $value = trim((string) $value);

        if ($value === '') {
            return 'center 25%';
        }

        return $value;
    }

    /**
     * Style inline untuk elemen gambar.
     */
    public function getImageStyleAttribute(): string
    {
        return 'object-position: '
            . $this->object_position
            . ';';
    }
}
