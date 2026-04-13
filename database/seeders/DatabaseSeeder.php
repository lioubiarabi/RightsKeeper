<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Album;
use App\Models\Song;
use App\Models\Credit;
use App\Models\Certificate;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // ---------------------------------------------------
        // 1. CREATE USERS
        // ---------------------------------------------------

        $admin = User::create([
            'name' => 'System Administrator',
            'email' => 'admin@rightskeeper.com',
            'role' => 'admin',
            'status' => 'active',
            'password' => Hash::make('password123'),
        ]);

        $artistOne = User::create([
            'name' => 'Marcus Vance',
            'email' => 'marcus@example.com',
            'phone' => '+1234567890',
            'role' => 'artist',
            'status' => 'active',
            'password' => Hash::make('password123'),
        ]);

        $artistTwo = User::create([
            'name' => 'Elena Silva',
            'email' => 'elena.spotify@example.com',
            'role' => 'artist',
            'status' => 'active',
            'password' => null,
            'spotify_id' => 'spotify_user_987654321',
        ]);

        // ---------------------------------------------------
        // 2. CREATE ALBUMS
        // ---------------------------------------------------

        $albumOne = Album::create([
            'user_id' => $artistOne->id,
            'title' => 'Midnight Echoes EP',
            'released_at' => now()->subMonths(2),
            'spotify_id' => null,
        ]);

        // ---------------------------------------------------
        // 3. CREATE SONGS
        // ---------------------------------------------------

        // Draft Song (No Album, No Spotify ID)
        $songDraft = Song::create([
            'user_id' => $artistOne->id,
            'album_id' => null,
            'title' => 'Whispers in the Rain',
            'lyrics' => "Verse 1\nThe city sleeps but I'm awake\nWatching raindrops on the lake\n\nChorus\nOh, these whispers in the rain\nWashing away the pain",
            'status' => 'draft',
            'spotify_id' => null,
            'released_at' => null,
        ]);

        // Public Certified Song (On an Album, Linked to Spotify)
        $songPublicOne = Song::create([
            'user_id' => $artistOne->id,
            'album_id' => $albumOne->id,
            'title' => 'Neon Shadows',
            'lyrics' => "Verse 1\nStreetlights glowing in the dark\nWalking through the empty park\n\nChorus\nNeon shadows follow me\nWhere I used to be free",
            'status' => 'public',
            'spotify_id' => 'track_12345abcde',
            'released_at' => now()->subMonths(1),
        ]);

        // Public Certified Single
        $songPublicTwo = Song::create([
            'user_id' => $artistTwo->id,
            'album_id' => null,
            'title' => 'Electric Pulse',
            'lyrics' => "Chorus\nFeel the electric pulse tonight\nEverything is going to be alright",
            'status' => 'public',
            'spotify_id' => null,
            'released_at' => now()->subDays(10),
        ]);

        // ---------------------------------------------------
        // 4. ADD CREDITS
        // ---------------------------------------------------

        // External Producer (No user_id)
        Credit::create([
            'song_id' => $songDraft->id,
            'user_id' => null,
            'role' => 'Producer',
            'contributor_name' => 'DJ Sonic Beats',
        ]);

        // Registered User Co-Writer
        // FIX: contributor_name is provided dynamically because the migration requires it to not be null.
        Credit::create([
            'song_id' => $songPublicOne->id,
            'user_id' => $artistTwo->id,
            'role' => 'Co-Writer',
            'contributor_name' => $artistTwo->name,
        ]);

        // ---------------------------------------------------
        // 5. GENERATE NOTARY CERTIFICATES (UUIDs)
        // ---------------------------------------------------

        Certificate::create([
            'id' => Str::uuid(),
            'song_id' => $songPublicOne->id,
            'issued_at' => now()->subDays(15),
        ]);

        Certificate::create([
            'id' => Str::uuid(),
            'song_id' => $songPublicTwo->id,
            'issued_at' => now()->subDays(5),
        ]);
    }
}
