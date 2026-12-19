<?php
namespace app\models;

use yii\db\ActiveRecord;

class PartFitment extends ActiveRecord
{
    public static function tableName() { return '{{%part_fitment}}'; }

    public function rules()
    {
        return [
            [['part_id'], 'required'],
            [['part_id', 'model_id', 'generation_id'], 'integer'],
        ];
    }

    public function getPart()
    {
        return $this->hasOne(Part::class, ['id' => 'part_id']);
    }

    public function getCarModel()
    {
        return $this->hasOne(CarModel::class, ['id' => 'model_id']);
    }

    public function getGeneration()
    {
        return $this->hasOne(Generation::class, ['id' => 'generation_id']);
    }

    public function getLabel()
    {
        if ($this->generation_id) {
            $g = $this->generation;
            $m = $g->carModel;
            $b = $m->brand;
            return $b->name . ' ' . $m->name . ' — ' . $g->name;
        }
        if ($this->model_id) {
            $m = $this->carModel;
            $b = $m->brand;
            return $b->name . ' ' . $m->name;
        }
        return '';
    }
}
