<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "meet".
 *
 * @property int $id
 * @property string $name
 * @property string $date
 * @property int $lud_id
 * @property int $user_id
 *
 * @property Lud $lud
 * @property User $user
 */
class Meet extends \yii\db\ActiveRecord
{


    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'meet';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['name', 'date', 'lud_id', 'user_id'], 'required'],
            [['date'], 'safe'],
            [['lud_id', 'user_id'], 'integer'],
            [['name'], 'string', 'max' => 255],
            [['lud_id'], 'exist', 'skipOnError' => true, 'targetClass' => Lud::class, 'targetAttribute' => ['lud_id' => 'id']],
            [['user_id'], 'exist', 'skipOnError' => true, 'targetClass' => User::class, 'targetAttribute' => ['user_id' => 'id']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'name' => 'Name',
            'date' => 'Date',
            'lud_id' => 'Lud ID',
            'user_id' => 'User ID',
        ];
    }

    /**
     * Gets query for [[Lud]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getLud()
    {
        return $this->hasOne(Lud::class, ['id' => 'lud_id']);
    }

    /**
     * Gets query for [[User]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getUser()
    {
        return $this->hasOne(User::class, ['id' => 'user_id']);
    }

}
