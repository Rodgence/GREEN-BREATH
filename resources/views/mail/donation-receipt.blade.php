<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>Donation receipt</title>
</head>
<body style="font-family: Arial, sans-serif; color: #0f2e22; line-height: 1.6;">
    <div style="max-width: 600px; margin: 0 auto; padding: 24px;">
        <h1 style="color: #0b3d2e; margin-bottom: 4px;">GREEN BREATH</h1>
        <p style="margin-top: 0; color: #5b7065;">Restoring the Land. Renewing Livelihoods.</p>

        <h2>Thank you for your donation</h2>

        <p>Dear {{ $donation->donor_name ?: 'Supporter' }},</p>

        <p>
            We confirm receipt of your generous donation. Your support restores degraded landscapes
            and strengthens the livelihoods of communities across Tanzania.
        </p>

        <table style="width: 100%; border-collapse: collapse; margin: 24px 0;">
            <tr>
                <td style="padding: 8px 0; border-bottom: 1px solid #e2e8e4;">Receipt number</td>
                <td style="padding: 8px 0; border-bottom: 1px solid #e2e8e4; text-align: right;"><strong>{{ $donation->receipt_number }}</strong></td>
            </tr>
            <tr>
                <td style="padding: 8px 0; border-bottom: 1px solid #e2e8e4;">Donation reference</td>
                <td style="padding: 8px 0; border-bottom: 1px solid #e2e8e4; text-align: right;">{{ $donation->reference }}</td>
            </tr>
            <tr>
                <td style="padding: 8px 0; border-bottom: 1px solid #e2e8e4;">Amount</td>
                <td style="padding: 8px 0; border-bottom: 1px solid #e2e8e4; text-align: right;"><strong>{{ number_format((float) $donation->amount, 2) }} {{ $donation->currency }}</strong></td>
            </tr>
            <tr>
                <td style="padding: 8px 0; border-bottom: 1px solid #e2e8e4;">Frequency</td>
                <td style="padding: 8px 0; border-bottom: 1px solid #e2e8e4; text-align: right;">{{ $donation->frequency === 'monthly' ? 'Monthly pledge' : 'One-time' }}</td>
            </tr>
            <tr>
                <td style="padding: 8px 0; border-bottom: 1px solid #e2e8e4;">Campaign</td>
                <td style="padding: 8px 0; border-bottom: 1px solid #e2e8e4; text-align: right;">{{ $donation->campaign?->t('title') ?? 'General donation' }}</td>
            </tr>
            <tr>
                <td style="padding: 8px 0;">Confirmed on</td>
                <td style="padding: 8px 0; text-align: right;">{{ $donation->confirmed_at?->format('d M Y H:i') }}</td>
            </tr>
        </table>

        <p style="font-size: 13px; color: #5b7065;">
            GREEN BREATH · Registration No. 00NGO/R/10323 · Mbezi Juu, Kinondoni, Dar es Salaam, Tanzania<br>
            director@greenbreath.org · https://greenbreath.org
        </p>
    </div>
</body>
</html>
