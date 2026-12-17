<?php

namespace Tests\Feature;

use App\Models\BoardMember;
use App\Models\Branch;
use App\Models\News;
use App\Observers\BoardMemberObserver;
use App\Services\BannerService;
use App\Models\Product;
use App\Models\Promotion;
use App\Models\User;
use App\Observers\NewsObserver;
use App\Observers\ProductObserver;
use App\Observers\PromotionObserver;
use App\Support\ImageUrlResolver;
use App\Support\WebsiteImages;
use App\Support\WebpImageEncoder;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class WebsiteImagesTest extends TestCase
{
    public function test_public_urls_are_signed_directly_by_the_s3_driver(): void
    {
        config(['filesystems.disks.s3' => [
            'driver' => 's3', 'key' => 'test', 'secret' => 'test',
            'bucket' => 'example-images', 'region' => 'ap-southeast-1',
        ]]);
        Storage::forgetDisk('s3');
        foreach (['news', 'promotions', 'products', 'board-members', 'branches'] as $folder) {
            $key = "website_official/$folder/202612/".str_repeat('A', 26).'.webp';
            $url = ImageUrlResolver::resolve($key);
            $this->assertSame('example-images.s3.ap-southeast-1.amazonaws.com', parse_url($url, PHP_URL_HOST));
            $this->assertSame('/'.$key, parse_url($url, PHP_URL_PATH));
            $this->assertStringContainsString('X-Amz-Signature=', $url);
        }
    }

    public function test_board_member_upload_preview_homepage_and_cleanup(): void
    {
        $local = Storage::fake('public');
        $s3 = Storage::fake('s3');
        $s3->buildTemporaryUrlsUsing(fn ($key) => 'https://images.s3.amazonaws.com/'.$key.'?signed=1');
        $file = UploadedFile::fake()->image('portrait.jpg', 800, 1000);
        $bytes = WebpImageEncoder::encodeFromPath($file->getRealPath());
        $key = WebsiteImages::BoardMember->store($bytes);
        $this->assertStringStartsWith('website_official/board-members/'.now()->format('Ym').'/', $key);
        $s3->assertExists($key);
        $this->actingAs(new User);
        $this->assertSame($bytes, $this->get(WebsiteImages::previewUrl($key))->assertOk()->streamedContent());

        $old = 'pengurus/old.webp';
        $local->put($old, $bytes);
        $member = new BoardMember(['name' => 'A', 'image_path' => $key]);
        $member->syncOriginal();
        $this->mock(BannerService::class)->shouldReceive('getHeaderBanner')->andReturn(null);
        $this->view('web.home.partials.management', ['pengurus' => collect([
            $member, new BoardMember(['name' => 'B', 'image_path' => $old]),
        ])])->assertSee('id="pengurus"', false)
            ->assertSee('https://images.s3.amazonaws.com/'.$key.'?signed=1')
            ->assertSee($local->url($old))
            ->assertDontSee('/admin/image-preview/');

        $member->image_path = WebsiteImages::BoardMember->store($bytes);
        $observer = new BoardMemberObserver;
        $observer->updated($member);
        $s3->assertMissing($key);
        $s3->assertExists($member->image_path);
        $observer->deleted($member);
        $s3->assertMissing($member->image_path);
        $local->assertExists($old);
    }

    public function test_branch_photo_recrops_from_the_original_and_uses_direct_urls(): void
    {
        if (! extension_loaded('pdo_sqlite')) {
            $this->markTestSkipped('Run with php -d extension=pdo_sqlite for the in-memory branch database.');
        }

        $this->assertSame(':memory:', config('database.connections.sqlite.database'));
        $this->assertSame('sqlite', config('database.default'));
        foreach ([
            '2026_07_16_072510_create_branches_table',
            '2026_07_27_154303_add_image_url_to_branches_table',
            '2026_12_17_120000_add_original_image_path_to_branches_table',
        ] as $migration) {
            (require database_path("migrations/$migration.php"))->up();
        }
        $local = Storage::fake('public');
        $s3 = Storage::fake('s3');
        $s3->buildTemporaryUrlsUsing(fn ($key) => 'https://images.s3.amazonaws.com/'.$key.'?signed=1');
        $file = UploadedFile::fake()->image('branch.jpg', 800, 600);
        $bytes = WebpImageEncoder::encodeFromPath($file->getRealPath());
        $old = 'branches/01.webp';
        $local->put($old, $bytes);
        $this->actingAs(new User);
        foreach ([$old, WebsiteImages::Branch->store($bytes)] as $source) {
            $branch = Branch::create(['name' => 'Cabang', 'image_url' => $source]);
            if ($source === $old) {
                $this->assertSame($local->url($old), $branch->photoUrl());
            }
            $branch->recropPhoto(0, 0, 80, 60);
            $first = $branch->refresh()->image_url;
            $branch->recropPhoto(100, 100, 400, 300);
            $branch->refresh();
            $this->assertSame($source, $branch->cropSource());
            $this->assertStringStartsWith('website_official/branches/'.now()->format('Ym').'/', $branch->image_url);
            $this->assertSame(400, WebpImageEncoder::decodeBinary($s3->get($branch->image_url))->width());
            $this->assertSame('https://images.s3.amazonaws.com/'.$branch->image_url.'?signed=1', $branch->photoUrl());
            $this->get(WebsiteImages::previewUrl($branch->image_url))->assertOk();
            $s3->assertMissing($first);
            $branch->delete();
            $s3->assertMissing($branch->image_url);
        }
        $local->assertExists($old);
    }

    public function test_mixed_gallery_and_recrop(): void
    {
        $local = Storage::fake('public');
        $s3 = Storage::fake('s3');
        $file = UploadedFile::fake()->image('photo.jpg', 160, 120);
        $bytes = WebpImageEncoder::encodeFromPath($file->getRealPath());
        $this->actingAs(new User);
        foreach ([
            [WebsiteImages::News, News::class, new NewsObserver, 'news'],
            [WebsiteImages::Promotion, Promotion::class, new PromotionObserver, 'promotions'],
            [WebsiteImages::Product, Product::class, new ProductObserver, 'products'],
        ] as [$folder, $model, $observer, $directory]) {
            $old = $directory.'/images/old.webp';
            $local->put($old, $bytes);
            $main = $folder->store($bytes);
            $thumb = $folder->store($bytes);
            $prefix = 'website_official/'.$directory.'/'.now()->format('Ym').'/';
            $this->assertStringStartsWith($prefix, $main);
            $this->assertStringStartsWith($prefix, $thumb);
            $record = new $model(['image_path' => $old, 'thumbnail_path' => $thumb]);
            $this->assertSame($old, $record->cropSource());
            $record->original_image_path = $old;
            if (! $record instanceof Product) {
                $record->additional_images = [$old, $main];
            }
            $record->syncOriginal();
            $this->assertSame($local->url($old), $record->image_url);
            $this->assertStringContainsString($thumb, $record->thumbnail_url);
            $this->assertSame($bytes, $this->get(WebsiteImages::previewUrl($thumb))->assertOk()->streamedContent());

            foreach ([$old, $main] as $source) {
                $crop = $folder->crop($source, 4, 4, 80, 60);
                $this->assertStringStartsWith($prefix, $crop);
                $this->assertSame(80, WebpImageEncoder::decodeBinary($s3->get($crop))->width());
            }
            $record->image_path = $crop;
            if (! $record instanceof Product) {
                $record->additional_images = [$crop, $main];
            }
            $record->thumbnail_path = null;
            $observer->updated($record);
            $local->assertExists($old);
            $s3->assertExists([$main, $crop]);
            $s3->assertMissing($thumb);
        }
    }
}
