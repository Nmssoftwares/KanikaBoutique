<x-admin-layout title="My Profile">
  <div class="grid2" style="grid-template-columns:1fr 1fr;align-items:start">

    {{-- Profile information --}}
    <div class="card">
      <h2>Profile information</h2>
      <p class="sub">Update your name and your login email.</p>

      @if (session('status') === 'profile-updated')
        <div class="flash">Profile saved.</div>
      @endif

      <form method="POST" action="{{ route('profile.update') }}">
        @csrf
        @method('PATCH')

        <div class="field">
          <label for="name">Name</label>
          <input type="text" id="name" name="name" value="{{ old('name', $user->name) }}" required>
          @error('name') <div class="err">{{ $message }}</div> @enderror
        </div>

        <div class="field">
          <label for="email">Email</label>
          <input type="email" id="email" name="email" value="{{ old('email', $user->email) }}" required>
          @error('email') <div class="err">{{ $message }}</div> @enderror
        </div>

        <button type="submit" class="abtn gold">Save</button>
      </form>
    </div>

    {{-- Password --}}
    <div class="card">
      <h2>Change password</h2>
      <p class="sub">Use a long, strong password.</p>

      @if (session('status') === 'password-updated')
        <div class="flash">Password changed.</div>
      @endif

      <form method="POST" action="{{ route('password.update') }}">
        @csrf
        @method('PUT')

        <div class="field">
          <label for="current_password">Current password</label>
          <input type="password" id="current_password" name="current_password" autocomplete="current-password">
          @if ($errors->updatePassword->has('current_password'))
            <div class="err">{{ $errors->updatePassword->first('current_password') }}</div>
          @endif
        </div>

        <div class="field">
          <label for="password">New password</label>
          <input type="password" id="password" name="password" autocomplete="new-password">
          @if ($errors->updatePassword->has('password'))
            <div class="err">{{ $errors->updatePassword->first('password') }}</div>
          @endif
        </div>

        <div class="field">
          <label for="password_confirmation">Confirm new password</label>
          <input type="password" id="password_confirmation" name="password_confirmation" autocomplete="new-password">
          @if ($errors->updatePassword->has('password_confirmation'))
            <div class="err">{{ $errors->updatePassword->first('password_confirmation') }}</div>
          @endif
        </div>

        <button type="submit" class="abtn gold">Update password</button>
      </form>
    </div>

  </div>
</x-admin-layout>