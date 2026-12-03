<?php

namespace App\Models;

use Database\Factories\EssayAnswerKeyFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class EssayAnswerKey extends Model
{
    /** @use HasFactory<EssayAnswerKeyFactory> */
    use HasFactory;

    protected $fillable = [
        'question_id',
        'model_answer',
        'keywords',
        'min_keyword_ratio',
    ];

    protected function casts(): array
    {
        return [
            'keywords' => 'array',
            'min_keyword_ratio' => 'float',
        ];
    }

    public function question(): BelongsTo
    {
        return $this->belongsTo(Question::class);
    }
}
