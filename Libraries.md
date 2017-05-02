
Libraries are a key point in any project. Thanks to [cdnjs](https://cdnjs.com),
getting a library becomes a child play.

We store the information of the main libraries in a dedicated directory.
Themes (or even the user) have just to ask for a library. The details of the
library is taken from the `/library` directory. This directory contains a
copy of some libraries available in the cdnjs (not all of them).

There is another file for details. Because the API is not sufficient. We
maintain a copy in order to have faster results. Of course, you could have
not up-to-date information but we try to do our best.

If you need a library not yet listed, just open an issue with the name of the
library. Add also the files needed to be loaded.

The CMS will try to use the CDN. If you want tu use a local copy rather than
the files available in the CDN (which I can understand), just set the 
CDN library to "`local`". The files will be loaded from the CDN and saved
locally.




