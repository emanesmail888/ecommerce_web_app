E-Shopper: Fashion E-commerce Platform

E-Shopper is a full online clothing store built with Laravel 11, selling women's, men's and kids' fashion. It works fully in Arabic and English, including right-to-left layout for Arabic. It covers the whole shopping journey: browsing, cart, checkout and payment. Customers can chat with the store about any product, and admins manage everything from a dashboard with live notifications.

****Customer features***
Browse and search: categories and sub-categories, a price slider, sorting, and full-text search in English and Arabic. Filters update the results without reloading the page.
Product pages: a photo gallery with thumbnails, zoom and swipe; size/colour options that change the price; reviews and star ratings; related and recently viewed products.
Cart and checkout: add to cart without leaving the page, stock checks, and payment by Cash on Delivery or PayPal.
Product chat: customers ask the shop about a product and get answers in the same page, with text and photos.
Account: order history and status, wishlist, saved address, profile picture, password change.
****Admin panel***
A dashboard with revenue, orders, pending orders, low-stock items and unread chats.
Products: create and edit with English and Arabic content, multiple photos, sizes and colours, sale prices.
Categories and sub-categories, plus orders with status updates (cancelling an order returns its items to stock).
A chat inbox with unread, open and closed filters.
Live notifications (a bell in the top bar) for new orders, low stock, customer questions, contact messages and reviews.
Technical highlights
Service-layer design: controllers stay thin, and the logic lives in service classes (catalog, cart, orders, chat, images and others).
Factory pattern for payments: each payment method is a gateway class behind one interface. Adding Stripe or Paymob means one new class plus one config line.
****Performance***:
Uploaded images are converted to WebP with thumbnails (about 80% smaller).
Catalog data is cached and refreshed automatically when anything changes.
Database indexes are tuned for the main queries, including a MySQL full-text index for search.
Images load lazily, and pages show loading states.
Reliability: orders are created in a database transaction that locks the product rows, so two customers can't buy the last item at the same time. Prices are always calculated on the server.
Security: ownership checks on chats, reviews and wishlists; validation with Form Requests; rate limiting; CSRF protection.
Chat and notifications: stored in the database and refreshed by polling, so they run on standard hosting without a WebSocket server.
