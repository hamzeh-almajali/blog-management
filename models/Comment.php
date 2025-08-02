<?php

namespace app\models;

use Yii;
use yii\behaviors\TimestampBehavior;
use yii\db\Expression;

/**
 * This is the model class for table "comments".
 *
 * @property int $id
 * @property int $post_id
 * @property string $comment_text
 * @property string $user_name
 * @property string $created_at
 */
class Comment extends \yii\db\ActiveRecord
{


    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'comments';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['post_id', 'comment_text', 'user_name'], 'required'],
            [['post_id'], 'integer'],
            [['comment_text'], 'string'],
            [['user_name'], 'string', 'max' => 255],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'post_id' => 'Post ID',
            'comment_text' => 'Comment Text',
            'user_name' => 'User Name',
            'created_at' => 'Created At',
        ];
    }
        public function behaviors()
    {
        return [
            [
                'class' => TimestampBehavior::class,
                'createdAtAttribute' => 'created_at',
                'updatedAtAttribute' => false,
                'value' => new Expression('NOW()'),
            ],
        ];
    }
    public function getPost()
    {
        return $this->hasOne(Post::class, ['id' => 'post_id']);
    }


}
