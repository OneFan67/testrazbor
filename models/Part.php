<?php
namespace app\models;

use yii\behaviors\TimestampBehavior;
use yii\db\ActiveRecord;
use yii\helpers\ArrayHelper;

class Part extends ActiveRecord
{
    public static function tableName() { return '{{%part}}'; }

    public function behaviors()
    {
        return [
            'ts' => [
                'class' => TimestampBehavior::class,
                'updatedAtAttribute' => false,
                'attributes' => [ActiveRecord::EVENT_BEFORE_INSERT => 'created_at'],
            ],
        ];
    }

    public function rules()
    {
        return [
            [['category_id'], 'required'],
            [['subcategory_id', 'donor_id', 'status'], 'integer'],
            [['oem'], 'string', 'max' => 64],
            [['description'], 'string'],
            [['price'], 'number'],
            ['status', 'in', 'range' => [0, 1]],
            ['status', 'default', 'value' => 1],
        ];
    }

    public function attributeLabels()
    {
        return [
            'category_id' => 'Категория',
            'subcategory_id' => 'Подкатегория',
            'donor_id' => 'Авто-донор',
            'oem' => 'Оригинальный номер (OEM)',
            'price' => 'Цена, руб.',
            'description' => 'Описание',
            'status' => 'Статус',
        ];
    }

    public function getCategory()
    {
        return $this->hasOne(Category::class, ['id' => 'category_id']);
    }

    public function getSubcategory()
    {
        return $this->hasOne(Subcategory::class, ['id' => 'subcategory_id']);
    }

    public function getDonor()
    {
        return $this->hasOne(Donor::class, ['id' => 'donor_id']);
    }

    public function getPhotos()
    {
        return $this->hasMany(PartPhoto::class, ['part_id' => 'id'])->orderBy('sort');
    }

    public function getFitment()
    {
        return $this->hasOne(PartFitment::class, ['part_id' => 'id']);
    }

    public function getFitments()
    {
        return $this->hasMany(PartFitment::class, ['part_id' => 'id']);
    }

    public static function adminGrid()
    {
        return ['id', 'category.name', 'oem', 'price', 'status'];
    }
}
