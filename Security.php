# Security

## Some personal experience

Right now, The security is a key in any developement
and this is true for WEB developments. When I started
my website using my own components, I was annoyed to
have code injection. This is an inherent problem of
PHP because PHP writes the HTML code directly to
the page without escaping the characters.

This is why I decided to use a rendering language
like Mustache: all the text is escaped otherwise
explicitly not escaped.

This behaviour is a clear advantage over Wordpress
which use direct PHP output (even using functions
for escaping). But, on the other hand, some plugins
or themes can have serious security issues. Wordpress
itself is really challenged about security issues
and patch are deployed automatically when needed.

But Wordpress can have issues due to lack of
strong passwords. I have about a thousand attacks per
day on my website. Then people trying to get access
through weak user names and passwords.

I don't want to say Wordpress is not secure. It *IS*
secure. But creating a site with Wordpress can became
a nightmare. Especially if your main repository is not
a MySQL database.

## A secured renderer

First, we use Mustache as renderer. This software is
just a template and you can render variables int it
(same as Drupal). And the variables are escaped. Then
the HTML injection (of javscript code) tends to be
very minimal.

## Themes and other stuff are classes

Wordpress uses plain code (inherited from PHP 4). _Johannes_
use classes. Even if the PHP code is avaible to the public,
running the script will do nothing.

This is not always the case in Wordpress. A plugin can
add code directly in the PHP. Usually, the programmer
protect the code with a special line of code but not
always.

In addition, these classes are driven by the CMS engine
then it should be safer than the current Wordpress algorithm.





