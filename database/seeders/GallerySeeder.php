<?php

namespace Database\Seeders;

use App\Models\GalleryAlbum;
use App\Models\GalleryItem;
use Database\Seeders\Concerns\LoadsSeedData;
use Illuminate\Database\Seeder;
use Illuminate\Support\Arr;

/*
 * Three photo collections:
 *  home  - gallery tabs on index.html (SD.gallery, some cards are icon-only)
 *  proof - "من جوه سينيور" on testimonials.html (content/gallery.csv, WebP thumbs)
 *  about - "من جوه القاعة" on the About page: five hall photos, then the event photos in about_proof.php
 */
class GallerySeeder extends Seeder
{
    use LoadsSeedData;

    public function run(): void
    {
        $data = $this->data('gallery');

        $data['albums'][] = ['collection' => 'about', 'key' => 'hall', 'name' => 'من جوه القاعة', 'sort_order' => 1];
        $about = [
            ['assets/photos/gamal-linux-talk.jpg', 'محاضرة مع م. جمال محمد'],
            ['assets/photos/efe-6.jpg', 'Hands-on lab'],
            ['assets/photos/mentor-5.jpg', 'مع الطلاب بعد المحاضرة'],
            ['assets/photos/efe-8.jpg', 'ورشة عملية'],
            ['assets/photos/grad-1.jpg', 'تسليم شهادات'],
            ...$this->data('about_proof')['gallery'],
        ];
        foreach ($about as $i => [$image, $title]) {
            $data['items'][] = ['collection' => 'about', 'album' => 'hall', 'image' => $image, 'title' => $title, 'sort_order' => $i + 1];
        }

        $albums = [];
        foreach ($data['albums'] as $album) {
            $model = GalleryAlbum::updateOrCreate(Arr::only($album, ['collection', 'key']), $album);
            $albums[$album['collection'].'.'.$album['key']] = $model->id;
        }

        foreach ($data['items'] as $item) {
            $albumId = $albums[$item['collection'].'.'.$item['album']];
            GalleryItem::updateOrCreate(
                ['gallery_album_id' => $albumId, 'title' => $item['title']],
                Arr::except($item, ['collection', 'album']) + ['gallery_album_id' => $albumId],
            );
        }
    }
}
