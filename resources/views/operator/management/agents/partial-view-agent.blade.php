    @php
        $path = public_path('/assets/dashboard/img/operator/default_user.png');
        $type = pathinfo($path, PATHINFO_EXTENSION);
        $data = file_get_contents($path);
        $base64 = 'data:image/' . $type . ';base64,' . base64_encode($data);
        $viewerContactType = (array)$agent->viewer_contact_type ?? [];
        $contact = [];
        if (in_array('1', $viewerContactType)) {
            $contact[] = 'Text';
        }
        if (in_array('2', $viewerContactType)) {
            $contact[] = 'Email';
        }
        if (in_array('3', $viewerContactType)) {
            $contact[] = 'Call Me';
        }
        if(count($contact) > 0) {
         $contactType = implode(', ', $contact);
        } else {
            $contactType = "NA";
        }

    @endphp

    <div class="row">
        <div class="col-sm-12 view_agent_details">

            @if ($showAgentPrintForm)
                <h2 class=" mb-3">Agent Report</h2>
            @endif

            <!-- Avatar -->
            <div class="d-flex align-items-center mb-3">
                <img src="{{ $base64 }}" alt="Avatar" class="rounded-circle mr-3" width="51" height="52">
                <h6 class="mb-0 memberId" style="display:inline-block; vertical-align:middle; margin:0;color: #333;">
                    {{ $agent->member_id }}</h6>
            </div>

            <!-- Details Table -->
            <h6 class=" text-blue-primary">Agent Details</h6>
            <table class="table table-bordered mb-3">
                <tbody>
                    <tr>
                        <th style="width:35%;"><b>Business Name</b></th>
                        <td>{{ $agent->business_name }}</td>
                    </tr>
                    <tr>
                        <th><b>ABN</b></th>
                        <td>{{ $agent->abn ?? 'NA' }}</td>
                    </tr>
                    <tr>
                        <th><b>Business Address</b></th>
                        <td>{{ $agent->business_address ?? 'NA' }}</td>
                    </tr>
                    <tr>
                        <th><b>Business Number</b></th>
                        <td>{{ $agent->business_number ?? 'NA' }}</td>
                    </tr>
                    <tr>
                        <th><b>Contact Person</b></th>
                        <td>{{ $agent->contact_person ?? 'NA' }}</td>
                    </tr>
                    <tr>
                        <th><b>Mobile</b></th>
                        <td>{{ $agent->phone ?? 'NA' }}</td>
                    </tr>
                    <tr>
                        <th><b>Private Email</b></th>
                        <td>{{ $agent->email ?? 'NA' }}</td>
                    </tr>
                    <tr>
                        <th><b>E4U Email</b></th>
                        <td>{{ $agent->email2 ?? 'NA' }}</td>
                    </tr>
                    <tr>
                        <th><b>Territory</b></th>
                        <td>{{ $agent->state->name ?? 'NA' }}</td>
                    </tr>

                    <tr>
                        <th><b>Method of Contact</b></th>
                        <td>{{ $contactType ?? 'NA' }}</td>
                    </tr>

                </tbody>
            </table>
            <h6 class=" text-blue-primary">Agreement Details</h6>
            <table class="table table-bordered mb-3">
                <tbody>

                    <tr>
                        <th style="width:35%;"><b>Agreement Date</b></th>
                        <td>{{ $agent->agreement_date ?? 'NA' }}</td>
                    </tr>
                    <tr>
                        <th><b>Term</b></th>
                        <td>{{ $agent->agent_detail->term ?? 'NA' }}</td>
                    </tr>
                    <tr>
                        <th><b>Option Period</b></th>
                        <td>{{ $agent->agent_detail->option_peroid ?? 'NA' }}</td>
                    </tr>
                    <tr>
                        <th><b>Option Exercised</b></th>
                        <td>{{ $agent->agent_detail->option_exercised ?? 'NA' }}</td>
                    </tr>

                </tbody>
            </table>
            <h6 class="text-blue-primary">Commission</h6>
            <table class="table table-bordered mb-3">
                <tbody>

                    <tr>
                        <th style="width:35%;"><b>Commission Advertising</b></th>
                        <td>{{ $agent->agent_detail->commission_advertising_percent ? $agent->agent_detail->commission_advertising_percent . '%' : '0%' }}
                        </td>
                    </tr>
                    <tr>
                        <th><b>Commission Registration</b></th>
                        <td>{{ $agent->agent_detail->commission_registration_amount ? '$' . $agent->agent_detail->commission_registration_amount : '$0' }}
                        </td>
                    </tr>


                </tbody>
            </table>
        </div>
    </div>
