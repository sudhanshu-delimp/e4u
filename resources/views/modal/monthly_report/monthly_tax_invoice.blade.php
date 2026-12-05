@php
if ($console == 'operator') {
    $crossImg = asset('assets/dashboard/img/operator/close.png');
    $transactionImg = asset('assets/dashboard/img/operator/transction.png');
} else {
    $crossImg = asset('assets/app/img/newcross.png');
    $transactionImg = asset('assets/dashboard/img/transaction.png');
}
@endphp
<div class="modal fade upload-modal" id="monthlyViewTaxInvoiceModel" tabindex="-1" role="dialog"
    aria-labelledby="monthlyViewTaxInvoiceModelLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg modal-dialog-scrollable" role="document">
        <div class="modal-content basic-modal">
            <div class="modal-header">
                <h5 class="modal-title" id="monthlyViewTaxInvoiceModelLabel"><img src="{{ $transactionImg }}"
                        alt="alert" style="width:32px;">
                    Tax Invoice
                </h5>
                <a href="" class="close" data-dismiss="modal" aria-label="Close"><img style="width:28px;"
                        src="{{ $crossImg }}" class="opr-close-btn"></a>
            </div>
            <div class="modal-body pb-0">
                <div id="textInvoiceContent">
                   {{--  @include('modal.monthly_report.partial_monthly_tax_invoice', ['console'=>$console, 'reportFor' => $reportFor]) --}}
                </div>
                
            </div>
            <div class="modal-footer">
                <div style="text-align: right;">
                    <form action="{{ route('web.print.monthly.report.text.invoice') }}" method="post"
                        target="_blank">
                        {{ csrf_field() }}
                        <input type="hidden" name="invoice_monthly_report_id" id="invoice_monthly_report_id" value="">
                        <input type="hidden" name="invoice_report_for" id="invoice_report_for" value="{{ $reportFor }}">
                        <input type="hidden" name="invoice_console" id="invoice_console" value="{{ $console }}">
                        <button type="submit" class="btn-success-modal print_monthly_tax_invoice text-white" onClick="javascrpt:refreshThePage()">Print Invoice</button>
                       {{--  <button type="button" class="btn-success-modal send_tax_invoice text-white">SendInvoice</button> --}}
                        <button type="button" class="btn-success-modal close-model" data-dismiss="modal">Close</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

@prepend('script')
    <script>
        $(document).ready(function() {
            $(document).on('click', '.monthlyViewTaxInvoice', function() {
               
                let id = $(this).data('id');
                //console.log("working:",id);
                $('#invoice_monthly_report_id').val(id);
                let consoleName = $('#invoice_console').val();
                let reportFor = $('#invoice_report_for').val();
                var url = "{{ route('web.view.monthly.report.tax.invoice') }}";
                $.ajax({
                    url: url,
                    method: 'POST',
                    data: {
                        report_id: id,
                        console: consoleName,
                        report_for: reportFor,
                        _token: '{{ csrf_token() }}'
                    },
                    beforeSend: function() {
                       /**/
                    },
                    success: function(response) {
                        Swal.close();
                       
                        if (response.status) {
                            $("#textInvoiceContent").html(response.html);
                            $('#monthlyViewTaxInvoiceModel').modal('show');
                        } else {
                            swal_error_popup(response.message);
                        }
                    },
                    error: function() {
                        swal_error_popup("Error occurred while updating the status.");
                    }
                });

                
            });
        });
    </script>
@endprepend
