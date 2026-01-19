<?php

namespace App\Services\Api\V1\Admin;

use App\Repositories\QuizRepository;

class QuizService
{
    public function __construct(private readonly QuizRepository $quizRepository)
    {
    }

    public function getAll(array $params = []): mixed
    {
        return $this->quizRepository->getAll($params);
    }

    public function show(int $id): mixed
    {
         return $this->quizRepository->getById($id);
    }

    public function store(array $data): mixed
    {
        return $this->quizRepository->create($data);
    }

    public function update(array $data, int $id): mixed
    {
        return $this->quizRepository->update($data, $id);
    }

    public function destroy(int $id): mixed
    {
        return $this->quizRepository->delete($id);
    }
}
