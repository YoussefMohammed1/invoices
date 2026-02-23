<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class invoice extends Model
{
    use HasFactory;
    use SoftDeletes;
    protected $fillable = [
        "invoice_number",
        "invoice_date",
        "due_date",
        "section_id",
        "product",
        "amount_collection",
        "amount_commission",
        "discount",
        "rate_vat",
        "value_vat",
        "total",
        "payment_date",
        "note",
        "status",
        "status_value"
    ];

    public function section() {
        return $this->belongsTo(section::class);
    }
}
