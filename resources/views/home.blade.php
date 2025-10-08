@extends('layouts.appp')
@push('css')
    <style>
        h4 {
            color: white;
        }

        h2 {
            color: white;
        }
    </style>
@endpush
@section('content')
    <div class="row ">
        <div class="col-sm-12 col-lg-4">
            <div class="card shadow-base bg-primary card-img-holder text-white">
                <div class="card-body">
                    <h4 class=" mb-2 text-center">
                        عدد تسجيلات جدة
                    </h4>
                    <h2 class="mb-0 text-center">
                        {{ $jeddah }}
                    </h2>
                </div>
            </div>

        </div>
        <div class="col-sm-12 col-lg-4">

            <div class="card shadow-base bg-primary card-img-holder text-white">
                <div class="card-body">
                    <h4 class=" mb-2 text-center">
                        عدد تسجيلات الرياض
                    </h4>
                    <h2 class="mb-0 text-center">
                        {{ $riyadh }}
                    </h2>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('script')
@endpush
