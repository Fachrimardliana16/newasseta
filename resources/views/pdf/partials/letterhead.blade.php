@php
    $letterheadCompany = \App\Models\FuelCompanySetting::query()->first();
    $letterheadLogo = null;

    if ($letterheadCompany?->company_logo && \Illuminate\Support\Facades\Storage::disk('public')->exists($letterheadCompany->company_logo)) {
        $disk = \Illuminate\Support\Facades\Storage::disk('public');
        $mime = $disk->mimeType($letterheadCompany->company_logo) ?: 'image/png';
        $letterheadLogo = 'data:'.$mime.';base64,'.base64_encode((string) $disk->get($letterheadCompany->company_logo));
    } elseif (is_file(public_path('images/logo.png'))) {
        $letterheadLogo = public_path('images/logo.png');
    }

    $letterheadType = $letterheadCompany?->company_type ?: 'Perusahaan Umum Daerah Air Minum';
    $letterheadName = $letterheadCompany?->company_name ?: 'Tirta Perwira Kabupaten Purbalingga';
    $letterheadAddress = $letterheadCompany?->fullAddress() ?: 'Jl. Letnan Jenderal S. Parman No.62, Kedung Menjangan, Bancar, Kec. Purbalingga, Kabupaten Purbalingga, Jawa Tengah 53316';
@endphp
<style>
    .lh-header { width: 100%; border-collapse: collapse; }
    .lh-header td { border: none; padding: 0; vertical-align: middle; }
    .lh-logo-cell { width: 70px; text-align: center; }
    .lh-logo { width: 60px; max-height: 60px; }
    .lh-center { text-align: center; }
    .lh-type { margin: 0; font-size: 13px; font-weight: bold; line-height: 1.25; text-transform: uppercase; }
    .lh-name { margin: 2px 0 0; font-size: 15px; font-weight: bold; line-height: 1.2; text-transform: uppercase; }
    .lh-address { margin: 3px 0 0; font-size: 9px; line-height: 1.3; }
    .lh-rule { height: 3px; margin: 10px 0 14px; border-top: 3px double #000; }
    .lh-watermark {
        position: fixed;
        top: 34%;
        left: 50%;
        width: 320px;
        margin-left: -160px;
        text-align: center;
        opacity: 0.06;
        z-index: 0;
    }
    .lh-watermark img { width: 300px; max-width: 300px; max-height: 300px; }
</style>
@if ($letterheadLogo)
    <div class="lh-watermark">
        <img src="{{ $letterheadLogo }}" alt="">
    </div>
@endif
<table class="lh-header">
    <tr>
        <td class="lh-logo-cell">
            @if ($letterheadLogo)
                <img src="{{ $letterheadLogo }}" class="lh-logo" alt="Logo">
            @endif
        </td>
        <td class="lh-center">
            <p class="lh-type">{{ $letterheadType }}</p>
            <p class="lh-name">{{ $letterheadName }}</p>
            <p class="lh-address">{{ $letterheadAddress }}</p>
        </td>
    </tr>
</table>
<div class="lh-rule"></div>
