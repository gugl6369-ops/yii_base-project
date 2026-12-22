<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "lud".
 *
 * @property int $id
 * @property string $name
 * @property string $tel
 * @property string $email
 * @property int $type
 * @property int $user_id
 *
 * @property Meet[] $meets
 * @property User $user
 */
class Lud extends \yii\db\ActiveRecord
{

    public const TYPE = ['Организация', 'Физическое лицо'];

    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'lud';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['name', 'tel', 'email', 'type', 'user_id'], 'required'],
            [['type', 'user_id'], 'integer'],
            [['type'], 'in', 'range' => array_keys(self::TYPE)],
            [['name', 'tel', 'email'], 'string', 'max' => 255],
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
            'tel' => 'Tel',
            'email' => 'Email',
            'type' => 'Type',
            'user_id' => 'User ID',
        ];
    }

    /**
     * Gets query for [[Meets]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getMeets()
    {
        return $this->hasMany(Meet::class, ['lud_id' => 'id']);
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

    public function getTypeList(): array
    {
        return self::TYPE;
    }

}
