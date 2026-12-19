<?php
namespace app\models;

use yii\db\ActiveRecord;
use yii\helpers\ArrayHelper;

class Generation extends ActiveRecord
{
    public static function tableName() { return '{{%generation}}'; }

    public function rules()
    {
        return [
            [['model_id', 'name'], 'required'],
            [['model_id', 'year_from', 'year_to'], 'integer'],
            [['name'], 'string', 'max' => 150],
        ];
    }

    public function getCarModel()
    {
        return $this->hasOne(CarModel::class, ['id' => 'model_id']);
    }

    public static function adminGrid()
    {
        return ['id', 'carModel.name', 'name', 'year_from', 'year_to'];
    }

    public static function adminFields()
    {
        $items = [];
        foreach (CarModel::find()->with('brand')->orderBy('name')->all() as $m) {
            $items[$m->id] = ($m->brand ? $m->brand->name . ' ' : '') . $m->name;
        }
        return [
            ['attr' => 'model_id', 'label' => 'Модель', 'type' => 'select', 'items' => $items],
            ['attr' => 'name', 'label' => 'Поколение (например: II рестайлинг)', 'type' => 'text'],
            ['attr' => 'year_from', 'label' => 'Год с', 'type' => 'number'],
            ['attr' => 'year_to', 'label' => 'Год по', 'type' => 'number'],
        ];
    }
}
