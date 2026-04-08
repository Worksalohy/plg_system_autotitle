# plg_system_autotitle (Auto Title Plugin)

This plugin automatically sets a default title when creating a new article.

The administrator can define a default title in the plugin settings. If the user does not modify the title field, this default value will be used as the article title.

## How it works

1. Injects JavaScript into the article edit page
2. Sends a request using Joomla `com_ajax`
3. Retrieves the plugin parameter (default title)
4. Dynamically sets the article title field