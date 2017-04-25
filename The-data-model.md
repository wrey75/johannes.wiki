# The data model

The model used by the CMS is the following. It is divided in parts but some are dedicated to the system and can not be changed. We use prefix to put set the variables in different parts. This will help the template to retrieve the information. The main goal of this is to provide through injection the data to the Mustache template.


## `site` - The site

Those variables are dedicated to the site itself and should apply everywhere.

- `site.title` is the title of the page.

## `page` - The page

- `page.title` is the title of the page. Usually, the theme will add the name
of the website.

## `menus` - The menus

The menus are used to add menus in some parts of the application.

## `widget` - The widgets

The main widgets you can find is:

- `widget.advertising` (not protected) is for Google AdSense advertising. You just have to put your AdSense code and the system will inject the code into your page.
- `widget.analytics` (not protected) will inject the code for analytics into your page. You can inject Google Tag Manager or other.


