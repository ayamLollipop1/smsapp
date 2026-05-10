<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Report Card - {{ $reportCard->studentEnrollment->student->full_name }}</title>
    <style>
        @page {
            size: A4;
            margin: 12mm;
        }

        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            background: #e5e7eb;
            color: #111827;
            font-family: Arial, Helvetica, sans-serif;
            font-size: 12px;
            line-height: 1.45;
        }

        .toolbar {
            display: flex;
            justify-content: center;
            gap: 10px;
            padding: 16px;
        }

        .button {
            border: 0;
            border-radius: 6px;
            background: #2563eb;
            color: #ffffff;
            cursor: pointer;
            display: inline-block;
            font-weight: 700;
            padding: 10px 14px;
            text-decoration: none;
        }

        .button.secondary {
            background: #475569;
        }

        .sheet {
            width: 210mm;
            min-height: 297mm;
            margin: 0 auto 24px;
            background: #ffffff;
            padding: 14mm;
            box-shadow: 0 20px 50px rgba(15, 23, 42, 0.18);
        }

        .header {
            border-bottom: 3px solid #1d4ed8;
            display: grid;
            gap: 8px;
            grid-template-columns: 1fr auto;
            padding-bottom: 12px;
        }

        .school-name {
            font-size: 24px;
            font-weight: 800;
            letter-spacing: 0;
            text-transform: uppercase;
        }

        .school-meta,
        .muted {
            color: #4b5563;
        }

        .title {
            align-self: center;
            border: 1px solid #1d4ed8;
            border-radius: 4px;
            color: #1d4ed8;
            font-size: 14px;
            font-weight: 800;
            padding: 8px 12px;
            text-transform: uppercase;
        }

        .grid {
            display: grid;
            gap: 8px 16px;
            grid-template-columns: repeat(4, 1fr);
            margin-top: 16px;
        }

        .item {
            border-bottom: 1px solid #d1d5db;
            padding-bottom: 5px;
        }

        .label {
            color: #6b7280;
            display: block;
            font-size: 10px;
            font-weight: 700;
            text-transform: uppercase;
        }

        .value {
            font-weight: 700;
        }

        .section-title {
            background: #eff6ff;
            border-left: 4px solid #2563eb;
            font-size: 13px;
            font-weight: 800;
            margin: 20px 0 8px;
            padding: 7px 9px;
            text-transform: uppercase;
        }

        table {
            border-collapse: collapse;
            width: 100%;
        }

        th,
        td {
            border: 1px solid #d1d5db;
            padding: 6px;
            text-align: left;
            vertical-align: top;
        }

        th {
            background: #f3f4f6;
            font-size: 10px;
            text-transform: uppercase;
        }

        td.number,
        th.number {
            text-align: right;
            white-space: nowrap;
        }

        .summary {
            display: grid;
            gap: 8px;
            grid-template-columns: repeat(5, 1fr);
            margin-top: 12px;
        }

        .summary-card {
            border: 1px solid #d1d5db;
            border-radius: 4px;
            padding: 8px;
        }

        .summary-card strong {
            display: block;
            font-size: 16px;
            margin-top: 2px;
        }

        .remarks {
            display: grid;
            gap: 10px;
            grid-template-columns: repeat(2, 1fr);
            margin-top: 10px;
        }

        .remark-box {
            border: 1px solid #d1d5db;
            min-height: 72px;
            padding: 8px;
        }

        .signatures {
            display: grid;
            gap: 24px;
            grid-template-columns: repeat(2, 1fr);
            margin-top: 34px;
        }

        .signature-line {
            border-top: 1px solid #111827;
            padding-top: 6px;
            text-align: center;
        }

        @media print {
            body {
                background: #ffffff;
            }

            .toolbar {
                display: none;
            }

            .sheet {
                box-shadow: none;
                margin: 0;
                min-height: auto;
                padding: 0;
                width: auto;
            }
        }
    </style>
