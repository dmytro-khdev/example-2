<?php

namespace App\Services\Api\V1\Admin;

use App\Repositories\QuizAnswerRepository;

class QuizAnswerService
{
    public function __construct(private readonly QuizAnswerRepository $quizAnswerRepository)
    {
    }

    public function getAll(): mixed
    {
        return $this->quizAnswerRepository->getAll([]);
    }

    public function show(int $id): mixed
    {
         return $this->quizAnswerRepository->getById($id);
    }

    public function store(array $data): mixed
    {
        return $this->quizAnswerRepository->create($data);
    }

    public function update(array $data, int $id): mixed
    {
        return $this->quizAnswerRepository->update($data, $id);
    }

    public function destroy(int $id): mixed
    {
        return $this->quizAnswerRepository->delete($id);
    }
}
