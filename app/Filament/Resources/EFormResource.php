<?php

namespace App\Filament\Resources;

use App\Filament\Resources\EFormResource\Pages;
use App\Filament\Resources\EFormResource\RelationManagers;
use App\Models\EForm;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class EFormResource extends Resource
{
    public static function canViewAny(): bool
    {
        return auth()->check() && (auth()->user()->hasRole('admin') || auth()->user()->hasPermissionTo('access_EForm'));
    }

    protected static ?string $model = EForm::class;

    protected static ?string $navigationIcon = 'heroicon-o-document-text';

    protected static ?string $modelLabel = 'Pengajuan Akun';
    protected static ?string $pluralModelLabel = 'Pengajuan Akun';
    protected static ?string $navigationGroup = 'Pesan & Pengajuan';

    public static function canCreate(): bool
    {
        return false;
    }


    public static function infolist(\Filament\Infolists\Infolist $infolist): \Filament\Infolists\Infolist
    {
        return $infolist
            ->schema([
                \Filament\Infolists\Components\Section::make('Informasi Produk & Status')
                    ->schema([
                        \Filament\Infolists\Components\TextEntry::make('status')
                            ->badge()
                            ->color(fn (\App\Enums\EFormStatus $state): string => match ($state) {
                                \App\Enums\EFormStatus::PENDING => 'warning',
                                \App\Enums\EFormStatus::APPROVED => 'success',
                                \App\Enums\EFormStatus::REJECTED => 'danger',
                            })
                            ->formatStateUsing(fn ($state) => $state?->label()),
                        \Filament\Infolists\Components\TextEntry::make('branch.name')->label('Kantor Cabang Pilihan'),
                    ])->columns(2),

                \Filament\Infolists\Components\Section::make('Hasil Keputusan & Notifikasi')
                    ->description('Status keputusan dan status pengiriman email notifikasi.')
                    ->schema([
                        \Filament\Infolists\Components\TextEntry::make('rejection_reason')
                            ->label('Alasan Ditolak')
                            ->placeholder('—')
                            ->visible(fn (\App\Models\EForm $record) => $record->status === \App\Enums\EFormStatus::REJECTED),
                        \Filament\Infolists\Components\TextEntry::make('staff_notified_at')
                            ->label('Notifikasi Staf (PDF)')
                            ->dateTime('d M Y H:i')
                            ->placeholder('Belum terkirim'),
                        \Filament\Infolists\Components\TextEntry::make('staff_notification_error')
                            ->label('Kegagalan Notifikasi Staf')
                            ->placeholder('Tidak ada')
                            ->color('danger')
                            ->visible(fn (\App\Models\EForm $record) => (bool) $record->staff_notification_error),
                        \Filament\Infolists\Components\TextEntry::make('customer_notified_at')
                            ->label('Notifikasi Hasil ke Nasabah')
                            ->dateTime('d M Y H:i')
                            ->placeholder('Belum terkirim'),
                        \Filament\Infolists\Components\TextEntry::make('customer_notification_error')
                            ->label('Kegagalan Notifikasi Nasabah')
                            ->placeholder('Tidak ada')
                            ->color('danger')
                            ->visible(fn (\App\Models\EForm $record) => (bool) $record->customer_notification_error),
                    ])->columns(2),

                \Filament\Infolists\Components\Section::make('Identitas Pribadi')
                    ->schema([
                        \Filament\Infolists\Components\TextEntry::make('nik')->label('NIK / No Identitas'),
                        \Filament\Infolists\Components\TextEntry::make('full_name')->label('Nama Lengkap'),
                        \Filament\Infolists\Components\TextEntry::make('tempat_lahir')->label('Tempat Lahir'),
                        \Filament\Infolists\Components\TextEntry::make('tanggal_lahir')->label('Tanggal Lahir')->date('d F Y'),
                        \Filament\Infolists\Components\TextEntry::make('jenis_kelamin')->label('Jenis Kelamin')->formatStateUsing(fn ($state) => $state?->label()),
                        \Filament\Infolists\Components\TextEntry::make('agama')->label('Agama')->formatStateUsing(fn ($state) => $state?->label()),
                        \Filament\Infolists\Components\TextEntry::make('status_perkawinan')->label('Status Perkawinan')->formatStateUsing(fn ($state) => $state?->label()),
                        \Filament\Infolists\Components\TextEntry::make('nama_ibu_kandung')->label('Nama Ibu Kandung'),
                        \Filament\Infolists\Components\TextEntry::make('kewarganegaraan')->label('Kewarganegaraan')->formatStateUsing(fn ($state) => $state?->label()),
                        \Filament\Infolists\Components\TextEntry::make('jenis_identitas')->label('Jenis Identitas')->formatStateUsing(fn ($state) => $state?->label()),
                        \Filament\Infolists\Components\TextEntry::make('pendidikan_terakhir')->label('Pendidikan Terakhir')->formatStateUsing(fn ($state) => $state?->label()),
                    ])->columns(3),

                \Filament\Infolists\Components\Section::make('Kontak & Alamat Domisili')
                    ->schema([
                        \Filament\Infolists\Components\TextEntry::make('phone')->label('Telepon / HP'),
                        \Filament\Infolists\Components\TextEntry::make('email')->label('Email'),
                        \Filament\Infolists\Components\TextEntry::make('address')->label('Alamat Lengkap')->columnSpanFull(),
                        \Filament\Infolists\Components\TextEntry::make('provinsi')->label('Provinsi'),
                        \Filament\Infolists\Components\TextEntry::make('kota')->label('Kota/Kabupaten'),
                        \Filament\Infolists\Components\TextEntry::make('kecamatan')->label('Kecamatan'),
                        \Filament\Infolists\Components\TextEntry::make('kelurahan')->label('Kelurahan/Desa'),
                        \Filament\Infolists\Components\TextEntry::make('kode_pos')->label('Kode Pos'),
                        \Filament\Infolists\Components\TextEntry::make('status_tempat_tinggal')->label('Status Tempat Tinggal')->formatStateUsing(fn ($state) => $state?->label()),
                    ])->columns(3),

                \Filament\Infolists\Components\Section::make('Data Pekerjaan')
                    ->schema([
                        \Filament\Infolists\Components\TextEntry::make('occupation')->label('Pekerjaan')->formatStateUsing(fn ($state) => $state?->label()),
                        \Filament\Infolists\Components\TextEntry::make('bidang_pekerjaan')->label('Bidang Pekerjaan'),
                        \Filament\Infolists\Components\TextEntry::make('jabatan')->label('Jabatan'),
                        \Filament\Infolists\Components\TextEntry::make('penghasilan_per_bulan')->label('Penghasilan / Bulan')->formatStateUsing(fn ($state) => $state?->label()),
                        \Filament\Infolists\Components\TextEntry::make('sumber_penghasilan')->label('Sumber Penghasilan'),
                        \Filament\Infolists\Components\TextEntry::make('tahun_mulai_kerja')->label('Tahun Mulai Kerja'),
                    ])->columns(3),

                \Filament\Infolists\Components\Section::make('Alamat Perusahaan / Tempat Usaha')
                    ->schema([
                        \Filament\Infolists\Components\TextEntry::make('nama_perusahaan')->label('Nama Perusahaan/Usaha'),
                        \Filament\Infolists\Components\TextEntry::make('alamat_perusahaan')->label('Alamat')->columnSpanFull(),
                        \Filament\Infolists\Components\TextEntry::make('provinsi_perusahaan')->label('Provinsi'),
                        \Filament\Infolists\Components\TextEntry::make('kota_perusahaan')->label('Kota/Kabupaten'),
                        \Filament\Infolists\Components\TextEntry::make('kecamatan_perusahaan')->label('Kecamatan'),
                        \Filament\Infolists\Components\TextEntry::make('kelurahan_perusahaan')->label('Kelurahan/Desa'),
                        \Filament\Infolists\Components\TextEntry::make('kode_pos_perusahaan')->label('Kode Pos'),
                    ])->columns(3),

                \Filament\Infolists\Components\Section::make('Dokumen / Lampiran')
                    ->schema([
                        \Filament\Infolists\Components\TextEntry::make('media_ktp')
                            ->label('Foto KTP')
                            ->html()
                            ->state(function (\App\Models\EForm $record) {
                                $media = $record->media()->where('type', 'ktp')->first();
                                if (!$media) return '-';
                                $url = route('admin.eform-media.show', $media);
                                return new \Illuminate\Support\HtmlString('
                                    <a href="'.$url.'" target="_blank" class="block">
                                        <img src="'.$url.'" class="h-32 object-cover rounded hover:opacity-80 transition border border-gray-200" title="Klik untuk memperbesar"/>
                                    </a>
                                ');
                            }),
                        \Filament\Infolists\Components\TextEntry::make('media_selfie')
                            ->label('Foto Selfie')
                            ->html()
                            ->state(function (\App\Models\EForm $record) {
                                $media = $record->media()->where('type', 'selfie')->first();
                                if (!$media) return '-';
                                $url = route('admin.eform-media.show', $media);
                                return new \Illuminate\Support\HtmlString('
                                    <a href="'.$url.'" target="_blank" class="block">
                                        <img src="'.$url.'" class="h-32 object-cover rounded hover:opacity-80 transition border border-gray-200" title="Klik untuk memperbesar"/>
                                    </a>
                                ');
                            }),
                        \Filament\Infolists\Components\TextEntry::make('media_supporting')
                            ->label('Dokumen Pendukung')
                            ->html()
                            ->state(function (\App\Models\EForm $record) {
                                $media = $record->media()->where('type', 'supporting_document')->first();
                                if (!$media) return '-';
                                $url = route('admin.eform-media.show', $media);

                                // Unlike KTP/selfie (always images), this field also
                                // accepts PDFs — rendering those in an <img> tag just
                                // shows a broken-image icon, so link to it instead.
                                if (str_starts_with((string) $media->mime_type, 'image/')) {
                                    return new \Illuminate\Support\HtmlString('
                                        <a href="'.$url.'" target="_blank" class="block">
                                            <img src="'.$url.'" class="h-32 object-cover rounded hover:opacity-80 transition border border-gray-200" title="Klik untuk memperbesar"/>
                                        </a>
                                    ');
                                }

                                return new \Illuminate\Support\HtmlString('
                                    <a href="'.$url.'" target="_blank" class="inline-flex items-center gap-2 text-primary-600 hover:underline">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 0 0-3.375-3.375h-1.5A1.125 1.125 0 0 1 13.5 7.125v-1.5a3.375 3.375 0 0 0-3.375-3.375H8.25m0 12.75h7.5m-7.5 3H12M10.5 2.25H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 0 0-9-9Z" /></svg>
                                        '.e($media->original_name ?: 'Lihat Dokumen').'
                                    </a>
                                ');
                            }),
                    ])->columns(3),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('status')
                    ->badge()
                    ->color(fn (\App\Enums\EFormStatus $state): string => match ($state) {
                        \App\Enums\EFormStatus::PENDING => 'warning',
                        \App\Enums\EFormStatus::APPROVED => 'success',
                        \App\Enums\EFormStatus::REJECTED => 'danger',
                    })
                    ->formatStateUsing(fn ($state) => $state?->label())
                    ->searchable(),
                Tables\Columns\TextColumn::make('full_name')
                    ->label('Nama Lengkap')
                    ->searchable(),
                Tables\Columns\TextColumn::make('nik')
                    ->label('NIK')
                    ->searchable(),

                Tables\Columns\TextColumn::make('phone')
                    ->label('No. HP')
                    ->searchable(),
                Tables\Columns\TextColumn::make('staff_notification_error')
                    ->label('Notif Staf')
                    ->badge()
                    ->state(fn (\App\Models\EForm $record) => match (true) {
                        (bool) $record->staff_notification_error => 'Gagal',
                        (bool) $record->staff_notified_at => 'OK',
                        default => 'Mengirim...',
                    })
                    ->color(fn (\App\Models\EForm $record) => match (true) {
                        (bool) $record->staff_notification_error => 'danger',
                        (bool) $record->staff_notified_at => 'success',
                        default => 'gray',
                    })
                    ->tooltip(fn (\App\Models\EForm $record) => $record->staff_notification_error)
                    ->toggleable(),
                Tables\Columns\TextColumn::make('customer_notification_error')
                    ->label('Notif Nasabah')
                    ->badge()
                    ->state(fn (\App\Models\EForm $record) => match (true) {
                        ! $record->email => 'Tanpa email',
                        $record->status === \App\Enums\EFormStatus::PENDING => 'Belum',
                        (bool) $record->customer_notification_error => 'Gagal',
                        (bool) $record->customer_notified_at => 'OK',
                        default => 'Gagal',
                    })
                    ->color(fn (\App\Models\EForm $record) => match (true) {
                        ! $record->email => 'gray',
                        $record->status === \App\Enums\EFormStatus::PENDING => 'gray',
                        (bool) $record->customer_notified_at => 'success',
                        default => 'danger',
                    })
                    ->tooltip(fn (\App\Models\EForm $record) => $record->customer_notification_error)
                    ->toggleable(),
            ])
            ->filters([
                //
            ])
            ->actions([
                Tables\Actions\ViewAction::make()
                    ->extraModalFooterActions([
                        Tables\Actions\Action::make('approve_modal')
                            ->label('Terima')
                            ->color('success')
                            ->icon('heroicon-o-check-circle')
                            ->requiresConfirmation()
                            ->modalHeading('Terima Pengajuan')
                            ->modalDescription('Apakah Anda yakin ingin menerima pengajuan ini? Status akan diubah menjadi Disetujui dan email hasil dikirim ke nasabah.')
                            ->action(function (\App\Models\EForm $record) {
                                $record->update(['status' => \App\Enums\EFormStatus::APPROVED]);
                                $record->refresh();
                                self::notifyDecisionResult($record);
                            })
                            ->visible(fn (\App\Models\EForm $record) => $record->status === \App\Enums\EFormStatus::PENDING),
                        Tables\Actions\Action::make('reject_modal')
                            ->label('Tolak')
                            ->color('danger')
                            ->icon('heroicon-o-x-circle')
                            ->modalHeading('Tolak Pengajuan')
                            ->modalDescription('Isi alasan penolakan — wajib diisi dan akan dikirim ke email nasabah.')
                            ->form([
                                Forms\Components\Textarea::make('rejection_reason')
                                    ->label('Alasan Ditolak')
                                    ->required()
                                    ->rows(3)
                                    ->placeholder('Wajib diisi. Alasan ini akan dikirim ke email nasabah.'),
                            ])
                            ->action(function (\App\Models\EForm $record, array $data) {
                                $record->update([
                                    'status' => \App\Enums\EFormStatus::REJECTED,
                                    'rejection_reason' => $data['rejection_reason'],
                                ]);
                                $record->refresh();
                                self::notifyDecisionResult($record);
                            })
                            ->visible(fn (\App\Models\EForm $record) => $record->status === \App\Enums\EFormStatus::PENDING),
                    ]),
                Tables\Actions\Action::make('approve')
                    ->label('Terima')
                    ->color('success')
                    ->icon('heroicon-o-check-circle')
                    ->requiresConfirmation()
                    ->modalHeading('Terima Pengajuan')
                    ->modalDescription('Apakah Anda yakin ingin menerima pengajuan ini? Status akan diubah menjadi Disetujui dan email hasil dikirim ke nasabah.')
                    ->action(function (\App\Models\EForm $record) {
                        $record->update(['status' => \App\Enums\EFormStatus::APPROVED]);
                        $record->refresh();
                        self::notifyDecisionResult($record);
                    })
                    ->visible(fn (\App\Models\EForm $record) => $record->status === \App\Enums\EFormStatus::PENDING),
                Tables\Actions\Action::make('reject')
                    ->label('Tolak')
                    ->color('danger')
                    ->icon('heroicon-o-x-circle')
                    ->modalHeading('Tolak Pengajuan')
                    ->modalDescription('Isi alasan penolakan — wajib diisi dan akan dikirim ke email nasabah.')
                    ->form([
                        Forms\Components\Textarea::make('rejection_reason')
                            ->label('Alasan Ditolak')
                            ->required()
                            ->rows(3)
                            ->placeholder('Wajib diisi. Alasan ini akan dikirim ke email nasabah.'),
                    ])
                    ->action(function (\App\Models\EForm $record, array $data) {
                        $record->update([
                            'status' => \App\Enums\EFormStatus::REJECTED,
                            'rejection_reason' => $data['rejection_reason'],
                        ]);
                        $record->refresh();
                        self::notifyDecisionResult($record);
                    })
                    ->visible(fn (\App\Models\EForm $record) => $record->status === \App\Enums\EFormStatus::PENDING),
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

    /**
     * Surfaces the email-send outcome to the admin right after they decide an
     * application: if EFormObserver failed to email the customer, show exactly
     * why instead of the failure being silent.
     */
    public static function notifyDecisionResult(\App\Models\EForm $record): void
    {
        if (! $record->email) {
            \Filament\Notifications\Notification::make()
                ->title('Status diperbarui — nasabah tidak mencantumkan email')
                ->warning()
                ->send();

            return;
        }

        if ($record->customer_notification_error) {
            \Filament\Notifications\Notification::make()
                ->title('Status diperbarui, tetapi email hasil GAGAL terkirim ke nasabah')
                ->body($record->customer_notification_error)
                ->danger()
                ->send();

            return;
        }

        \Filament\Notifications\Notification::make()
            ->title('Status diperbarui dan email hasil terkirim ke nasabah')
            ->success()
            ->send();
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListEForms::route('/'),
        ];
    }
}
