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

        // Only backend
        if (!$app->isClient('administrator')) return;

        $input = $app->input;

        // Only article edit page
        if (
            $input->getCmd('option') !== 'com_content' ||
            $input->getCmd('view') !== 'article' ||
            $input->getCmd('layout') !== 'edit'
        ) return;

        $doc = Factory::getDocument();
        $token = Session::getFormToken();

        $js = "
document.addEventListener('DOMContentLoaded', function () {
    const trySetTitle = () => {
        const titleField = document.querySelector('#jform_title');

        if (!titleField) {
            setTimeout(trySetTitle, 100);
            return;
        }

        fetch('index.php?option=com_ajax&plugin=autotitle&format=json&{$token}=1')
            .then(response => response.json())
            .then(data => {
                console.log('AutoTitle response:', data); // Debug (you can remove later)

                if (data.success && !titleField.value) {
                    let value = data.data;

                    // Ensure it's a string (fix [object Object] issue)
                    if (typeof value === 'object' && value !== null) {
                        value = value.data || '';
                    }

                    titleField.value = value;
                }
            })
            .catch(error => console.error('AutoTitle Error:', error));
    };

    trySetTitle();
});
";

        $doc->addScriptDeclaration($js);
    }

    public function onAjaxAutotitle()
    {
        $text = $this->params->get('default_text', 'Default Title');

        // Force clean string response
        return new JsonResponse($text, null, false, true);
    }
}