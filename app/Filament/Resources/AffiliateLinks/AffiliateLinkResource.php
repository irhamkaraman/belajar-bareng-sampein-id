<?php

namespace App\Filament\Resources\AffiliateLinks;

use App\Filament\Resources\AffiliateLinks\Pages\CreateAffiliateLink;
use App\Filament\Resources\AffiliateLinks\Pages\EditAffiliateLink;
use App\Filament\Resources\AffiliateLinks\Pages\ListAffiliateLinks;
use App\Filament\Resources\AffiliateLinks\Schemas\AffiliateLinkForm;
use App\Filament\Resources\AffiliateLinks\Tables\AffiliateLinksTable;
use App\Models\AffiliateLink;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use Illuminate\Support\Facades\Cache;
use UnitEnum;

class AffiliateLinkResource extends Resource
{
    protected static ?string $model = AffiliateLink::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedLink;

    protected static ?string $navigationLabel = 'Link Afiliasi';

    protected static ?string $modelLabel = 'Link Afiliasi';

    protected static ?string $pluralModelLabel = 'Link Afiliasi';

    protected static string|UnitEnum|null $navigationGroup = 'Monetisasi & Afiliasi';

    protected static ?int $navigationSort = 1;

    public static function form(Schema $schema): Schema
    {
        return AffiliateLinkForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return AffiliateLinksTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListAffiliateLinks::route('/'),
            'create' => CreateAffiliateLink::route('/create'),
            'edit' => EditAffiliateLink::route('/{record}/edit'),
        ];
    }

    public static function getRecordRouteBindingEloquentQuery(): Builder
    {
        return parent::getRecordRouteBindingEloquentQuery()
            ->withoutGlobalScopes([
                SoftDeletingScope::class,
            ]);
    }

    /**
     * @param  array<string, mixed>  $targetData
     */
    public static function syncTargets(AffiliateLink $record, array $targetData): void
    {
        $record->targets()->delete();

        $levelIds = array_values(array_filter($targetData['target_level_ids'] ?? []));
        $gradeIds = array_values(array_filter($targetData['target_grade_ids'] ?? []));
        $subjectIds = array_values(array_filter($targetData['target_subject_ids'] ?? []));

        if ($levelIds === [] && $gradeIds === [] && $subjectIds === []) {
            Cache::forget('sampein.affiliate_links.active');

            return;
        }

        $levels = $levelIds !== [] ? $levelIds : [null];
        $grades = $gradeIds !== [] ? $gradeIds : [null];
        $subjects = $subjectIds !== [] ? $subjectIds : [null];

        foreach ($levels as $levelId) {
            foreach ($grades as $gradeId) {
                foreach ($subjects as $subjectId) {
                    $record->targets()->create([
                        'level_id' => $levelId,
                        'grade_id' => $gradeId,
                        'subject_id' => $subjectId,
                    ]);
                }
            }
        }

        Cache::forget('sampein.affiliate_links.active');
    }
}
