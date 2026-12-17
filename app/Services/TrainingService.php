<?php
namespace App\Services;
use App\Models\Training;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
class TrainingService
{
    public function latestTen(): LengthAwarePaginator
    {
        return Training::query()->orderByDesc('training_date')->orderByDesc('id')->paginate(10);
    }
    public function create(array $data): Training { return Training::create($data); }
}
