<?php

namespace App\Services\Api\V1\Admin;

use App\Helpers\DynamicResourceHelper;
use App\Repositories\QuestionRepository;

class QuestionService
{
    public function __construct(private readonly QuestionRepository $questionRepository)
    {
    }

    /**
     * @throws \Exception
     */
    public function store(array $data): mixed
    {
        return DynamicResourceHelper::getQuestionAdminResource($data['type'], $this->questionRepository->create($data));
    }

    public function update(array $data, int $id): mixed
    {
        return DynamicResourceHelper::getQuestionAdminResource($data['type'], $this->questionRepository->update($data, $id));
    }

    public function destroy(array $data, int $id): mixed
    {
        return $this->questionRepository->deleteContent($data, $id);
    }
}
