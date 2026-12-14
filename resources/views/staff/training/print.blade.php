<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cetak Kursus &amp; Latihan - {{ $training->training_name }}</title>
    <style>
        @page {
            size: A4;
            margin: 10mm 12mm;
        }

        * {
            box-sizing: border-box;
        }

        body {
            font-family: Arial, Helvetica, sans-serif;
            font-size: 11px;
            line-height: 1.35;
            color: #111;
            margin: 0;
            padding: 12px;
            background: #fff;
        }

        .print-actions {
            margin-bottom: 10px;
            text-align: right;
        }

        .btn-print {
            padding: 6px 14px;
            font-size: 12px;
            cursor: pointer;
            background: #0d6efd;
            color: #fff;
            border: none;
            border-radius: 4px;
        }

        .header {
            text-align: center;
            border-bottom: 2px solid #222;
            padding-bottom: 6px;
            margin-bottom: 10px;
        }

        .header h2 {
            margin: 0;
            font-size: 14px;
            text-transform: uppercase;
            letter-spacing: 0.4px;
        }

        .header p {
            margin: 2px 0 0;
            font-size: 11px;
            color: #444;
        }

        .section-title {
            font-size: 11.5px;
            font-weight: bold;
            background: #f0f2f5;
            padding: 4px 8px;
            border: 1px solid #ccc;
            border-bottom: none;
            text-transform: uppercase;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 10px;
        }

        th, td {
            border: 1px solid #ccc;
            padding: 4px 6px;
            vertical-align: top;
            text-align: left;
        }

        .info-table th {
            width: 20%;
            background: #fafafa;
            font-weight: bold;
        }

        .info-table td {
            width: 30%;
        }

        .survey-table th {
            background: #fafafa;
            font-weight: bold;
        }

        .survey-section-row td {
            background: #e9ecef;
            font-weight: bold;
        }

        .score-col {
            width: 65px;
            text-align: center;
            font-weight: bold;
        }

        .no-survey {
            border: 1px solid #ccc;
            padding: 10px;
            text-align: center;
            color: #666;
            font-style: italic;
            margin-bottom: 10px;
        }

        @media print {
            body {
                padding: 0;
            }

            .print-actions {
                display: none;
            }
        }
    </style>
</head>
<body>
    <div class="print-actions">
        <button type="button" class="btn-print" onclick="window.print()">Cetak</button>
    </div>

    <div class="header">
        <h2>Rekod Kursus &amp; Latihan Serta Penilaian</h2>
        <p>{{ $user->name }} ({{ $user->ic }})</p>
    </div>

    <div class="section-title">Maklumat Kursus &amp; Latihan</div>
    <table class="info-table">
        <tr>
            <th>Course Name</th>
            <td colspan="3">{{ $training->training_name }}</td>
        </tr>
        <tr>
            <th>Organizer</th>
            <td>{{ $training->organizer }}</td>
            <th>Training Mode</th>
            <td>{{ $training->training_type }}</td>
        </tr>
        <tr>
            <th>Start Date</th>
            <td>{{ $training->start_date }}</td>
            <th>End Date</th>
            <td>{{ $training->end_date }}</td>
        </tr>
        <tr>
            <th>Start Time</th>
            <td>{{ substr((string) $training->start_time, 0, 5) }}</td>
            <th>End Time</th>
            <td>{{ substr((string) $training->end_time, 0, 5) }}</td>
        </tr>
        <tr>
            <th>Year</th>
            <td>{{ $training->year }}</td>
            <th>CPD Point</th>
            <td>{{ $training->cpd_point }}</td>
        </tr>
    </table>

    <div class="section-title">Borang Penilaian Latihan</div>
    @if ($survey)
        <table class="survey-table">
            <thead>
                <tr>
                    <th style="width: 36px; text-align: center;">Bil</th>
                    <th>Perkara / Soalan</th>
                    <th class="score-col">Skor (1-5)</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($surveySections as $section)
                    <tr class="survey-section-row">
                        <td colspan="3">{{ $section['title'] }}</td>
                    </tr>
                    @foreach ($section['questions'] as $index => $question)
                        @php
                            $field = $question['field'];
                            $value = $survey->{$field} ?? '-';
                        @endphp
                        <tr>
                            <td style="text-align: center;">{{ $index + 1 }}</td>
                            <td>{{ $question['label'] }}</td>
                            <td class="score-col">{{ $value }}</td>
                        </tr>
                    @endforeach
                @endforeach
            </tbody>
        </table>
    @else
        <div class="no-survey">
            Penilaian latihan belum diisi.
        </div>
    @endif

    <script>
        window.addEventListener('load', function () {
            window.print();
        });
    </script>
</body>
</html>
