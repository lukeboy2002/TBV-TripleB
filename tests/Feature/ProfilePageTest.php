<?php

use App\Livewire\Profile\ProfileDelete;
use App\Livewire\Profile\ProfileDetails;
use App\Livewire\Profile\ProfilePassword;
use App\Livewire\Profile\ProfilePhoto;
use App\Livewire\Profile\ProfileSessions;
use App\Livewire\Profile\ProfileTwoFactor;
use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Laravel\Fortify\Fortify;
use Livewire\Livewire;
use PragmaRX\Google2FA\Google2FA;

test('profile page shows the same sections as the app', function () {
    $this->actingAs(User::factory()->create());

    $this->get('/user/profile')
        ->assertOk()
        ->assertSee('Mijn profiel')
        ->assertSeeLivewire(ProfilePhoto::class)
        ->assertSeeLivewire(ProfileDetails::class)
        ->assertSeeLivewire(ProfilePassword::class)
        ->assertSeeLivewire(ProfileTwoFactor::class)
        ->assertSee('passkey');
});

test('details can be updated', function () {
    $this->actingAs($user = User::factory()->create());
    $user->profile()->create(['body' => '<p>Blijft staan</p>']);

    Livewire::test(ProfileDetails::class)
        ->set('username', ' nieuwe-naam ')
        ->set('name', 'Nieuwe Naam')
        ->set('email', 'nieuw@example.com')
        ->set('city', 'Breda')
        ->call('save')
        ->assertHasNoErrors();

    $user->refresh();
    expect($user->username)->toBe('nieuwe-naam')
        ->and($user->email)->toBe('nieuw@example.com')
        ->and($user->profile->city)->toBe('Breda')
        ->and($user->profile->body)->toBe('<p>Blijft staan</p>');
});

test('username must be unique', function () {
    $other = User::factory()->create();
    $this->actingAs(User::factory()->create());

    Livewire::test(ProfileDetails::class)
        ->set('username', $other->username)
        ->call('save')
        ->assertHasErrors(['username']);
});

test('password can be changed', function () {
    $this->actingAs($user = User::factory()->create());

    Livewire::test(ProfilePassword::class)
        ->set('current_password', 'password')
        ->set('password', 'nieuw-wachtwoord')
        ->set('password_confirmation', 'nieuw-wachtwoord')
        ->call('save')
        ->assertHasNoErrors()
        ->assertDispatched('password-saved');

    expect(Hash::check('nieuw-wachtwoord', $user->fresh()->password))->toBeTrue();
});

test('password is not changed with a wrong current password', function () {
    $this->actingAs($user = User::factory()->create());

    Livewire::test(ProfilePassword::class)
        ->set('current_password', 'fout')
        ->set('password', 'nieuw-wachtwoord')
        ->set('password_confirmation', 'nieuw-wachtwoord')
        ->call('save')
        ->assertHasErrors(['current_password']);

    expect(Hash::check('password', $user->fresh()->password))->toBeTrue();
});

test('two factor can be enabled, confirmed and disabled', function () {
    $this->actingAs($user = User::factory()->create());

    $component = Livewire::test(ProfileTwoFactor::class)
        ->call('ask', 'enable')
        ->set('password', 'fout')
        ->call('confirmPassword')
        ->assertHasErrors(['password']);

    expect($user->fresh()->two_factor_secret)->toBeNull();

    $component->set('password', 'password')->call('confirmPassword')->assertHasNoErrors();

    $user->refresh();
    expect($user->two_factor_secret)->not->toBeNull()
        ->and($user->hasEnabledTwoFactorAuthentication())->toBeFalse();

    $component->set('code', '000000')->call('confirmCode')->assertHasErrors(['code']);

    $secret = Fortify::currentEncrypter()->decrypt($user->two_factor_secret);
    $component->set('code', app(Google2FA::class)->getCurrentOtp($secret))
        ->call('confirmCode')
        ->assertHasNoErrors()
        ->assertSee($user->fresh()->recoveryCodes()[0]);

    expect($user->fresh()->hasEnabledTwoFactorAuthentication())->toBeTrue();

    $component->call('ask', 'disable')->set('password', 'password')->call('confirmPassword');

    expect($user->fresh()->two_factor_secret)->toBeNull();
});

test('stopping setup turns two factor off again', function () {
    $this->actingAs($user = User::factory()->create());

    Livewire::test(ProfileTwoFactor::class)
        ->call('ask', 'enable')
        ->set('password', 'password')
        ->call('confirmPassword')
        ->call('stopSetup');

    expect($user->fresh()->two_factor_secret)->toBeNull();
});

