<?php

namespace App\Services\Api\V1\Student;

use App\Repositories\QuizAnswerRepository;
use App\Repositories\QuizRepository;
use Illuminate\Support\Facades\DB;

final class QuizAnswerService
{
    const PASSED_PERCENT = 0.8;
    const MODEL_PATH = 'App\Models\Question\Question';

    public function __construct(
        private readonly QuizAnswerRepository $quizAnswerRepository,
        private readonly QuizRepository $quizRepository,
    )
    {
    }

    public function store(array $data): mixed
    {
        try {
            DB::beginTransaction();

            $countAnswers = 0;
            $countCorrectAnswers = 0;
            foreach ($data['answers'] as $typeAnswers => $answers) {

                $model = self::MODEL_PATH . ucfirst($typeAnswers);

                if (class_exists($model)) {
                    foreach ($answers as $id => $answer) {

                        $question = $model::find($id);

                        $this->quizAnswerRepository->create([
                            'answerable_id' => $id,
                            'answerable_type' => $model,
                            'answer' => $answer,
                            'is_correct' => $question->checkAnswer($answer),
                            'is_checked' => false,
                        ]);

                        $countAnswers++;
                        if ($question->checkAnswer($answer)) {
                            $countCorrectAnswers++;
                        }
                    }
                }
            }

            $correctPercent = round(100 / $countAnswers * $countCorrectAnswers, 2);

            if ($correctPercent >= self::PASSED_PERCENT) {
                $this->quizRepository->finishQuiz(intval($data['quiz_id']), auth()->id(), $correctPercent);
            }

            DB::commit();
        } catch (\Exception $exception) {
            DB::rollBack();
        }

        return true;
    }
}
