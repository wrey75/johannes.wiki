# First steps

## Installation

Right now, _johannes_ is a simple [Composer](https://getcomposer.org/)
module. You just have to include it in your project.

```

"require": {
   "wrey75/johannes" : "dev-master"
}

```

TODO: create a release in the packagist

## The typical code

You have to add the following code in your PHP page. Note the code
below will be used in every page, then you should create the code
in a special file you will include every time.


First, we have to create the CMS engine (everything is based on it).

```
$cms = new Johannes\CMSEngine();
$cms->init();
```

Then, we have to set the theme for the rendering of the page. As for
Wordpress, the theme is intended to be used all over the website.
Currently, no theme is provided. You should buy a HTML5 template
(basically a theme without a PHP code in it, you should avoid
to buy a Wordpress theme).

Once the teme is selected, set the variables linked to you website.
See the [Data model](Data-model) for more information.

```
$cms->setTheme("rockit20");
$cms->push("site.contact.phone", "+41 (0) 22 001 01 01");
$cms->push("site.contact.email", "me@gmail.com");
$cms->push("site.title", "My Web site" );
$cms->push("site.logo", '<img "src"="/images/pin-029.png">&nbsp;MyWebSite");
$cms->push("site.fb.app_id", '674224999377272');
```` 


$cms->setLanguages( $app->getLanguages(), $LANG );

$cms->push("site.home", "/$LANG/index");
$cms->push("menu.top", $app->getMainMenu() );
$cms->push("footer.links", $app->footer_links);
$cms->push("widget.facebook", $app->getConfig("widget.facebook") );
$cms->push("widget.adsense", $app->getConfig("widget.adsense") );
$cms->push("widget.analytics", $app->getConfig("google.analytics") );
$app->links[] = ['rel'=>'dns-prefetch', 'href'=>'//fonts.googleapis.com'];


