@php
    $city = $company->regency ?: $company->province ?: '';
@endphp
<div class="signature-section">
    @if (! ($hide_signature_date ?? false))
        <div class="signature-date">{{ $city ? $city.', ' : '' }}{{ $generated_at?->translatedFormat('d F Y') ?? \App\Support\Wib::now()->translatedFormat('d F Y') }}</div>
    @endif
    @foreach ($signatures->chunk(3) as $chunk)
        <table class="signature-table">
            <tr>
                @foreach ($chunk as $signature)
                    <td>
                        <p class="signature-title">{{ $signature->title }},</p>
                        <p class="signature-position">{{ $signature->position }}</p>
                        <div class="signature-space">
                            @if ($signature->show_stamp)
                                <span class="stamp">Stempel</span>
                            @endif
                        </div>
                        <p class="signature-name">{{ $signature->name }}</p>
                        @if ($signature->nip)
                            <p class="signature-nip">NIP. {{ $signature->nip }}</p>
                        @endif
                    </td>
                @endforeach
                @for ($i = $chunk->count(); $i < 3; $i++)
                    <td></td>
                @endfor
            </tr>
        </table>
    @endforeach
</div>
