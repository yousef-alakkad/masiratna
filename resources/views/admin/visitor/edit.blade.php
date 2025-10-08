@extends('layouts.appp')

@section('css')
    <style>
        .red, .error {
            color: red;
        }

        .alert-danger {
            background-color: red !important;
        }

        .exhebSuccessMsg {
            display: none;
            color: green;
            font-weight: bold;
        }

        select option:disabled {
            background-color: #eee;
            font-weight: bold;
        }

        .iti {
            width: 100%;
        }

        .table-group {
            margin-top: 15px;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.2),
                        0 1px 1px rgba(0, 0, 0, 0.14),
                        0 2px 1px -1px rgba(0, 0, 0, 0.12);
            background: white;
            border: 1px solid #ddd;
            border-radius: 2px;
        }

        .table-group .toolbar-tools {
            font-size: 20px;
            font-weight: 400;
            display: flex;
            align-items: center;
            height: 50px;
            padding: 0 16px;

        }

        .table-group select,
        .table-group input {
            width: 100%;
            margin-left: 16px;
            border: none;
            background: transparent;
            color: rgba(0, 0, 0, 0.87);
            outline: none;
        }
    </style>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/17.0.8/css/intlTelInput.min.css" rel="stylesheet" />
@endsection

@section('content')
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-9">
                <div class="card">
                    <div class="card-header text-center">
                        <h4>تعديل بيانات الزائر</h4>
                    </div>
                    <div class="card-body">

                        {{-- رسائل النجاح --}}
                        @if (Session::has('success'))
                            <p class="alert alert-success py-1 px-2"
                                style="background-color: rgb(40 199 111)!important;color: #fff!important;">
                                {{ Session::get('success') }}
                            </p>
                        @endif

                        {{-- رسائل الخطأ العامة --}}
                        @if (Session::has('error'))
                            <p class="alert alert-danger py-1 px-2" style="color: #fff!important;">
                                {{ Session::get('error') }}
                            </p>
                        @endif

                        {{-- رسائل التحقق --}}
                        @if ($errors->any())
                            <div class="alert alert-danger text-white">
                                <ul class="mb-0">
                                    @foreach ($errors->all() as $error)
                                        <li><p style="color: #ddd" class="mb-0">{{ $error }}</p></li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif

                        {{-- النموذج --}}
                        <form method="POST" id="addNewVisitor" enctype="multipart/form-data"
                            action="{{ route('UpdateVisitros', $member->id) }}">
                            @csrf
                            @method('put')

                            {{-- الاسم --}}
                            <div class="form-group mt-2 col-12">
                                <label for="name">الاسم <span class="red">*</span></label>
                                <input type="text" name="name" value="{{ old('name', $member->name) }}"
                                       class="form-control" maxlength="20" required>
                            </div>

                            {{-- رقم الجوال --}}
                            <div class="form-group mt-2 col-12">
                                <label for="mobile">رقم الجوال <span class="red">*</span></label>
                                <input type="tel" id="mobile" class="form-control"
                                       value="{{ $member->mobile }}" required>
                                <input type="hidden" name="mobile" id="full_mobile">
                            </div>

                            {{-- البريد الإلكتروني --}}
                            <div class="form-group mt-2 col-12">
                                <label for="email">البريد الإلكتروني <span class="red">*</span></label>
                                <input type="email" name="email" value="{{ old('email', $member->email) }}"
                                       class="form-control" required>
                            </div>

                            {{-- نوع التسجيل --}}
                            <div class="form-group mt-2 col-12">
                                <label for="type">نوع التسجيل <span class="red">*</span></label>
                                <select name="type" id="type" class="form-control" required>
                                    <option value="">-- اختر --</option>
                                    <option value="1" {{ $member->type == '1' ? 'selected' : '' }}>جده</option>
                                    <option value="2" {{ $member->type == '2' ? 'selected' : '' }}>رياض</option>
                                </select>
                            </div>

                            {{-- زر الحفظ --}}
                            <div class="form-group text-center mt-4">
                                <button type="submit" class="btn btn-info">حفظ</button>
                            </div>

                            <span class="exhebSuccessMsg"><i class="fa fa-check"></i> تمت العملية بنجاح</span>
                        </form>

                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('script')
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/17.0.8/js/intlTelInput.min.js"></script>
    <script>
        const phoneInput = document.querySelector("#mobile");
        const iti = window.intlTelInput(phoneInput, {
            separateDialCode: true,
            preferredCountries: ["sa", "ae", "eg"],
            utilsScript: "https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/17.0.8/js/utils.js"
        });

        const form = document.querySelector("#addNewVisitor");
        form.addEventListener("submit", function(e) {
            if (!iti.isValidNumber()) {
                e.preventDefault();
                alert("رقم الجوال غير صحيح، يرجى التأكد من صحته.");
                return;
            }

            const fullNumber = iti.getNumber(); // +9665xxxxxxx
            document.querySelector("#full_mobile").value = fullNumber;
        });
    </script>
@endpush
