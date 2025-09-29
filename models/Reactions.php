<?php
namespace app\models;

use Yii;
use yii\db\ActiveRecord;

class Reactions extends ActiveRecord
{
    public static function tableName()
    {
        return '{{%reactions}}';
    }

    public function rules()
    {
        return [
            [['post_id', 'user_id', 'reaction_type'], 'required'],
            [['post_id', 'user_id', 'created_at'], 'integer'],
            [['reaction_type'], 'string', 'max' => 20],
            [['reaction_type'], 'in', 'range' => ['like', 'love', 'haha', 'sad', 'angry']],
            [['user_id', 'post_id'], 'unique', 'targetAttribute' => ['user_id', 'post_id'], 'message' => 'You have already reacted to this post.'],
            [['post_id'], 'exist', 'targetClass' => Posts::class, 'targetAttribute' => ['post_id' => 'id']],
            [['user_id'], 'exist', 'targetClass' => User::class, 'targetAttribute' => ['user_id' => 'id']],
        ];
    }

    public function getUser()
    {
        return $this->hasOne(User::class, ['id' => 'user_id']);
    }

    public function getPost()
    {
        return $this->hasOne(Posts::class, ['id' => 'post_id']);
    }
}