test('a custom photo can be uploaded and removed', function () {
    Storage::fake('public');
    $this->actingAs($user = User::factory()->create());

    Livewire::test(ProfilePhoto::class)
        ->set('photo', UploadedFile::fake()->image('foto.jpg'))
        ->assertHasNoErrors();

    $path = $user->fresh()->profile_photo_path;
    expect($path)->toStartWith('profile-photos/');
    Storage::disk('public')->assertExists($path);

    Livewire::test(ProfilePhoto::class)->call('removePhoto');

    expect($user->fresh()->profile_photo_path)->toBeNull();
    Storage::disk('public')->assertMissing($path);
});

test('the default member photo is never deleted', function () {
    Storage::fake('public');
    Storage::disk('public')->put('members/jan.jpg', 'x');
    $this->actingAs($user = User::factory()->create(['profile_photo_path' => 'members/jan.jpg']));

    Livewire::test(ProfilePhoto::class)->call('removePhoto');

    Storage::disk('public')->assertExists('members/jan.jpg');
});

test('the two factor step at login looks like the app', function () {
    $user = User::factory()->create();

    $this->withSession(['login.id' => $user->id, 'login.remember' => false])
        ->get('/two-factor-challenge')
        ->assertOk()
        ->assertSee('Tweestapsverificatie')
        ->assertSee('Herstelcode gebruiken');
});

test('sessions of the site and the app are listed and others can be logged out', function () {
    config(['session.driver' => 'database']);
    $this->actingAs($user = User::factory()->create());
    $other = User::factory()->create();

    DB::table('sessions')->insert([
        ['id' => 'telefoon', 'user_id' => $user->id, 'ip_address' => '10.0.0.1', 'user_agent' => 'Mozilla/5.0 (iPhone; CPU iPhone OS 18_0 like Mac OS X) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/18.0 Mobile/15E148 Safari/604.1', 'payload' => '', 'last_activity' => now()->subHour()->timestamp],
        ['id' => 'ander', 'user_id' => $other->id, 'ip_address' => '10.0.0.2', 'user_agent' => 'x', 'payload' => '', 'last_activity' => now()->timestamp],
    ]);

    $component = Livewire::test(ProfileSessions::class)
        ->assertSee('Safari op iPhone')
        ->call('ask')
        ->set('password', 'fout')
        ->call('logoutOtherSessions')
        ->assertHasErrors('password');

    expect(DB::table('sessions')->where('id', 'telefoon')->exists())->toBeTrue();

    $component->set('password', 'password')->call('logoutOtherSessions')->assertHasNoErrors();

    expect(DB::table('sessions')->where('id', 'telefoon')->exists())->toBeFalse()
        ->and(DB::table('sessions')->where('id', 'ander')->exists())->toBeTrue();
});

test('an account can be deleted with the password, the default photo stays', function () {
    Storage::fake('public');
    Storage::disk('public')->put('members/jan.jpg', 'x');
    Storage::disk('public')->put('profile-photos/eigen.jpg', 'x');
    $this->actingAs($user = User::factory()->create(['profile_photo_path' => 'profile-photos/eigen.jpg']));
    $user->profile()->create(['image_path' => 'members/jan.jpg']);

    Livewire::test(ProfileDelete::class)
        ->call('ask')
        ->set('password', 'fout')
        ->call('deleteAccount')
        ->assertHasErrors('password');

    expect(User::find($user->id))->not->toBeNull();

    Livewire::test(ProfileDelete::class)
        ->call('ask')
        ->set('password', 'password')
        ->call('deleteAccount')
        ->assertRedirect('/');

    expect(User::find($user->id))->toBeNull();
    $this->assertGuest();
    Storage::disk('public')->assertMissing('profile-photos/eigen.jpg');
    Storage::disk('public')->assertExists('members/jan.jpg');
});

test('het menu toont de standaardfoto in plaats van initialen', function () {
    $user = User::factory()->create(['profile_photo_path' => null]);
    $user->profile()->create(['image_path' => 'members/jan.jpg']);

    expect($user->fresh()->profile_photo_url)->toEndWith('/storage/members/jan.jpg');

    $this->actingAs($user)->get(route('profile.show'))
        ->assertOk()
        ->assertSee('storage/members/jan.jpg', false)
        ->assertDontSee('ui-avatars.com', false);
});
