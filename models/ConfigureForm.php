<?php

namespace humhub\modules\linklist\models;

use humhub\modules\content\components\ContentContainerActiveRecord;
use humhub\modules\content\components\ContentContainerSettingsManager;
use humhub\modules\linklist\Module;
use Yii;
use yii\base\Model;

/**
 * LinklistConfigureForm defines the configurable fields.
 *
 * @package humhub.modules.linklist.forms
 * @author Sebastian Stumpf
 */
class ConfigureForm extends Model
{
    public ContentContainerActiveRecord $contentContainer;
    public $enableDeadLinkValidation;
    public $enableWidget;
    public $contentHiddenDefault = false;

    private ContentContainerSettingsManager $settings;

    public function init()
    {
        parent::init();

        /** @var Module $module */
        $module = Yii::$app->getModule('linklist');
        $this->settings = $module->settings->contentContainer($this->contentContainer);
        $this->enableDeadLinkValidation = $this->settings->get('enableDeadLinkValidation');
        $this->enableWidget = $this->settings->get('enableWidget');
        $this->contentHiddenDefault = $module->getContentHiddenDefault($this->contentContainer);
    }

    /**
     * Declares the validation rules.
     */
    public function rules()
    {
        return [
            // why do i nee a rule if if i dont haveobne, the value is not saved at all!
            ['enableDeadLinkValidation', 'boolean', 'falseValue' => 0, 'trueValue' => 1],
            ['enableWidget', 'boolean', 'falseValue' => 0, 'trueValue' => 1],
            ['contentHiddenDefault', 'boolean'],
        ];
    }

    /**
     * Declares customized attribute labels.
     * If not declared here, an attribute would have a label that is
     * the same as its name with the first letter in upper case.
     */
    public function attributeLabels()
    {
        return [
            'enableDeadLinkValidation' => Yii::t('LinklistModule.base', 'Extend link validation by a connection test.'),
            'enableWidget' => Yii::t('LinklistModule.base', 'Show the links as a widget on the right.'),
            'contentHiddenDefault' => Yii::t('LinklistModule.base', 'Hide new links from the stream.'),
        ];
    }

    public function save(): bool
    {
        if (!$this->validate()) {
            return false;
        }

        $this->settings->set('enableDeadLinkValidation', $this->enableDeadLinkValidation);
        $this->settings->set('enableWidget', $this->enableWidget);
        $this->settings->set('contentHiddenDefault', (int) $this->contentHiddenDefault);

        return true;
    }

}
