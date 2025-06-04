<?php
use Illuminate\Database\Seeder;
use App\Models\Question;
use App\Models\AnswerOption;

class QuestionSeeder extends Seeder
{
    public function run()
    {
        $questionsData = json_decode(file_get_contents(database_path('seeders/data/questions.json')), true);

        foreach ($questionsData as $data) {
            $question = Question::create([
                'test_type_id' => $data['test_type_id'],
                'question_text' => $data['question_text'],
            ]);

            foreach ($data['options'] as $option) {
                AnswerOption::create([
                    'question_id' => $question->id,
                    'text' => $option['text'],
                    'value' => $option['value'],
                ]);
            }
        }
    }
}
