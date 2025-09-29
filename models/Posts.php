<?php
namespace app\models;

use Yii;
use yii\db\ActiveRecord;

/**
 * This is the model class for table "posts".
 *
 * @property int $id
 * @property int $user_id
 * @property string $title
 * @property string $description
 * @property string|null $cover_image
 * @property string|null $status
 * @property string|null $created_at
 * @property string|null $updated_at
 * @property string|null $published_at
 *
 * @property User $user
 * @property Comments[] $comments
 * @property Reactions[] $reactions
 */
class Posts extends ActiveRecord
{
    public static function tableName()
    {
        return 'posts';
    }

    public function rules()
    {
        return [
            [['cover_image', 'published_at'], 'default', 'value' => null],
            [['status'], 'default', 'value' => 'draft'],
            [['user_id', 'title', 'description'], 'required'],
            [['user_id'], 'default', 'value' => null],
            [['user_id'], 'integer'],
            [['description'], 'string'],
            [['created_at', 'updated_at', 'published_at'], 'safe'],
            [['title', 'cover_image'], 'string', 'max' => 255],
            [['status'], 'string', 'max' => 20],
            [['user_id'], 'exist', 'skipOnError' => true, 'targetClass' => User::class, 'targetAttribute' => ['user_id' => 'id']],
            [['cover_image'], 'file', 
                'skipOnEmpty' => true, 
                'extensions' => 'jpg, jpeg, png, gif, bmp, webp, svg', 
                'mimeTypes' => 'image/*'
            ],
        ];
    }

    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'user_id' => 'User ID',
            'title' => 'Title',
            'description' => 'Description',
            'cover_image' => 'Cover Image',
            'status' => 'Status',
            'created_at' => 'Created At',
            'updated_at' => 'Updated At',
            'published_at' => 'Published At',
        ];
    }

    public function getUser()
    {
        return $this->hasOne(User::class, ['id' => 'user_id']);
    }

    public function getComments()
    {
        return $this->hasMany(Comments::class, ['post_id' => 'id'])
                    ->orderBy(['created_at' => SORT_ASC]);
    }

    public function getReactions()
    {
        return $this->hasMany(Reactions::class, ['post_id' => 'id']);
    }

    public function getReactionCount($reaction_type = null)
    {
        $query = $this->hasMany(Reactions::class, ['post_id' => 'id']);
        if ($reaction_type) {
            $query->andWhere(['reaction_type' => $reaction_type]);
        }
        return $query->count();
    }

    public function hasUserReacted($userId, $reaction_type = null)
    {
        $query = $this->hasOne(Reactions::class, ['post_id' => 'id'])
                     ->andWhere(['user_id' => $userId]);
        if ($reaction_type) {
            $query->andWhere(['reaction_type' => $reaction_type]);
        }
        return $query->exists();
    }
}