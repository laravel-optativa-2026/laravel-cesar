<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class StudentSeeder extends Seeder
{
    public function run(): void
    {
        $timestamp = now();

        DB::table('students')->insertOrIgnore([
            [
                'stu_id' => 4,
                'stu_firstname' => 'Elena',
                'stu_lastname' => 'Moreno',
                'stu_birth_date' => '2004-02-11',
                'stu_enrollment_date' => '2022-09-15',
                'average_grade' => '7.80',
                'created_at' => $timestamp,
                'updated_at' => $timestamp,
            ],
            [
                'stu_id' => 7,
                'stu_firstname' => 'Hugo',
                'stu_lastname' => 'Gil',
                'stu_birth_date' => '2005-06-30',
                'stu_enrollment_date' => '2023-09-14',
                'average_grade' => '6.25',
                'created_at' => $timestamp,
                'updated_at' => $timestamp,
            ],
            [
                'stu_id' => 2,
                'stu_firstname' => 'Irene',
                'stu_lastname' => 'Molina',
                'stu_birth_date' => '2003-10-05',
                'stu_enrollment_date' => '2021-09-16',
                'average_grade' => '8.90',
                'created_at' => $timestamp,
                'updated_at' => $timestamp,
            ],
            [
                'stu_id' => 8,
                'stu_firstname' => 'Adrián',
                'stu_lastname' => 'Serrano',
                'stu_birth_date' => '2005-01-19',
                'stu_enrollment_date' => '2023-09-14',
                'average_grade' => '5.50',
                'created_at' => $timestamp,
                'updated_at' => $timestamp,
            ],
            [
                'stu_id' => 1,
                'stu_firstname' => 'Paula',
                'stu_lastname' => 'Ortega',
                'stu_birth_date' => '2004-12-22',
                'stu_enrollment_date' => '2022-09-15',
                'average_grade' => '9.10',
                'created_at' => $timestamp,
                'updated_at' => $timestamp,
            ],
            [
                'stu_id' => 5,
                'stu_firstname' => 'Raúl',
                'stu_lastname' => 'Molina',
                'stu_birth_date' => '2005-04-08',
                'stu_enrollment_date' => '2023-09-14',
                'average_grade' => '7.00',
                'created_at' => $timestamp,
                'updated_at' => $timestamp,
            ],
            [
                'stu_id' => 3,
                'stu_firstname' => 'Nerea',
                'stu_lastname' => 'Delgado',
                'stu_birth_date' => '2003-07-17',
                'stu_enrollment_date' => '2021-09-16',
                'average_grade' => '6.80',
                'created_at' => $timestamp,
                'updated_at' => $timestamp,
            ],
            [
                'stu_id' => 6,
                'stu_firstname' => 'Daniel',
                'stu_lastname' => 'Marín',
                'stu_birth_date' => '2004-09-03',
                'stu_enrollment_date' => '2023-02-01',
                'average_grade' => '8.30',
                'created_at' => $timestamp,
                'updated_at' => $timestamp,
            ],
        ]);
    }
}
