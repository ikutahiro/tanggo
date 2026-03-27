<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class WordsTableSeeder extends Seeder
{
    public function run(): void
    {
        $now = Carbon::now();

        DB::table('words')->truncate();

        $words = [
            ['word' => '먹다', 'reading' => 'モクタ', 'meaning' => '食べる', 'example' => '밥을 먹어요.', 'level' => 'basic', 'review_count' => 0, 'created_at' => $now, 'updated_at' => $now],
            ['word' => '마시다', 'reading' => 'マシダ', 'meaning' => '飲む', 'example' => '물을 마셔요.', 'level' => 'basic', 'review_count' => 0, 'created_at' => $now, 'updated_at' => $now],
            ['word' => '가다', 'reading' => 'カダ', 'meaning' => '行く', 'example' => '학교에 가요.', 'level' => 'basic', 'review_count' => 0, 'created_at' => $now, 'updated_at' => $now],
            ['word' => '오다', 'reading' => 'オダ', 'meaning' => '来る', 'example' => '친구가 와요.', 'level' => 'basic', 'review_count' => 0, 'created_at' => $now, 'updated_at' => $now],
            ['word' => '보다', 'reading' => 'ポダ', 'meaning' => '見る', 'example' => '영화를 봐요.', 'level' => 'basic', 'review_count' => 0, 'created_at' => $now, 'updated_at' => $now],
            ['word' => '듣다', 'reading' => 'トゥッタ', 'meaning' => '聞く', 'example' => '음악을 들어요.', 'level' => 'basic', 'review_count' => 0, 'created_at' => $now, 'updated_at' => $now],
            ['word' => '읽다', 'reading' => 'イクタ', 'meaning' => '読む', 'example' => '책을 읽어요.', 'level' => 'basic', 'review_count' => 0, 'created_at' => $now, 'updated_at' => $now],
            ['word' => '쓰다', 'reading' => 'スダ', 'meaning' => '書く', 'example' => '이름을 써요.', 'level' => 'basic', 'review_count' => 0, 'created_at' => $now, 'updated_at' => $now],
            ['word' => '말하다', 'reading' => 'マラダ', 'meaning' => '話す', 'example' => '한국어로 말해요.', 'level' => 'basic', 'review_count' => 0, 'created_at' => $now, 'updated_at' => $now],
            ['word' => '배우다', 'reading' => 'ペウダ', 'meaning' => '学ぶ', 'example' => '한국어를 배워요.', 'level' => 'basic', 'review_count' => 0, 'created_at' => $now, 'updated_at' => $now],
            ['word' => '공부하다', 'reading' => 'コンブハダ', 'meaning' => '勉強する', 'example' => '집에서 공부해요.', 'level' => 'basic', 'review_count' => 0, 'created_at' => $now, 'updated_at' => $now],
            ['word' => '일하다', 'reading' => 'イラダ', 'meaning' => '働く', 'example' => '회사에서 일해요.', 'level' => 'basic', 'review_count' => 0, 'created_at' => $now, 'updated_at' => $now],
            ['word' => '쉬다', 'reading' => 'シュィダ', 'meaning' => '休む', 'example' => '오늘은 집에서 쉬어요.', 'level' => 'basic', 'review_count' => 0, 'created_at' => $now, 'updated_at' => $now],
            ['word' => '자다', 'reading' => 'チャダ', 'meaning' => '寝る', 'example' => '밤에 일찍 자요.', 'level' => 'basic', 'review_count' => 0, 'created_at' => $now, 'updated_at' => $now],
            ['word' => '일어나다', 'reading' => 'イロナダ', 'meaning' => '起きる', 'example' => '아침에 일어나요.', 'level' => 'basic', 'review_count' => 0, 'created_at' => $now, 'updated_at' => $now],
            ['word' => '앉다', 'reading' => 'アンタ', 'meaning' => '座る', 'example' => '의자에 앉아요.', 'level' => 'basic', 'review_count' => 0, 'created_at' => $now, 'updated_at' => $now],
            ['word' => '서다', 'reading' => 'ソダ', 'meaning' => '立つ', 'example' => '문 앞에 서 있어요.', 'level' => 'basic', 'review_count' => 0, 'created_at' => $now, 'updated_at' => $now],
            ['word' => '사다', 'reading' => 'サダ', 'meaning' => '買う', 'example' => '빵을 사요.', 'level' => 'basic', 'review_count' => 0, 'created_at' => $now, 'updated_at' => $now],
            ['word' => '팔다', 'reading' => 'パルダ', 'meaning' => '売る', 'example' => '가게에서 과일을 팔아요.', 'level' => 'basic', 'review_count' => 0, 'created_at' => $now, 'updated_at' => $now],
            ['word' => '좋아하다', 'reading' => 'チョアハダ', 'meaning' => '好きだ', 'example' => '커피를 좋아해요.', 'level' => 'basic', 'review_count' => 0, 'created_at' => $now, 'updated_at' => $now],
            ['word' => '싫어하다', 'reading' => 'シロハダ', 'meaning' => '嫌いだ', 'example' => '매운 음식을 싫어해요.', 'level' => 'basic', 'review_count' => 0, 'created_at' => $now, 'updated_at' => $now],
            ['word' => '만들다', 'reading' => 'マンドゥルダ', 'meaning' => '作る', 'example' => '김밥을 만들어요.', 'level' => 'basic', 'review_count' => 0, 'created_at' => $now, 'updated_at' => $now],
            ['word' => '기다리다', 'reading' => 'キダリダ', 'meaning' => '待つ', 'example' => '친구를 기다려요.', 'level' => 'basic', 'review_count' => 0, 'created_at' => $now, 'updated_at' => $now],
            ['word' => '만나다', 'reading' => 'マンナダ', 'meaning' => '会う', 'example' => '오후에 친구를 만나요.', 'level' => 'basic', 'review_count' => 0, 'created_at' => $now, 'updated_at' => $now],
            ['word' => '좋아지다', 'reading' => 'チョアジダ', 'meaning' => '良くなる', 'example' => '날씨가 좋아졌어요.', 'level' => 'basic', 'review_count' => 0, 'created_at' => $now, 'updated_at' => $now],
            ['word' => '크다', 'reading' => 'クダ', 'meaning' => '大きい', 'example' => '이 가방은 커요.', 'level' => 'basic', 'review_count' => 0, 'created_at' => $now, 'updated_at' => $now],
            ['word' => '작다', 'reading' => 'チャクタ', 'meaning' => '小さい', 'example' => '방이 조금 작아요.', 'level' => 'basic', 'review_count' => 0, 'created_at' => $now, 'updated_at' => $now],
            ['word' => '많다', 'reading' => 'マンタ', 'meaning' => '多い', 'example' => '사람이 많아요.', 'level' => 'basic', 'review_count' => 0, 'created_at' => $now, 'updated_at' => $now],
            ['word' => '적다', 'reading' => 'チョクタ', 'meaning' => '少ない', 'example' => '시간이 적어요.', 'level' => 'basic', 'review_count' => 0, 'created_at' => $now, 'updated_at' => $now],
            ['word' => '좋다', 'reading' => 'チョタ', 'meaning' => '良い', 'example' => '기분이 좋아요.', 'level' => 'basic', 'review_count' => 0, 'created_at' => $now, 'updated_at' => $now],
            ['word' => '나쁘다', 'reading' => 'ナップダ', 'meaning' => '悪い', 'example' => '오늘 컨디션이 나빠요.', 'level' => 'basic', 'review_count' => 0, 'created_at' => $now, 'updated_at' => $now],
            ['word' => '예쁘다', 'reading' => 'イェップダ', 'meaning' => 'きれいだ', 'example' => '꽃이 예뻐요.', 'level' => 'basic', 'review_count' => 0, 'created_at' => $now, 'updated_at' => $now],
            ['word' => '재미있다', 'reading' => 'チェミイッタ', 'meaning' => '面白い', 'example' => '드라마가 재미있어요.', 'level' => 'basic', 'review_count' => 0, 'created_at' => $now, 'updated_at' => $now],
            ['word' => '어렵다', 'reading' => 'オリョプタ', 'meaning' => '難しい', 'example' => '한국어가 어려워요.', 'level' => 'basic', 'review_count' => 0, 'created_at' => $now, 'updated_at' => $now],
            ['word' => '쉽다', 'reading' => 'シュィプタ', 'meaning' => '易しい', 'example' => '이 문제는 쉬워요.', 'level' => 'basic', 'review_count' => 0, 'created_at' => $now, 'updated_at' => $now],
            ['word' => '바쁘다', 'reading' => 'パップダ', 'meaning' => '忙しい', 'example' => '오늘은 많이 바빠요.', 'level' => 'basic', 'review_count' => 0, 'created_at' => $now, 'updated_at' => $now],
            ['word' => '피곤하다', 'reading' => 'ピゴナダ', 'meaning' => '疲れている', 'example' => '조금 피곤해요.', 'level' => 'basic', 'review_count' => 0, 'created_at' => $now, 'updated_at' => $now],
            ['word' => '아프다', 'reading' => 'アプダ', 'meaning' => '痛い', 'example' => '머리가 아파요.', 'level' => 'basic', 'review_count' => 0, 'created_at' => $now, 'updated_at' => $now],
            ['word' => '덥다', 'reading' => 'トプタ', 'meaning' => '暑い', 'example' => '오늘은 정말 더워요.', 'level' => 'basic', 'review_count' => 0, 'created_at' => $now, 'updated_at' => $now],
            ['word' => '춥다', 'reading' => 'チュプタ', 'meaning' => '寒い', 'example' => '밖이 추워요.', 'level' => 'basic', 'review_count' => 0, 'created_at' => $now, 'updated_at' => $now],
            ['word' => '빠르다', 'reading' => 'パルダ', 'meaning' => '速い', 'example' => '버스가 빨라요.', 'level' => 'basic', 'review_count' => 0, 'created_at' => $now, 'updated_at' => $now],
            ['word' => '느리다', 'reading' => 'ヌリダ', 'meaning' => '遅い', 'example' => '인터넷이 느려요.', 'level' => 'basic', 'review_count' => 0, 'created_at' => $now, 'updated_at' => $now],
            ['word' => '멀다', 'reading' => 'モルダ', 'meaning' => '遠い', 'example' => '학교가 멀어요.', 'level' => 'basic', 'review_count' => 0, 'created_at' => $now, 'updated_at' => $now],
            ['word' => '가깝다', 'reading' => 'カッカプタ', 'meaning' => '近い', 'example' => '역이 가까워요.', 'level' => 'basic', 'review_count' => 0, 'created_at' => $now, 'updated_at' => $now],
            ['word' => '있다', 'reading' => 'イッタ', 'meaning' => 'ある, いる', 'example' => '책상 위에 책이 있어요.', 'level' => 'basic', 'review_count' => 0, 'created_at' => $now, 'updated_at' => $now],
            ['word' => '없다', 'reading' => 'オプタ', 'meaning' => 'ない, いない', 'example' => '오늘은 시간이 없어요.', 'level' => 'basic', 'review_count' => 0, 'created_at' => $now, 'updated_at' => $now],
            ['word' => '필요하다', 'reading' => 'ピリョハダ', 'meaning' => '必要だ', 'example' => '물이 필요해요.', 'level' => 'basic', 'review_count' => 0, 'created_at' => $now, 'updated_at' => $now],
            ['word' => '괜찮다', 'reading' => 'クェンチャンタ', 'meaning' => '大丈夫だ', 'example' => '저는 괜찮아요.', 'level' => 'basic', 'review_count' => 0, 'created_at' => $now, 'updated_at' => $now],
            ['word' => '모르다', 'reading' => 'モルダ', 'meaning' => '知らない', 'example' => '저는 잘 몰라요.', 'level' => 'basic', 'review_count' => 0, 'created_at' => $now, 'updated_at' => $now],
            ['word' => '알다', 'reading' => 'アルダ', 'meaning' => '知っている', 'example' => '그 사람을 알아요.', 'level' => 'basic', 'review_count' => 0, 'created_at' => $now, 'updated_at' => $now],
        ];

        DB::table('words')->insert($words);
    }
}