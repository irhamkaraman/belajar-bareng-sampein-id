<?php

namespace App\Filament\Resources\ExamSets\RelationManagers;

use App\Enums\QuestionType;
use App\Models\Question;
use Closure;
use Filament\Actions\Action;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\CreateAction;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class QuestionsRelationManager extends RelationManager
{
    protected static string $relationship = 'questions';

    protected static ?string $title = 'Daftar Soal';

    protected static ?string $modelLabel = 'Soal';

    protected static ?string $pluralModelLabel = 'Soal';

    public function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Isi Soal')
                    ->columns(3)
                    ->schema([
                        Select::make('type')
                            ->label('Tipe Soal')
                            ->options([
                                QuestionType::MultipleChoice->value => QuestionType::MultipleChoice->label(),
                                QuestionType::Essay->value => QuestionType::Essay->label(),
                            ])
                            ->default(QuestionType::MultipleChoice->value)
                            ->required()
                            ->live(),
                        TextInput::make('points')
                            ->label('Poin')
                            ->numeric()
                            ->minValue(1)
                            ->default(10)
                            ->required(),
                        TextInput::make('sort_order')
                            ->label('Urutan')
                            ->numeric()
                            ->default(0)
                            ->required(),
                        RichEditor::make('body')
                            ->label('Pertanyaan')
                            ->required()
                            ->columnSpanFull(),
                        FileUpload::make('image_path')
                            ->label('Gambar Soal (Opsional)')
                            ->disk('public')
                            ->directory('questions')
                            ->image()
                            ->maxSize(2048)
                            ->columnSpanFull(),
                        RichEditor::make('explanation')
                            ->label('Pembahasan Soal')
                            ->helperText('Ditampilkan kepada siswa setelah melewati halaman afiliasi.')
                            ->columnSpanFull(),
                    ]),

                Section::make('Pilihan Jawaban (Pilihan Ganda)')
                    ->visible(fn (Get $get): bool => self::resolveTypeValue($get('type')) === QuestionType::MultipleChoice->value)
                    ->schema([
                        Repeater::make('options')
                            ->label('Opsi A - E')
                            ->relationship('options')
                            ->orderColumn('sort_order')
                            ->defaultItems(4)
                            ->minItems(2)
                            ->maxItems(5)
                            ->columns(12)
                            ->rules([
                                fn (): Closure => function (string $attribute, mixed $value, Closure $fail): void {
                                    if (! is_array($value)) {
                                        return;
                                    }
                                    $correctCount = collect($value)
                                        ->filter(fn (mixed $item): bool => is_array($item) && ! empty($item['is_correct']))
                                        ->count();

                                    if ($correctCount !== 1) {
                                        $fail('Pilihan ganda harus memiliki tepat 1 jawaban benar.');
                                    }
                                },
                            ])
                            ->schema([
                                TextInput::make('label')
                                    ->label('Label')
                                    ->placeholder('A')
                                    ->required()
                                    ->maxLength(5)
                                    ->columnSpan(2),
                                TextInput::make('body')
                                    ->label('Teks Pilihan')
                                    ->required()
                                    ->columnSpan(7),
                                Toggle::make('is_correct')
                                    ->label('Benar?')
                                    ->default(false)
                                    ->columnSpan(3),
                                FileUpload::make('image_path')
                                    ->label('Gambar Opsi (Opsional)')
                                    ->disk('public')
                                    ->directory('question-options')
                                    ->image()
                                    ->maxSize(1024)
                                    ->columnSpanFull(),
                            ]),
                    ]),

                Section::make('Kunci Jawaban Esai (Penilaian Kata Kunci Otomatis)')
                    ->relationship(
                        'essayAnswerKey',
                        fn (Get $get): bool => self::resolveTypeValue($get('type')) === QuestionType::Essay->value
                    )
                    ->visible(fn (Get $get): bool => self::resolveTypeValue($get('type')) === QuestionType::Essay->value)
                    ->schema([
                        Textarea::make('model_answer')
                            ->label('Jawaban Ideal (Model Answer)')
                            ->required()
                            ->rows(3)
                            ->helperText('Ditampilkan sebagai referensi di halaman pembahasan.'),
                        TextInput::make('min_keyword_ratio')
                            ->label('Rasio Minimal Kata Kunci (0 - 1)')
                            ->numeric()
                            ->step(0.05)
                            ->minValue(0.1)
                            ->maxValue(1)
                            ->default(0.5)
                            ->required(),
                        Repeater::make('keywords')
                            ->label('Kata Kunci & Bobot')
                            ->defaultItems(2)
                            ->minItems(1)
                            ->columns(2)
                            ->schema([
                                TextInput::make('keyword')
                                    ->label('Kata Kunci')
                                    ->required(),
                                TextInput::make('weight')
                                    ->label('Bobot')
                                    ->numeric()
                                    ->minValue(1)
                                    ->default(1)
                                    ->required(),
                            ]),
                    ]),
            ]);
    }

    public function table(Table $table): Table
    {
        return $table
            ->recordTitleAttribute('body')
            ->defaultSort('sort_order')
            ->reorderable('sort_order')
            ->columns([
                TextColumn::make('sort_order')
                    ->label('#')
                    ->sortable(),
                TextColumn::make('type')
                    ->label('Tipe')
                    ->badge()
                    ->formatStateUsing(fn (QuestionType|string $state): string => $state instanceof QuestionType ? $state->label() : (QuestionType::tryFrom($state)?->label() ?? (string) $state))
                    ->color(fn (QuestionType|string $state): string => ($state instanceof QuestionType ? $state : QuestionType::tryFrom($state)) === QuestionType::MultipleChoice ? 'primary' : 'warning'),
                TextColumn::make('body')
                    ->label('Pertanyaan')
                    ->html()
                    ->limit(80)
                    ->searchable(),
                TextColumn::make('points')
                    ->label('Poin')
                    ->sortable(),
            ])
            ->filters([
                SelectFilter::make('type')
                    ->label('Tipe Soal')
                    ->options([
                        QuestionType::MultipleChoice->value => QuestionType::MultipleChoice->label(),
                        QuestionType::Essay->value => QuestionType::Essay->label(),
                    ]),
            ])
            ->headerActions([
                CreateAction::make()->label('Tambah Soal'),
            ])
            ->recordActions([
                EditAction::make(),
                Action::make('duplicate')
                    ->label('Duplikat')
                    ->icon(Heroicon::OutlinedDocumentDuplicate)
                    ->color('gray')
                    ->action(function (Question $record): void {
                        $nextOrder = ((int) Question::query()
                            ->where('exam_set_id', $record->exam_set_id)
                            ->max('sort_order')) + 1;

                        $clone = $record->replicate();
                        $clone->sort_order = $nextOrder;
                        $clone->save();

                        foreach ($record->options as $option) {
                            $optClone = $option->replicate();
                            $optClone->question_id = $clone->id;
                            $optClone->save();
                        }

                        if ($record->essayAnswerKey) {
                            $keyClone = $record->essayAnswerKey->replicate();
                            $keyClone->question_id = $clone->id;
                            $keyClone->save();
                        }
                    }),
                DeleteAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }

    private static function resolveTypeValue(mixed $state): ?string
    {
        if ($state instanceof QuestionType) {
            return $state->value;
        }

        return is_string($state) ? $state : null;
    }
}
