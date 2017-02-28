# First steps

## Installation

Right now, _johannes_ is a simple [Composer](https://getcomposer.org/) module. You just have to include it in your project.

## Philosophy

As we try to follow WordPress philosophy, we differ from many ways. We keep the "theme" and "template" way to do but instead of using PHP directly, we rely on the Mustache extension (could be replaced by Handlebars in the future). Then creating templates can be easily made by HTML designers.

## The implemented part

Currently, the implemented part of the software can do the following:

- Displaying a template in a theme
- Offering a language (i18n) support based on gettext() capabilities.
- Offering PHP code inside the theme to complete some stuff.
- A fully working template system.

Currently, _johannes_ works like a renderer. It takes a templates, push variables in it and render it.

## Roadmap

The things to do (not in a specific order):

- [#1](https://github.com/wrey75/johannes/issues/1): Add a templating based on the URL
- [#3](https://github.com/wrey75/johannes/issues/3): Add an administration tool.
- [#4](https://github.com/wrey75/johannes/issues/4): Create a data manager.
- [#5](https://github.com/wrey75/johannes/issues/5): Add a CSS minifier.
- [#6](https://github.com/wrey75/johannes/issues/6): Add a JS minifier.
- [#7](https://github.com/wrey75/johannes/issues/7): Add a caching (by aggregating CSS and JS files).


