<div class="card mb-6">
    <h5 class="card-header">Profile Information</h5>
    <!-- Account -->
    <div class="card-body pt-1">
        <form method="post" action="{{ route('profile.update') }}" class="fv-plugins-bootstrap5 fv-plugins-framework">
            @csrf
            @method('patch')
            <div class="row">
                <div class="mb-4 col-md-6">
                    <label for="name" class="form-label">Name</label>
                    <input id="name" name="name" type="text" class="form-control" value="{{ old('name', $user->name) }}" required autofocus autocomplete="name" />
                </div>
                <div class="mb-4 col-md-6">
                    <label for="email" class="form-label">Email</label>
                    <input id="email" name="email" type="email" class="form-control" value="{{ old('email', $user->email) }}" required autocomplete="username" / />
                </div>
            </div>
            <div class="mt-2">
                <button type="submit" class="btn btn-primary me-3">Save changes</button>
                <button type="reset" class="btn btn-label-secondary">Cancel</button>
                @if (session('status') === 'profile-updated')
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
