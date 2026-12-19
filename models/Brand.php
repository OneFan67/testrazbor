<?php
namespace app\models;

use app\helpers\AppHelper;
use yii\db\ActiveRecord;

class Brand extends ActiveRecord
{
    public static function tableName() { return '{{%brand}}'; }

    public function rules()
    {
        return [
            [['name'], 'required'],
            [['name'], 'string', 'max' => 100],
            [['slug'], 'string', 'max' => 100],
        ];
    }

    public function beforeSave($insert)
    {
        if (!parent::beforeSave($insert)) return false;
        if (empty($this->slug)) $this->slug = AppHelper::slugify($this->name);
        return true;
    }

    public function getModels()
    {
        return $this->hasMany(CarModel::class, ['brand_id' => 'id'])->orderBy('name');
    }

    public static function adminGrid()
    {
        return ['id', 'name', 'slug'];
    }

    public static function adminFields()
    {
        return [
            ['attr' => 'name', 'label' => 'Название', 'type' => 'text'],
            ['attr' => 'slug', 'label' => 'URL (пусто = автогенерация)', 'type' => 'text'],
        ];
    }
}
