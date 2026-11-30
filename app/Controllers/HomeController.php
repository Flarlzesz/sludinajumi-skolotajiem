<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Core\Controller;
use App\Models\Review;
use App\Models\Taxonomy;
use App\Models\Tutor;

final class HomeController extends Controller
{
    public function index(): never
    {
        $this->view('home/index', [
            'stats' => Tutor::stats(),
            'popular' => Taxonomy::subjectsWithCounts(true),
            'featured' => Tutor::featured(8),
            'testimonials' => Review::latestPublic(3),
            'subjects' => Taxonomy::subjects(),
            'levels' => Taxonomy::levels(),
            'cities' => Taxonomy::cities(),
        ]);
    }
}
