# The data model

The model used by the CMS is the following. It is divided in
parts but some are dedicated to the system and can not be changed.
We use prefix to put set the variables in different parts. This
will help the template to retrieve the information. The main
goal of this is to provide through injection the data to the Mustache
template.


## `system` - Relative to the system.

Some variables relative to the system can be used from there. No need to
over charge the software. Some useful tips can be found here. Note you can
request other stuff by simply opening an issue with "Add system variable: XXX"
as label and giving an explanation of want you want (pull requests also
welcome).

- `system.ie8-compatibility` is basic code that you should add before the
closing of `<head>` tag. Basically, the javascript libraries "shim.js" and
"respond.js" are added. Usually reserved to the theme.
- `system.version` is the version of the current version of the library. 
The version is read directly in the "composer.json" file.


## `site` - The site

Those variables are dedicated to the site itself and should apply everywhere.

- `site.title` is the title of the website. Usually, the name of the site is
added after the name of the page in the `<title>` tag inside the `<head>` of
the page.
- `site.home` is the home page for the web site. Note in case of multiple
language, we consider the home page for the current language.
- `site.contact.email` is the contact emal. This value is defaulted
to the `SERVER_ADMIN` name available on Apache servers.
- `site.contact.phone` is the phone number for the administrator of
the site of the company who owns the site. This value is not mandatory.
- `site.logo` is the logo of the the website. NOT YET DEFINED.
- `site.copyrights` are the copyright for the website. Copyrights must be HTML
escpaed (this gives the capability to use links).
 
## `footer` - the footer

The footer is used for the footer of the pages. This is usually where we have
copyrights (but this information is stored at the `site` level) and some basic
informations.

- `footer.links` is an array of links. A link made of several information
(see the discussion about *Links*).



## `page` - The page

- `page.title` is the title of the page. Usually, the theme will add the name
of the website just after the page title but it's up to the theme.
- `page.css` is reserved and used by the template (or more exactly the theme
to output the CSS files). This is implemented as a callback because the 
output of the files could be optimized in future releases.
- `page.metas` is also a reserved tag and should be used only by the
template to fill the meta tags.

- `page.head.tags` is used to send back all the tags used in the <head>
tag (links for css, scripts and others).

 

## `menus` - The menus

The menus are used to add menus in some parts of the application.

## `widget` - The widgets

The main widgets you can find is:

- `widget.advertising` (not protected) is for Google AdSense advertising. You just have to put your AdSense code and the system will inject the code into your page.
- `widget.analytics` (not protected) will inject the code for analytics into your page. You can inject Google Tag Manager or other.


## `i18n` - Internationalization

The `i18n` part permits to have a website in different languages which
is quite useful. Note the way you can have multiple languages is limited:

- you can use a subdomain (like `fr.mywebsite.com`)
- or using a first grade subdirectory (like `www.mywebsite.com/fr/`).
- or using a personal hacking which is highly not recommended.

- *current*: the current language served. The language is computed based
on several criteria. You *should not* override this value. The value is 
given as a "ll_CC" where "ll" is the language expressed in ISO-XXX
and CC the country when available expressed as ISO-XXX. For example,
we have "fr_CA" for french readers in Canada. Whereas "fr_BE" is for
french people living in belgium. In case the country is not supported,
we just have the language expressed in 2 letters ("du" for german readers).

- *supported*: is an array of supported languages. This value is for
all the websites. Note you should always provide this information. In case
you do not provide this information, an unique language based on the 
underlying system is provided. 

- "resolve": Johannes can resolve a languages passed in the URL (this is the
priority way for selecting a language). The accepted values are "cctld" for a
country defined in the last part of the domain. Not this method covers the 
country and NOT the language and should not be used. In debug mode, a warning
is given. "domain" means the subdomain is used (for example "fr.koikonfait.com"
or "fr-be.koikonfait.com"). The default and well-supported method is "url"
where the language is the first part of the URL. For example 
"http://koikonfait.com/fr/mypage". 

Note this is a direct way to push the languages the application support. The
easiest way is to set all the languages in a single time using the
`setLanguages()` method.

  $cms->setLanguages( [
	[ 'code'=>'fr_FR', 'label' => "Français (France)" ],
	[ 'code'=>'fr', 'label' => "Français (autre)", icon => "$CDN/flags/france.png" ],
	[ 'code'=>'en', 'label' =>"English" ],
	], 'en' );

The first argument is an array containing the code as "ll_CC" and the label
(usually displayed to the user). 

# The links

The links are quite simple. You just have to create an array (an exploded JSON object)
that contains:

- `url` the url to go (it can be a full URL or a relative one).
- `text` the text to display for the URL (this plain text that will be analysed by Mustache).
- `class` the class to use (it can be an array of sevral class). This is the attribute of
the link.
- `target` is the target if the link is not displayed on the same page.
- `id` for the `id` attribute.
- `lang` is the language for the link.
- `nofollow` if set to *true*, this will specify to search engines not to follow the link.

or, if you do not provide an array of data, you MUST provide a complete and already escaped
string that will be pushed directly without control (which is bad and could be broken in next
versions).

The link can be displayed by using the `link` helper.

# Helpers

The helpers are simple formatter that helps in formatting your data.


- `urlencode` will URL encode the text (all non alphanumeric characters are escaped).
- `br` will replace all carriage returns in a plain text by the tag `<br>`. Note the
original plain text is HTML escaped and should be displayed directly.
- `trim` will trime the text and removes all carriage returns.
- `crypt.md5` will convert the text to a hexadecimal MD5 value.
- `crypt.sha1` will convert the input text to a hexadecimal SHA1 value.
- `crypt.base64` will convert the input into a base 64 string. Note base 64 is NOT a
cryptographic algorithm.
- `crypt.password` will convert the input text into an hashed password. Each call will
render a different value due to the salt added to have better security in hashing.
- `crypt.hide` will just replace all the characters of the input by stars (the "*" sign).

- `case.upper` convert the text to uppercase.
- `case.lower` convert the text to lowercase.
- `case.capitalize` convert the first character into an uppercase.
- `case.capitalizeAll` will convert the first letter of each word into an uppercase.

- `link` will convert the array (or the text) into a HTML link.

