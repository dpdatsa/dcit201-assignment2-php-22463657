# DCIT 201 Assignment 2: OOP Principles in PHP

**Name:** Datsa Adeline Phidelia
**Student ID:** 22463657
**Repository:** https://github.com/dpdatsa/dcit201-assignment2-php-22463657

Requires PHP 8.1 or later. Run the commands from the top folder of the repository.

## Question 1: Encapsulation

Run:

```
cd q1-encapsulation
php index.php
```

Output:

```
Record: 22463657, Datsa Adeline Phidelia
Average with no scores: 0

DCIT 201 (84): added
MATH 223 (76.5): added
STAT 221 (58): added
DCIT 203 (105): rejected
DCIT 205 (-1): rejected
DCIT 201 (90): rejected
dcit201 (70): rejected

Score for DCIT 201: 84
Courses: 3
Average: 72.83
Grade for DCIT 201: A
Grade for MATH 223: B+
Grade for STAT 221: D+
Grade for UGBS 104: N/A

Short ID: Student ID must be exactly 8 digits
Empty name: Name cannot be empty
Read $scores: Cannot access private property StudentRecord::$scores
Change $studentId: Cannot modify readonly property StudentRecord::$studentId
```

### In your README

`private` controls **where** a property can be used: only code inside the class that declares it can read or change it. `readonly` controls **how often** it can be written: once, and never again.

`$studentId` is public so that other code can read it, and readonly so that nobody can change it after the record is created. `$scores` cannot be readonly, because `addScore()` must keep adding to the array. It is private so that the only way to add a score is through `addScore()`, which checks it first.

## Question 2: Inheritance

Run:

```
cd q2-inheritance
php index.php
```

Output:

```
Jasmine Rice 5kg (FD-001) - GHS 120.00, expires 2027-08-30
Fresh Milk 1L (FD-002) - GHS 25.00, expires 2026-11-15
Electric Kettle (EL-001) - GHS 180.00, 12 months warranty
Galaxy A15 (PH-001) - GHS 2000.00, 24 months warranty, 128 GB storage

Checked on 2026-12-27
FD-001: not expired
FD-002: expired

After 10% discount:
Galaxy A15 (PH-001) - GHS 1800.00, 24 months warranty, 128 GB storage
New price: 1800

SmartPhone is a Product: yes
Parent of SmartPhone: ElectronicItem
Parent of ElectronicItem: Product
```

### In your README

`$name` is `protected`, so the class that declares it and all its subclasses can use it, including `SmartPhone`. `$sku` is `private`, so only code written inside `Product` can use it. A `SmartPhone` object still has a SKU, but its class must call `getSku()` to read it.

To test overriding, `public function getSku(): string { return 'X'; }` was temporarily added to `FoodItem`. Running `php index.php` (PHP 8.3.6) gave this error:

```
PHP Fatal error:  Cannot override final method Product::getSku() in q2-inheritance/FoodItem.php on line 19
```

`getSku()` is declared `final` in `Product`, which means no subclass may override it. PHP stops with a fatal error when it loads the class. The method was then removed.

## Question 3: Polymorphism

Run:

```
cd q3-polymorphism
php index.php
```

Output:

```
Amount: GHS 200.00 | Method: MTN Mobile Money (0241234567) | Fee: GHS 2.00 | Total: GHS 202.00
Amount: GHS 200.00 | Method: Card ending 1234 | Fee: GHS 5.00 | Total: GHS 205.00
Amount: GHS 200.00 | Method: Cash | Fee: GHS 0.00 | Total: GHS 200.00
Amount: GHS 200.00 | Method: Bank Transfer (GCB Bank) | Fee: GHS 3.50 | Total: GHS 203.50

Total fees: GHS 10.50

Rejected: Phone number must be 10 digits starting with 0
```

### In your README

`checkout()` accepts any object that implements `PaymentMethod` and calls `getName()` and `getFee()` on it. PHP runs the version belonging to the object's own class, so the result changes although `checkout()` does not.

To support a gift voucher, I would add a new class, for example `GiftVoucher implements PaymentMethod`, with its own `getName()` and `getFee()`, and create an object of it where it is needed. I would not need to change `checkout()`, the interface or the other payment classes.

## Question 4: Abstraction

Run:

```
cd q4-abstraction
php index.php
```

Output:

```
Student ID,Name,Score
10000001,Ama Mensah,86
10000002,Kofi Boateng,72
10000003,Esi Owusu,64
Records: 3. Generated on 2026-12-27
Saved to output/lab-scores.csv

# Lab Scores

| Student ID | Name | Score |
| --- | --- | --- |
| 10000001 | Ama Mensah | 86 |
| 10000002 | Kofi Boateng | 72 |
| 10000003 | Esi Owusu | 64 |

Records: 3. Generated on 2026-12-27
Saved to output/lab-scores.md

Error: Cannot instantiate abstract class ReportExporter
```

### In your README

`export()` is `final` because every report must follow the same steps: header, rows, footer. No subclass can change that order. `formatHeader()` and `formatRow()` are `abstract` because each format writes them differently, so every concrete subclass must supply them.

- The **interface** `Exportable` states what an exporter can do. `saveReport()` depends only on this.
- The **abstract class** `ReportExporter` holds the shared data and steps, and leaves the formatting to its subclasses. It cannot be instantiated.
- The **trait** `Timestampable` is a reusable method that any class can include, without needing a parent-child relationship.

## Use of AI

I used an AI tool only to understand the assignment question and to clarify related concepts. I did not use it to generate my code. All code in this repository was written and pushed by me.