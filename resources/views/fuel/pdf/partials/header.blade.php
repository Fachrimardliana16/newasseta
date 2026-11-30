<table class="header-table">
    <tr>
        <td class="logo-cell">
            @if ($company_logo ?? null)
                <img src="{{ $company_logo }}" alt="Logo" class="logo-image">
            @else
                <div class="logo-box">{{ strtoupper(substr($company->company_name ?? 'A', 0, 1)) }}</div>
            @endif
        </td>
        <td>
            @if ($company->government_name)
                <p class="government">{{ $company->government_name }}</p>
            @endif
            <p class="company-name">{{ $company->company_name ?? config('app.name') }}</p>
            @if ($company->company_type)
                <p class="company-meta">{{ $company->company_type }}</p>
            @endif
            @php
                $address = collect([$company->street_address, $company->village, $company->district, $company->regency, $company->province, $company->postal_code])->filter()->implode(', ');
                $contact = collect([
                    $company->phone_number ? 'Telp. '.$company->phone_number : null,
                    $company->email,
                    $company->website,
                ])->filter()->implode(' · ');
            @endphp
            @if ($address)
                <p class="company-meta">{{ $address }}</p>
            @endif
            @if ($contact)
                <p class="company-meta">{{ $contact }}</p>
            @endif
        </td>
    </tr>
</table>
<div class="header-rule"></div>
