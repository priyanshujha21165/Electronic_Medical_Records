@extends('layouts.receptionlte')


@section('title', 'Generate Lab Bill')

@section('content')
<div class="container-fluid">
    <div class="row justify-content-center">
        <div class="col-xl-10 col-lg-11">

            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show">
                    {{ session('success') }}
                    <button type="button" class="close" data-dismiss="alert">&times;</button>
                </div>
            @endif

            <div class="card shadow-sm">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">Generate Lab Bill</h5>
                    <a href="{{ route('reception.lab-bills.index') }}" class="btn btn-sm btn-outline-secondary">
                        Back to Lab Bills
                    </a>
                </div>

                <form action="{{ route('reception.lab-bills.store') }}" method="POST" id="labBillForm">
                    @csrf

                    <div class="card-body">
                        <div class="row">
                            {{-- LEFT: Patient + Billing --}}
                            <div class="col-md-4 border-right">
                                <h6 class="mb-3 font-weight-bold text-primary">Patient Details</h6>

                                <div class="form-group">
                                    <label for="patient_id">Patient ID <span class="text-danger">*</span></label>
                                    <div class="input-group input-group-sm">
                                        <input type="text"
                                               name="patient_id"
                                               id="patient_id"
                                               class="form-control @error('patient_id') is-invalid @enderror"
                                               placeholder="e.g. PT-0004, PT0004, 4, 004"
                                               value="{{ old('patient_id') }}">
                                        <div class="input-group-append">
                                            <button type="button" class="btn btn-primary" id="btnSearchPatient">
                                                Search
                                            </button>
                                        </div>
                                    </div>
                                    @error('patient_id')
                                        <span class="invalid-feedback d-block">{{ $message }}</span>
                                    @enderror
                                </div>

                                <div class="form-group mb-2">
                                    <label for="patient_name">Patient Name</label>
                                    <input type="text"
                                           id="patient_name"
                                           name="patient_name"
                                           class="form-control form-control-sm @error('patient_name') is-invalid @enderror"
                                           value="{{ old('patient_name') }}"
                                           readonly>
                                    @error('patient_name')
                                        <span class="invalid-feedback d-block">{{ $message }}</span>
                                    @enderror
                                </div>

                                <div id="patient_info" class="small text-muted" style="display:none;">
                                    <div id="p_age"></div>
                                    <div id="p_gender"></div>
                                    <div id="p_phone"></div>
                                </div>

                                <hr>

                                <h6 class="mb-3 font-weight-bold text-primary">Billing Details</h6>

                                <div class="form-group">
                                    <label for="billing_date">Billing Date <span class="text-danger">*</span></label>
                                    <input type="date"
                                           id="billing_date"
                                           name="billing_date"
                                           class="form-control form-control-sm @error('billing_date') is-invalid @enderror"
                                           value="{{ old('billing_date', now()->toDateString()) }}">
                                    @error('billing_date')
                                        <span class="invalid-feedback d-block">{{ $message }}</span>
                                    @enderror
                                </div>

                                <div class="form-group">
                                    <label for="payment_mode">Payment Mode <span class="text-danger">*</span></label>
                                    <select name="payment_mode"
                                            id="payment_mode"
                                            class="form-control form-control-sm @error('payment_mode') is-invalid @enderror">
                                        <option value="Cash"   {{ old('payment_mode') == 'Cash' ? 'selected' : '' }}>Cash</option>
                                        <option value="Card"   {{ old('payment_mode') == 'Card' ? 'selected' : '' }}>Card</option>
                                        <option value="UPI"    {{ old('payment_mode') == 'UPI' ? 'selected' : '' }}>UPI</option>
                                        <option value="Credit" {{ old('payment_mode') == 'Credit' ? 'selected' : '' }}>Credit</option>
                                    </select>
                                    @error('payment_mode')
                                        <span class="invalid-feedback d-block">{{ $message }}</span>
                                    @enderror
                                </div>

                                <div class="form-group mb-0">
                                    <label for="notes">Remarks</label>
                                    <textarea name="notes"
                                              id="notes"
                                              rows="3"
                                              class="form-control form-control-sm">{{ old('notes') }}</textarea>
                                </div>
                            </div>

                            {{-- RIGHT: Tests + Summary --}}
                            <div class="col-md-8">

                                {{-- Header + search --}}
                                <div class="d-flex justify-content-between align-items-center mb-2">
                                    <h6 class="mb-0 font-weight-bold text-primary">Select Lab Tests</h6>
                                    <input type="text"
                                           id="labTestSearch"
                                           class="form-control form-control-sm"
                                           style="max-width: 260px;"
                                           placeholder="Search test by name or code">
                                </div>

                                <div class="table-responsive mb-2" style="max-height: 260px; overflow-y:auto;">
                                    <table class="table table-sm table-bordered mb-0">
                                        <thead class="thead-light">
                                            <tr>
                                                <th style="width: 50px;" class="text-center">Add</th>
                                                <th>Test Name</th>
                                                <th style="width: 130px;">Test Code</th>
                                                <th style="width: 110px;" class="text-right">Price (Rs)</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @forelse($tests as $test)
                                                <tr class="lab-test-row"
                                                    data-name="{{ strtolower($test->test_name) }}"
                                                    data-code="{{ strtolower($test->test_code ?? '') }}">
                                                    <td class="text-center align-middle">
                                                        <input type="checkbox"
                                                               class="test-checkbox"
                                                               data-id="{{ $test->id }}"
                                                               data-name="{{ $test->test_name }}"
                                                               data-code="{{ $test->test_code }}"
                                                               data-price="{{ $test->price }}">
                                                    </td>
                                                    <td class="align-middle">{{ $test->test_name }}</td>
                                                    <td class="align-middle">{{ $test->test_code ?? '-' }}</td>
                                                    <td class="align-middle text-right">{{ number_format($test->price, 2) }}</td>
                                                </tr>
                                            @empty
                                                <tr>
                                                    <td colspan="4" class="text-center text-muted">
                                                        No lab tests found. Please add tests from Admin panel.
                                                    </td>
                                                </tr>
                                            @endforelse
                                        </tbody>
                                    </table>
                                </div>

                                {{-- Selected tests pills --}}
                                <div class="mb-3">
                                    <small class="text-muted d-block mb-1">
                                        Selected tests (click × to remove):
                                    </small>
                                    <div id="selectedTestsContainer" class="d-flex flex-wrap"></div>
                                </div>

                                <h6 class="mb-3 font-weight-bold text-primary">Bill Summary</h6>

                                <div class="row">
                                    <div class="col-md-4">
                                        <div class="form-group mb-2">
                                            <label>Total Amount</label>
                                            <input type="text"
                                                   id="total_amount_display"
                                                   class="form-control form-control-sm"
                                                   readonly>
                                        </div>
                                    </div>

                                    <div class="col-md-4">
                                        <div class="form-group mb-2">
                                            <label>Discount</label>
                                            <input type="number"
                                                   step="0.01"
                                                   min="0"
                                                   name="discount_amount"
                                                   id="discount_amount"
                                                   value="{{ old('discount_amount', 0) }}"
                                                   class="form-control form-control-sm @error('discount_amount') is-invalid @enderror">
                                            @error('discount_amount')
                                                <span class="invalid-feedback d-block">{{ $message }}</span>
                                            @enderror
                                        </div>
                                    </div>

                                    <div class="col-md-4">
                                        <div class="form-group mb-2">
                                            <label>Final Amount</label>
                                            <input type="text"
                                                   id="final_amount_display"
                                                   class="form-control form-control-sm"
                                                   readonly>
                                        </div>
                                    </div>
                                </div>

                                {{-- Hidden submit fields --}}
                                <input type="hidden" name="total_amount" id="total_amount">
                                <input type="hidden" name="final_amount" id="final_amount">
                                <input type="hidden" name="tests_json" id="tests_json">

                                <div class="alert alert-info py-2 mt-2 mb-0">
                                    <small>
                                        Select required tests. Amount is auto-calculated from selected test prices minus discount.
                                    </small>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="card-footer d-flex justify-content-end">
                        <button type="submit" class="btn btn-success">
                            Save Lab Bill
                        </button>
                    </div>
                </form>
            </div>

        </div>
    </div>
