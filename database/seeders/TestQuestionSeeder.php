<?php

use Illuminate\Database\Seeder;
use App\Models\Question;

class TestQuestionSeeder  extends Seeder
{
    public function run()
    {
        $questionsData = json_decode(file_get_contents(database_path('seeders/data/test_questions.json')), true);

        foreach ($questionsData as $data) {
            $question = Question::create([
                'test_type_id' => $data['test_type_id'],
                'question_text' => $data['question_text'],
            ]);
            }
        }
    }