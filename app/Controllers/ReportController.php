<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Core\Auth;
use App\Core\Controller;
use App\Core\Database as DB;
use App\Core\HttpException;
use App\Core\RateLimiter;
use App\Models\Tutor;

final class ReportController extends Controller
{
    public function store(string $slug): never
    {
        $tutor = Tutor::findBySlug($slug);
        $this->abortUnless((bool) $tutor, 404);
        $key = 'report:' . $this->request->ip();
        if (RateLimiter::tooMany($key, 5, 3600)) {
            throw new HttpException(429);
        }
        $data = $this->validate(['reason' => 'required|min:10|max:1000']);
        RateLimiter::hit($key, 3600);
        DB::insert('reports', ['reporter_id' => Auth::id(), 'tutor_id' => $tutor['id'], 'reason' => $data['reason']]);
        flash('success', 'Paldies! Mēs pārskatīsim šo sludinājumu.');
        back();
    }
}
