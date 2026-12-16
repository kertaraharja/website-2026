<?php

namespace App\Filament\Resources;

use App\Filament\Resources\FooterLinkResource\Pages;
use App\Filament\Resources\FooterLinkResource\RelationManagers;
use App\Models\FooterLink;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class FooterLinkResource extends Resource
{
    protected static ?string $model = FooterLink::class;

    protected static ?string $modelLabel = 'Menu Footer';
    protected static ?string $pluralModelLabel = 'Menu Footer';
    protected static ?string $navigationGroup = 'Pengaturan Web';
    protected static ?string $navigationIcon = 'heroicon-o-bars-4';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\TextInput::make('label')
                    ->label('Nama Menu')
                    ->required()
                    ->maxLength(255),
                Forms\Components\TextInput::make('url')
                    ->label('URL / Tautan')
                    ->helperText('Pilih dari saran rute internal atau ketik URL lengkap (contoh: https://google.com).')
                    ->datalist(function () {
                        $links = [
                            '/' => 'Home',
                            '/promosi' => 'Promo',
                            '/berita' => 'Berita',
                            '/jaringan-kantor' => 'Kantor Cabang',
                            '/laporan-publikasi' => 'Laporan Keuangan',
                            '/tentang-kami' => 'Tentang Kami',
                            '/tentang-kami/pengurus' => 'Pengurus',
                            '/layanan' => 'Layanan',
                            '/layanan/jemput-dana' => 'Jemput Dana',
                            '/layanan/customer-services' => 'Customer Services',
                            '/layanan/simulasi-pinjaman' => 'Simulasi Pinjaman',
                            '/buka-rekening' => 'Buka Rekening',
                        ];

                        if (class_exists(\App\Models\News::class)) {
                            foreach (\App\Models\News::latest()->take(10)->get() as $item) {
                                $links['/berita/' . $item->slug] = 'Berita: ' . $item->title;
                            }
                        }
                        if (class_exists(\App\Models\Promotion::class)) {
                            foreach (\App\Models\Promotion::latest()->take(10)->get() as $item) {
                                $links['/promosi/' . $item->slug] = 'Promo: ' . $item->title;
                            }
                        }
                        if (class_exists(\App\Models\Product::class)) {
                            foreach (\App\Models\Product::latest()->take(10)->get() as $item) {
                                $links['/produk/' . $item->type->value . '/' . $item->slug] = 'Produk: ' . $item->name;
                            }
                        }
                        if (class_exists(\App\Models\Service::class)) {
                            foreach (\App\Models\Service::latest()->take(10)->get() as $item) {
                                $links['/layanan/' . $item->slug] = 'Layanan: ' . $item->title;
                            }
                        }

                        // Filament datalist takes an array of strings in some versions, but associative arrays render as <option value="key">label</option>
                        // To be safe and visible to the user across browsers, we format it as "URL - Label" if we must, 
                        // but Filament 3 supports associative arrays where the key is the value.
                        $options = [];
                        foreach ($links as $url => $label) {
                            $options[] = $url; // Basic support: just show the URLs as suggestions
                        }
                        
                        // For a better experience in Datalist, we can just return the URLs, 
                        // but actually we want the label to be visible. Let's return the associative array.
                        // Filament 3 datalist() accepts array.
                        return $links;
                    })
                    ->required()
                    ->maxLength(255)
                    ->rules([
                        function () {
                            return function (string $attribute, $value, \Closure $fail) {
                                if (str_starts_with($value, '/')) {
                                    try {
                                        $request = \Illuminate\Http\Request::create($value);
                                        \Illuminate\Support\Facades\Route::getRoutes()->match($request);
                                    } catch (\Symfony\Component\HttpKernel\Exception\NotFoundHttpException $e) {
                                        $fail('URL internal tidak valid atau halaman tidak ditemukan di sistem.');
                                    } catch (\Symfony\Component\Routing\Exception\MethodNotAllowedException $e) {
                                        // Rute ada tapi metodenya salah, tetap valid sebagai link
                                    } catch (\Exception $e) {
                                        $fail('URL tidak valid.');
                                    }
                                } elseif (!filter_var($value, FILTER_VALIDATE_URL)) {
                                    $fail('Harus berupa URL lengkap yang valid (contoh: https://google.com) atau rute internal yang diawali tanda miring (contoh: /promo).');
                                }
                            };
                        }
                    ]),
                Forms\Components\TextInput::make('sort_order')
                    ->label('Urutan')
                    ->required()
                    ->numeric()
                    ->default(fn () => (FooterLink::max('sort_order') ?? -1) + 1),
                Forms\Components\Toggle::make('is_active')->default(true)
                    ->label('Aktif')
                    ->default(true)
                    ->required(),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->reorderable('sort_order')
            ->defaultSort('sort_order')
            ->columns([
                Tables\Columns\TextColumn::make('label')
                    ->label('Nama Menu')
                    ->searchable(),
                Tables\Columns\TextColumn::make('url')
                    ->label('URL')
                    ->searchable(),
                Tables\Columns\IconColumn::make('is_active')
                    ->label('Aktif')
                    ->boolean(),
            ])
            ->filters([
                //
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListFooterLinks::route('/'),
            'create' => Pages\CreateFooterLink::route('/create'),
            'edit' => Pages\EditFooterLink::route('/{record}/edit'),
        ];
    }
}
