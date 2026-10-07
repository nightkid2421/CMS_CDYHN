<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class FeeCatalog extends Model
{
    use HasFactory;

    protected $table = 'fee_catalogs';

    protected $fillable = [
        'code',
        'name',
        'source_id',
        'program_id',
        'batch_id',
        'semester_number',
        'amount',
        'calculation_unit',
        'is_mandatory',
        'due_days',
        'description',
        'status',
    ];

    protected $casts = [
        'amount' => 'decimal:2',
        'is_mandatory' => 'boolean',
        'semester_number' => 'integer',
        'due_days' => 'integer',
    ];

    public function source()
    {
        return $this->belongsTo(FeeRevenueSource::class, 'source_id');
    }

    public function program()
    {
        return $this->belongsTo(TrainingProgram::class, 'program_id');
    }

    public function batch()
    {
        return $this->belongsTo(Batch::class, 'batch_id');
    }

    public function debts()
    {
        return $this->hasMany(StudentDebt::class, 'fee_catalog_id');
    }
}
