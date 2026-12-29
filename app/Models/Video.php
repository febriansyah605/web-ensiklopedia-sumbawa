<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Video extends Model
{
    protected $fillable = ['judul', 'url', 'youtube_id', 'deskripsi'];

    /** Kartu video menampilkan teks polos: tag format dari editor dibuang saat dibaca (data asli tetap utuh di database). */
    protected function deskripsi(): Attribute
    {
        return Attribute::get(function ($nilai) {
            if ($nilai === null || $nilai === '') {
                return $nilai;
            }
            $teks = str_ireplace(['</p>', '</div>', '</li>', '<br>', '<br/>', '<br />'], ' ', $nilai);

            return trim(preg_replace('/\s+/', ' ', html_entity_decode(strip_tags($teks))));
        });
    }

    protected function thumbnail(): Attribute
    {
        return Attribute::get(fn () => "https://img.youtube.com/vi/{$this->youtube_id}/hqdefault.jpg");
    }

    /** Ambil ID video dari link youtube.com/watch, youtu.be, embed, shorts, atau live. */
    public static function ambilYoutubeId(string $url): ?string
    {
        $pola = '~(?:youtu\.be/|youtube\.com/(?:watch\?(?:.*&)?v=|embed/|shorts/|live/))([A-Za-z0-9_-]{11})~';

        return preg_match($pola, $url, $m) ? $m[1] : null;
    }
}
