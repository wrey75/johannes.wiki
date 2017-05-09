# Installation
## What is Johannes?

Johannes is like [Jekyll](https://jekyllrb.com/) or [Drupal](https://www.drupal.org/), 
it is a CMS especially created for developpers. But there are some major
differences:

- The CMS is more Wordpress oriented.
- The first version is really "template-oriented".
- There isn't a need of a good knowledge of PHP.
- It is agnostic (as the template render works well with JSON files) and
it is using Mustache to render the pages.
- There is no database behind the CMS but an agnostic interface is planned
including file system, SQL and MongoDB repositories.

## Installation

The simplest way to install the CMS is to use [Composer](http://getcomposer.org/). 
Add `wrey/johannes` to your project's `composer.json`:

```json
{
    "require": {
        "wrey/johannes": "^0.10"
    }
}
```

The [issue 8](https://github.com/wrey75/johannes/issues/8) is a plan to
have a packaged application suitable for end users (another Wordpress like).

