
<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Biller extends Model
{
    public $timestamps = false;

    protected $fillable = [
        'biller_name',
        'biller_type',
        'biller_code',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    // Validate whether the biller is active
    public function validateBiller(): bool
    {
        return $this->is_active;
    }

    // Fetch biller details using account number
    public function fetchBillDetails(string $accountNumber): string
    {
        if (!$this->validateBiller() || empty($accountNumber)) {
            return '';
        }

        // Demo implementation; actual bill details require provider integration.
        return $accountNumber;
    }

    // Process bill payment
    public function processBillPayment(): bool
    {
        return $this->validateBiller();
    }
}
