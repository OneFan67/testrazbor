<?php
namespace app\models;

use yii\db\ActiveRecord;
use yii\helpers\ArrayHelper;

class Donor extends ActiveRecord
{
    public static function tableName() { return '{{%donor}}'; }

    public function rules()
    {
        return [
            [['code', 'brand_id', 'model_id'], 'required'],
            [['code'], 'string', 'max' => 32],
            [['code'], 'unique'],
            [['brand_id', 'model_id', 'generation_id', 'year'], 'integer'],
            [['engine', 'transmission', 'color'], 'string', 'max' => 64],
            [['vin'], 'string', 'max' => 17],
            [['engine', 'transmission', 'vin', 'color'], 'default', 'value' => null],
        ];
    }

    public function getBrand()
    {
        return $this->hasOne(Brand::class, ['id' => 'brand_id']);
    }

    public function getCarModel()
    {
        return $this->hasOne(CarModel::class, ['id' => 'model_id']);
    }

    public function getGeneration()
    {
        return $this->hasOne(Generation::class, ['id' => 'generation_id']);
    }

    public function getParts()
    {
        return $this->hasMany(Part::class, ['donor_id' => 'id']);
    }

    public function getLabel()
    {
        return $this->code . ' — ' . ($this->brand ? $this->brand->name . ' ' . $this->carModel->name : '?')
            . ($this->year ? ' ' . $this->year : '');
    }

    public static function adminGrid()
    {
        return ['id', 'code', 'brand.name', 'carModel.name', 'year', 'engine', 'transmission', 'vin', 'color'];
    }

    public static function adminFields()
    {
        $modelItems = [];
        foreach (CarModel::find()->with('brand')->orderBy('name')->all() as $m) {
            $modelItems[$m->id] = ['label' => ($m->brand ? $m->brand->name . ' ' : '') . $m->name, 'data' => ['parent' => $m->brand_id]];
        }
        $genItems = [];
        foreach (Generation::find()->with('carModel')->all() as $g) {
            $genItems[$g->id] = ['label' => $g->carModel->name . ' — ' . $g->name, 'data' => ['parent' => $g->model_id]];
        }
        $brandItems = [];
        foreach (Brand::find()->orderBy('name')->asArray()->all() as $b) {
            $brandItems[$b['id']] = $b['name'];
        }
        return [
            ['attr' => 'code', 'label' => 'Внутренний код', 'type' => 'text'],
            ['attr' => 'brand_id', 'label' => 'Марка', 'type' => 'select', 'items' => $brandItems],
            ['attr' => 'model_id', 'label' => 'Модель', 'type' => 'select', 'items' => $modelItems, 'dep' => 'brand_id'],
            ['attr' => 'generation_id', 'label' => 'Поколение', 'type' => 'select', 'items' => $genItems, 'dep' => 'model_id'],
            ['attr' => 'year', 'label' => 'Год выпуска', 'type' => 'number'],
            ['attr' => 'engine', 'label' => 'Двигатель', 'type' => 'text'],
            ['attr' => 'transmission', 'label' => 'Коробка', 'type' => 'text'],
            ['attr' => 'vin', 'label' => 'VIN', 'type' => 'text'],
            ['attr' => 'color', 'label' => 'Цвет', 'type' => 'text'],
        ];
    }
}
