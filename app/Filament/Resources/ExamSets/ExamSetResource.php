<?php

namespace App\Filament\Resources\ExamSets;

use App\Filament\Resources\ExamSets\Pages\CreateExamSet;
use App\Filament\Resources\ExamSets\Pages\EditExamSet;
use App\Filament\Resources\ExamSets\Pages\ListExamSets;
use App\Filament\Resources\ExamSets\RelationManagers\QuestionsRelationManager;
use App\Filament\Resources\ExamSets\Schemas\ExamSetForm;
use App\Filament\Resources\ExamSets\Tables\ExamSetsTable;
use App\Models\ExamSet;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use UnitEnum;

class ExamSetResource extends Resource
{
    protected static ?string $model = ExamSet::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedDocumentText;

    protected static ?string $navigationLabel = 'Paket Soal';

    protected static ?string $modelLabel = 'Paket Soal';

    protected static ?string $pluralModelLabel = 'Paket Soal';

    protected static string|UnitEnum|null $navigationGroup = 'Kurikulum & Soal';

    protected static ?int $navigationSort = 4;

    public static function form(Schema $schema): Schema
    {
        return ExamSetForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return ExamSetsTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [
            QuestionsRelationManager::class,
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListExamSets::route('/'),
            'create' => CreateExamSet::route('/create'),
            'edit' => EditExamSet::route('/{record}/edit'),
        ];
    }

    public static function getRecordRouteBindingEloquentQuery(): Builder
    {
        return parent::getRecordRouteBindingEloquentQuery()
            ->withoutGlobalScopes([
                SoftDeletingScope::class,
            ]);
    }
}
