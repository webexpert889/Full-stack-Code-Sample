<x-guest-layout>

    <div class="container-xxl">
        <div class="authentication-wrapper authentication-basic container-p-y">
            <div class="authentication-inner py-6">
                <!-- Login -->
                <div class="card">
                    <div class="card-body">
                        <x-login-head />
                        <!-- /Logo -->
                        <h4 class="mb-1">Reset Password 🔒</h4>
                        <p class="mb-6">
                            <span class="fw-medium">Your new password must be different from previously used passwords</span>
                        </p>
                        <form method="POST" action="{{ route('password.store') }}">
                            @csrf
                            <!-- Password Reset Token -->
                            <input type="hidden" name="token" value="{{ $request->route('token') }}">
                                <!-- Email Address -->
                                <x-text-input  id="email" class="block mt-1 w-full" type="hidden" name="email" :value="old('email', $request->email)" required />

                                <!-- Password -->
                                <div class="mb-6 form-password-toggle fv-plugins-icon-container">
                                    <label class="form-label" for="password">New Password</label>
                                    <div class="input-group input-group-merge has-validation">
                                        <input class="form-control" id="password" type="password" name="password" required="required" autocomplete="new-password" autofocus placeholder="············">
                                        <span class="input-group-text cursor-pointer"><i class="ti ti-eye-off"></i></span>   
                                    </div>
                                    <x-input-error :messages="$errors->get('password')" class="mt-2" />
                                </div>

                                <!-- Confirm Password -->
                                <div class="mb-6 form-password-toggle fv-plugins-icon-container">
                                    <label class="form-label" for="confirm-password">Confirm Password</label>
                                    <div class="input-group input-group-merge has-validation">
                                        <input class="form-control" id="password_confirmation" type="password" name="password_confirmation" required="required" autocomplete="new-password" placeholder="············">
                                        <span class="input-group-text cursor-pointer"><i class="ti ti-eye-off"></i></span>                                                        
                                    </div>
                                    <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2" />
                                </div>
                                <button type="submit" class="btn btn-primary d-grid w-100 mb-6 waves-effect waves-light">Set new password</button>
                                <div class="text-center">
                                    <a href="{{ route('login') }}">
                                      <i class="ti ti-chevron-left scaleX-n1-rtl me-1_5"></i>
                                      Back to login
                                    </a>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-guest-layout>
