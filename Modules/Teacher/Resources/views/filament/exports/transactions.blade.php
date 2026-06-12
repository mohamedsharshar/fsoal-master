<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <style>
        body { font-family: sans-serif; font-size: 12px }
        table { width: 100%; border-collapse: collapse; }
        th, td { border: 1px solid #ddd; padding: 6px; text-align: center; }
        th { background: #f2f2f2; }
    </style>
</head>
<body>

<h2 style="text-align: center; margin-bottom: 20px;">
    {{ __('ms_lang.transactions') }} ({{ strtoupper($activeTab) }})
</h2>

<table>
    <thead>
        <tr>
            <th>{{ __('ms_lang.transaction_number') }}</th>
            <th>{{ __('ms_lang.date_time') }}</th>
            <th>{{ __('ms_lang.transaction_type') }}</th>
            <th>{{ __('ms_lang.amount') }}</th>
            <th>{{ __('ms_lang.status') }}</th>

            @if ($activeTab == 'payout')
                <th>{{ __('ms_lang.transaction_fees') }}</th>
                <th>{{ __('ms_lang.final_amount') }}</th>
            @endif
        </tr>
    </thead>
    <tbody>
        @foreach($records as $r)
        <tr>
            <td>#{{ $r->number }}</td>
            <td>{{ optional($r->created_at)->format('d M, Y') }}</td>
            <td>{{ $r->typeName() }}</td>
            <td>
                {{ $r->from_user_id == Auth::id() ? '- '.$r->amount : '+ '.$r->amount }}
            </td>
            <td>{{ $r->statusName() }}</td>

            @if ($activeTab == 'payout')
                <td>{{ number_format($r->amount * 0.02, 2) }}</td>
                <td>{{ number_format($r->amount - ($r->amount * 0.02), 2) }}</td>
            @endif
        </tr>
        @endforeach
    </tbody>
</table>

</body>
</html>
