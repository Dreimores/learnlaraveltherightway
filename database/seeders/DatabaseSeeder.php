<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class DatabaseSeeder extends Seeder
{
  use WithoutModelEvents;

  /**
   * Seed the application's database.
   */
  public function run(): void
  {
    // User::factory(10)->create();

    User::factory()->create([
      'name' => 'Test User',
      'email' => 'test@example.com',
    ]);

    for ($i = 0; $i < 50; $i++) {
      DB::table('categories')->insert(
        [
          [
            'name'    => 'Category ' . ($i + 1),
            'uuid'    => \Illuminate\Support\Str::uuid(),
            'user_id' => 1,
          ]
        ]
      );
    }
  }
}
