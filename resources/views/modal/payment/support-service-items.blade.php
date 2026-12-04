@if (empty($item))
<div class="modal fade upload-modal" id="view-support-service-items" tabindex="-1" role="dialog" aria-labelledby="view-listingLabel"
    aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg " role="document">
        <div class="modal-content basic-modal">
            <div class="modal-header">
                <h5 class="modal-title" id="view-listing"><img
                        src="{{ asset('assets/dashboard/img/transaction.png') }}" alt="alert"
                        style="width:29px;">
                    Support Service Detail
                </h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true"><img src="{{ asset('assets/app/img/newcross.png') }}"
                            class="img-fluid img_resize_in_smscreen"></span>
                </button>
            </div>
            <div class="modal-body pb-0">
                <div class="row">
                    <div class="col-12 mb-3">
                        <div id="listingModalContent">
                            @endif
                            <table style="width:100%; border-collapse: collapse; font-family: Arial, sans-serif; font-size: 14px;">
                                <tbody>
                                    @if (!empty($item))
                                        <tr>
                                            <td style="text-align:left; border: 1px solid #ccc; padding: 8px;"><strong>Transaction Ref ID</strong></td>
                                            <td style="border: 1px solid #ccc; padding: 8px; text-align:left;">{{ $item->paymentItems->first()?->payment?->ref_no }}</td>
                                        </tr>
                                        @foreach($item?->services ?? [] as $service)
                                            @php
                                                [$name, $amount] = explode('|', $service);
                                            @endphp
                                            <tr>
                                                <td style="text-align:left; border: 1px solid #ccc; padding: 8px;">
                                                    <strong>{{$name}}</strong>
                                                </td>
                                                <td style="border: 1px solid #ccc; padding: 8px; text-align:left;">
                                                    {{formatCurrency($amount)}}
                                                </td>
                                            </tr>
                                        @endforeach
                                        <tr>
                                            <td style="text-align:left; border: 1px solid #ccc; padding: 8px;"><strong>Total</strong></td>
                                            <td style="border: 1px solid #ccc; padding: 8px; text-align:left;">{!!formatCurrency(collect($item?->services ?? [])->sum(fn($service) => (float) explode('|', $service)[1]))!!}</td>
                                        </tr>
                                    @endif
                                </tbody>
                            </table>
                            @if (empty($item))
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn-cancel-modal" data-dismiss="modal">Cancel</button>
            </div>
        </div>
    </div>
</div>
@endif
@prepend('script')
<script>
    $('#view-support-service-items').on('show.bs.modal', function(event) {
        let button = $(event.relatedTarget);
        let serviceId = button.data('support-service-id');
        let modal = $(this);
        modal.find('#listingModalContent').html(`<div class="text-center p-3">Loading...</div>`);
        $.ajax({
            url: `{{ route('common.support-service.detail',['item'=>'__ITEM__']) }}`.replace('__ITEM__',serviceId),
            success: function(response) {
                modal.find('#listingModalContent').html(response.html);
            },
            error: function() {
                modal.find('#listingModalContent').html(
                    `<div class="text-danger p-3">Failed to load data</div>`);
            }
        });

    });
</script>
@endprepend