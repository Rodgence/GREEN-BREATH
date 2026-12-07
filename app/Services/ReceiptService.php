<?php

namespace App\Services;

use App\Models\Donation;
use App\Models\DonationReceipt;

class ReceiptService
{
    public function issue(Donation $donation): DonationReceipt
    {
        if ($donation->receipt) {
            return $donation->receipt;
        }

        $year = now()->year;
        $sequence = DonationReceipt::query()
            ->whereYear('issued_at', $year)
            ->count() + 1;

        do {
            $number = sprintf('GB-RCPT-%s-%05d', $year, $sequence);
            $exists = DonationReceipt::where('number', $number)->exists();
            $sequence++;
        } while ($exists);

        $receipt = DonationReceipt::create([
            'donation_id' => $donation->id,
            'number' => $number,
            'issued_at' => now(),
        ]);

        $donation->update(['receipt_number' => $number]);

        return $receipt;
    }
}
