<?php

namespace Tests\Feature\Auth;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Inertia\Testing\AssertableInertia as Assert;
use Tests\TestCase;

/** ADR-012: public self-registration creates only an active student account. */
class RegistrationTest extends TestCase
{
    use RefreshDatabase;

    /** @return array<string, string> */
    private function payload(array $overrides = []): array
    {
        return [
            'first_name' => '  Anna ', 'last_name' => 'Nowak-Kowalska', 'email' => '  Anna.Nowak@Example.COM ',
            'password' => 'bardzo-tajne-haslo', 'password_confirmation' => 'bardzo-tajne-haslo', ...$overrides,
        ];
    }

    public function test_registration_page_is_rendered_for_guests(): void
    {
        $this->get(route('register'))->assertOk()
            ->assertInertia(fn (Assert $page) => $page->component('auth/register')->where('auth.user', null));
    }

    public function test_signed_in_user_is_redirected_away_from_registration(): void
    {
        $this->actingAs(User::factory()->create())->get(route('register'))->assertRedirect();
    }

    public function test_guest_registers_as_active_student_with_hashed_password_and_is_signed_in(): void
    {
        $this->post(route('register.store'), $this->payload())->assertRedirect(route('dashboard'));

        $user = User::where('email', 'anna.nowak@example.com')->sole();
        $this->assertSame(['Anna', 'Nowak-Kowalska', 'student', 'active'], [$user->first_name, $user->last_name, $user->role, $user->status]);
        $this->assertNotSame('bardzo-tajne-haslo', $user->password);
        $this->assertTrue(Hash::check('bardzo-tajne-haslo', $user->password));
        $this->assertAuthenticatedAs($user);
        $this->assertNotNull($user->last_login_at);
        $this->get(route('dashboard'))->assertRedirect(route('student.dashboard'));
        $this->get(route('student.dashboard'))->assertOk();
    }

    public function test_role_and_status_cannot_be_chosen_by_the_client(): void
    {
        $this->post(route('register.store'), $this->payload(['role' => 'admin', 'status' => 'inactive']))->assertRedirect(route('dashboard'));

        $user = User::where('email', 'anna.nowak@example.com')->sole();
        $this->assertSame(['student', 'active'], [$user->role, $user->status]);
    }

    public function test_required_fields_are_validated(): void
    {
        $this->from(route('register'))->post(route('register.store'), [])
            ->assertRedirect(route('register'))
            ->assertSessionHasErrors([
                'first_name' => 'Wpisz imię.', 'last_name' => 'Wpisz nazwisko.',
                'email' => 'Wpisz adres e-mail.', 'password' => 'Wpisz hasło.',
            ]);
        $this->assertGuest();
        $this->assertDatabaseCount('users', 0);
    }

    public function test_invalid_values_are_rejected_without_creating_an_account(): void
    {
        $cases = [
            ['email' => 'not-an-email'],
            ['first_name' => 'Anna1'],
            ['password' => 'krotkie', 'password_confirmation' => 'krotkie'],
            ['password_confirmation' => 'inne-haslo-123456'],
        ];
        foreach ($cases as $case) {
            $this->from(route('register'))->post(route('register.store'), $this->payload($case))
                ->assertRedirect(route('register'))->assertSessionHasErrors(array_keys(array_diff_key($case, ['password_confirmation' => 1])) ?: ['password'])
                ->assertSessionMissing('_old_input.password');
        }
        $this->assertGuest();
        $this->assertDatabaseCount('users', 0);
    }

    public function test_taken_email_including_deleted_account_is_rejected(): void
    {
        $deleted = User::factory()->create(['email' => 'anna.nowak@example.com']);
        $deleted->delete();

        $this->from(route('register'))->post(route('register.store'), $this->payload())
            ->assertRedirect(route('register'))->assertSessionHasErrors(['email' => 'Ten adres e-mail jest już zajęty.']);
        $this->assertGuest();
    }
}
