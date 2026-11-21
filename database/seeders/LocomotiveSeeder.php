<?php

namespace Database\Seeders;

use App\Models\Locomotive;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;

class LocomotiveSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $locomotives = [
            [
                'name' => 'ТЭ3',
                'type' => 'Грузовой Тепловоз',
                'description' => 'ТЭ3 — советский двухсекционный грузовой тепловоз мощностью 2×2000 л.с., разработан на Харьковском заводе транспортного машиностроения, опытные секции построены в 1953–1954 гг. Серийный выпуск с 1956 года (также на Коломенском и Ворошиловградском заводах) с дизелями 2Д100. С начала 1960-х до середины 1970-х — основной локомотив на неэлектрифицированных дорогах СССР, заменивший паровозы. Выпуск завершён в 1973 году, построено 6,8 тыс. локомотивов — самая массовая серия до появления ТЭ10.',
                'characteristics' => implode("\n", [
                    'Тип: грузовой двухсекционный тепловоз',
                    'Мощность: 2×2000 л.с.',
                    'Серийный выпуск: 1956–1973 годы',
                    'Построено: около 6,8 тыс. локомотивов',
                ]),
                'details' => 'Разработан на Харьковском заводе транспортного машиностроения, опытные секции построены в 1953–1954 годах. Серийно выпускался также на Коломенском и Ворошиловградском заводах. Установлены дизели 2Д100. С начала 1960-х до середины 1970-х был основным локомотивом на неэлектрифицированных дорогах СССР и заменил паровозы.',
                'production_start' => '1956-01-01',
                'image_file' => 'te3.jpg',
                'image_url' => 'https://thumb.wikimedia.org/wikipedia/commons/thumb/2/25/TE3-2068_flickr.jpg/250px-TE3-2068_flickr.jpg?utm_source=ru.wikipedia.org&utm_campaign=parser&utm_content=thumbnail',
            ],
            [
                'name' => 'ТГ21',
                'type' => 'Грузовой/Пассажирский Тепловоз',
                'description' => 'ТГ21 и ТГ22 — магистральные тепловозы для линий колеи 1067 мм, предназначенные для вождения грузовых и пассажирских поездов в различных климатических условиях с широким диапазоном температур окружающего воздуха.',
                'characteristics' => implode("\n", [
                    'Тип: магистральный тепловоз для грузовых и пассажирских поездов',
                    'Колея: 1067 мм',
                    'Серия: ТГ21 и ТГ22',
                    'Условия работы: разные климатические зоны, широкий диапазон температур',
                ]),
                'details' => 'ТГ21 и ТГ22 предназначены для линий узкой колеи. Они водят и грузовые, и пассажирские поезда, а работать могут как в жарком, так и в холодном климате.',
                'production_start' => null,
                'image_file' => 'tg21.jpg',
                'image_url' => 'https://thumb.wikimedia.org/wikipedia/commons/thumb/3/3a/TG21-001_at_Lyudinovsky_Locomotive_Plant_%28cropped%29.jpg/250px-TG21-001_at_Lyudinovsky_Locomotive_Plant_%28cropped%29.jpg?utm_source=ru.wikipedia.org&utm_campaign=parser&utm_content=thumbnail',
            ],
            [
                'name' => '3ТЭ25К2М',
                'type' => 'Грузовой Тепловоз',
                'description' => '3ТЭ25К2М — российский грузовой магистральный тепловоз с электропередачей переменно-постоянного тока, выпускается на Брянском машиностроительном заводе с 2017 года. Есть модификации: 3ТЭ25КМ (с 2014), 3ТЭ25К2М (с 2017), 3ТЭ25К3М (с 2019). Всего построено более 600 локомотивов, в основном эксплуатируются в России.',
                'characteristics' => implode("\n", [
                    'Тип: грузовой магистральный тепловоз',
                    'Передача: электрическая переменно-постоянного тока',
                    'Завод: Брянский машиностроительный завод',
                    'Выпуск: с 2017 года, построено более 600 локомотивов',
                    'Модификации: 3ТЭ25КМ (с 2014), 3ТЭ25К2М (с 2017), 3ТЭ25К3М (с 2019)',
                ]),
                'details' => 'Основная часть локомотивов 3ТЭ25К2М эксплуатируется в России.',
                'production_start' => '2017-01-01',
                'image_file' => '3te25k2m.jpg',
                'image_url' => 'https://thumb.wikimedia.org/wikipedia/commons/thumb/1/11/%D0%A2%D0%B5%D0%BF%D0%BB%D0%BE%D0%B2%D0%BE%D0%B7_3%D0%A2%D0%AD25%D0%9A_%C2%AB%D0%9F%D0%B5%D1%80%D0%B5%D1%81%D0%B2%D0%B5%D1%82%C2%BB.jpg/250px-%D0%A2%D0%B5%D0%BF%D0%BB%D0%BE%D0%B2%D0%BE%D0%B7_3%D0%A2%D0%AD25%D0%9A_%C2%AB%D0%9F%D0%B5%D1%80%D0%B5%D1%81%D0%B2%D0%B5%D1%82%C2%BB.jpg?utm_source=ru.wikipedia.org&utm_campaign=parser&utm_content=thumbnail',
            ],
            [
                'name' => 'ТЭП60',
                'type' => 'Пассажирский Тепловоз',
                'description' => 'ТЭП60 — пассажирский тепловоз с электропередачей, выпускался в Коломне в 1960–1987 гг. (1241 односекционный, 116 двухсекционных). Был основным пассажирским тепловозом СССР в 1970–80-х. Самый быстрый тепловоз своего времени — 193 км/ч.',
                'characteristics' => implode("\n", [
                    'Тип: пассажирский тепловоз с электропередачей',
                    'Выпуск: 1960–1987 годы, Коломна',
                    'Построено: 1241 односекционный и 116 двухсекционных',
                    'Скорость: до 193 км/ч',
                ]),
                'details' => 'В 1970–80-х годах ТЭП60 был основным пассажирским тепловозом СССР и самым быстрым тепловозом своего времени.',
                'production_start' => '1960-01-01',
                'image_file' => 'tep60.jpg',
                'image_url' => 'https://thumb.wikimedia.org/wikipedia/commons/thumb/1/1e/DieselLoco_tep60-1000.jpg/250px-DieselLoco_tep60-1000.jpg?utm_source=ru.wikipedia.org&utm_campaign=parser&utm_content=thumbnail',
            ],
            [
                'name' => 'ТЭП70У',
                'type' => 'Пассажирский Тепловоз',
                'description' => 'ТЭП70У — модификация ТЭП70БС с дизель-генератором 2А-9ДГ-02 (3000 кВт / 4080 л.с. вместо 2942 кВт / 4000 л.с.) и без электроотопления состава.',
                'characteristics' => implode("\n", [
                    'Тип: пассажирский тепловоз',
                    'Основа: модификация ТЭП70БС',
                    'Дизель-генератор: 2А-9ДГ-02: 3000 кВт (4080 л.с.) вместо 2942 кВт (4000 л.с.)',
                    'Отличие: без электроотопления состава',
                ]),
                'details' => 'ТЭП70У отличается от ТЭП70БС более мощным дизель-генератором и отсутствием электроотопления состава.',
                'production_start' => null,
                'image_file' => 'tep70u.jpg',
                'image_url' => 'https://thumb.wikimedia.org/wikipedia/commons/thumb/d/d1/%D0%A2%D0%AD%D0%9F70%D0%A3-014%2C_%D0%B4%D0%B5%D0%BF%D0%BE_%D0%A1%D1%83%D1%80%D0%B3%D1%83%D1%82.jpg/250px-%D0%A2%D0%AD%D0%9F70%D0%A3-014%2C_%D0%B4%D0%B5%D0%BF%D0%BE_%D0%A1%D1%83%D1%80%D0%B3%D1%83%D1%82.jpg?utm_source=ru.wikipedia.org&utm_campaign=parser&utm_content=thumbnail',
            ],
        ];

        foreach ($locomotives as $item) {
            $image = null;

            $response = Http::withUserAgent('Mozilla/5.0')->get($item['image_url']);

            if ($response->successful()) {
                $image = 'locomotives/'.$item['image_file'];
                Storage::disk('public')->put($image, $response->body());
            }

            unset($item['image_url'], $item['image_file']);

            Locomotive::create($item + ['image' => $image]);
        }
    }
}
