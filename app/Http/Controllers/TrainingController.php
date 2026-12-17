<?php
namespace App\Http\Controllers;
use App\Http\Requests\StoreTrainingRequest;
use App\Services\TrainingService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;
class TrainingController extends Controller
{
    public function __construct(private readonly TrainingService $trainings) {}
    public function index(): View
    {
        return view('trainings.index', ['trainings' => $this->trainings->latestTen()]);
    }
    public function store(StoreTrainingRequest $request): RedirectResponse
    {
        $this->trainings->create($request->validated());
        return redirect()->route('trainings.index')->with('success', 'Тренування успішно додано!');
    }
}
