<?php

namespace Database\Seeders;

use App\Models\Trainer;
use Database\Seeders\Concerns\LoadsSeedData;
use Illuminate\Database\Seeder;

/*
 * Trainers (SD.trainers). The lead instructor also gets the title and years from
 * SD.gamal and the quote and bio from the "رئيس فريق التدريب" block of about.html.
 */
class TrainerSeeder extends Seeder
{
    use LoadsSeedData;

    public function run(): void
    {
        $lead = $this->data('lead_instructor');

        foreach ($this->data('trainers') as $row) {
            if ($row['is_lead']) {
                $row += [
                    'title' => $lead['title'],
                    'years' => $lead['years'],
                    'quote' => 'مش بنعلّم أداة وخلاص… بنعلّم إزاي الـ senior بيفكّر وهو بيستخدمها.',
                    'bio' => 'بيقود فريق مدربين كلهم شغالين فعلًا في السوق، وبيتابع كل جروب من أول محاضرة لحد الانترفيو. عنده أكتر من 14 سنة خبرة في Linux و DevOps و Cloud، أول مصري يحقق 100% في امتحان RHCSA، ومعتمد في RHCE و VMware و OpenShift.',
                ];
            }

            Trainer::updateOrCreate(['name' => $row['name']], $row);
        }
    }
}
