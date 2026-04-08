<?php
defined('_JEXEC') or die;

use Joomla\CMS\Plugin\CMSPlugin;
use Joomla\CMS\Factory;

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
        $js = "
document.addEventListener('DOMContentLoaded', function () {
    const trySetTitle = () => {
        const titleField = document.querySelector('#jform_title');
        if (!titleField) { setTimeout(trySetTitle, 100); return; }
        fetch('index.php?option=com_ajax&plugin=autotitle&format=json')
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
        $app = Factory::getApplication();
        $text = $this->params->get('default_text', 'Default Title');

        echo json_encode([
            'success' => true,
            'data' => $text
        ]);

        $app->close();
    }
}