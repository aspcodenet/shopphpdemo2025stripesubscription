<?php
// ONCE = en gång även om det blir cirkelreferenser
#include_once("Models/Products.php") - OK även om filen inte finns




require_once("Models/Product.php");
require_once("components/Footer.php");
require_once("Models/Database.php");
require_once("Models/Cart.php");
require_once("components/SingleProduct.php");
require_once("Models/SubscriptionHelper.php");

$dbContext = new Database();

$userId = null;
$session_id = null;

if($dbContext->getUsersDatabase()->getAuth()->isLoggedIn()){
    $userId = $dbContext->getUsersDatabase()->getAuth()->getUserId();
}
    //$cart = $dbContext->getCartByUser($userId);
$session_id = session_id();

$cart = new Cart($dbContext, $session_id, $userId);

$subscriptionHelper = new SubscriptionHelper();
$plans = $subscriptionHelper->GetAllSubscriptionPlans();

\Stripe\Stripe::setApiKey($_ENV['STRIPE_SECRET']);

$YOUR_DOMAIN = 'http://localhost:8000';

$checkout_session = \Stripe\Checkout\Session::create([
    'line_items' => [[
        'price' => $_POST['priceId'],
        'quantity' => 1,
    ]],
    'mode' => 'subscription',
    'success_url' => $YOUR_DOMAIN . '/abbonnemang-success?session_id={CHECKOUT_SESSION_ID}',
'cancel_url' => $YOUR_DOMAIN . '/abbonnemang-cancel',
]);

header("HTTP/1.1 303 See Other");
header("Location: " . $checkout_session->url);