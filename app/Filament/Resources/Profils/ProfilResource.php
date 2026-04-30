<?php

namespace App\Filament\Resources\Profils;

use App\Filament\Resources\Profils\Pages\CreateProfil;
use App\Filament\Resources\Profils\Pages\EditProfil;
use App\Filament\Resources\Profils\Pages\ListProfils;
use App\Filament\Resources\Profils\Schemas\ProfilForm;
use App\Filament\Resources\Profils\Tables\ProfilsTable;
use App\Models\Profil;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class ProfilResource extends Resource
{
    protected static ?string $model = Profil::class;

    // 1. Nama di Sidebar
    protected static ?string $navigationLabel = 'Profil Dayah';

    // 2. Judul di halaman tabel
    protected static ?string $pluralModelLabel = 'Informasi Profil & Sejarah';

    // 3. Nama tunggal
    protected static ?string $modelLabel = 'Profil';

    // 4. Icon yang relevan (Identification atau Information Circle)
    protected static string|BackedEnum|null $navigationIcon = 'heroicon-o-identification';
    
    protected static ?string $recordTitleAttribute = 'profil';

    public static function form(Schema $schema): Schema
    {
        return ProfilForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return ProfilsTable::configure($table);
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
            'index' => ListProfils::route('/'),
            'create' => CreateProfil::route('/create'),
            'edit' => EditProfil::route('/{record}/edit'),
        ];
    }

    // public static function getRecordRouteBindingEloquentQuery(): Builder
    // {
    //     return parent::getRecordRouteBindingEloquentQuery()
    //         ->withoutGlobalScopes([
    //             SoftDeletingScope::class,
    //         ]);
    // }
}
