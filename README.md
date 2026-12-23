# Plandalf for Automad

Place a Buy button, an inline Checkout or a Deadline timer in a page. Sellers need a Plandalf account. Free for your first $2k in sales.

Setup guide with screenshots: https://plandalf.com/docs/websites/automad

## Install on Standard Light

Tested with Automad 1.10.9, Standard Light 1.10.9 and PHP 8.4.19. Back up packages/standard first. Download [automad-plandalf-1.0.0.zip](https://github.com/plandalf/automad-plandalf/releases/download/v1.0.0/automad-plandalf-1.0.0.zip). Run from the Automad root.

~~~sh
unzip -o automad-plandalf-1.0.0.zip -d packages
php packages/plandalf/automad-plandalf/setup.php install
php automad/console clearcache
~~~

The installer adds a footer include to standard/templates/post.php and sets field visibility and help in standard/light/theme.json. The template is shared with Standard Dark. Reapply after a theme update. Other themes require their own integration.

## Set up and place elements

In General Data and Files, open Default Template Settings. Set Plandalf Host to your shop hostname ending in .plandalf.dev (default admin.plandalf.dev). Deadline timers need your shop's own host. Plandalf Default Mode is Live unless you enter Test. Leave Plandalf Load On Every Page off unless you need the script everywhere. Save.

In the page's main Content area add a Custom Template Snippet. Use Select a Snippet File to pick a file under plandalf/automad-plandalf/snippets. Leave Snippet Code empty.

- buy-button.php opens a Checkout when the visitor presses a button.
- inline-checkout.php places the Checkout directly in the page.
- deadline-timer.php shows the time remaining.

In Template Settings fill in the Plandalf fields. All snippets on this page use the same fields. Type option names as shown. Save and check the public page.

- Checkout link accepts a slug or a pasted HTTP or HTTPS link. Only the final path segment is used. Timer slug identifies a Deadline timer and optionally applies it to a button. Use letters, digits, underscores and hyphens.
- Button text defaults to Buy now.
- Opens as accepts Centred box, Panel from the side, Sheet from the bottom or Full screen.
- Shows as accepts In the page, Floating bar or Strip at the top of the page.
- Checkout size accepts Standard, Compact, Wide or Full screen.
- Alignment accepts Left, Centre or Right. CSS class replaces the starter button classes.
- Mode accepts Site default, Live or Test. Add your site's address in Plandalf under Settings > Advanced > Test domains and connect a Stripe test account; without both the checkout is live even when you choose Test.

Missing or malformed identifiers hide the element for visitors. Signed-in editors can see a reason on the page. Verify that the identifier exists in your shop separately.

The visitor's browser requests https://<host>/js/plandalf-sdk.js asynchronously once per page with a valid element, or on every page when enabled. This shares the visitor's IP address with Plandalf and runs external JavaScript on your site. The package makes no server requests and needs no API key. See [content security policy requirements](https://plandalf.com/docs/help/troubleshooting#csp).

## Remove

Remove the snippets in the dashboard, run `php packages/plandalf/automad-plandalf/setup.php remove`, delete the package folder and run `php automad/console clearcache`. Saved values remain in the data files. Run `php tests.php` in the source repository for unit tests. MIT licence.
