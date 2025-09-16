<?php

namespace App\Http\Controllers;

use App\Models\Habit;
use Illuminate\Http\Request;

namespace App\Http\Controllers;


use App\Models\Habit;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class HabitController extends Controller
{

public function last7()
{
    $today = date('Y-m-d');
    $days = [];
    $streak = 0;

    // Build last 7 days data
    for ($i = 6; $i >= 0; $i--) {
        $date = date('Y-m-d', strtotime("-$i days"));
        $habit = Habit::where('date', $date)->exists();

        $days[] = [
            "date" => $date,
            "done" => $habit
        ];
    }

    // ✅ Calculate streak strictly consecutive from today backwards
    foreach (array_reverse($days) as $day) {
        if ($day['done']) {
            $streak++;
        } else {
            break; // stop as soon as we hit a missed day
        }
    }

    return response()->json([
        "streak" => $streak,
        "last7" => $days
    ]);
}

    public function markToday()
    {
        $today = date('Y-m-d');
        DB::table('habits')->updateOrInsert(
            ['date' => $today],
            ['done' => 1, 'updated_at' => Carbon::now()]
        );
        return response()->json(["message" => "Marked today as done"]);


    }

    public function reset()
    {
        DB::table('habits')->truncate();
        return response()->json(["message" => "Reset successful"]);
    }
}
