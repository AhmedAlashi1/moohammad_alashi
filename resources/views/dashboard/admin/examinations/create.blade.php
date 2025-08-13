@extends('dashboard.layouts.master')
@section('title', 'Add Examination')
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
                    <div class="card-header">
                        <h4 class="card-title">Add Examination</h4>
                        <div class="fw-bold">
                         <span class="badge text-dark p-1 px-2 border" style="background-color: #d0e7ff; font-size: 1rem;">
                             {{ $user->name }}
                         </span>
                        </div>
                    </div>
                    <div class="card-body">
                        <form class="form" action="{{ route('admin.users.examinations.storeForUser',$user->id) }}" method="post">
                            @csrf
                            <div class="row">

                                <!-- Exam Date -->
                                <div class="col-md-6 col-12">
                                    <div class="form-group">
                                        <label class="col-form-label-sm" for="exam_date">Examination Date</label>
                                        <input type="date" name="exam_date" id="exam_date" class="form-control form-control-sm @error('exam_date') is-invalid @enderror"
                                               value="{{ old('exam_date', \Carbon\Carbon::now()->format('Y-m-d')) }}"
                                               required>
                                        @error('exam_date')
                                        <span class="col-form-label-sm text-danger">{{ $message }}</span>
                                        @enderror
                                    </div>
                                </div>

                                <!-- Exam Type -->
                                <div class="col-md-6 col-12">
                                    <div class="form-group">
                                        <label class="col-form-label-sm" for="exam_type">Examination Type</label>
                                        <select name="exam_type" id="exam_type" class="form-control form-control-sm @error('exam_type') is-invalid @enderror" required>
                                            <option value="consultation" {{ old('exam_type') == 'consultation' ? 'selected' : '' }}>Consultation</option>
                                            <option value="consultation_with_glasses" {{ old('exam_type') == 'consultation_with_glasses' ? 'selected' : '' }}>Consultation with Glasses</option>
                                        </select>
                                        @error('exam_type')
                                        <span class="col-form-label-sm text-danger">{{ $message }}</span>
                                        @enderror
                                    </div>
                                </div>

                                <div id="glasses-prescription-fields" style="display: none;">
                                <!-- Inventory -->
                                    <div class="row">

                                <!-- Right Eye -->
                                <div class="col-12">
                                    <h6 class="text-primary">Right Eye (OD)</h6>
                                </div>
                                @foreach(['sph_od', 'cyl_od', 'axis_od', 'add_od', 'prism_od', 'sci_od'] as $field)
                                    <div class="col-md-2 col-12">
                                        <div class="form-group">
                                            <label class="col-form-label-sm" for="{{ $field }}">{{ strtoupper(str_replace('_', ' ', $field)) }}</label>
                                            <input type="text" name="{{ $field }}" id="{{ $field }}" class="form-control form-control-sm" value="{{ old($field) }}">
                                        </div>
                                    </div>
                                @endforeach

                                <!-- Left Eye -->
                                <div class="col-12 mt-1">
                                    <h6 class="text-primary">Left Eye (OS)</h6>
                                </div>
                                @foreach(['sph_os', 'cyl_os', 'axis_os', 'add_os', 'prism_os', 'sci_os'] as $field)
                                    <div class="col-md-2 col-12">
                                        <div class="form-group">
                                            <label class="col-form-label-sm" for="{{ $field }}">{{ strtoupper(str_replace('_', ' ', $field)) }}</label>
                                            <input type="text" name="{{ $field }}" id="{{ $field }}" class="form-control form-control-sm" value="{{ old($field) }}">
                                        </div>
                                    </div>
                                @endforeach
                                        <!-- IPD -->
                                        <div class="col-md-6 col-12">
                                            <div class="form-group">
                                                <label class="col-form-label-sm" for="ipd">IPD</label>
                                                <input type="text" name="ipd" id="ipd" class="form-control form-control-sm @error('ipd') is-invalid @enderror" value="{{ old('ipd') }}">
                                                @error('ipd')
                                                <span class="col-form-label-sm text-danger">{{ $message }}</span>
                                                @enderror
                                            </div>
                                        </div>
                                        <div class="col-md-6 col-12">
                                            <div class="form-group">
                                                <label class="col-form-label-sm" for="inventory_id">Inventory</label>
                                                <select name="inventory_id" id="inventory_id" class="form-control form-control-sm select2 @error('inventory_id') is-invalid @enderror">
                                                </select>
                                                @error('inventory_id')
                                                <span class="col-form-label-sm text-danger">{{ $message }}</span>
                                                @enderror
                                            </div>
                                        </div>
                                        <!-- Notes -->
                                        <div class="col-md-12 col-12">
                                            <div class="form-group">
                                                <label class="col-form-label-sm" for="notes">Notes</label>
                                                <textarea name="notes" id="notes" rows="2" class="form-control form-control-sm @error('notes') is-invalid @enderror">{{ old('notes') }}</textarea>
                                                @error('notes')
                                                <span class="col-form-label-sm text-danger">{{ $message }}</span>
                                                @enderror
                                            </div>
                                        </div>
                                <!-- Pricing -->
{{--                                @foreach(['lens_type', 'lens_purchase_price', 'lens_selling_price', 'frame_price', 'other_costs', 'consultation_cost'] as $field)--}}
{{--                                    <div class="col-md-6 col-6">--}}
{{--                                        <div class="form-group">--}}
{{--                                            <label class="col-form-label-sm" for="{{ $field }}">{{ ucwords(str_replace('_', ' ', $field)) }}</label>--}}
{{--                                            <input type="text" name="{{ $field }}" id="{{ $field }}" class="form-control form-control-sm" value="{{ old($field) }}">--}}
{{--                                        </div>--}}
{{--                                    </div>--}}
{{--                                @endforeach--}}

                                        {{-- نوع العدسة --}}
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


                                        {{-- سعر شراء العدسة + سعر بيع العدسة --}}
                                        <div class="col-md-6 col-6">
                                            <div class="form-group">
                                                <label class="col-form-label-sm" for="lens_purchase_price">Lens cost price</label>
                                                <input type="number" step="0.01" name="lens_purchase_price" id="lens_purchase_price" class="form-control form-control-sm" value="{{ old('lens_purchase_price') }}">
                                            </div>
                                        </div>
                                        <div class="col-md-6 col-6">
                                            <div class="form-group">
                                                <label class="col-form-label-sm" for="lens_selling_price">Lens selling price</label>
                                                <input type="number" step="0.01" name="lens_selling_price" id="lens_selling_price" class="form-control form-control-sm" value="{{ old('lens_selling_price') }}">
                                            </div>
                                        </div>

                                        {{-- سعر شراء القطار + سعر بيع القطار --}}
                                        <div class="col-md-6 col-6">
                                            <div class="form-group">
                                                <label class="col-form-label-sm" for="frame_purchase_price">Frame cost price</label>
                                                <input type="number" step="0.01" name="frame_purchase_price" id="frame_purchase_price"
                                                       class="form-control form-control-sm" value="{{ old('frame_purchase_price') }}" readonly>
                                            </div>
                                        </div>

                                        <div class="col-md-6 col-6">
                                            <div class="form-group">
                                                <label class="col-form-label-sm" for="frame_selling_price">Frame selling price</label>
                                                <input type="number" step="0.01" name="frame_price" id="frame_selling_price" class="form-control form-control-sm" value="{{ old('frame_selling_price') }}">
                                            </div>
                                        </div>

                                        {{-- تكاليف أخرى + الكشفية --}}
                                        <div class="col-md-6 col-6">
                                            <div class="form-group">
                                                <label class="col-form-label-sm" for="other_costs">Other costs</label>
                                                <input type="number" step="0.01" name="other_costs" id="other_costs" class="form-control form-control-sm" value="{{ old('other_costs') }}">
                                            </div>
                                        </div>
                                        <div class="col-md-6 col-6">
                                            <div class="form-group">
                                                <label class="col-form-label-sm" for="consultation_cost">Scouting</label>
                                                <input type="number" step="0.01" name="consultation_cost" id="consultation_cost" class="form-control form-control-sm" value="{{ old('consultation_cost') }}">
                                            </div>
                                        </div>

                                        {{-- تكلفة الشراء (محسوبة JS) + التكلفة الإجمالية للبيع --}}
                                        <div class="col-md-6 col-6">
                                            <div class="form-group">
                                                <label class="col-form-label-sm" for="total_purchase_cost">Total purchase cost</label>
                                                <input type="number" step="0.01" name="total_purchase_cost" id="total_purchase_cost" class="form-control form-control-sm" value="{{ old('total_purchase_cost') }}" readonly>
                                            </div>
                                        </div>



                                        <!-- Total Cost -->
                                <div class="col-md-6 col-6">
                                    <div class="form-group">
                                        <label class="col-form-label-sm" for="total_cost">Total Cost</label>
                                        <input type="text" name="total_cost" id="total_cost" class="form-control form-control-sm" readonly>
                                    </div>
                                </div>
                                    </div>
                                </div>

                                <!-- Submit -->
                                <div class="col-12">
                                    <div class="form-group">
                                        <button type="submit" class="btn btn-primary">Save Examination</button>
                                    </div>
                                </div>

                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection

