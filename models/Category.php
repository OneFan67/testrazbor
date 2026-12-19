<?php
namespace app\models;

use app\helpers\AppHelper;
use yii\db\ActiveRecord;

class Category extends ActiveRecord
{
    public static function tableName() { return '{{%category}}'; }

    public function rules()
    {
        return [
            [['name'], 'required'],
            [['name', 'slug'], 'string', 'max' => 150],
            [['sort'], 'integer'],
        ];
    }

    public function beforeSave($insert)
    {
        if (!parent::beforeSave($insert)) return false;
        if (empty($this->slug)) $this->slug = AppHelper::slugify($this->name);
        return true;
    }

    public function getSubcategories()
    {
        return $this->hasMany(Subcategory::class, ['category_id' => 'id'])->orderBy('sort, name');
    }

    public static function adminGrid()
    {
        return ['id', 'name', 'slug', 'sort'];
    }

    public static function adminFields()
    {
        return [
            ['attr' => 'name', 'label' => 'Название', 'type' => 'text'],
            ['attr' => 'slug', 'label' => 'URL (пусто = автогенерация)', 'type' => 'text'],
            ['attr' => 'sort', 'label' => 'Порядок сортировки', 'type' => 'number'],
        ];
    }
}
