<?php
use app\helpers\AppHelper;
use yii\db\Migration;

class m240101_000001_init extends Migration
{
    public function safeUp()
    {
        $opts = 'ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci';

        // Марка
        $this->createTable('{{%brand}}', [
            'id' => $this->primaryKey(),
            'name' => $this->string(100)->notNull(),
            'slug' => $this->string(100)->notNull(),
        ], $opts);
        $this->createIndex('uq_brand_slug', '{{%brand}}', 'slug', true);

        // Модель
        $this->createTable('{{%car_model}}', [
            'id' => $this->primaryKey(),
            'brand_id' => $this->integer()->notNull(),
            'name' => $this->string(150)->notNull(),
            'slug' => $this->string(150)->notNull(),
        ], $opts);
        $this->addForeignKey('fk_model_brand', '{{%car_model}}', 'brand_id', '{{%brand}}', 'id', 'CASCADE');
        $this->createIndex('uq_model_slug', '{{%car_model}}', ['brand_id', 'slug'], true);

        // Поколение
        $this->createTable('{{%generation}}', [
            'id' => $this->primaryKey(),
            'model_id' => $this->integer()->notNull(),
            'name' => $this->string(150)->notNull(),
            'year_from' => $this->integer(),
            'year_to' => $this->integer(),
        ], $opts);
        $this->addForeignKey('fk_gen_model', '{{%generation}}', 'model_id', '{{%car_model}}', 'id', 'CASCADE');

        // Категория запчастей
        $this->createTable('{{%category}}', [
            'id' => $this->primaryKey(),
            'name' => $this->string(150)->notNull(),
            'slug' => $this->string(150)->notNull(),
            'sort' => $this->integer()->defaultValue(0),
        ], $opts);
        $this->createIndex('uq_category_slug', '{{%category}}', 'slug', true);

        // Подкатегория
        $this->createTable('{{%subcategory}}', [
            'id' => $this->primaryKey(),
            'category_id' => $this->integer()->notNull(),
            'name' => $this->string(150)->notNull(),
            'slug' => $this->string(150)->notNull(),
            'sort' => $this->integer()->defaultValue(0),
        ], $opts);
        $this->addForeignKey('fk_sub_cat', '{{%subcategory}}', 'category_id', '{{%category}}', 'id', 'CASCADE');
        $this->createIndex('uq_sub_slug', '{{%subcategory}}', ['category_id', 'slug'], true);

        // Авто-донор
        $this->createTable('{{%donor}}', [
            'id' => $this->primaryKey(),
            'code' => $this->string(32)->notNull(),
            'brand_id' => $this->integer()->notNull(),
            'model_id' => $this->integer()->notNull(),
            'generation_id' => $this->integer(),
            'year' => $this->integer(),
            'engine' => $this->string(64),
            'transmission' => $this->string(64),
            'vin' => $this->string(17),
            'color' => $this->string(64),
        ], $opts);
        $this->addForeignKey('fk_donor_brand', '{{%donor}}', 'brand_id', '{{%brand}}', 'id');
        $this->addForeignKey('fk_donor_model', '{{%donor}}', 'model_id', '{{%car_model}}', 'id');
        $this->addForeignKey('fk_donor_gen', '{{%donor}}', 'generation_id', '{{%generation}}', 'id', 'SET NULL');
        $this->createIndex('uq_donor_code', '{{%donor}}', 'code', true);
        $this->createIndex('idx_donor_vin', '{{%donor}}', 'vin');

        // Запчасть (id = номер детали)
        $this->createTable('{{%part}}', [
            'id' => $this->primaryKey(),
            'category_id' => $this->integer()->notNull(),
            'subcategory_id' => $this->integer(),
            'donor_id' => $this->integer(),
            'oem' => $this->string(64),
            'price' => $this->decimal(10, 2),
            'description' => $this->text(),
            'status' => $this->tinyInteger(1)->notNull()->defaultValue(1),
            'created_at' => $this->integer(),
        ], $opts);
        $this->addForeignKey('fk_part_cat', '{{%part}}', 'category_id', '{{%category}}', 'id');
        $this->addForeignKey('fk_part_sub', '{{%part}}', 'subcategory_id', '{{%subcategory}}', 'id', 'SET NULL');
        $this->addForeignKey('fk_part_donor', '{{%part}}', 'donor_id', '{{%donor}}', 'id', 'SET NULL');
        $this->createIndex('idx_part_oem', '{{%part}}', 'oem');
        $this->createIndex('idx_part_cat_sub', '{{%part}}', ['category_id', 'subcategory_id']);
        $this->createIndex('idx_part_status', '{{%part}}', 'status');

        // Фото детали
        $this->createTable('{{%part_photo}}', [
            'id' => $this->primaryKey(),
            'part_id' => $this->integer()->notNull(),
            'path' => $this->string(255)->notNull(),
            'sort' => $this->integer()->defaultValue(0),
        ], $opts);
        $this->addForeignKey('fk_photo_part', '{{%part_photo}}', 'part_id', '{{%part}}', 'id', 'CASCADE');

        // Совместимость (подходит к модели и/или поколению)
        $this->createTable('{{%part_fitment}}', [
            'id' => $this->primaryKey(),
            'part_id' => $this->integer()->notNull(),
            'model_id' => $this->integer(),
            'generation_id' => $this->integer(),
        ], $opts);
        $this->addForeignKey('fk_fit_part', '{{%part_fitment}}', 'part_id', '{{%part}}', 'id', 'CASCADE');
        $this->addForeignKey('fk_fit_model', '{{%part_fitment}}', 'model_id', '{{%car_model}}', 'id', 'CASCADE');
        $this->addForeignKey('fk_fit_gen', '{{%part_fitment}}', 'generation_id', '{{%generation}}', 'id', 'CASCADE');
        $this->createIndex('idx_fit_part', '{{%part_fitment}}', 'part_id');

        // Основные категории и подкатегории запчастей
        $data = [
            'Двигатель' => ['ГРМ и приводы', 'Цилиндро-поршневая группа', 'Головка блока', 'Навесное оборудование', 'Прокладки и сальники', 'Датчики двигателя'],
            'Кузов' => ['Бамперы и накладки', 'Крылья', 'Капоты и крышки багажника', 'Двери', 'Зеркала', 'Молдинги и уплотнители'],
            'Оптика' => ['Передние фары', 'Задние фонари', 'Поворотники', 'Противотуманные фары'],
            'Салон' => ['Сиденья', 'Обшивки и панели', 'Рули', 'Панели приборов', 'Кнопки и блоки управления', 'Ковры и обивка багажника'],
            'Электрика' => ['Блоки предохранителей и жгуты', 'Моторчики', 'Замки и ручки', 'Датчики и реле'],
            'Подвеска и рулевое' => ['Рычаги и стойки', 'Пружины и амортизаторы', 'Сайлентблоки и опоры', 'Рулевые рейки и тяги', 'Стабилизаторы'],
            'Тормозная система' => ['Суппорты', 'Тормозные диски', 'Колодки', 'Тросы и цилиндры'],
            'Трансмиссия' => ['КПП и АКПП', 'Сцепление и корзины', 'Приводы и ШРУСы', 'Карданы и дифференциалы'],
            'Охлаждение' => ['Радиаторы', 'Вентиляторы и патрубки', 'Расширительные бачки', 'Помпы'],
            'Топливная система' => ['Бензонасосы', 'Форсунки', 'Топливные рейки и баки'],
            'Выпускная система' => ['Глушители', 'Приёмные трубы', 'Катализаторы'],
            'Стекло' => ['Лобовые стёкла', 'Боковые и задние стёкла'],
            'Колёса' => ['Диски', 'Запаски', 'Колпаки'],
            'Прочее' => [],
        ];

        foreach ($data as $catName => $subs) {
            $this->insert('{{%category}}', [
                'name' => $catName,
                'slug' => AppHelper::slugify($catName),
                'sort' => 0,
            ]);
            $catId = $this->db->getLastInsertID();

            foreach ($subs as $i => $subName) {
                $this->insert('{{%subcategory}}', [
                    'category_id' => $catId,
                    'name' => $subName,
                    'slug' => AppHelper::slugify($subName),
                    'sort' => $i,
                ]);
            }
        }
    }

    public function safeDown()
    {
        foreach (['part_fitment', 'part_photo', 'part', 'donor', 'subcategory', 'category', 'generation', 'car_model', 'brand'] as $t) {
            $this->dropTable("{{%$t}}");
        }
    }
}
