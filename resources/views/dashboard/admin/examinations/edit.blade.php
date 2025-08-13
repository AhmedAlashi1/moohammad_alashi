@extends('dashboard.layouts.master')
@section('title', 'Edit Examination')
@section('css')
    <link rel="stylesheet" type="text/css" href="{{ URL::asset('dashboard/app-assets/css/bootstrap.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ URL::asset('dashboard/app-assets/css/bootstrap-extended.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ URL::asset('dashboard/app-assets/css/components.css') }}">
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
@endsection

@section('content')
    <section id="multiple-column-form">
        <div class="row">
            <div class="col-12">
                <div class="card">

                    <div class="card-header d-flex justify-content-between align-items-center">
                        <h4 class="card-title">Edit Examination</h4>
                        <div class="fw-bold">
            <span class="badge text-dark p-1 px-2 border" style="background-color:#d0e7ff;font-size:1rem;">
              {{ $user->name }}
            </span>
                        </div>
                    </div>

                    <div class="card-body">
                        <form class="form" action="{{ route('admin.users.examinations.update', [$user->id, $examination->id]) }}" method="post">
                            @csrf
                            @method('PUT')

                            <div class="row">

                                {{-- Exam Date --}}
                                <div class="col-md-6 col-12">
                                    <div class="form-group">
                                        <label class="col-form-label-sm" for="exam_date">Examination Date</label>
                                        <input type="date" name="exam_date" id="exam_date"
                                               class="form-control form-control-sm @error('exam_date') is-invalid @enderror"
                                               value="{{ old('exam_date', \Carbon\Carbon::parse($examination->exam_date)->format('Y-m-d')) }}"
                                               required>
                                        @error('exam_date') <span class="col-form-label-sm text-danger">{{ $message }}</span> @enderror
                                    </div>
                                </div>

                                {{-- Exam Type --}}
                                <div class="col-md-6 col-12">
                                    <div class="form-group">
                                        <label class="col-form-label-sm" for="exam_type">Examination Type</label>
                                        @php $typeOld = old('exam_type', $examination->exam_type); @endphp
                                        <select name="exam_type" id="exam_type"
                                                class="form-control form-control-sm @error('exam_type') is-invalid @enderror" required>
                                            <option value="consultation" {{ $typeOld==='consultation' ? 'selected' : '' }}>Consultation</option>
                                            <option value="consultation_with_glasses" {{ $typeOld==='consultation_with_glasses' ? 'selected' : '' }}>
                                                Consultation with Glasses
                                            </option>
                                        </select>
                                        @error('exam_type') <span class="col-form-label-sm text-danger">{{ $message }}</span> @enderror
                                    </div>
                                </div>

                                {{-- Glasses Prescription Fields --}}
                                @php
                                    $gp = optional($examination->glassesPrescription);
                                    $showPresc = old('exam_type', $examination->exam_type) === 'consultation_with_glasses';
                                @endphp

                                <div id="glasses-prescription-fields" style="display: {{ $showPresc ? 'block' : 'none' }};">
                                    <div class="row">

                                        {{-- Right Eye (OD) --}}
                                        <div class="col-12"><h6 class="text-primary">Right Eye (OD)</h6></div>
                                        @foreach(['sph_od','cyl_od','axis_od','add_od','prism_od','sci_od'] as $f)
                                            <div class="col-md-2 col-12">
                                                <div class="form-group">
                                                    <label class="col-form-label-sm" for="{{ $f }}">{{ strtoupper(str_replace('_',' ',$f)) }}</label>
                                                    <input type="text" name="{{ $f }}" id="{{ $f }}" class="form-control form-control-sm"
                                                           value="{{ old($f, $gp->$f) }}">
                                                </div>
                                            </div>
                                        @endforeach

                                        {{-- Left Eye (OS) --}}
                                        <div class="col-12 mt-1"><h6 class="text-primary">Left Eye (OS)</h6></div>
                                        @foreach(['sph_os','cyl_os','axis_os','add_os','prism_os','sci_os'] as $f)
                                            <div class="col-md-2 col-12">
                                                <div class="form-group">
                                                    <label class="col-form-label-sm" for="{{ $f }}">{{ strtoupper(str_replace('_',' ',$f)) }}</label>
                                                    <input type="text" name="{{ $f }}" id="{{ $f }}" class="form-control form-control-sm"
                                                           value="{{ old($f, $gp->$f) }}">
                                                </div>
                                            </div>
                                        @endforeach

                                        {{-- IPD --}}
                                        <div class="col-md-6 col-12">
                                            <div class="form-group">
                                                <label class="col-form-label-sm" for="ipd">IPD</label>
                                                <input type="text" name="ipd" id="ipd"
                                                       class="form-control form-control-sm @error('ipd') is-invalid @enderror"
                                                       value="{{ old('ipd', $gp->ipd) }}">
                                                @error('ipd') <span class="col-form-label-sm text-danger">{{ $message }}</span> @enderror
                                            </div>
                                        </div>

                                        {{-- Inventory (AJAX Select2) --}}
                                        <div class="col-md-6 col-12">
                                            <div class="form-group">
                                                <label class="col-form-label-sm" for="inventory_id">Inventory</label>
                                                <select name="inventory_id" id="inventory_id"
                                                        class="form-control form-control-sm select2 @error('inventory_id') is-invalid @enderror">
                                                </select>
                                                @error('inventory_id') <span class="col-form-label-sm text-danger">{{ $message }}</span> @enderror
                                            </div>
                                        </div>

                                        {{-- Notes --}}
                                        <div class="col-md-12 col-12">
                                            <div class="form-group">
                                                <label class="col-form-label-sm" for="notes">Notes</label>
                                                <textarea name="notes" id="notes" rows="2"
                                                          class="form-control form-control-sm @error('notes') is-invalid @enderror">{{ old('notes', $gp->notes) }}</textarea>
                                                @error('notes') <span class="col-form-label-sm text-danger">{{ $message }}</span> @enderror
                                            </div>
                                        </div>

                                        {{-- Pricing --}}
                                        <div class="col-md-12 col-12">
                                            <div class="form-group">
                                                <label class="col-form-label-sm" for="lens_type">Lens type</label>
                                                <input type="text" name="lens_type" id="lens_type" class="form-control form-control-sm"
                                                       value="{{ old('lens_type', $gp->lens_type) }}">
                                            </div>
                                        </div>

                                        {{-- Lens prices --}}
                                        <div class="col-md-12 col-12">
                                            <div class="form-group">
                                                <label class="col-form-label-sm" for="lens_type_id">Lens type</label>
                                                <select name="lens_type" id="lens_type_id"
                                                        class="form-control form-control-sm @error('lens_type_id') is-invalid @enderror">
                                                    {{--                                                    <option value="">-- Select Lens Type --</option>--}}
                                                    @foreach($lensTypes as $lensType)
                                                        <option value="{{ $lensType->name }}" {{ old('lens_type_id') == $lensType->name ? 'selected' : '' }}>
                                                            {{ $lensType->name }}
                                                        </option>
                                                    @endforeach
                                                </select>
                                                @error('lens_type_id')
                                                <span class="col-form-label-sm text-danger">{{ $message }}</span>
                                                @enderror
                                            </div>
                                        </div>
                                        <div class="col-md-6 col-6">
                                            <div class="form-group">
                                                <label class="col-form-label-sm" for="lens_selling_price">Lens selling price</label>
                                                <input type="number" step="0.01" name="lens_selling_price" id="lens_selling_price"
                                                       class="form-control form-control-sm"
                                                       value="{{ old('lens_selling_price', $gp->lens_selling_price) }}">
                                            </div>
                                        </div>

                                        {{-- Frame prices --}}
                                        <div class="col-md-6 col-6">
                                            <div class="form-group">
                                                <label class="col-form-label-sm" for="frame_purchase_price">Frame cost price</label>
                                                <input type="number" step="0.01" name="frame_purchase_price" id="frame_purchase_price"
                                                       class="form-control form-control-sm"
                                                       value="{{ old('frame_purchase_price', $gp->frame_purchase_price) }}" readonly>
                                            </div>
                                        </div>
                                        <div class="col-md-6 col-6">
                                            <div class="form-group">
                                                <label class="col-form-label-sm" for="frame_selling_price">Frame selling price</label>
                                                <input type="number" step="0.01" name="frame_selling_price" id="frame_selling_price"
                                                       class="form-control form-control-sm"
                                                       value="{{ old('frame_selling_price', $gp->frame_price) }}">
                                            </div>
                                        </div>

                                        {{-- Other + consultation --}}
                                        <div class="col-md-6 col-6">
                                            <div class="form-group">
                                                <label class="col-form-label-sm" for="other_costs">Other costs</label>
                                                <input type="number" step="0.01" name="other_costs" id="other_costs"
                                                       class="form-control form-control-sm"
                                                       value="{{ old('other_costs', $gp->other_costs) }}">
                                            </div>
                                        </div>
                                        <div class="col-md-6 col-6">
                                            <div class="form-group">
                                                <label class="col-form-label-sm" for="consultation_cost">Scouting</label>
                                                <input type="number" step="0.01" name="consultation_cost" id="consultation_cost"
                                                       class="form-control form-control-sm"
                                                       value="{{ old('consultation_cost', $gp->consultation_cost) }}">
                                            </div>
                                        </div>

                                        {{-- Totals --}}
                                        <div class="col-md-6 col-6">
                                            <div class="form-group">
                                                <label class="col-form-label-sm" for="total_purchase_cost">Total purchase cost</label>
                                                <input type="number" step="0.01" name="total_purchase_cost" id="total_purchase_cost"
                                                       class="form-control form-control-sm"
                                                       value="{{ old('total_purchase_cost', $gp->total_purchase_cost) }}" readonly>
                                            </div>
                                        </div>
                                        <div class="col-md-6 col-6">
                                            <div class="form-group">
                                                <label class="col-form-label-sm" for="total_cost">Total Cost</label>
                                                <input type="text" name="total_cost" id="total_cost" class="form-control form-control-sm"
                                                       value="{{ old('total_cost', $gp->total_cost) }}" readonly>
                                            </div>
                                        </div>

                                    </div> {{-- /.row --}}
                                </div> {{-- /#glasses-prescription-fields --}}

                                {{-- Submit --}}
                                <div class="col-12">
                                    <div class="form-group">
                                        <button type="submit" class="btn btn-primary">Update Examination</button>
                                    </div>
                                </div>

                            </div>{{-- /.row --}}
                        </form>
                    </div>

                </div>
            </div>
        </div>
    </section>
@endsection

@section('js')
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
    <script>
        function togglePrescriptionFields() {
            const examType = document.getElementById('exam_type').value;
            document.getElementById('glasses-prescription-fields').style.display =
                (examType === 'consultation_with_glasses') ? 'block' : 'none';
        }

        function calculateTotalPurchase() {
            const otherCosts    = parseFloat($('#other_costs').val()) || 0;
            const framePurchase = parseFloat($('#frame_purchase_price').val()) || 0;
            const lensPurchase  = parseFloat($('#lens_purchase_price').val()) || 0;
            $('#total_purchase_cost').val((otherCosts + framePurchase + lensPurchase).toFixed(2));
        }

        function calculateTotalCost() {
            const lensSelling   = parseFloat($('#lens_selling_price').val()) || 0;
            const frameSelling  = parseFloat($('#frame_selling_price').val()) || 0;
            const consultation  = parseFloat($('#consultation_cost').val()) || 0;
            $('#total_cost').val((lensSelling + frameSelling + consultation).toFixed(2));
        }

        document.addEventListener('DOMContentLoaded', function () {
            togglePrescriptionFields();
            document.getElementById('exam_type').addEventListener('change', togglePrescriptionFields);

            // حسابات
            $('#lens_purchase_price, #other_costs').on('input', calculateTotalPurchase);
            $('#lens_selling_price, #frame_selling_price, #consultation_cost').on('input', calculateTotalCost);

            // Select2 AJAX
            $('#inventory_id').select2({
                placeholder: "Select Inventory",
                allowClear: true,
                ajax: {
                    url: "{{ route('api.inventories.list') }}", // يجب أن يرجّع: id, text, purchase_price
                    dataType: 'json',
                    delay: 250,
                    data: params => ({ q: params.term }),
                    processResults: data => ({ results: data })
                }
            });

            // الاختيار المبدئي للـ inventory (من العلاقة)
            @php
                $invId = old('inventory_id', $gp->inventory_id);
                $invText = optional($gp->inventory)->description
                           ? optional($gp->inventory)->description.' ('.optional($gp->inventory)->code.')'
                           : null;
            @endphp
            @if($invId && $invText)
            const opt = new Option(@json($invText), @json($invId), true, true);
            $('#inventory_id').append(opt).trigger('change');
            @endif

            // عند اختيار Inventory نعبّي سعر شراء الفريم ونحدّث إجمالي الشراء
            $('#inventory_id').on('select2:select', function (e) {
                const purchasePrice = e.params.data.purchase_price || 0;
                $('#frame_purchase_price').val(purchasePrice);
                calculateTotalPurchase();
            });

            // حسابات فورية عند تحميل الصفحة
            calculateTotalPurchase();
            calculateTotalCost();
        });
    </script>
@endsection
