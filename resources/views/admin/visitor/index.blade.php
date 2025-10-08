@extends('layouts.appp')

@section('css')
    <style>
        .red {
            color: red;
        }

        .error {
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



        input[type="checkbox"]:checked~.table-toolbar.title {
            display: none !important;
        }

        input[type="checkbox"]:checked~.table-toolbar.search {
            display: block !important;
        }

        .search {
            display: none;
        }

        .flex {
            flex: 1;
            box-sizing: border-box;
        }

        .table-group {
            margin-top: 15px;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.2), 0 1px 1px rgba(0, 0, 0, 0.14), 0 2px 1px -1px rgba(0, 0, 0, 0.12);
            background: white;
            border: 1px solid #ddd;
            border-radius: 2px;
        }

        .table-group .toolbar-tools {
            font-size: 20px;
            letter-spacing: .005em;
            font-weight: 400;
            display: flex;
            align-items: center;
            flex-direction: row;
            width: 100%;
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
                        <h4>Add new Invitation</h4>
                    </div>
                    <div class="card-body">
                        @if (Session::has('success'))
                            <p class="alert alert-success py-1 px-2"
                                style="background-color: rgb(40 199 111)!important;color: #fff!important;">
                                {{ Session::get('success') }}
                            </p>
                        @endif

                        @if (Session::has('error'))
                            <p class="alert alert-danger py-1 px-2" style="color: #fff!important;">
                                {{ Session::get('error') }}
                            </p>
                        @endif

                        @if ($errors->any())
                            <div class="alert alert-danger">
                                <ul>
                                    @foreach ($errors->all() as $key => $error)
                                        <li>
                                            <p class="alert alert-danger py-1 px-2" style="color: #fff!important;">
                                                {{ $error }}
                                            </p>
                                        </li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif

                        <form method="POST" id="addNewVisitor" enctype="multipart/form-data"
                            action="{{ route('visitor.store') }}">
                            @csrf
                            <input type="hidden" name="type" value="{{ $type }}" class="form-control" />
                            <div class="form-group mt-2 col-12">
                                <label for="fname">الاسم<span class="red">*</span></label>
                                <input type="text" name="name" value="{{ old('name') }}" class="form-control"
                                    maxlength="20" required />
                            </div>

                            <div class="form-group mt-2 col-12">
                                <label for="mobile">رقم الجوال</label>
                                <input type="tel" id="mobile" class="form-control" required />
                                <input type="hidden" name="mobile" id="full_mobile" />
                            </div>

                            <div class="form-group mt-2 col-12">
                                <label for="email">البريد الالكتروني<span class="red">*</span></label>
                                <input type="email" name="email" value="{{ old('email') }}" class="form-control"
                                    required />
                            </div>

                            <div class="form-group mt-2 col-12">
                                <label class="form-label" for="type">نوع التسجيل<span class="red">*</span></label>
                                <input type="city" name="city" value="{{ $type == 1 ? 'جدة' : 'الرياض' }}"
                                    class="form-control" readonly />
                            </div>

                            <div class="form-group text-center mt-4">
                                <button type="submit" class="btn btn-info">Save</button>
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
            preferredCountries: ["sa", "ae", "eg"], // الدول المفضلة
            initialCountry: "auto", // يحدد الدولة تلقائياً
            geoIpLookup: function(success, failure) {
                // جلب الدولة عن طريق IP
                fetch("https://ipapi.co/json")
                    .then(res => res.json())
                    .then(data => success(data.country_code))
                    .catch(() => success("sa")); // افتراضي لو فشل
            },
            utilsScript: "https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/17.0.8/js/utils.js"
        });

        const form = document.querySelector("#addNewVisitor");

        form.addEventListener("submit", function(e) {
            if (!iti.isValidNumber()) {
                e.preventDefault();
                alert("رقم الجوال غير صحيح، يرجى التأكد من صحته.");
                return;
            }

            // يخزن الرقم الكامل (بما فيه رمز الدولة)
            document.querySelector("#full_mobile").value = iti.getNumber();
        });
    </script>
@endpush
