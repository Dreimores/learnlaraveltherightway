<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Task;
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
      'name'  => 'Andrei Marlowee L. Balmores',
      'email' => 'andrei@example.com',
    ]);

    User::factory()->create([
      'name'  => 'Janevie C. Aguinaldo',
      'email' => 'janvie@example.com',
    ]);

    for ($i = 0; $i < 50; $i++) {
      Category::create([
        'name'    => 'Category ' . ($i + 1),
        'user_id' => 1,
      ]);
    }
  }
}
