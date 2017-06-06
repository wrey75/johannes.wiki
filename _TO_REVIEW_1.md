# Behaviours

The rendering is based on Mustache. This has many advantages. But
we also added some little things.


## HTML escaping

The HTML escaping relies on `std::html()` rather than `htmlentities()`
or `htmlspecialchars()`. This choice has been made to keep compatible
with the original rendering of the koikonfait website.

## Special stuff

## Lambdas

The lambdas are an effective way to enhance the performances of the rendering. Rather than
trying to get the data and then to render it, you can pass some information as "lambdas"
meaning the rendering can start immediatly and the page will be completed later.

Another way to do is you render a page through Javascript. That's mean the rendering is made
by Javascript by calling your data rather than rendering directly the template. This behaviour
is quite hard to achieve with a PHP rendering but very easy to obtain with the CMSEngine (thanks
to Mustache).


One way to do is to check if the request comes from a robot (means a SEO engine) or a regular
user. One very simple way to figure out is to check if the text "bot" is included in the 
user-agent. Basically the main search engines are OK with this. Google, Bing, Yahoo, Yandex and
some other relies on this.

If you know that it is not a search-engine, you can set the AJAX rendering to TRUE via the
`setRemoteRendering()` method. This will call your page with the same URL but adding a variable
named "`_remote_`" with the name of the rendering vriable we need. You don't have to deal
with the stuff: evrything is already coded.

The AJAX rendering is only used when you provide a "callback" data for the variable. In addition,
you MUST use the `pushRemote()` method rather than the basic `push()`. Refrain to push everything
remote because the display can become "flicky".

When you push something remotely and the remote rendering has been activated, the same page is called
a second time with the `_remote_` variable set. You just generate your page as if nothing was changed.
Johannes will do the stuff to generate the correct data for inserting in the HTML page. 

NOTE: only HTML pages with javascript running can have this behaviour running (that's why search
engines are excluded).

BE CAREFUL: if the variable _remote_ has been set, even if the CMS renderer has not been set as
a remote renderer, it will generate only a part of the page with a "text/plain" content type.
This text is directly injected in the page.

GOOD QUESTION: is there a security issue? It should not. Because the same server is called back
and _only_ the generated data is outputted, we do not suffer confidential issue (in any case, the 
data will be outputted) and only a variable having a callback specified (through the `pushRemote()`)
can be generated. Then I think there is no issue.


 

This behaviour is for version 1.1 and NOT yet implemented. BUT the methods are already available.

 
 



    
 


