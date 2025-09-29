<?php
namespace app\models;

use Yii;
use yii\db\ActiveRecord;

class PostReactions extends ActiveRecord
{
    public static function tableName()
    {
        return 'post_reactions';
    }

    public function rules()
    {
        return [
            [['post_id', 'user_id'], 'required'],
            [['post_id', 'user_id'], 'integer'],
            [['created_at'], 'safe'],
            [['post_id', 'user_id'], 'unique', 'targetAttribute' => ['post_id', 'user_id'], 'message' => 'You have already reacted to this post.'],
        ];
    }

    public function getPost()
    {
        return $this->hasOne(Posts::class, ['id' => 'post_id']);
    }

    public function getUser()
    {
        return $this->hasOne(User::class, ['id' => 'user_id']);
    }
}