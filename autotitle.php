<?php
defined('_JEXEC') or die;

use Joomla\CMS\Plugin\CMSPlugin;
use Joomla\CMS\Factory;
use Joomla\CMS\Session\Session;
use Joomla\CMS\Response\JsonResponse;

class PlgSystemAutotitle extends CMSPlugin
{
    public function onBeforeCompileHead()
    {
        $app = Factory::getApplication();

        if (!$app->isClient('administrator')) return;

        $input = $app->input;

        if ($input->getCmd('option') !== 'com_content' ||
            $input->getCmd('view') !== 'article' ||
            $input->getCmd('layout') !== 'edit') return;

        $doc = Factory::getDocument();

        // Inline JS
        $token = Session::getFormToken();
        $js = "
document.addEventListener('DOMContentLoaded', function () {
    const trySetTitle = () => {
        const titleField = document.querySelector('#jform_title');
        if (!titleField) { setTimeout(trySetTitle, 100); return; }
        fetch('index.php?option=com_ajax&plugin=autotitle&format=json&{$token}=1')
            .then(r => r.json())
            .then(data => { if(data.success && !titleField.value) titleField.value = data.data; })
            .catch(e => console.error('AutoTitle Error:', e));
    };
    trySetTitle();
});
";
        $doc->addScriptDeclaration($js);
    }

    public function onAjaxAutotitle()
    {
        $text = $this->params->get('default_text', 'Default Title');

        return new JsonResponse($text);
    }
}