</head>
<body>
    <div class="toolbar">
        <button class="button" type="button" onclick="window.print()">Print / Save as PDF</button>
        <a class="button secondary" href="{{ route('report-cards.print', $reportCard) }}">Summary</a>
        <a class="button secondary" href="{{ route('report-cards.print', [
            'reportCard' => $reportCard,
            'show_components' => 1,
            'show_ca_percentage' => 1,
            'show_exam_raw' => 1,
        ]) }}">Detailed</a>
    </div>

    <main class="sheet">
        <header class="header">
            <div>
                <div class="school-name">{{ $reportCard->school->name }}</div>
                <div class="school-meta">
                    {{ $reportCard->school->address }}
                    @if ($reportCard->school->phone)
                        | {{ $reportCard->school->phone }}
                    @endif
                    @if ($reportCard->school->email)
                        | {{ $reportCard->school->email }}
                    @endif
                </div>
            </div>
            <div class="title">Student Report Card</div>
        </header>

        <section class="grid">
            <div class="item">
                <span class="label">Student</span>
                <span class="value">{{ $reportCard->studentEnrollment->student->full_name }}</span>
            </div>
            <div class="item">
                <span class="label">Admission No.</span>
                <span class="value">{{ $reportCard->studentEnrollment->student->admission_number }}</span>
            </div>
            <div class="item">
                <span class="label">Unique Code</span>
                <span class="value">{{ $reportCard->studentEnrollment->student->unique_code }}</span>
            </div>
            <div class="item">
                <span class="label">Class</span>
                <span class="value">{{ $reportCard->studentEnrollment->schoolClass->name }}</span>
            </div>
            <div class="item">
                <span class="label">Academic Year</span>
                <span class="value">{{ $reportCard->studentEnrollment->academicYear->name }}</span>
            </div>
            <div class="item">
                <span class="label">Term</span>
                <span class="value">{{ $reportCard->studentEnrollment->term->name }}</span>
            </div>
            <div class="item">
                <span class="label">Attendance</span>
                <span class="value">{{ $reportCard->attendance_present ?? '-' }} / {{ $reportCard->attendance_total ?? '-' }}</span>
            </div>
            <div class="item">
                <span class="label">Next Term Begins</span>
                <span class="value">{{ $reportCard->next_term_begins?->format('M j, Y') ?? '-' }}</span>
            </div>
        </section>

        <h2 class="section-title">Subject Assessments</h2>

        @if ($assessments->isEmpty())
            <p class="muted">No subject assessments have been recorded for this enrollment.</p>
        @else
            @php
                $assessmentRule = $assessments->first()?->assessmentRule;
                $caWeight = rtrim(rtrim(number_format((float) ($assessmentRule?->continuous_assessment_weight ?? 50), 2), '0'), '.');
                $examWeight = rtrim(rtrim(number_format((float) ($assessmentRule?->exam_weight ?? 50), 2), '0'), '.');
            @endphp
            <table>
                <thead>
                    <tr>
                        <th>Subject</th>
                        @if ($showComponents)
                            @foreach ($components as $componentLabel)
                                <th class="number">{{ $componentLabel }}</th>
                            @endforeach
                        @endif
                        @if ($showCaPercentage)
                            <th class="number">CA %</th>
                        @endif
                        <th class="number">CA Score ({{ $caWeight }}%)</th>
                        @if ($showExamRaw)
                            <th class="number">Exam Raw</th>
                        @endif
                        <th class="number">Exam Score ({{ $examWeight }}%)</th>
                        <th class="number">Final Score</th>
                        <th>Grade</th>
                        <th>Remark</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($assessments as $assessment)
                        @php
                            $scores = collect($assessment->continuous_assessment_scores ?? [])->keyBy('key');
                        @endphp
                        <tr>
                            <td>{{ $assessment->subject->name }}</td>
                            @if ($showComponents)
                                @foreach (array_keys($components) as $componentKey)
                                    <td class="number">
                                        {{ $scores->has($componentKey) ? number_format((float) $scores->get($componentKey)['mark'], 2) : '-' }}
                                    </td>
                                @endforeach
                            @endif
                            @if ($showCaPercentage)
                                <td class="number">{{ number_format((float) $assessment->continuous_assessment_percentage, 2) }}</td>
                            @endif
                            <td class="number">{{ number_format((float) $assessment->continuous_assessment_score, 2) }}</td>
                            @if ($showExamRaw)
                                <td class="number">{{ number_format((float) $assessment->exam_raw_score, 2) }}</td>
                            @endif
                            <td class="number">{{ number_format((float) $assessment->exam_score, 2) }}</td>
                            <td class="number">{{ number_format((float) $assessment->final_score, 2) }}</td>
                            <td>{{ $assessment->grade ?? '-' }}</td>
                            <td>{{ $assessment->remark ?? '-' }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @endif

        <section class="summary">
            <div class="summary-card">
                <span class="label">Total Score</span>
                <strong>{{ number_format((float) $reportCard->total_score, 2) }}</strong>
            </div>
            <div class="summary-card">
                <span class="label">Average</span>
                <strong>{{ number_format((float) $reportCard->average_score, 2) }}</strong>
            </div>
            <div class="summary-card">
                <span class="label">Position</span>
                <strong>{{ $reportCard->position ?? '-' }}</strong>
            </div>
            <div class="summary-card">
                <span class="label">Subjects</span>
                <strong>{{ $assessments->count() }}</strong>
            </div>
            <div class="summary-card">
                <span class="label">Status</span>
                <strong>{{ str($reportCard->status)->title() }}</strong>
            </div>
        </section>

        <h2 class="section-title">Remarks</h2>
        <section class="remarks">
            <div class="remark-box">
                <span class="label">Teacher Remark</span>
                <p>{{ $reportCard->teacher_remark ?? '-' }}</p>
            </div>
            <div class="remark-box">
                <span class="label">Headteacher Remark</span>
                <p>{{ $reportCard->headteacher_remark ?? '-' }}</p>
            </div>
        </section>

        <section class="signatures">
            <div class="signature-line">Class Teacher</div>
            <div class="signature-line">Headteacher</div>
        </section>
    </main>

    <script>
        window.addEventListener('load', () => {
            window.print();
        });
    </script>
</body>
</html>
