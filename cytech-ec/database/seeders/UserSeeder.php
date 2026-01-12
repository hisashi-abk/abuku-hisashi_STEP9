<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // company_id 1
        User::create([
            'name' => 'Cy',
            'name_kanji' => '山田太郎',
            'name_kana' => 'ヤマダタロウ',
            'email' => 'cy@example.com',
            'password' => Hash::make('password'),
            'company_id' => 1,
        ]);
        User::create([
            'name' => 'Tech',
            'name_kanji' => '佐藤花子',
            'name_kana' => 'サトウハナコ',
            'email' => 'tech@example.com',
            'password' => Hash::make('password'),
            'company_id' => 1,
        ]);

        // company_id 2
        User::create([
            'name' => 'Tanaka',
            'name_kanji' => '田中一郎',
            'name_kana' => 'タナカイチロウ',
            'email' => 'tanaka@example.com',
            'password' => Hash::make('password'),
            'company_id' => 2,
        ]);
        User::create([
            'name' => 'Suzuki',
            'name_kanji' => '鈴木美咲',
            'name_kana' => 'スズキミサキ',
            'email' => 'suzuki@example.com',
            'password' => Hash::make('password'),
            'company_id' => 2,
        ]);

        // company_id 3
        User::create([
            'name' => 'Watanabe',
            'name_kanji' => '渡辺健太',
            'name_kana' => 'ワタナベケンタ',
            'email' => 'watanabe@example.com',
            'password' => Hash::make('password'),
            'company_id' => 3,
        ]);
        User::create([
            'name' => 'Ito',
            'name_kanji' => '伊藤由美',
            'name_kana' => 'イトウユミ',
            'email' => 'ito@example.com',
            'password' => Hash::make('password'),
            'company_id' => 3,
        ]);

        // company_id 4
        User::create([
            'name' => 'Yamamoto',
            'name_kanji' => '山本大輔',
            'name_kana' => 'ヤマモトダイスケ',
            'email' => 'yamamoto@example.com',
            'password' => Hash::make('password'),
            'company_id' => 4,
        ]);
        User::create([
            'name' => 'Nakamura',
            'name_kanji' => '中村愛子',
            'name_kana' => 'ナカムラアイコ',
            'email' => 'nakamura@example.com',
            'password' => Hash::make('password'),
            'company_id' => 4,
        ]);

        // company_id 5
        User::create([
            'name' => 'Kobayashi',
            'name_kanji' => '小林翔太',
            'name_kana' => 'コバヤシショウタ',
            'email' => 'kobayashi@example.com',
            'password' => Hash::make('password'),
            'company_id' => 5,
        ]);
        User::create([
            'name' => 'Kato',
            'name_kanji' => '加藤麻衣',
            'name_kana' => 'カトウマイ',
            'email' => 'kato@example.com',
            'password' => Hash::make('password'),
            'company_id' => 5,
        ]);
    }
}








