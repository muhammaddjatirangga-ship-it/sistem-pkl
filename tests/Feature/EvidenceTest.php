<?php

use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

test('pengguna login dapat melihat lampiran bukti lewat route aplikasi', function () {
    Storage::fake('public');
    UploadedFile::fake()->image('bukti.png')->storeAs('bukti-testing', 'bukti.png', 'public');

    $user = User::factory()->create();

    $this->actingAs($user)
        ->get(route('evidence.show', ['path' => 'bukti-testing/bukti.png']))
        ->assertOk()
        ->assertHeader('Content-Type', 'image/png');
});

test('tamu diarahkan ke login saat membuka lampiran bukti', function () {
    $this->get(route('evidence.show', ['path' => 'bukti-testing/bukti.png']))
        ->assertRedirect(route('login'));
});

test('lampiran bukti yang tidak ada mengembalikan 404', function () {
    Storage::fake('public');

    $user = User::factory()->create();

    $this->actingAs($user)
        ->get(route('evidence.show', ['path' => 'bukti-testing/tidak-ada.png']))
        ->assertNotFound();
});
