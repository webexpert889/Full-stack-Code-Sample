@extends('layouts.admin')

@section('content')
<div class="content-wrapper">
    <div class="container-xxl flex-grow-1 container-p-y ">
        <div class="row">
            <div class="col-md-12">
                <div class="nav-align-top">
                    <ul class="nav nav-pills flex-column flex-md-row mb-6 gap-2 gap-lg-0">
                      <li class="nav-item">
                        <a class="nav-link active waves-effect waves-light" href="javascript:;"><i class="ti-sm ti ti-users me-1_5"></i> Account</a>
                      </li>
                    </ul>
                  </div>
                {{-- @include('profile.partials.update-profile-information-form') --}}
                @include('profile.partials.update-password-form')
            </div>
        </div>
    </div>
</div>
@endsection
