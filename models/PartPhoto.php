<?php
namespace app\models;

use yii\db\ActiveRecord;

class PartPhoto extends ActiveRecord
{
    public static function tableName() { return '{{%part_photo}}'; }

    public function rules()
    {
        return [
            [['part_id', 'path'], 'required'],
            [['part_id', 'sort'], 'integer'],
            [['path'], 'string', 'max' => 255],
        ];
    }

    public function getPart()
    {
        return $this->hasOne(Part::class, ['id' => 'part_id']);
    }
}
