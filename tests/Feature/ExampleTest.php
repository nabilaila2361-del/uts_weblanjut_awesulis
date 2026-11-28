<?php

namespace Tests\Feature;

use App\Models\TeamMember;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Http\UploadedFile;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    use RefreshDatabase;

    public function test_the_homepage_displays_members_from_the_database(): void
    {
        $this->seed(DatabaseSeeder::class);

        $response = $this->get('/');

        $response->assertStatus(200);
        $response->assertSee('UTS Pem Web');
        $response->assertSee('Anda');
        $response->assertSee('Anggota 1');
        $response->assertSee('Edit');
        $response->assertSee('Hapus');
        $response->assertSee('Tambah anggota');
        $response->assertSee('(Masukkan Nama)');
        $response->assertSee('(Masukkan NIM)');
    }

    public function test_master_profile_and_new_members_are_saved(): void
    {
        $this->seed(DatabaseSeeder::class);

        $this->put(route('master.update'), [
            'master_name' => 'Nama Master',
            'master_nim' => '12345678',
        ])->assertRedirect(route('home'));

        $this->post(route('members.store'), [
            'name' => 'Kolaborator Baru',
            'nim' => '87654321',
            'description' => 'Membantu proyek.',
        ])->assertRedirect(route('home'));

        $this->assertDatabaseHas('team_members', [
            'name' => 'Nama Master',
            'nim' => '12345678',
            'is_master' => true,
        ]);
        $this->assertDatabaseHas('team_members', [
            'name' => 'Kolaborator Baru',
            'nim' => '87654321',
            'is_master' => false,
        ]);
    }

    public function test_member_details_and_photo_can_be_updated(): void
    {
        $this->seed(DatabaseSeeder::class);
        Storage::fake('public');

        $member = TeamMember::query()->where('name', 'Anggota 1')->firstOrFail();
        $photo = UploadedFile::fake()->createWithContent(
            'profil.png',
            base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAQAAAC1HAwCAAAAC0lEQVR42mP8/x8AAwMCAO+jfz8AAAAASUVORK5CYII='),
        );

        $this->put(route('members.update', $member), [
            'name' => 'Anggota Diperbarui',
            'nim' => '22222222',
            'description' => 'Deskripsi baru.',
            'photo' => $photo,
            'editing_member_id' => $member->id,
        ])->assertRedirect(route('home'));

        $member->refresh();

        $this->assertSame('Anggota Diperbarui', $member->name);
        $this->assertSame('team-members/'.$photo->hashName(), $member->photo_path);
        Storage::disk('public')->assertExists($member->photo_path);
    }

    public function test_deleting_master_promotes_another_member_and_preserves_a_master(): void
    {
        $this->seed(DatabaseSeeder::class);
        Storage::fake('public');

        $master = TeamMember::query()->where('is_master', true)->firstOrFail();
        $successor = TeamMember::query()->where('is_master', false)->firstOrFail();
        Storage::disk('public')->put('team-members/master.png', 'photo');
        $master->update(['photo_path' => 'team-members/master.png']);

        $this->delete(route('members.destroy', $master))
            ->assertRedirect(route('home'))
            ->assertSessionHas('status', 'Anggota berhasil dihapus.');

        $this->assertDatabaseMissing('team_members', ['id' => $master->id]);
        Storage::disk('public')->assertMissing('team-members/master.png');
        $this->assertDatabaseHas('team_members', [
            'id' => $successor->id,
            'is_master' => true,
        ]);

        $this->delete(route('members.destroy', $successor))
            ->assertRedirect(route('home'))
            ->assertSessionHasErrors('member');

        $this->assertDatabaseHas('team_members', ['id' => $successor->id]);
    }
}
