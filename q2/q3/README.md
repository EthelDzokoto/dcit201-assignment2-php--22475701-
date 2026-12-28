# Question 3: Checkout

Run: `php index.php`

## How checkout() gives different results
`checkout()` only knows it has a `PaymentMethod`, so it can safely call `getName()` and `getFee()`. When the program runs, PHP uses the version of each method belonging to the actual object passed in. This is polymorphism: the same call, different behaviour.

## Adding a gift voucher
Add one new class, for example `GiftVoucher implements PaymentMethod`, with its own `getName()` and `getFee()`, then create an object of it where needed. `checkout()`, the interface and the four existing classes do not change.
