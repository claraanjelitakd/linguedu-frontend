<?php

/*
 | Naskah latihan telepon dengan Kiko.
 | Tiap giliran: [ucapan Kiko, cara baca, arti, [jawaban...]].
 | Tiap jawaban: [teks, cara baca, arti]. Jawaban pertama yang benar, urutannya diacak di layar.
 | {nama} diganti nama depan member.
 */

return [
    'inggris' => [
        'label' => 'Bahasa Inggris',
        'locale' => 'en-US',
        'scenes' => [
            ['title' => 'Kenalan', 'desc' => 'Sapa Kiko dan perkenalkan dirimu.', 'icon' => 'bi-emoji-smile', 'turns' => [
                ['Hi! This is Kiko. What is your name?', '', 'Hai! Ini Kiko. Siapa namamu?', [
                    ['Hi Kiko! My name is {nama}.', '', 'Hai Kiko! Namaku {nama}.'],
                    ['I am fine, thank you.', '', 'Aku baik, terima kasih.'],
                    ['See you tomorrow!', '', 'Sampai jumpa besok!'],
                ]],
                ['Nice to meet you! Where are you from?', '', 'Senang bertemu! Kamu dari mana?', [
                    ['I am from Indonesia.', '', 'Aku dari Indonesia.'],
                    ['I am a student.', '', 'Aku seorang pelajar.'],
                    ['It is ten o\'clock.', '', 'Sekarang jam sepuluh.'],
                ]],
                ['Great! Why are you learning English?', '', 'Bagus! Kenapa kamu belajar bahasa Inggris?', [
                    ['I want to travel and make new friends.', '', 'Aku ingin jalan-jalan dan punya teman baru.'],
                    ['Yes, I am.', '', 'Ya, benar.'],
                    ['On Monday morning.', '', 'Senin pagi.'],
                ]],
                ['That sounds fun! Talk to you soon. Goodbye!', '', 'Seru sekali! Nanti kita ngobrol lagi. Dadah!', [
                    ['Goodbye, Kiko! Have a nice day.', '', 'Dadah, Kiko! Semoga harimu menyenangkan.'],
                    ['Good morning, Kiko!', '', 'Selamat pagi, Kiko!'],
                    ['I am hungry.', '', 'Aku lapar.'],
                ]],
            ]],
            ['title' => 'Pesan kopi', 'desc' => 'Kiko jadi kasir kafe, kamu pelanggannya.', 'icon' => 'bi-cup-hot', 'turns' => [
                ['Good morning! Welcome to Kiko Cafe. What would you like?', '', 'Selamat pagi! Selamat datang di Kafe Kiko. Mau pesan apa?', [
                    ['I would like an iced latte, please.', '', 'Aku mau es latte.'],
                    ['I like swimming.', '', 'Aku suka berenang.'],
                    ['I am a barista.', '', 'Aku seorang barista.'],
                ]],
                ['Sure! What size would you like?', '', 'Baik! Mau ukuran apa?', [
                    ['A medium one, please.', '', 'Yang sedang, ya.'],
                    ['I am very tall.', '', 'Aku sangat tinggi.'],
                    ['Two o\'clock, please.', '', 'Jam dua, ya.'],
                ]],
                ['Anything else?', '', 'Ada lagi?', [
                    ['No, that is all. Thank you.', '', 'Tidak, itu saja. Terima kasih.'],
                    ['No, I am not a cat.', '', 'Tidak, aku bukan kucing.'],
                    ['Yes, I did.', '', 'Ya, sudah kulakukan.'],
                ]],
                ['That is four dollars. Cash or card?', '', 'Totalnya empat dolar. Tunai atau kartu?', [
                    ['By card, please.', '', 'Pakai kartu, ya.'],
                    ['It is very hot.', '', 'Panas sekali.'],
                    ['I play cards every day.', '', 'Aku main kartu setiap hari.'],
                ]],
            ]],
        ],
    ],

    'jepang' => [
        'label' => 'Bahasa Jepang',
        'locale' => 'ja-JP',
        'scenes' => [
            ['title' => 'Kenalan', 'desc' => 'Sapa Kiko dan perkenalkan dirimu.', 'icon' => 'bi-emoji-smile', 'turns' => [
                ['もしもし、キコです。おなまえは？', 'Moshi moshi, Kiko desu. O-namae wa?', 'Halo, ini Kiko. Siapa namamu?', [
                    ['わたしは{nama}です。', 'Watashi wa {nama} desu.', 'Aku {nama}.'],
                    ['さようなら。', 'Sayounara.', 'Selamat tinggal.'],
                    ['はい、げんきです。', 'Hai, genki desu.', 'Ya, aku sehat.'],
                ]],
                ['はじめまして！おくにはどちらですか。', 'Hajimemashite! O-kuni wa dochira desu ka.', 'Salam kenal! Kamu dari negara mana?', [
                    ['インドネシアからきました。', 'Indoneshia kara kimashita.', 'Aku dari Indonesia.'],
                    ['がくせいです。', 'Gakusei desu.', 'Aku pelajar.'],
                    ['じゅうじです。', 'Juuji desu.', 'Jam sepuluh.'],
                ]],
                ['にほんごがすきですか。', 'Nihongo ga suki desu ka.', 'Kamu suka bahasa Jepang?', [
                    ['はい、だいすきです。', 'Hai, daisuki desu.', 'Ya, suka sekali.'],
                    ['いいえ、ねこです。', 'Iie, neko desu.', 'Bukan, itu kucing.'],
                    ['いただきます。', 'Itadakimasu.', 'Selamat makan.'],
                ]],
                ['よかった！じゃあ、またね。', 'Yokatta! Jaa, mata ne.', 'Syukurlah! Kalau begitu, sampai nanti.', [
                    ['はい、またね。', 'Hai, mata ne.', 'Ya, sampai nanti.'],
                    ['おはようございます。', 'Ohayou gozaimasu.', 'Selamat pagi.'],
                    ['ただいま。', 'Tadaima.', 'Aku pulang.'],
                ]],
            ]],
            ['title' => 'Pesan kopi', 'desc' => 'Kiko jadi kasir kafe, kamu pelanggannya.', 'icon' => 'bi-cup-hot', 'turns' => [
                ['いらっしゃいませ。ごちゅうもんは？', 'Irasshaimase. Go-chuumon wa?', 'Selamat datang. Mau pesan apa?', [
                    ['コーヒーをください。', 'Koohii o kudasai.', 'Minta kopi, ya.'],
                    ['わたしはコーヒーです。', 'Watashi wa koohii desu.', 'Aku adalah kopi.'],
                    ['おやすみなさい。', 'Oyasuminasai.', 'Selamat tidur.'],
                ]],
                ['ホットですか、アイスですか。', 'Hotto desu ka, aisu desu ka.', 'Panas atau dingin?', [
                    ['アイスをおねがいします。', 'Aisu o onegaishimasu.', 'Yang dingin, ya.'],
                    ['きょうはあついです。', 'Kyou wa atsui desu.', 'Hari ini panas.'],
                    ['はい、がくせいです。', 'Hai, gakusei desu.', 'Ya, aku pelajar.'],
                ]],
                ['ほかには？', 'Hoka ni wa?', 'Ada lagi?', [
                    ['いいえ、だいじょうぶです。', 'Iie, daijoubu desu.', 'Tidak, sudah cukup.'],
                    ['いいえ、にほんじんです。', 'Iie, nihonjin desu.', 'Bukan, aku orang Jepang.'],
                    ['どういたしまして。', 'Dou itashimashite.', 'Sama-sama.'],
                ]],
                ['さんびゃくえんです。', 'Sanbyaku-en desu.', 'Totalnya 300 yen.', [
                    ['はい、どうぞ。', 'Hai, douzo.', 'Ini, silakan.'],
                    ['いってきます。', 'Ittekimasu.', 'Aku berangkat.'],
                    ['さんじです。', 'Sanji desu.', 'Jam tiga.'],
                ]],
            ]],
        ],
    ],

    'korea' => [
        'label' => 'Bahasa Korea',
        'locale' => 'ko-KR',
        'scenes' => [
            ['title' => 'Kenalan', 'desc' => 'Sapa Kiko dan perkenalkan dirimu.', 'icon' => 'bi-emoji-smile', 'turns' => [
                ['여보세요, 저는 키코예요. 이름이 뭐예요?', 'Yeoboseyo, jeoneun Kiko-yeyo. Ireumi mwoyeyo?', 'Halo, aku Kiko. Siapa namamu?', [
                    ['제 이름은 {nama}입니다.', 'Je ireumeun {nama}-imnida.', 'Namaku {nama}.'],
                    ['안녕히 가세요.', 'Annyeonghi gaseyo.', 'Selamat jalan.'],
                    ['네, 맛있어요.', 'Ne, masisseoyo.', 'Ya, enak.'],
                ]],
                ['반가워요! 어느 나라에서 왔어요?', 'Bangawoyo! Eoneu naraeseo wasseoyo?', 'Senang bertemu! Kamu dari negara mana?', [
                    ['인도네시아에서 왔어요.', 'Indonesia-eseo wasseoyo.', 'Aku dari Indonesia.'],
                    ['학생이에요.', 'Haksaeng-ieyo.', 'Aku pelajar.'],
                    ['세 시예요.', 'Se si-yeyo.', 'Jam tiga.'],
                ]],
                ['한국어 공부는 재미있어요?', 'Hangugeo gongbuneun jaemiisseoyo?', 'Belajar bahasa Korea seru?', [
                    ['네, 아주 재미있어요.', 'Ne, aju jaemiisseoyo.', 'Ya, seru sekali.'],
                    ['아니요, 고양이예요.', 'Aniyo, goyangi-yeyo.', 'Bukan, itu kucing.'],
                    ['잘 먹겠습니다.', 'Jal meokgesseumnida.', 'Selamat makan.'],
                ]],
                ['좋아요! 다음에 또 전화해요.', 'Joayo! Daeume tto jeonhwahaeyo.', 'Bagus! Lain kali kita teleponan lagi.', [
                    ['네, 또 만나요.', 'Ne, tto mannayo.', 'Ya, sampai jumpa lagi.'],
                    ['처음 뵙겠습니다.', 'Cheoeum boepgesseumnida.', 'Salam kenal.'],
                    ['배고파요.', 'Baegopayo.', 'Aku lapar.'],
                ]],
            ]],
            ['title' => 'Pesan kopi', 'desc' => 'Kiko jadi kasir kafe, kamu pelanggannya.', 'icon' => 'bi-cup-hot', 'turns' => [
                ['어서 오세요! 뭐 드릴까요?', 'Eoseo oseyo! Mwo deurilkkayo?', 'Selamat datang! Mau pesan apa?', [
                    ['커피 한 잔 주세요.', 'Keopi han jan juseyo.', 'Minta kopi satu gelas, ya.'],
                    ['저는 커피예요.', 'Jeoneun keopi-yeyo.', 'Aku adalah kopi.'],
                    ['안녕히 주무세요.', 'Annyeonghi jumuseyo.', 'Selamat tidur.'],
                ]],
                ['따뜻한 거요, 아이스요?', 'Ttatteutan geoyo, aiseuyo?', 'Yang hangat atau dingin?', [
                    ['아이스로 주세요.', 'Aiseuro juseyo.', 'Yang dingin, ya.'],
                    ['오늘은 더워요.', 'Oneureun deowoyo.', 'Hari ini panas.'],
                    ['네, 학생이에요.', 'Ne, haksaeng-ieyo.', 'Ya, aku pelajar.'],
                ]],
                ['더 필요한 거 있으세요?', 'Deo piryohan geo isseuseyo?', 'Ada lagi yang dibutuhkan?', [
                    ['아니요, 괜찮아요.', 'Aniyo, gwaenchanayo.', 'Tidak, sudah cukup.'],
                    ['아니요, 한국 사람이에요.', 'Aniyo, hanguk saram-ieyo.', 'Bukan, aku orang Korea.'],
                    ['천만에요.', 'Cheonmaneyo.', 'Sama-sama.'],
                ]],
                ['사천 원입니다.', 'Sacheon won-imnida.', 'Totalnya 4.000 won.', [
                    ['네, 여기 있어요.', 'Ne, yeogi isseoyo.', 'Ya, ini dia.'],
                    ['네 시예요.', 'Ne si-yeyo.', 'Jam empat.'],
                    ['잘 자요.', 'Jal jayo.', 'Selamat tidur.'],
                ]],
            ]],
        ],
    ],
];
