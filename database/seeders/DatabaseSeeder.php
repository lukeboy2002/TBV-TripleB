<?php

namespace Database\Seeders;

use App\Models\Album;
use App\Models\Event;
use App\Models\EventAttendance;
use App\Models\Invitation;
use App\Models\Profile;
use App\Models\User;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Tags\Tag;

// use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call(RolesAndPermissionsSeeder::class);

        $this->call(TagsSeeder::class);
        $tags = Tag::all();

        $members = [[
            $this->call(AdminSeeder::class),
            $this->call(AlbertSeeder::class),
            $this->call(AntoineSeeder::class),
            $this->call(BeukSeeder::class),
            $this->call(BudSeeder::class),
            $this->call(FransSeeder::class),
            $this->call(GuusSeeder::class),
            $this->call(JacSeeder::class),
            $this->call(JohanSeeder::class),
            $this->call(JohnSeeder::class),
            $this->call(PatrickSeeder::class),
            $this->call(RichardSeeder::class),
            $this->call(RolandSeeder::class),
            $this->call(RonSeeder::class),
            $this->call(Ruudseeder::class),
        ]];
        $members = User::all();
        foreach ($members as $member) {
            Invitation::factory(2)->create([
                'invited_by' => $member->id,
            ]);
        }

        $users = User::factory(10)->create();
        foreach ($users as $user) {
            $role = Role::select('id')->where('name', 'user')->first();
            $user->roles()->attach($role);
            $profile = Profile::create([
                'user_id' => $user->id,
            ]);
        }

        $albums = Album::factory(8)
            ->recycle([$members])
            ->create();
        foreach ($albums as $album) {
            $random_tag = rand(0, 3);
            $tag = $tags[$random_tag];
            $album->tags()->attach($tag);
        }

        $events = Event::factory(8)
            ->recycle([$members])
            ->create();
        foreach ($events as $event) {
            $random_tag = rand(0, 3);
            $tag = $tags[$random_tag];
            $event->tags()->attach($tag);

            // Attendees genereren
            EventAttendance::factory(rand(3, 10))->create([
                'event_id' => $event->id,
                'user_id' => User::inRandomOrder()->first()->id, // of via factory
            ]);
        }
    }
}
