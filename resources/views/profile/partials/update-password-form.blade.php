<div class="card mb-6">
    <h5 class="card-header">Change Password</h5>
    <!-- Account -->
    <div class="card-body pt-1">                        
        <form method="post" action="{{ route('password.update') }}" class="fv-plugins-bootstrap5 fv-plugins-framework">
            @csrf
            @method('put')
            <div class="row">
                <div class="mb-6 col-md-6 form-password-toggle fv-plugins-icon-container">
                    <label for="update_password_current_password" class="form-label">Current Password</label>
                    <div class="input-group input-group-merge has-validation">
                        <input id="update_password_current_password" name="current_password" type="password" class="form-control" autocomplete="current-password" placeholder="············"/>
                        <span class="input-group-text cursor-pointer"><i class="ti ti-eye-off"></i></span>
                    </div>
                    <x-input-error :messages="$errors->updatePassword->get('current_password')" class="mt-2" />
                </div>
            </div>
            <div class="row">
                <div class="mb-6 col-md-6 form-password-toggle fv-plugins-icon-container">
                    <label for="update_password_password" class="form-label">New Password</label>
                    <div class="input-group input-group-merge has-validation">
                        <input id="update_password_password" name="password" type="password" class="form-control" autocomplete="new-password" placeholder="············"/>
                        <span class="input-group-text cursor-pointer"><i class="ti ti-eye-off"></i></span>
                    </div>
                    <x-input-error :messages="$errors->updatePassword->get('password')" class="mt-2" />
                </div>
                <div class="mb-6 col-md-6 form-password-toggle fv-plugins-icon-container">
                    <label for="update_password_password_confirmation" class="form-label">Confirm Password</label>
                    <div class="input-group input-group-merge has-validation">
                        <input id="update_password_password_confirmation" name="password_confirmation" type="password" class="form-control" autocomplete="new-password" placeholder="············"/>
                        <span class="input-group-text cursor-pointer"><i class="ti ti-eye-off"></i></span>
                    </div>
                    <x-input-error :messages="$errors->updatePassword->get('password_confirmation')" class="mt-2" />
                </div>
            </div>
            <div class="mt-2">
                <button type="submit" class="btn btn-primary me-3">Save changes</button>
                <button type="reset" class="btn btn-label-secondary">Cancel</button>
                @if (session('status') === 'password-updated')
                    <p
                        x-data="{ show: true }"
                        x-show="show"
                        x-transition
                        x-init="setTimeout(() => show = false, 2000)"
                        class="text-sm text-gray-600"
                    >{{ __('Saved.') }}</p>
                @endif
            </div>
        </form>
    </div>
    <!-- /Account -->
</div>
