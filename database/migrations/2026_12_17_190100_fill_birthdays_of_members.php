<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Verjaardagen van de leden zoals Antoine ze doorgaf (dag-maand); het jaar weten we niet.
     *
     * @var array<string, array{0: int, 1: int}>
     */
    private array $birthdays = [
        'albert' => [3, 12],
        'antoine' => [29, 2],
        'beuk' => [21, 4],
        'bud' => [27, 7],
        'frans' => [7, 9],
        'guus' => [20, 4],
        'jac' => [26, 1],
        'johan' => [21, 5],
        'john' => [16, 10],
        'patrick' => [20, 7],
        'richard' => [5, 12],
        'roland' => [17, 2],
        'ron' => [29, 4],
        'ruud' => [10, 8],
    ];

    public function up(): void
    {
        foreach ($this->birthdays as $username => [$day, $month]) {
            $userId = DB::table('users')->where('username', $username)->value('id');

            if ($userId === null) {
                continue;
            }

            DB::table('profiles')->where('user_id', $userId)->update(['birthday_day' => $day, 'birthday_month' => $month]);
        }
    }

    public function down(): void
    {
        // De verjaardagen blijven staan; de kolommen gaan weg met de vorige migratie.
    }
};
