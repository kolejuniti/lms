<!-- form start -->
<div class="card-body">
    <div class="row">
        <div class="col-md-12 mt-3">
            <div class="form-group mt-3">
                <label class="form-label">Students</label>
                <table class="w-100 table table-bordered display margin-top-10 w-p100" id="voucher_table">
                    <thead id="voucher_list">
                        <tr>
                            <th style="width: 1%">
                                No.
                            </th>
                            <th>
                                Name
                            </th>
                            <th>
                                IC / Passport No.
                            </th>
                            <th>
                                Matric No.
                            </th>
                            <th>
                                Last Date payment
                            </th>
                            <th>
                                Last Amount Payment
                            </th>
                            <th>
                                Date Contacted
                            </th>
                            <th>
                                Date Expexted Payment
                            </th>
                            <th>
                                Amount Expected Payment
                            </th>
                            <th>
                                Fine / Summons
                            </th>
                            <th>
                                Convo Fee
                            </th>
                            <th>
                                Total Arrears
                            </th>
                        </tr>
                    </thead>
                    <tbody id="table">
                        @php
                        $sum = 0;
                        $sum2 = 0;  
                        $totalFine = 0;
                        $totalConvo = 0;
                        $total = 0;
                        $displayedCount = 0; 
                        @endphp
                        @foreach ($data['student'] as $key => $std)
                            @if(isset($data['payments'][$key][0]) && $data['payments'][$key][0]->payment_date != null)
                                @php
                                    $displayedCount++;
                                @endphp
                                <tr>
                                    <td>
                                        {{ $displayedCount }}
                                    </td>
                                    <td>
                                        {{ $std->name }}
                                    </td>
                                    <td>
                                        {{ $std->ic }}
                                    </td>
                                    <td>
                                        {{ $std->no_matric }}
                                    </td>
                                    <td>
                                        @if(!empty($data['payments'][$key]))
                                            @foreach($data['payments'][$key] as $pym)
                                                @if($pym->payment_date != null)
                                                    {{ $pym->payment_date }}
                                                @else
                                                    -
                                                @endif
                                            @endforeach
                                        @else
                                            -
                                        @endif
                                    </td>
                                    <td>
                                        @if(!empty($data['payments'][$key]))
                                            @foreach($data['payments'][$key] as $pym)
                                                {{ number_format($pym->amount, 2) }}
                        
                                                @php
                                                    $sum += $pym->amount;
                                                @endphp
                                            @endforeach
                                        @else
                                            0.00
                                        @endif
                                    </td>
                                    <td>
                                        {{ $data['latest'][$key]->date_of_call ?? null }}
                                    </td>
                                    <td>
                                        {{ $data['latest'][$key]->date_of_payment ?? null }}
                                    </td>
                                    <td>
                                        {{ number_format($data['latest'][$key]->amount ?? 0, 2) }}
                                    </td>
                                    <td>
                                        {{ number_format($data['fine'][$key] ?? 0, 2) }}
                                    </td>
                                    <td>
                                        {{ number_format($data['convo_fee'][$key] ?? 0, 2) }}
                                    </td>
                                    <td>
                                        {{ number_format($data['total_balance'][$key] ?? 0, 2) }}
                                    </td>
                                    @php
                                        $sum2 += $data['latest'][$key]->amount ?? 0;
                                        $totalFine += $data['fine'][$key] ?? 0;
                                        $totalConvo += $data['convo_fee'][$key] ?? 0;
                                        $total += $data['total_balance'][$key];
                                    @endphp
                                </tr>
                            @endif
                        @endforeach
                    </tbody>
                    <tfoot>
                        <tr>
                            <td colspan="5">
                                Total
                            </td>
                            <td>
                                {{ number_format($sum, 2) }}
                            </td>
                            <td colspan="2">

                            </td>
                            <td>
                                {{ number_format($sum2, 2) }}
                            </td>
                            <td>
                                {{ number_format($totalFine, 2) }}
                            </td>
                            <td>
                                {{ number_format($totalConvo, 2) }}
                            </td>
                            <td>
                                {{ number_format($total, 2) }}
                            </td>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </div>
    </div>
</div>
   