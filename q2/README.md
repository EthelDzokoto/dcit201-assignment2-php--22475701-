# Question 2: Campus Shop Products

Run: `php index.php`

## Why SmartPhone can use $this->name but not $this->sku
`$name` is `protected`, so the class that declares it and all its subclasses can use it. That includes `SmartPhone`, two levels below `Product`. `$sku` is `private`, so only code written inside `Product` can use it. A `SmartPhone` object still has a SKU, but it has to read it with `getSku()`.

## Overriding getSku()
I added this to `FoodItem`:

```php
public function getSku(): string
{
    return "X";
}
```

Error:

```
PHP Fatal error:  Cannot override final method Product::getSku() in /tmp/q2t/products.php on line 44
```

`getSku()` is declared `final` in `Product`, so no subclass may replace it. PHP rejects this when it builds the class, so the script stops before the products are created. I removed the method afterwards.
