# plg_system_autotitle (Auto Title Plugin)

This plugin automatically sets a default title when creating a new article.

The administrator can define a default title in the plugin settings. If the user does not modify the title field, this default value will be used as the article title.

## How it works

1. Injects JavaScript into the article edit page
2. Sends a request using Joomla `com_ajax`
3. Retrieves the plugin parameter (default title)
4. Dynamically sets the article title field





## Installation

1. Download the ZIP from GitHub
2. Go to Joomla Administrator → Extensions → Install
3. Upload the ZIP file
4. Enable the plugin

## Usage

1. Go to plugin settings and set a default title
2. Create a new article
3. The title field will be automatically filled
4. You can still modify it manually