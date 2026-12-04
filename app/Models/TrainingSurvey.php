<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TrainingSurvey extends Model
{
    use HasFactory;

    protected $table = 'tbltraining_survey';

    public const CREATED_AT = 'created_at';
    public const UPDATED_AT = null;

    public const SECTION_B_OPTIONS = [
        'Sangat baik',
        'Baik',
        'Sederhana',
        'Kurang memuaskan',
        'Tidak memuaskan',
    ];

    public const EFFECTIVENESS_OPTIONS = [
        'Sangat berkesan',
        'Berkesan',
        'Sederhana',
        'Tidak berkesan',
        'Tidak berkesan langsung',
    ];

    protected $fillable = [
        'tbluser_training_id',
        'q1',
        'q2',
        'q3',
        'q4',
        'q5',
        'q6',
        'q7',
        'q8',
        'q9',
        'q10',
        'q11',
        'q12',
        'q13',
        'q14',
        'q15',
        'q16',
        'q17',
        'q18',
    ];

    public function training()
    {
        return $this->belongsTo(UserTraining::class, 'tbluser_training_id', 'id');
    }

    /**
     * Single source of truth for survey sections, questions, types, options, and required flags.
     */
    public static function sections(): array
    {
        return [
            [
                'title' => 'A. PENILAIAN TERHADAP KURSUS/ LATIHAN',
                'questions' => [
                    [
                        'field' => 'q1',
                        'group_heading' => '1. Kemudahan dan perjalanan program.',
                        'label' => 'i. Tempat latihan',
                        'type' => 'radio',
                        'required' => true,
                        'options' => ['Sesuai', 'Kurang Sesuai'],
                    ],
                    [
                        'field' => 'q2',
                        'label' => 'ii. Tempat latihan',
                        'type' => 'radio',
                        'required' => true,
                        'options' => ['Mencukupi', 'Kurang mencukupi'],
                    ],
                    [
                        'field' => 'q3',
                        'label' => 'iii. Penyediaan makanan dan minum',
                        'type' => 'radio',
                        'required' => false,
                        'options' => ['Baik', 'Tidak baik', 'Tidak disediakan'],
                    ],
                    [
                        'field' => 'q4',
                        'label' => '2. Adakah latihan ini mencapai objektif?',
                        'type' => 'radio',
                        'required' => true,
                        'options' => ['Tercapai', 'Kurang tercapai', 'Tidak Tercapai'],
                    ],
                    [
                        'field' => 'q5',
                        'label' => '3. Adakah latihan ini dapat meningkatkan kemahiran ?',
                        'type' => 'radio',
                        'required' => true,
                        'options' => self::EFFECTIVENESS_OPTIONS,
                    ],
                    [
                        'field' => 'q6',
                        'label' => '4. Adakah latihan ini dapat meningkatkan pengetahuan?',
                        'type' => 'radio',
                        'required' => true,
                        'options' => self::EFFECTIVENESS_OPTIONS,
                    ],
                ],
            ],
            [
                'title' => 'B. PENYAMPAIAN CERAMAH',
                'questions' => [
                    [
                        'field' => 'q7',
                        'label' => 'Nama Penceramah',
                        'type' => 'text',
                        'required' => true,
                    ],
                    [
                        'field' => 'q8',
                        'label' => 'Tajuk ceramah',
                        'type' => 'text',
                        'required' => true,
                    ],
                    [
                        'field' => 'q9',
                        'label' => '1. Objektif latihan tercapai',
                        'type' => 'radio',
                        'required' => true,
                        'options' => self::SECTION_B_OPTIONS,
                    ],
                    [
                        'field' => 'q10',
                        'label' => '2. Pencapaian tersusun',
                        'type' => 'radio',
                        'required' => true,
                        'options' => self::SECTION_B_OPTIONS,
                    ],
                    [
                        'field' => 'q11',
                        'label' => '3. Mudah difahami',
                        'type' => 'radio',
                        'required' => true,
                        'options' => self::SECTION_B_OPTIONS,
                    ],
                    [
                        'field' => 'q12',
                        'label' => '4. Contoh-contoh diberi',
                        'type' => 'radio',
                        'required' => true,
                        'options' => self::SECTION_B_OPTIONS,
                    ],
                    [
                        'field' => 'q13',
                        'label' => '5. Hand-outs / Material',
                        'type' => 'radio',
                        'required' => true,
                        'options' => self::SECTION_B_OPTIONS,
                    ],
                    [
                        'field' => 'q14',
                        'label' => '6. Penyampaian yang jelas',
                        'type' => 'radio',
                        'required' => true,
                        'options' => self::SECTION_B_OPTIONS,
                    ],
                    [
                        'field' => 'q15',
                        'label' => '7. Mampu merangsang minat',
                        'type' => 'radio',
                        'required' => true,
                        'options' => self::SECTION_B_OPTIONS,
                    ],
                    [
                        'field' => 'q16',
                        'label' => '8. Ada interaksi / perbincangan',
                        'type' => 'radio',
                        'required' => true,
                        'options' => self::SECTION_B_OPTIONS,
                    ],
                ],
            ],
            [
                'title' => 'C. PENILAIAN KESELURUHAN TERHADAP KURSUS / LATIHAN',
                'questions' => [
                    [
                        'field' => 'q17',
                        'label' => '1. Secara keseluruhan, bagaimana anda menilai kursus/latihan?',
                        'type' => 'radio',
                        'required' => true,
                        'options' => [
                            'Sangat berkesan',
                            'Berkesan',
                            'Memuaskan',
                            'Kurang berkesan',
                            'Tidak berkesan langsung',
                        ],
                    ],
                    [
                        'field' => 'q18',
                        'label' => 'Ulasan Peserta mengenai kursus / latihan yang telah dihadiri :',
                        'type' => 'textarea',
                        'required' => true,
                    ],
                ],
            ],
        ];
    }
}