@section('js')
    <script>
        function calculateTotalPurchase() {
            let otherCosts = parseFloat($('#other_costs').val()) || 0;
            let framePurchase = parseFloat($('#frame_purchase_price').val()) || 0;
            let lensPurchase = parseFloat($('#lens_purchase_price').val()) || 0;

            let totalPurchase = otherCosts + framePurchase + lensPurchase;
            $('#total_purchase_cost').val(totalPurchase.toFixed(2));
        }
        function calculateTotalCost() {
            let lensSelling = parseFloat($('#lens_selling_price').val()) || 0;
            let frameSelling = parseFloat($('#frame_selling_price').val()) || 0;
            let consultation = parseFloat($('#consultation_cost').val()) || 0;

            let totalCost = lensSelling + frameSelling + consultation;
            $('#total_cost').val(totalCost.toFixed(2));
        }

        // إعادة الحساب عند تغيير أي حقل
        $('#lens_purchase_price, #other_costs').on('input', calculateTotalPurchase);

        $('#lens_selling_price, #frame_selling_price, #consultation_cost').on('input', calculateTotalCost);



        function togglePrescriptionFields() {
            let examType = document.getElementById('exam_type').value;
            let prescriptionFields = document.getElementById('glasses-prescription-fields');
            if (examType === 'consultation_with_glasses') {
                prescriptionFields.style.display = 'block';
                calculateTotal(); // Start total calculation immediately
            } else {
                prescriptionFields.style.display = 'none';
            }
        }




        document.addEventListener('DOMContentLoaded', function () {
            togglePrescriptionFields();

            document.getElementById('exam_type').addEventListener('change', togglePrescriptionFields);

            document.querySelectorAll('#lens_selling_price, #frame_price, #other_costs, #consultation_cost').forEach(function (el) {
                el.addEventListener('input', calculateTotal);
            });
        });
    </script>
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
    <script>
        $(document).ready(function() {
            $('#inventory_id').select2({
                placeholder: "Select Inventory",
                allowClear: true
            });
        });
        $(document).ready(function () {
            $('#inventory_id').select2({
                placeholder: "Select Inventory",
                allowClear: true,
                ajax: {
                    url: "{{ route('api.inventories.list') }}",
                    dataType: 'json',
                    delay: 250,
                    data: function (params) {
                        return {
                            q: params.term // البحث
                        };
                    },
                    processResults: function (data) {
                        return {
                            results: data
                        };
                    }
                }
            });


            $('#inventory_id').on('select2:select', function (e) {
                let purchasePrice = e.params.data.purchase_price || 0;
                $('#frame_purchase_price').val(purchasePrice);
                calculateTotalPurchase();
            });
        });

    </script>
@endsection
