@php
    $paymentItem = $row->items->first();
    $item = $paymentItem?->item;
    $services = collect($item?->services ?? [])->map(fn($service) => explode('|', $service)[0])->values();
    $firstService = $services->first() ?? 'N/A';
    $remainingCount = $services->count() - 1;
@endphp

<div class="profile_list"><span class="{{$remainingCount > 0 ? 'text-ellipsis':''}}" style="max-width: {{$remainingCount > 0 ? '90px':''}}">{{ $firstService }}</span>
    @if($remainingCount > 0)
        <a class="badge badge-warning" href="javascript:void(0)" data-toggle="modal" data-support-service-id="{{$item->id}}" data-target="#view-support-service-items" id="selectedServices">+ {{ $remainingCount }} more services </a>
    @endif
</div>