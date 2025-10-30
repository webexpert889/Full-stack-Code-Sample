<x-guest-layout>
    <div class="container-xxl">
        <div class="authentication-wrapper authentication-basic container-p-y">
            <div class="authentication-inner py-6">
                <!-- Login -->
                <div class="card">
                    <div class="card-body">
                        <x-login-head />
                        <!-- /Logo -->
                        <h4 class="mb-1">Adventure starts here 🚀</h4>
                        <p class="mb-6">Make your app management easy and fun!</p>
                        <form method="POST" action="{{ route('register') }}" class="mb-6 fv-plugins-bootstrap5 fv-plugins-framework fv-plugins-icon-container">
                            @csrf
                            
                            <div class="mb-6 fv-plugins-icon-container">                          
                                <label for="name" class="form-label">Name</label>
                                <input class="form-control" id="name" type="text" name="name" required="required" autofocus="autofocus" autocomplete="name" placeholder="Enter your name">
                                <x-input-error :messages="$errors->get('name')" class="mt-2" />
                            </div>

                            <!-- Email Address -->
                            <div class="mb-6 fv-plugins-icon-container">
                                <label for="email" class="form-label">Email</label>
                                <input class="form-control" id="email" type="email" name="email" required="required" autocomplete="email" placeholder="Enter your email">
                                <x-input-error :messages="$errors->get('email')" class="mt-2" />
                            </div>

                            <!-- Password -->
                            <div class="mb-6 form-password-toggle fv-plugins-icon-container">
                                <label for="password" class="form-label">Password</label>
                                <div class="input-group input-group-merge has-validation">
                                    <input class="form-control" id="password" type="password" name="password" required="required" autocomplete="new-password" placeholder="Enter your password">
                                    <span class="input-group-text cursor-pointer"><i class="ti ti-eye-off"></i></span>
                                </div>
                                <x-input-error :messages="$errors->get('password')" class="mt-2" />
                            </div>

                            <!-- Confirm Password -->
                            <div class="mb-6 form-password-toggle fv-plugins-icon-container">
                                <label for="password_confirmation" class="form-label">Confirm Password</label>
                                <div class="input-group input-group-merge has-validation">
                                    <input class="form-control" id="password_confirmation" type="password" name="password_confirmation" required="required" autocomplete="new-password" placeholder="Enter your confirm password">
                                    <span class="input-group-text cursor-pointer"><i class="ti ti-eye-off"></i></span>
                                </div>
                                <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2" />
                            </div>

                            <div class="my-8">
                                <div class="form-check mb-0 ms-2">
                                    <input class="form-check-input" type="checkbox" id="terms-conditions" name="terms">
                                    <label class="form-check-label" for="terms-conditions">
                                    I agree to
                                    <a href="javascript:void(0);">privacy policy &amp; terms</a>
                                    </label>
                                <div class="fv-plugins-message-container fv-plugins-message-container--enabled invalid-feedback"></div></div>
                            </div>
                            <button class="btn btn-primary d-grid w-100 waves-effect waves-light">Sign up</button>
                        </form>
                        <p class="text-center">
                            <span>Already have an account?</span>
                            <a href="auth-login-basic.html">
                                <span>Sign in instead</span>
                            </a>
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-guest-layout>
