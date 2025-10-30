<x-guest-layout>
    <!-- Session Status -->
    <x-auth-session-status class="mb-4" :status="session('status')" />

    <div class="container-xxl">
        <div class="authentication-wrapper authentication-basic container-p-y">
            <div class="authentication-inner py-6">
                <!-- Login -->
                <div class="card">
                    <div class="card-body">
                        <x-login-head />
                        <!-- /Logo -->
                        <h4 class="mb-1">Forgot Password? 🔒</h4>
                        <p class="mb-6">Enter your email and we'll send you instructions to reset your password</p>
                        <form method="POST" action="{{ route('password.email') }}" class="mb-6 fv-plugins-bootstrap5 fv-plugins-framework">
                            <div class="mb-6 fv-plugins-icon-container">
                                @csrf
                                <!-- Email Address -->
                                <div>
                                    <label for="email" class="form-label">Email</label>
                                    <input class="form-control" id="email" type="email" name="email" required="required" autofocus="autofocus" placeholder="Enter your email">
                                    <x-input-error :messages="$errors->get('email')" class="mt-2" />
                                </div>
                            </div>
                            <button class="btn btn-primary d-grid w-100 waves-effect waves-light">
                                {{ __('Send Reset Link') }}
                            </button>
                        </form>
                        <div class="text-center">
                            <a href="{{ route('login') }}" class="d-flex justify-content-center">
                                <i class="ti ti-chevron-left scaleX-n1-rtl me-1_5"></i>
                                Back to login
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-guest-layout>
