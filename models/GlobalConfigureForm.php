<?php

/**
 * @link https://www.humhub.org/
 * @copyright Copyright (c) HumHub GmbH & Co. KG
 * @license https://www.humhub.com/licences
 */

namespace humhub\modules\linklist\models;

use humhub\modules\linklist\Module;
use Yii;
use yii\base\Model;

class GlobalConfigureForm extends Model
{
    public $contentHiddenDefault;

    /**
     * @inheritdoc
     */
    public function init()
    {
        parent::init();

        $this->contentHiddenDefault = $this->getModule()->getContentHiddenGlobalDefault();
    }

    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            ['contentHiddenDefault', 'boolean'],
        ];
    }

    public function save(): bool
    {
        if (!$this->validate()) {
            return false;
        }

        $this->getModule()->settings->set('contentHiddenGlobalDefault', (int) $this->contentHiddenDefault);

        return true;
    }

    private function getModule(): Module
    {
        return Yii::$app->getModule('linklist');
    }
}
