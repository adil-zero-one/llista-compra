<?php

namespace Database\Seeders;

use App\Models\Product;
use App\Models\ShoppingList;
use App\Models\User;
use Illuminate\Database\Seeder;

/*
| TEMPORARY — fills the dashboard with demo data.
| Run AFTER you have registered/logged in once:
|     php artisan db:seed --class=TempDashboardSeeder
*/
class TempDashboardSeeder extends Seeder
{
    public function run(): void
    {
        // The most recently created user = you (the one who just registered).
        $me = User::latest('id')->first();

        if (! $me) {
            $this->command->error('Register in the browser first, then run this seeder again.');
            return;
        }

        // A second person, to play "someone who shares a list with me".
        $anna = User::firstOrCreate(
            ['email' => 'anna@example.com'],
            ['name' => 'Anna Test', 'password' => 'password'] // hashed automatically by the model cast
        );

        // 1) A list I OWN
        $mine = ShoppingList::create(['name' => 'Compra setmanal', 'owner_id' => $me->id]);
        foreach (['Llet', 'Pa', 'Ous'] as $name) {
            Product::create(['shopping_list_id' => $mine->id, 'name' => $name]);
        }

        // 2) A list Anna owns and SHARED with me
        $shared = ShoppingList::create(['name' => 'Festa d\'aniversari', 'owner_id' => $anna->id]);
        $shared->members()->attach($me->id); // <- this inserts the row in the pivot table
        Product::create(['shopping_list_id' => $shared->id, 'name' => 'Coca-cola']);

        $this->command->info("Done: dashboard of {$me->email} now has 1 own list and 1 shared list.");
    }
}
