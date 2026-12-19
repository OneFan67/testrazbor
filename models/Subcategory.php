<?php
namespace app\models;

use app\helpers\AppHelper;
use yii\db\ActiveRecord;
use yii\helpers\ArrayHelper;

class Subcategory extends ActiveRecord
{
    public static function tableName() { return '{{%subcategory}}'; }

    public function rules()
    {
        return [
            [['category_id', 'name'], 'required'],
            [['category_id', 'sort'], 'integer'],
            [['name', 'slug'], 'string', 'max' => 150],
        ];
    }

    public function beforeSave($insert)
    {
        if (!parent::beforeSave($insert)) return false;
        if (empty($this->slug)) $this->slug = AppHelper::slugify($this->name);
        return true;
    }

    public function getCategory()
    {
        return $this->hasOne(Category::class, ['id' => 'category_id']);
    }

    public static function adminGrid()
    {
        return ['id', 'category.name', 'name', 'slug', 'sort'];
    }

    public static function adminFields()
    {
        return [
            ['attr' => 'category_id', 'label' => 'Категория', 'type' => 'select',
             'items' => ArrayHelper::map(Category::find()->orderBy('name')->asArray()->all(), 'id', 'name')],
            ['attr' => 'name', 'label' => 'Название', 'type' => 'text'],
            ['attr' => 'slug', 'label' => 'URL (пусто = автогенерация)', 'type' => 'text'],
            ['attr' => 'sort', 'label' => 'Порядок сортировки', 'type' => 'number'],
        ];
    }
}
