<?php
namespace app\models;

use app\helpers\AppHelper;
use yii\db\ActiveRecord;
use yii\helpers\ArrayHelper;

class CarModel extends ActiveRecord
{
    public static function tableName() { return '{{%car_model}}'; }

    public function rules()
    {
        return [
            [['brand_id', 'name'], 'required'],
            [['brand_id'], 'integer'],
            [['name', 'slug'], 'string', 'max' => 150],
        ];
    }

    public function beforeSave($insert)
    {
        if (!parent::beforeSave($insert)) return false;
        if (empty($this->slug)) $this->slug = AppHelper::slugify($this->name);
        return true;
    }

    public function getBrand()
    {
        return $this->hasOne(Brand::class, ['id' => 'brand_id']);
    }

    public function getGenerations()
    {
        return $this->hasMany(Generation::class, ['model_id' => 'id']);
    }

    public static function adminGrid()
    {
        return ['id', 'brand.name', 'name', 'slug'];
    }

    public static function adminFields()
    {
        return [
            ['attr' => 'brand_id', 'label' => 'Марка', 'type' => 'select',
             'items' => ArrayHelper::map(Brand::find()->orderBy('name')->asArray()->all(), 'id', 'name')],
            ['attr' => 'name', 'label' => 'Модель', 'type' => 'text'],
            ['attr' => 'slug', 'label' => 'URL (пусто = автогенерация)', 'type' => 'text'],
        ];
    }
}
