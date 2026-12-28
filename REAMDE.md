# Question 1: StudentRecord

Run: `php index.php`

## private vs readonly
They control different things.

- `private` controls **who can access** a property: only code inside the class. The class itself can still change the value.
- `readonly` controls **how often** a property can be written: once. After that, not even the class can change it.

`$studentId` is `public readonly` because other code needs to read it, but it must never change after the record is created.

`$scores` is `private` because it must only change through `addScore()`, which checks the course code, the range and duplicates. Public access would let anyone store an invalid score. It cannot be `readonly`, because new scores are added after the object is created.
