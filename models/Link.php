<?php

namespace humhub\modules\linklist\models;

use humhub\modules\content\components\ContentActiveRecord;
use humhub\modules\linklist\Module;
use humhub\modules\linklist\widgets\WallEntry;
use Yii;

/**
 * This is the model class for table "linklist_link".
 *
 * @package humhub.modules.linklist.models
 * The followings are the available columns in table 'linklist_link':
 * @property int $id
 * @property int $category_id
 * @property string $href
 * @property string $title
 * @property string $description
 * @property int $sort_order
 *
 * @property-read Category $category
 */
class Link extends ContentActiveRecord
{
    public $wallEntryClass = WallEntry::class;

    private mixed $hiddenValue = null;

    public function beforeSave($insert)
    {
        if ($this->sort_order == "") {
            $this->sort_order = 0;
        }

        if ($insert || $this->hiddenValue !== null) {
            $this->content->hidden = (int) $this->getHidden();
        }

        return parent::beforeSave($insert);
    }

    public function getHidden(): mixed
    {
        if ($this->hiddenValue !== null) {
            return $this->hiddenValue;
        }

        if (!$this->isNewRecord || $this->content->hidden !== null) {
            return (bool) $this->content->hidden;
        }

        $container = $this->content->container;
        if ($container === null) {
            return false;
        }

        /** @var Module $module */
        $module = Yii::$app->getModule('linklist');

        return $module->getContentHiddenDefault($container);
    }

    public function setHidden(mixed $value): void
    {
        $this->hiddenValue = $value;
    }

    public function getContentName()
    {
        return Yii::t('LinklistModule.base', 'Link');
    }

    public function getContentDescription()
    {
        return $this->title;
    }

    /**
     * @return string the associated database table name
     */
    public static function tableName()
    {
        return 'linklist_link';
    }

    /**
     * @return array validation rules for model attributes.
     */
    public function rules()
    {
        return [
            ['!category_id', 'required'],
            [['!category_id', 'sort_order'], 'integer'],
            [['href', 'title', 'description'], 'safe'],
            [['href', 'title'], 'required'],
            ['href', 'url'],
            ['hidden', 'boolean'],
        ];
    }

    public function getCategory()
    {
        return $this->hasOne(Category::class, ['id' => 'category_id']);
    }

    /**
     * @return array customized attribute labels (name=>label)
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'category_id' => Yii::t('LinklistModule.base', 'Category'),
            'href' => 'URL',
            'title' => Yii::t('LinklistModule.base', 'Title'),
            'description' => Yii::t('LinklistModule.base', 'Description'),
            'sort_order' => Yii::t('LinklistModule.base', 'Sort Order'),
        ];
    }

    /**
     * @inheritdoc
     */
    public function getSearchAttributes()
    {
        return [
            'title' => $this->title,
            'description' => $this->description,
            'href' => $this->href,
        ];
    }

}
