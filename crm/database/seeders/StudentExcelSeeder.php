<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use PhpOffice\PhpSpreadsheet\IOFactory;
use Throwable;

class StudentExcelSeeder extends Seeder
{
    /**
     * Header name (lowercased & normalized) => students table column.
     */
    private const HEADER_MAP = [
        'sr.no.'                                   => 'sr_no',
        'sr no'                                    => 'sr_no',
        'course name'                              => 'course_name',
        'application no'                           => 'application_no',
        'application date'                         => 'application_date',
        'student name'                             => 'student_name',
        'category name'                            => 'category_name',
        'mbc candidate'                            => 'mbc_candidate',
        'disable ?'                                => 'disable',
        'disable'                                  => 'disable',
        'minority ?'                               => 'minority',
        'minority'                                 => 'minority',
        'minority cast'                            => 'minority_cast',
        'ews ?'                                    => 'ews',
        'ews'                                      => 'ews',
        'dob'                                      => 'dob',
        'gender'                                   => 'gender',
        'mobile'                                   => 'mobile',
        'father name'                              => 'father_name',
        'mother name'                              => 'mother_name',
        'current address'                          => 'current_address',
        'current state'                            => 'current_state',
        'current district'                         => 'current_district',
        'current tehsil'                           => 'current_tehsil',
        'current pincode'                          => 'current_pincode',
        'permanent address'                        => 'permanent_address',
        'permanent state'                          => 'permanent_state',
        'permanent district'                       => 'permanent_district',
        'permanent pincode'                        => 'permanent_pincode',
        'percentage'                               => 'percentage',
        'merit no'                                 => 'merit_no',
        'seatcategory'                             => 'seatcategory',
        'seat category'                            => 'seatcategory',
        'fee for'                                  => 'feefor',
        'total fees'                               => 'total_fees',
        'token no'                                 => 'token_no',
        'token date'                               => 'token_date',
        'section'                                  => 'seaction',
        'scholor no'                               => 'scholor_no',
        'scholar no'                               => 'scholor_no',
        'compulsary subject'                       => 'compulsary_subject',
        'final subject'                            => 'final_subject',
        'subject combination 1'                    => 'subject_combination_1',
        'subject combination 2'                    => 'subject_combination_2',
        'subject combination 3'                    => 'subject_combination_3',
        'subject combination 4'                    => 'subject_combination_4',
        'subject combination 5'                    => 'subject_combination_5',
        'subject combination 6'                    => 'subject_combination_6',
        'subject combination 7'                    => 'subject_combination_7',
        'bpl'                                      => 'bpl',
        'willingness to join professional course'  => 'willingness_to_join_professional_course',
        'xii th percentage'                        => '12th_percentage',
        '12th percentage'                          => '12th_percentage',
        'ydc'                                      => 'ydc',
        'ncc'                                      => 'ncc',
        'nss'                                      => 'nss',
        'rover rengering'                          => 'rover_rengering',
        'human right cell'                         => 'human_right_cell',
        'women cell'                               => 'women_cell',
        'email id'                                 => 'email',
        'email'                                    => 'email',
        'roll no'                                  => 'roll_no',
        'pass year'                                => 'pass_year',
        'total marks'                              => 'total_marks',
        'obtain marks'                             => 'obtain_marks',
        'board'                                    => 'board',
        'class'                                    => 'class',
    ];

    public function run(): void
    {
        $directories = array_filter([
            storage_path('app/import_excels'),
            'C:/Users/navne/Downloads/PG ALL CLASS 2016-2026/PG ALL CLASS 2016-2026',
            'C:/Users/navne/Downloads/UG ALL CLASS 2015-2026/UG ALL CLASS 2015-2026',
        ], fn ($dir) => is_dir($dir));

        $files = [];
        foreach ($directories as $dir) {
            foreach (glob($dir . '/*.{xlsx,xls}', GLOB_BRACE) ?: [] as $file) {
                $files[] = $file;
            }
        }

        if (empty($files)) {
            $this->command?->warn('No Excel files found in import directories.');
            return;
        }

        // Track existing records to avoid duplicates if re-run
        $seen = [];
        DB::table('students')
            ->select('application_no', 'course_name', 'roll_no')
            ->orderBy('id')
            ->chunk(2000, function ($rows) use (&$seen) {
                foreach ($rows as $r) {
                    $key = strtolower(trim((string) $r->application_no) . '|' . trim((string) $r->course_name) . '|' . trim((string) $r->roll_no));
                    $seen[$key] = true;
                }
            });

        $totalInserted = 0;
        $now = now();

        foreach ($files as $index => $filePath) {
            $fileName = basename($filePath);
            try {
                $reader = IOFactory::createReaderForFile($filePath);
                $reader->setReadDataOnly(true);
                $spreadsheet = $reader->load($filePath);
                $sheet = $spreadsheet->getActiveSheet();
                $rows = $sheet->toArray(null, true, true, true);
                $spreadsheet->disconnectWorksheets();
                unset($spreadsheet);

                if (count($rows) < 2) {
                    continue;
                }

                // Build column letter => DB field map from row 1
                $colMap = [];
                foreach ($rows[1] as $colLetter => $headerVal) {
                    $normalized = strtolower(preg_replace('/\s+/', ' ', trim((string) $headerVal)));
                    if (isset(self::HEADER_MAP[$normalized])) {
                        $colMap[$colLetter] = self::HEADER_MAP[$normalized];
                    }
                }

                if (empty($colMap)) {
                    $this->command?->warn("Skipped {$fileName}: no matching headers.");
                    continue;
                }

                $batch = [];
                foreach ($rows as $rowNum => $row) {
                    if ($rowNum === 1) {
                        continue;
                    }

                    $record = [];
                    foreach ($colMap as $colLetter => $dbField) {
                        $val = $row[$colLetter] ?? null;
                        $record[$dbField] = $val !== null ? trim((string) $val) : null;
                    }

                    if (empty($record['application_no']) && empty($record['student_name'])) {
                        continue;
                    }

                    $dedupKey = strtolower(
                        trim((string) ($record['application_no'] ?? '')) . '|' .
                        trim((string) ($record['course_name'] ?? '')) . '|' .
                        trim((string) ($record['roll_no'] ?? ''))
                    );

                    if (isset($seen[$dedupKey])) {
                        continue;
                    }
                    $seen[$dedupKey] = true;

                    $record['created_at'] = $now;
                    $record['updated_at'] = $now;
                    $batch[] = $record;

                    if (count($batch) >= 500) {
                        DB::table('students')->insert($batch);
                        $totalInserted += count($batch);
                        $batch = [];
                    }
                }

                if (!empty($batch)) {
                    DB::table('students')->insert($batch);
                    $totalInserted += count($batch);
                }

                $this->command?->info('[' . ($index + 1) . '/' . count($files) . "] Processed: {$fileName}");
            } catch (Throwable $e) {
                $this->command?->error("Failed {$fileName}: " . $e->getMessage());
            }
        }

        $this->command?->info("StudentExcelSeeder complete. Total inserted: {$totalInserted}");
    }
}