</div>

<script>
document.addEventListener("DOMContentLoaded", function () {
    // -------- PATIENT SEARCH --------
    const patientID   = document.getElementById("patient_id");
    const patientName = document.getElementById("patient_name");
    const btnSearch   = document.getElementById("btnSearchPatient");
    const infoBox     = document.getElementById("patient_info");
    const pAge        = document.getElementById("p_age");
    const pGender     = document.getElementById("p_gender");
    const pPhone      = document.getElementById("p_phone");
    const patientUrl  = "{{ route('reception.lab-bills.find-patient') }}";

    function fetchPatient() {
        const code = patientID.value.trim();
        if (code === "") return;

        fetch(patientUrl + "?code=" + encodeURIComponent(code), {
            headers: { "X-Requested-With": "XMLHttpRequest" }
        })
        .then(res => res.json())
        .then(res => {
            if (!res.success) {
                alert(res.message || "Patient not found.");
                patientName.value = "";
                infoBox.style.display = "none";
                return;
            }

            const p = res.data;
            patientName.value = p.name || "";

            pAge.textContent    = p.age    ? "Age: "   + p.age    : "";
            pGender.textContent = p.gender ? "Sex: "   + p.gender : "";
            pPhone.textContent  = p.phone  ? "Phone: " + p.phone  : "";

            infoBox.style.display = "block";
        })
        .catch(() => {
            alert("Error searching patient.");
        });
    }

    patientID.addEventListener("blur", fetchPatient);
    btnSearch.addEventListener("click", fetchPatient);

    // -------- TEST SELECTION & AMOUNT CALC --------
    const checkboxes         = document.querySelectorAll(".test-checkbox");
    const testsJsonInput     = document.getElementById("tests_json");
    const totalAmountInput   = document.getElementById("total_amount");
    const finalAmountInput   = document.getElementById("final_amount");
    const totalDisplay       = document.getElementById("total_amount_display");
    const finalDisplay       = document.getElementById("final_amount_display");
    const discountInput      = document.getElementById("discount_amount");

    // search + rows + selected pills
    const searchInput        = document.getElementById("labTestSearch");
    const testRows           = document.querySelectorAll(".lab-test-row");
    const selectedContainer  = document.getElementById("selectedTestsContainer");

    function recalcTotals() {
        let selectedTests = [];
        let total = 0;

        checkboxes.forEach(cb => {
            if (cb.checked) {
                const price = parseFloat(cb.dataset.price || "0");
                total += price;
                selectedTests.push({
                    id: cb.dataset.id,
                    name: cb.dataset.name,
                    code: cb.dataset.code,
                    price: price
                });
            }
        });

        const discount = parseFloat(discountInput.value || "0");
        let finalAmount = total - discount;
        if (finalAmount < 0) finalAmount = 0;

        totalAmountInput.value = total.toFixed(2);
        finalAmountInput.value = finalAmount.toFixed(2);
        totalDisplay.value     = total.toFixed(2);
        finalDisplay.value     = finalAmount.toFixed(2);

        testsJsonInput.value = JSON.stringify(selectedTests);

        // ----- update selected tests pills -----
        if (selectedContainer) {
            selectedContainer.innerHTML = "";

            selectedTests.forEach(test => {
                const pill = document.createElement("button");
                pill.type = "button";
                pill.className = "btn btn-xs btn-outline-primary mr-1 mb-1";
                pill.innerHTML = (test.name || "Test")
                               + (test.code ? " (" + test.code + ")" : "")
                               + " &times;";

                pill.addEventListener("click", function () {
                    // uncheck corresponding checkbox and recalc
                    checkboxes.forEach(cb => {
                        if (cb.dataset.id === String(test.id)) {
                            cb.checked = false;
                        }
                    });
                    recalcTotals();
                });

                selectedContainer.appendChild(pill);
            });
        }
    }

    checkboxes.forEach(cb => cb.addEventListener("change", recalcTotals));
    discountInput.addEventListener("input", recalcTotals);
    recalcTotals(); // initial

    // -------- LIVE SEARCH IN LAB TESTS TABLE --------
    if (searchInput) {
        searchInput.addEventListener("input", function () {
            const term = this.value.trim().toLowerCase();

            testRows.forEach(row => {
                const name = (row.dataset.name || "").toLowerCase();
                const code = (row.dataset.code || "").toLowerCase();

                if (!term || name.includes(term) || code.includes(term)) {
                    row.style.display = "";
                } else {
                    row.style.display = "none";
                }
            });
        });
    }

    // -------- SIMPLE SUBMIT CHECK --------
    document.getElementById("labBillForm").addEventListener("submit", function (e) {
        if (!testsJsonInput.value || testsJsonInput.value === "[]") {
            e.preventDefault();
            alert("Please select at least one lab test.");
            return;
        }

        if (!patientName.value.trim()) {
            e.preventDefault();
            alert("Please fetch a valid patient first.");
        }
    });
});
</script>
@endsection
